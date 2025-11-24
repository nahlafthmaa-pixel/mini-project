<?php
session_start();
include 'db_connection.php';

// ✅ Handle delete request (admin can delete any; teacher can delete own)
if (isset($_GET['delete']) && isset($_SESSION['role']) && isset($_SESSION['user_id'])) {
    $delete_id = (int)$_GET['delete'];
    $current_role = $_SESSION['role'];
    $current_user = (int)$_SESSION['user_id'];

    // Fetch file path and owner of the note
    if ($stf = $conn->prepare("SELECT file_path, user_id FROM notes WHERE id = ?")) {
        $stf->bind_param("i", $delete_id);
        $stf->execute();
        $rf = $stf->get_result();
        if ($rf && ($nf = $rf->fetch_assoc())) {
            $file = $nf['file_path'] ?? '';
            $owner = (int)($nf['user_id'] ?? 0);
            $can_delete = ($current_role === 'admin') || ($current_role === 'teacher' && $current_user === $owner);
            if ($can_delete) {
                if ($file && file_exists($file)) { @unlink($file); }
                if ($std = $conn->prepare("DELETE FROM notes WHERE id = ?")) {
                    $std->bind_param("i", $delete_id);
                    $std->execute();
                    $std->close();
                }
            }
        }
        $stf->close();
    }

    // Redirect back preserving filters
    $university_id = intval($_GET['university'] ?? 0);
    $course_id = intval($_GET['course'] ?? 0);
    $semester = intval($_GET['semester'] ?? 0);
    $subject = trim($_GET['subject'] ?? '');
    $qs = http_build_query([
        'university' => $university_id,
        'course' => $course_id,
        'semester' => $semester,
        'subject' => $subject
    ]);
    header("Location: display_notes.php?" . $qs);
    exit();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}

// Get filter input safely (support POST or GET)
$university_id = intval($_POST['university'] ?? ($_GET['university'] ?? 0));
$course_id     = intval($_POST['course'] ?? ($_GET['course'] ?? 0));
$semester      = intval($_POST['semester'] ?? ($_GET['semester'] ?? 0));
$subject       = trim($_POST['subject'] ?? ($_GET['subject'] ?? ''));

// Ensure unified comments table exists (ratings + comments)
$conn->query("CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  note_id INT NOT NULL,
  rating TINYINT NULL,
  comment TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $nid = intval($_POST['note_id'] ?? 0);
    $uid = intval($_SESSION['user_id']);
    // Only students are allowed to create ratings/comments
    $role_for_post = $_SESSION['role'] ?? '';
    if (in_array($action, ['add_rating','add_comment','submit_review'], true) && $role_for_post !== 'student') {
        $qs = http_build_query([
          'university' => $university_id,
          'course' => $course_id,
          'semester' => $semester,
          'subject' => $subject
        ]);
        header("Location: display_notes.php?" . $qs . ($nid>0? "#note-".$nid : ''));
        exit();
    }
    if ($nid > 0) {
        if ($action === 'add_rating') {
            $rating = intval($_POST['rating'] ?? 0);
            if ($rating >= 1 && $rating <= 5) {
                $st = $conn->prepare("INSERT INTO comments (note_id, user_id, rating) VALUES (?,?,?)");
                $st->bind_param("iii", $nid, $uid, $rating);
                if (!$st->execute()) {
                    die('<script>alert("Failed to save rating: '.addslashes($conn->error).'"); window.history.back();</script>');
                }
                $st->close();
            }
            $qs = http_build_query([
              'university' => $university_id,
              'course' => $course_id,
              'semester' => $semester,
              'subject' => $subject
            ]);
            header("Location: display_notes.php?" . $qs . "#note-" . $nid);
            exit();
        } elseif ($action === 'add_comment') {
            $comment = trim($_POST['comment'] ?? '');
            if ($comment !== '') {
                $st = $conn->prepare("INSERT INTO comments (note_id, user_id, comment) VALUES (?,?,?)");
                $st->bind_param("iis", $nid, $uid, $comment);
                if (!$st->execute()) {
                    die('<script>alert("Failed to save comment: '.addslashes($conn->error).'"); window.history.back();</script>');
                }
                $st->close();
            }
            // Redirect back (PRG) with filters to show the new comment
            $qs = http_build_query([
              'university' => $university_id,
              'course' => $course_id,
              'semester' => $semester,
              'subject' => $subject
            ]);
            header("Location: display_notes.php?" . $qs . "#note-" . $nid);
            exit();
        } elseif ($action === 'submit_review') {
            // Combined rating + optional comment
            $rating = intval($_POST['rating'] ?? 0);
            $comment = trim($_POST['comment'] ?? '');
            if ($rating >= 1 && $rating <= 5 && $comment !== '') {
                $st = $conn->prepare("INSERT INTO comments (note_id, user_id, rating, comment) VALUES (?,?,?,?)");
                $st->bind_param("iiis", $nid, $uid, $rating, $comment);
                if (!$st->execute()) { die('<script>alert("Failed to save review: '.addslashes($conn->error).'"); window.history.back();</script>'); }
                $st->close();
            } elseif ($rating >= 1 && $rating <= 5) {
                $st = $conn->prepare("INSERT INTO comments (note_id, user_id, rating) VALUES (?,?,?)");
                $st->bind_param("iii", $nid, $uid, $rating);
                if (!$st->execute()) { die('<script>alert("Failed to save rating: '.addslashes($conn->error).'"); window.history.back();</script>'); }
                $st->close();
            } elseif ($comment !== '') {
                $st = $conn->prepare("INSERT INTO comments (note_id, user_id, comment) VALUES (?,?,?)");
                $st->bind_param("iis", $nid, $uid, $comment);
                if (!$st->execute()) { die('<script>alert("Failed to save comment: '.addslashes($conn->error).'"); window.history.back();</script>'); }
                $st->close();
            }
            // Redirect back (PRG) with filters to show the new review
            $qs = http_build_query([
              'university' => $university_id,
              'course' => $course_id,
              'semester' => $semester,
              'subject' => $subject
            ]);
            header("Location: display_notes.php?" . $qs . "#note-" . $nid);
            exit();
        }
    }
}

// Prepare base query
$sql = "SELECT id, title, description, file_path, upload_date, user_id FROM notes WHERE 1=1";
$params = [];
$types  = "";

// Add filters dynamically
if ($university_id > 0) {
    $sql .= " AND university_id = ?";
    $types .= "i";
    $params[] = $university_id;
}
if ($course_id > 0) {
    $sql .= " AND course_id = ?";
    $types .= "i";
    $params[] = $course_id;
}
if ($semester > 0) {
    $sql .= " AND description LIKE ?";
    $types .= "s";
    $params[] = "%Semester $semester%";
}
if (!empty($subject)) {
    $sql .= " AND title LIKE ?";
    $types .= "s";
    $params[] = "%$subject%";
}
$sql .= " ORDER BY upload_date DESC";

$stmt = $conn->prepare($sql);
if (!empty($types)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Notes - NoteHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background: url("image4.jpg") no-repeat center center/cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: white;
    }

    /* ===== Header ===== */
    header {
      background: rgba(0, 0, 0, 0.75);
      color: white;
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(6px);
    }
    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    .header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo h1 {
      font-size: 26px;
      font-weight: 700;
      color: #ffffff;
    }
    nav ul {
      display: flex;
      list-style: none;
      gap: 20px;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: 4px;
      transition: background 0.3s ease;
    }
    nav ul li a:hover {
      background-color: rgba(255, 255, 255, 0.15);
    }

    /* ===== Main Section ===== */
    .main-content {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 60px 20px;
    }
    .results-box {
      background: rgba(0, 0, 0, 0.75);
      padding: 40px;
      border-radius: 12px;
      text-align: center;
      max-width: 900px;
      width: 100%;
      box-shadow: 0px 6px 18px rgba(0,0,0,0.3);
    }
    .results-box h2 {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 25px;
      color: #ffffff;
    }
    .note-item {
      border: 1px solid #555;
      background: rgba(255,255,255,0.05);
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      text-align: left;
    }
    .note-item h3 {
      color: #2ecc71;
      margin-bottom: 10px;
      font-size: 22px;
    }
    .note-item p {
      margin-bottom: 12px;
      font-size: 16px;
      line-height: 1.6;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      color: white;
      margin: 5px 8px 0;
      transition: background 0.3s;
    }
    .btn i { margin-right: 8px; }
    .btn.view { background: #007bff; }
    .btn.view:hover { background: #0056b3; }
    .btn.download { background: #28a745; }
    .btn.download:hover { background: #1e7e34; }

    .no-results {
      font-size: 18px;
      color: #ffc107;
      margin-bottom: 15px;
    }
    .back-link {
      display: inline-block;
      margin-top: 25px;
      color: #fff;
      text-decoration: none;
      font-size: 16px;
    }
    .back-link:hover {
      text-decoration: underline;
    }

    /* ===== Footer ===== */
    footer {
      background: rgba(0, 0, 0, 0.75);
      color: white;
      padding: 15px 0;
      backdrop-filter: blur(6px);
    }
    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }
    .footer-column h4 {
      font-size: 17px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #ffffff;
    }
    .footer-column p, .footer-column ul li {
      font-size: 15px;
      line-height: 1.5;
      color: white;
    }
    .footer-column ul {
      list-style: none;
      padding-left: 0;
    }
    .footer-column ul li a {
      color: white;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .footer-column ul li a:hover {
      color: #AFDDE5;
    }
    .footer-column ul li i {
      margin-right: 6px;
      color: white;
      font-size: 15px;
    }
    .copyright {
      text-align: center;
      padding-top: 10px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: #bdc3c7;
      font-size: 14px;
    }
    @media (max-width: 768px) {
      nav ul { flex-direction: column; align-items: center; }
      nav ul li { margin-bottom: 8px; }
    }
  </style>
</head>
<body>

<!-- ===== Header ===== -->
<header>
  <div class="container">
    <div class="header-container">
      <div class="logo"><h1>NoteHub</h1></div>
      <nav>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="index.html#about">About</a></li>
          <li><a href="index.html#contact">Contact</a></li>
          <li><a href="auth.html">Login</a></li>
        </ul>
      </nav>
    </div>
  </div>
</header>

<!-- ===== Main Section ===== -->
<div class="main-content">
  <div class="container">
    <div class="results-box">
      <h2>Available Notes</h2>

      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="note-item" id="note-<?php echo (int)$row['id']; ?>">
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
            <p><strong>Uploaded:</strong> <?php echo htmlspecialchars($row['upload_date']); ?></p>

            <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn view">
              <i class="fas fa-eye"></i> View
            </a>
            <a href="<?php echo htmlspecialchars($row['file_path']); ?>" download class="btn download">
              <i class="fas fa-download"></i> Download
            </a>
            <?php 
              $canSeeDelete = false;
              if (isset($_SESSION['role'], $_SESSION['user_id'])) {
                if ($_SESSION['role'] === 'admin') { $canSeeDelete = true; }
                else if ($_SESSION['role'] === 'teacher' && (int)$_SESSION['user_id'] === (int)$row['user_id']) { $canSeeDelete = true; }
              }
              if ($canSeeDelete):
            ?>
              <a href="display_notes.php?delete=<?php echo (int)$row['id']; ?>&university=<?php echo urlencode($university_id); ?>&course=<?php echo urlencode($course_id); ?>&semester=<?php echo urlencode($semester); ?>&subject=<?php echo urlencode($subject); ?>" class="btn download" style="background:#dc3545;" onclick="return confirm('Are you sure you want to delete this note?');">
                <i class="fas fa-trash"></i> Delete
              </a>
            <?php endif; ?>
            <?php
              // Average rating and count
              $avg = 0; $cnt = 0; $your_rating = null;
              if ($st1 = $conn->prepare("SELECT COALESCE(AVG(rating),0) AS a, COUNT(*) AS c FROM comments WHERE note_id = ? AND rating IS NOT NULL")) {
                $st1->bind_param("i", $row['id']);
                $st1->execute();
                $res1 = $st1->get_result();
                if ($r1 = $res1->fetch_assoc()) { $avg = round((float)$r1['a'], 1); $cnt = (int)$r1['c']; }
                $st1->close();
              }
              if ($st2 = $conn->prepare("SELECT rating FROM comments WHERE note_id = ? AND user_id = ? AND rating IS NOT NULL ORDER BY created_at DESC LIMIT 1")) {
                $uid = (int)$_SESSION['user_id'];
                $st2->bind_param("ii", $row['id'], $uid);
                $st2->execute();
                $res2 = $st2->get_result();
                if ($r2 = $res2->fetch_assoc()) { $your_rating = (int)$r2['rating']; }
                $st2->close();
              }
            ?>
            <div style="margin-top:12px;">
              <?php
                $filled = (int)round($avg);
              ?>
              <p style="display:flex; align-items:center; gap:8px;">
                <span>
                  <?php for ($s=1; $s<=5; $s++): ?>
                    <span style="color:<?php echo $s <= $filled ? '#FFD700' : '#777'; ?>;">★</span>
                  <?php endfor; ?>
                </span>
                <span><?php echo $avg; ?>/5 (<?php echo $cnt; ?> reviews)</span>
              </p>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
              <form method="post" style="margin-top:8px; display:flex; flex-direction:column; gap:8px;">
                <div style="display:flex; gap:8px; align-items:center;">
                  <input type="hidden" name="note_id" value="<?php echo (int)$row['id']; ?>" />
                  <input type="hidden" name="action" value="submit_review" />
                  <input type="hidden" name="university" value="<?php echo htmlspecialchars($university_id); ?>" />
                  <input type="hidden" name="course" value="<?php echo htmlspecialchars($course_id); ?>" />
                  <input type="hidden" name="semester" value="<?php echo htmlspecialchars($semester); ?>" />
                  <input type="hidden" name="subject" value="<?php echo htmlspecialchars($subject); ?>" />
                  <label for="rating_<?php echo (int)$row['id']; ?>">Rate</label>
                  <select id="rating_<?php echo (int)$row['id']; ?>" name="rating">
                    <?php for ($i=1; $i<=5; $i++): ?>
                      <option value="<?php echo $i; ?>" <?php echo ($your_rating===$i? 'selected' : ''); ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
                <textarea name="comment" placeholder="Write your review..." style="width:100%; min-height:60px; padding:8px; border-radius:6px; border:1px solid #ccc;"></textarea>
                <div>
                  <button type="submit" class="btn download" style="padding:8px 16px;">Submit</button>
                </div>
              </form>
              <?php endif; ?>
            </div>

            <?php
              // All comments (newest first), with each user's rating if any
              $comments = [];
if ($st3 = $conn->prepare("
  SELECT 
    c.id AS comment_id,
    c.comment, 
    c.created_at, 
    u.username, 
    c.rating,
    tr.message AS teacher_reply,
    tr.created_at AS reply_created_at
  FROM comments c
  LEFT JOIN users u ON u.id = c.user_id
  LEFT JOIN teacher_replies tr ON tr.comment_id = c.id
  WHERE c.note_id = ? AND c.comment IS NOT NULL
  ORDER BY c.created_at DESC
")) {

                $st3->bind_param("i", $row['id']);
                $st3->execute();
                $res3 = $st3->get_result();
                while ($c = $res3->fetch_assoc()) { $comments[] = $c; }
                $st3->close();
              }
            ?>
            <div style="margin-top:16px;">
              <strong>Reviews:</strong>
              <?php if (!empty($comments)): ?>
                <ul style="margin-top:6px; padding-left:18px;">
  <?php foreach ($comments as $c): ?>
    <li style="margin-bottom:12px;">
      <span style="font-weight:600;">@<?php echo htmlspecialchars($c['username'] ?? 'User'); ?></span>:
      <?php echo nl2br(htmlspecialchars($c['comment'])); ?>
      <small style="opacity:0.8;"> (<?php echo htmlspecialchars($c['created_at']); ?>)</small>
      
      <?php if (isset($c['rating']) && $c['rating'] !== null): ?>
        <div>
          <?php for ($s=1; $s<=5; $s++): ?>
            <span style="color:<?php echo $s <= (int)$c['rating'] ? '#FFD700' : '#777'; ?>;">★</span>
          <?php endfor; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($c['teacher_reply'])): ?>
        <div style="margin-top:6px; padding:8px 10px; background:rgba(255,255,255,0.1); border-left:3px solid #2ecc71; border-radius:6px;">
          <strong style="color:#2ecc71;">Teacher Reply:</strong><br>
          <?php echo nl2br(htmlspecialchars($c['teacher_reply'])); ?>
          <br><small style="opacity:0.7;">(<?php echo htmlspecialchars($c['reply_created_at']); ?>)</small>
        </div>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>

              <?php else: ?>
                <p style="margin-top:6px; opacity:0.9;">No comments yet.</p>
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="no-results">⚠️ No notes found for the selected filters.</p>
      <?php endif; ?>

      <a href="view_notes.html" class="back-link">&larr; Search Again</a>
    </div>
  </div>
</div>

<!-- ===== Footer ===== -->
<footer>
  <div class="container">
    <div class="footer-content">
      <div class="footer-column">
        <h4>NoteHub</h4>
        <p>Your ultimate platform for sharing and discovering educational resources.</p>
      </div>
      <div class="footer-column">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="index.html#about">About</a></li>
          <li><a href="index.html#contact">Contact</a></li>
          <li><a href="auth.html">Login</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h4>Contact Us</h4>
        <ul>
          <li><i class="fas fa-envelope"></i> notehub@gmail.com</li>
          <li><i class="fas fa-phone"></i> +91 1234567823</li>
          <li><i class="fas fa-map-marker-alt"></i> Aluva, Ernakulam</li>
        </ul>
      </div>
    </div>
    <div class="copyright">
      &copy; 2025 NoteHub. All rights reserved.
    </div>
  </div>
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>


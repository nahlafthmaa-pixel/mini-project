<?php
session_start();
include 'db_connection.php';

// ✅ Handle delete request (admin can delete any; teacher can delete own)
if (isset($_GET['delete']) && isset($_SESSION['role']) && isset($_SESSION['user_id'])) {
    $delete_id = (int)$_GET['delete'];
    $current_role = $_SESSION['role'];
    $current_user = (int)$_SESSION['user_id'];

    // Fetch file path and owner
    if ($st = $conn->prepare("SELECT file_path, uploaded_by FROM question_papers WHERE id = ?")) {
        $st->bind_param("i", $delete_id);
        $st->execute();
        $res = $st->get_result();
        if ($res && ($row = $res->fetch_assoc())) {
            $file = $row['file_path'] ?? '';
            $owner = (int)($row['uploaded_by'] ?? 0);
            $can_delete = ($current_role === 'admin') || ($current_role === 'teacher' && $current_user === $owner);
            if ($can_delete) {
                if ($file && file_exists($file)) { @unlink($file); }
                if ($del = $conn->prepare("DELETE FROM question_papers WHERE id = ?")) {
                    $del->bind_param("i", $delete_id);
                    $del->execute();
                    $del->close();
                }
            }
        }
        $st->close();
    }
    header("Location: display_qnp.php?msg=deleted");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" 
    && isset($_POST['university']) 
    && isset($_POST['course']) 
    && isset($_POST['semester'])) {

    $university_id = intval($_POST['university']);
    $course_id = intval($_POST['course']);
    $semester = intval($_POST['semester']);

    // Fetch question papers
    $stmt = $conn->prepare("SELECT id, description, file_path, semester, year, uploaded_by
                        FROM question_papers
                        WHERE university_id = ? AND course_id = ? AND semester = ?
                        ORDER BY id DESC");

    $stmt->bind_param("iii", $university_id, $course_id, $semester);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notes - NoteHub</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
  body { background:url("image4.jpg") no-repeat center center/cover; min-height:100vh; display:flex; flex-direction:column; color:white; }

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

  /* Main */
  .main-content{ flex:1; display:flex; align-items:center; justify-content:center; padding:60px 20px; width:100%; }
  .results-box{ background:rgba(0,0,0,0.75); padding:40px; border-radius:12px; width:100%; max-width:800px; text-align:center; box-shadow:0 6px 18px rgba(0,0,0,0.3); }
  .results-box h2{ font-size:32px; font-weight:bold; margin-bottom:20px; }
  .note-item{ background:rgba(255,255,255,0.05); border:1px solid #555; border-radius:8px; padding:20px; margin-bottom:20px; text-align:left; }
  .note-item h3{ color:#2ecc71; margin-bottom:10px; font-size:22px; }
  .btn{ display:inline-block; padding:10px 20px; border-radius:6px; margin:5px 8px 0; text-decoration:none; font-weight:600; color:white; transition:background 0.3s; }
  .btn i{ margin-right:8px; }
  .btn.view{ background:#007bff; }
  .btn.view:hover{ background:#0056b3; }
  .btn.download{ background:#28a745; }
  .btn.download:hover{ background:#1e7e34; }
  .no-results{ font-size:18px; color:#ffc107; margin-bottom:15px; }
  .back-link{ display:inline-block; margin-top:25px; color:#fff; text-decoration:none; font-size:16px; }
  .back-link:hover{ text-decoration:underline; }
  .review-box{ margin-top:15px; background:rgba(255,255,255,0.08); padding:15px; border-radius:6px; }
  .review-box textarea{ width:100%; padding:8px; border-radius:6px; border:none; margin-top:5px; }
  .review-box select{ padding:5px; border-radius:4px; }
  .comment{ background:rgba(255,255,255,0.05); padding:10px; margin-top:8px; border-radius:5px; }
  .comment strong{ color:#2ecc71; }

    /* ===== Footer ===== */
    footer {
      background: rgba(0, 0, 0, 0.75);
      color: white;
      padding: 15px 0;
      backdrop-filter: blur(6px);
      width: 100%;
      margin-top: auto;
      clear: both;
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

  @media (max-width: 768px) { nav ul { flex-direction:column; align-items:center; } nav ul li { margin-bottom:8px; } }
</style>
 </head>
 <body>
 <!-- ===== Header ===== -->
  <header>
    <div class="container">
      <div class="header-container">
        <div class="logo">
          <h1>NoteHub</h1>
        </div>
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

<div class="main-content">
<div class="container">
<div class="results-box">
<h2>Notes</h2>

<?php if (isset($result) && $result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="note-item">
      <h3><?php echo htmlspecialchars("Question Paper - Year " . $row['year']); ?> (Semester <?php echo htmlspecialchars($row['semester']); ?>)</h3>
      <p><?php echo htmlspecialchars($row['description']); ?></p>

      <!-- View & Download -->
      <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn view"><i class="fas fa-eye"></i> View</a>
      <a href="<?php echo htmlspecialchars($row['file_path']); ?>" download class="btn download"><i class="fas fa-download"></i> Download</a>
      <?php 
        $canSeeDelete = false;
        if (isset($_SESSION['role'], $_SESSION['user_id'])) {
          if ($_SESSION['role'] === 'admin') { $canSeeDelete = true; }
          else if ($_SESSION['role'] === 'teacher' && (int)$_SESSION['user_id'] === (int)$row['uploaded_by']) { $canSeeDelete = true; }
        }
        if ($canSeeDelete):
      ?>
        <a href="display_qnp.php?delete=<?php echo (int)$row['id']; ?>" class="btn download" style="background:#dc3545;" onclick="return confirm('Are you sure you want to delete this question paper?');"><i class="fas fa-trash"></i> Delete</a>
      <?php endif; ?>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p class="no-results">⚠️ No question papers found for the selected course.</p>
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
if (isset($stmt)) $stmt->close();
$conn->close();
?>


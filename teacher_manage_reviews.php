<?php
session_start();
include 'db_connection.php';

// Restrict to teachers only
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'teacher') {
    header('Location: auth.html');
    exit();
}

$teacher_id = (int)$_SESSION['user_id'];

// Ensure tables exist
$conn->query("CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  note_id INT NOT NULL,
  rating TINYINT NULL,
  comment TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS teacher_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  comment_id INT NOT NULL UNIQUE,
  teacher_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Handle reply submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reply') {
    $comment_id = (int)($_POST['comment_id'] ?? 0);
    $reply = trim($_POST['reply'] ?? '');

    if ($comment_id > 0 && $reply !== '') {
        // Verify the comment belongs to a note uploaded by this teacher
        $sqlCheck = "SELECT c.id FROM comments c JOIN notes n ON n.id = c.note_id WHERE c.id = ? AND n.user_id = ?";
        $st = $conn->prepare($sqlCheck);
        $st->bind_param('ii', $comment_id, $teacher_id);
        $st->execute();
        $res = $st->get_result();
        $st->close();

        if ($res && $res->num_rows > 0) {
            // Upsert one reply per comment
            $sql = "INSERT INTO teacher_replies (comment_id, teacher_id, message) VALUES (?,?,?)
                    ON DUPLICATE KEY UPDATE message = VALUES(message), created_at = CURRENT_TIMESTAMP";
            $st2 = $conn->prepare($sql);
            $st2->bind_param('iis', $comment_id, $teacher_id, $reply);
            if (!$st2->execute()) {
                die("<script>alert('Failed to save reply: " . addslashes($conn->error) . "'); window.history.back();</script>");
            }
            $st2->close();
        } else {
            echo "<script>alert('You cannot reply to this review.');</script>";
        }
    }
    header('Location: teacher_manage_reviews.php');
    exit();
}

// Fetch latest reviews for this teacher's notes
$sql = "SELECT c.id as comment_id, c.note_id, c.user_id, c.rating, c.comment, c.created_at,
               n.title as note_title, u.username as student_name, tr.message as teacher_reply, tr.created_at as reply_at
        FROM comments c
        JOIN notes n ON n.id = c.note_id
        LEFT JOIN users u ON u.id = c.user_id
        LEFT JOIN teacher_replies tr ON tr.comment_id = c.id
        WHERE n.user_id = ?
        ORDER BY c.created_at DESC";
$st = $conn->prepare($sql);
$st->bind_param('i', $teacher_id);
$st->execute();
$reviews = $st->get_result();
$st->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Reviews - Teacher</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background:#f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    header { background:#024950; color:#fff; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; }
    a { color:#024950; text-decoration:none; }
    .container { max-width:1100px; margin:20px auto; background:#fff; border-radius:8px; box-shadow:0 3px 6px rgba(0,0,0,0.1); padding:20px; }
    h2 { color:#024950; margin-bottom:10px; }
    .review { border:1px solid #eee; border-radius:8px; padding:12px; margin-bottom:14px; }
    .meta { color:#555; font-size:14px; margin-bottom:6px; }
    .stars { color:#FFD700; }
    .reply-box { margin-top:10px; }
    .reply { background:#f7fbfc; border-left:3px solid #024950; padding:10px; border-radius:4px; color:#024950; }
    .btn { display:inline-block; background:#024950; color:#fff; padding:8px 12px; border-radius:6px; border:none; cursor:pointer; }
    textarea { width:100%; min-height:60px; padding:8px; border-radius:6px; border:1px solid #ccc; }
  </style>
</head>
<body>
  <header>
    <div><strong>NoteHub</strong></div>
    <nav>
      <a href="teacher_dashboard.php" style="color:#fff;">Dashboard</a>
    </nav>
  </header>

  <div class="container">
    <h2>Manage Reviews</h2>
    <?php if ($reviews && $reviews->num_rows > 0): ?>
      <?php while ($row = $reviews->fetch_assoc()): ?>
        <div class="review">
          <div class="meta">
            <strong>Note:</strong> <?php echo htmlspecialchars($row['note_title']); ?>
            &nbsp; | &nbsp; <strong>By:</strong> @<?php echo htmlspecialchars($row['student_name'] ?? 'User'); ?>
            &nbsp; | &nbsp; <small><?php echo htmlspecialchars($row['created_at']); ?></small>
          </div>
          <?php if (!is_null($row['rating'])): ?>
            <div class="stars">
              <?php for ($s=1; $s<=5; $s++): ?>
                <span style="color:<?php echo $s <= (int)$row['rating'] ? '#FFD700' : '#ccc'; ?>;">★</span>
              <?php endfor; ?>
              <small>(<?php echo (int)$row['rating']; ?>/5)</small>
            </div>
          <?php endif; ?>
          <?php if (!is_null($row['comment'])): ?>
            <p><?php echo nl2br(htmlspecialchars($row['comment'])); ?></p>
          <?php endif; ?>

          <?php if (!empty($row['teacher_reply'])): ?>
            <div class="reply" style="margin-top:8px;">
              <strong>Your reply:</strong><br>
              <?php echo nl2br(htmlspecialchars($row['teacher_reply'])); ?><br>
              <small><?php echo htmlspecialchars($row['reply_at']); ?></small>
            </div>
          <?php endif; ?>

          <div class="reply-box">
            <form method="post">
              <input type="hidden" name="action" value="reply" />
              <input type="hidden" name="comment_id" value="<?php echo (int)$row['comment_id']; ?>" />
              <textarea name="reply" placeholder="Write a reply to this review..." required></textarea>
              <div style="margin-top:8px;"><button type="submit" class="btn">Reply</button></div>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No reviews found for your notes.</p>
    <?php endif; ?>
  </div>
</body>
</html>

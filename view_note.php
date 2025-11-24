<?php
session_start();
include 'db_connection.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$note_id = isset($_GET['note_id']) ? (int)$_GET['note_id'] : 0;

// ✅ Check that note exists
$stmt = $conn->prepare("SELECT * FROM notes WHERE id = ?");
$stmt->bind_param("i", $note_id);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$note) {
    echo "<p>Note not found.</p>";
    exit();
}

// ✅ Insert or update recent view record
// This avoids duplicates by replacing if already viewed
$insert = $conn->prepare("
    INSERT INTO recent_views (user_id, note_id, viewed_at)
    VALUES (?, ?, NOW())
    ON DUPLICATE KEY UPDATE viewed_at = NOW()
");
$insert->bind_param("ii", $user_id, $note_id);
$insert->execute();
$insert->close();

// (Continue displaying your note content here)
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($note['title']); ?> - NoteHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      padding: 40px;
    }
    .note-container {
      background: white;
      border-radius: 10px;
      max-width: 700px;
      margin: auto;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 { color: #024950; }
    p { margin: 10px 0; font-size: 16px; }
    a.download-btn {
      display: inline-block;
      margin-top: 20px;
      background: #024950;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    a.download-btn:hover { background: #036b77; }
  </style>
</head>
<body>
  <div class="note-container">
    <h2><?php echo htmlspecialchars($note['title']); ?></h2>
    <p><b>Subject:</b> <?php echo htmlspecialchars($note['subject']); ?></p>
    <p><b>Uploaded On:</b> <?php echo htmlspecialchars($note['uploaded_at']); ?></p>
    <p><b>Description:</b> <?php echo htmlspecialchars($note['description']); ?></p>
    <a class="download-btn" href="<?php echo htmlspecialchars($note['file_path']); ?>" target="_blank">
      <i class="fas fa-download"></i> View / Download Note
    </a>
  </div>
</body>
</html>


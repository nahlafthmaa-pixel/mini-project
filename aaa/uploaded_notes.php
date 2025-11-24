<?php
session_start();
include 'db_connection.php';

// Restrict access to teachers only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login1.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // Fetch file path of the note (only own uploads)
    $stmt = $conn->prepare("SELECT file_path FROM notes WHERE id = ? AND user_id = ? AND type = 'note'");
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $file_path = $row['file_path'];

        // Delete from DB
        $del = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ? AND type = 'note'");
        $del->bind_param("ii", $delete_id, $user_id);
        if ($del->execute()) {
            if ($file_path && file_exists($file_path)) {
                unlink($file_path);
            }
            $success_msg = "✅ Note deleted successfully.";
        } else {
            $error_msg = "❌ Failed to delete note.";
        }
        $del->close();
    } else {
        $error_msg = "⚠️ You can only delete your own uploaded notes.";
    }
    $stmt->close();
}

// Fetch notes uploaded by this teacher
$sql = "SELECT id, title, subject, semester, description, file_path, upload_date
        FROM notes
        WHERE user_id = ? AND type = 'note'
        ORDER BY upload_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Uploaded Notes - NoteHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background: url("image4.jpg") no-repeat center center/cover; min-height: 100vh; display: flex; flex-direction: column; color: white; }
    header { background: rgba(0,0,0,0.75); padding: 15px 0; position: sticky; top: 0; z-index: 100; backdrop-filter: blur(6px); }
    .container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    .header-container { display: flex; justify-content: space-between; align-items: center; }
    .logo h1 { font-size: 26px; font-weight: 700; color: #fff; }
    nav ul { display: flex; list-style: none; gap: 20px; }
    nav ul li a { color: white; text-decoration: none; padding: 8px 14px; border-radius: 4px; transition: background 0.3s; }
    nav ul li a:hover { background-color: rgba(255,255,255,0.15); }

    .main-content { flex: 1; display: flex; justify-content: center; align-items: center; padding: 60px 20px; }
    .results-box { background: rgba(0,0,0,0.75); padding: 40px; border-radius: 12px; text-align: center; max-width: 1000px; width: 100%; box-shadow: 0 6px 18px rgba(0,0,0,0.3); }
    .results-box h2 { font-size: 32px; margin-bottom: 20px; }
    .msg { padding: 10px 15px; border-radius: 6px; margin-bottom: 15px; font-weight: 500; }
    .success { background-color: rgba(40,167,69,0.2); color: #28a745; }
    .error { background-color: rgba(220,53,69,0.2); color: #dc3545; }

    .note-item { border: 1px solid #555; background: rgba(255,255,255,0.05); border-radius: 8px; padding: 20px; margin-bottom: 20px; text-align: left; }
    .note-item h3 { color: #2ecc71; margin-bottom: 8px; }
    .note-item p { font-size: 15px; margin-bottom: 10px; line-height: 1.5; }

    .btn { display: inline-block; padding: 10px 20px; border-radius: 6px; font-weight: 600; text-decoration: none; color: white; margin: 5px 8px 0; transition: background 0.3s; }
    .btn i { margin-right: 8px; }
    .btn.view { background: #007bff; }
    .btn.view:hover { background: #0056b3; }
    .btn.download { background: #28a745; }
    .btn.download:hover { background: #1e7e34; }
    .btn.delete { background: #dc3545; border: none; cursor: pointer; }
    .btn.delete:hover { background: #a71d2a; }

    .no-results { font-size: 18px; color: #ffc107; }
  </style>
</head>
<body>
<header>
  <div class="container">
    <div class="header-container">
      <div class="logo"><h1>NoteHub</h1></div>
      <nav>
        <ul>
          <li><a href="teacher_dashboard.php">Dashboard</a></li>
          <li><a href="uploads_notes.php">Upload Notes</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </div>
</header>

<div class="main-content">
  <div class="container">
    <div class="results-box">
      <h2>My Uploaded Notes</h2>

      <?php if (isset($success_msg)): ?>
        <div class="msg success"><?php echo $success_msg; ?></div>
      <?php elseif (isset($error_msg)): ?>
        <div class="msg error"><?php echo $error_msg; ?></div>
      <?php endif; ?>

      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="note-item">
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <?php if (!empty($row['subject'])): ?>
              <p><b>Subject:</b> <?php echo htmlspecialchars($row['subject']); ?></p>
            <?php endif; ?>
            <?php if (!empty($row['semester'])): ?>
              <p><b>Semester:</b> <?php echo htmlspecialchars($row['semester']); ?></p>
            <?php endif; ?>
            <?php if (!empty($row['description'])): ?>
              <p><?php echo htmlspecialchars($row['description']); ?></p>
            <?php endif; ?>
            <p><small>Uploaded on: <?php echo htmlspecialchars($row['upload_date']); ?></small></p>

            <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn view"><i class="fas fa-eye"></i> View</a>
            <a href="<?php echo htmlspecialchars($row['file_path']); ?>" download class="btn download"><i class="fas fa-download"></i> Download</a>
            <a href="uploaded_notes.php?delete=<?php echo (int)$row['id']; ?>" class="btn delete" onclick="return confirm('Are you sure you want to delete this note?');">
              <i class="fas fa-trash"></i> Delete
            </a>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="no-results">⚠️ You haven’t uploaded any notes yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>

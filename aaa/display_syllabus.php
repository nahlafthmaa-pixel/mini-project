<?php
session_start();
include 'db_connection.php';

// ✅ Handle delete request (admin can delete any; teacher can delete own)
if (isset($_GET['delete']) && isset($_SESSION['role']) && isset($_SESSION['user_id'])) {
    $delete_id = intval($_GET['delete']);
    $current_role = $_SESSION['role'];
    $current_user = (int)$_SESSION['user_id'];

    // Fetch file path and owner
    $stmt_file = $conn->prepare("SELECT file_path, uploaded_by FROM syllabus WHERE id = ?");
    $stmt_file->bind_param("i", $delete_id);
    $stmt_file->execute();
    $result_file = $stmt_file->get_result();
    if ($result_file && $row_file = $result_file->fetch_assoc()) {
        $file_to_delete = $row_file['file_path'];
        $owner_id = (int)$row_file['uploaded_by'];

        // Permission: admin OR (teacher and owner)
        $can_delete = ($current_role === 'admin') || ($current_role === 'teacher' && $current_user === $owner_id);

        if ($can_delete) {
            if ($file_to_delete && file_exists($file_to_delete)) {
                unlink($file_to_delete);
            }
            // Delete from DB
            $stmt_del = $conn->prepare("DELETE FROM syllabus WHERE id = ?");
            $stmt_del->bind_param("i", $delete_id);
            $stmt_del->execute();
            $stmt_del->close();
            header("Location: display_syllabus.php?msg=deleted");
            exit();
        }
    }
    $stmt_file->close();
}

// ✅ Display filtered syllabus
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['university']) && !empty($_POST['course'])) {
    $university_id = intval($_POST['university']);
    $course_id = intval($_POST['course']);

    $sql = "
        SELECT s.id, s.title, s.description, s.file_path, s.uploaded_by, u.username AS teacher_name
        FROM syllabus s
        JOIN users u ON s.uploaded_by = u.id
        WHERE s.university_id = ? AND s.course_id = ?
        ORDER BY s.id DESC
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) die('SQL Error: ' . $conn->error);
    $stmt->bind_param("ii", $university_id, $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Syllabus Results - NoteHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body {
      background: url("image4.jpg") no-repeat center center/cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: white;
    }
    header {
      background: rgba(0, 0, 0, 0.75);
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .container {
      width: 95%;
      max-width: 1300px;
      margin: auto;
      padding: 0 20px;
    }
    .header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo h1 { font-size: 26px; font-weight: 700; color: #fff; }
    nav ul { display: flex; list-style: none; gap: 20px; }
    nav ul li a {
      color: white; text-decoration: none; font-weight: 500;
      padding: 8px 14px; border-radius: 4px;
    }
    nav ul li a:hover { background-color: rgba(255,255,255,0.15); }
    .main-content {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 60px 20px;
    }
    .results-box {
      width: 100%;
      background: rgba(0, 0, 0, 0.75);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.3);
    }
    .results-box h2 {
      text-align: center;
      font-size: 30px;
      color: #AFDDE5;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    th {
      background: rgba(255, 255, 255, 0.15);
      color: #AFDDE5;
      font-size: 17px;
    }
    td {
      background: rgba(255, 255, 255, 0.05);
      font-size: 15px;
      color: #fff;
    }
    .btn {
      display: inline-block;
      padding: 8px 14px;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      color: white;
      transition: background 0.3s;
      margin-right: 6px;
    }
    .btn.view { background: #007bff; }
    .btn.view:hover { background: #0056b3; }
    .btn.download { background: #28a745; }
    .btn.download:hover { background: #1e7e34; }
    .btn.delete { background: #dc3545; border: none; cursor: pointer; }
    .btn.delete:hover { background: #a71d2a; }
    .no-results {
      text-align: center; font-size: 18px; color: #ffc107; margin-top: 20px;
    }
    .back-link {
      display: inline-block; margin-top: 25px; color: #fff; text-decoration: none; font-size: 16px;
    }
    .back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>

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

<div class="main-content">
  <div class="container">
    <div class="results-box">
      <h2>Syllabus Results</h2>

      <?php if (isset($result) && $result->num_rows > 0): ?>
        <table>
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Uploaded By</th>
            <th>Actions</th>
          </tr>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']); ?></td>
              <td><?= htmlspecialchars($row['title']); ?></td>
              <td><?= htmlspecialchars($row['description']); ?></td>
              <td><?= htmlspecialchars($row['teacher_name']); ?></td>
              <td>
                <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn view">
                  <i class="fas fa-eye"></i> View
                </a>
                <a href="<?= htmlspecialchars($row['file_path']); ?>" download class="btn download">
                  <i class="fas fa-download"></i> Download
                </a>
                <?php 
                  $canSeeDelete = false;
                  if (isset($_SESSION['role'], $_SESSION['user_id'])) {
                    if ($_SESSION['role'] === 'admin') { $canSeeDelete = true; }
                    else if ($_SESSION['role'] === 'teacher' && (int)$_SESSION['user_id'] === (int)$row['uploaded_by']) { $canSeeDelete = true; }
                  }
                  if ($canSeeDelete):
                ?>
                  <a href="display_syllabus.php?delete=<?= (int)$row['id']; ?>" class="btn delete" onclick="return confirm('Are you sure you want to delete this syllabus?');">
                    <i class="fas fa-trash"></i> Delete
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </table>
      <?php elseif (isset($result)): ?>
        <p class="no-results">⚠️ No syllabus found for the selected filters.</p>
      <?php else: ?>
        <p class="no-results">Please go back and select filters.</p>
      <?php endif; ?>

      <a href="manage_syllabus.html" class="back-link">&larr; Back to Filter</a>
    </div>
  </div>
</div>

</body>
</html>

<?php
if (isset($stmt)) $stmt->close();
$conn->close();
?>


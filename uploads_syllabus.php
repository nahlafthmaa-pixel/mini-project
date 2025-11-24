<?php
session_start();
include 'db_connection.php'; // Connects to project56 DB

// ✅ Restrict to logged-in users
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('You must be logged in to upload a syllabus!'); window.location.href='login1.html';</script>");
}

// Define uploads directory
$upload_dir = __DIR__ . "/uploads/syllabus/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $title = trim($_POST['title']);
    $university = intval($_POST['university']);
    $course = intval($_POST['course']);
    $description = trim($_POST['description']);
    $uploaded_by = intval($_SESSION['user_id']); // logged-in user ID

    // Validation
    if (empty($title) || $university <= 0 || $course <= 0) {
        die("<script>alert('Please fill all required fields.'); window.history.back();</script>");
    }

    // Check if university exists
    $check_uni = $conn->prepare("SELECT id FROM universities WHERE id = ?");
    $check_uni->bind_param("i", $university);
    $check_uni->execute();
    $uni_result = $check_uni->get_result();
    if ($uni_result->num_rows == 0) {
        die("<script>alert('Invalid university selected.'); window.history.back();</script>");
    }
    $check_uni->close();

    // Check if course exists
    $check_course = $conn->prepare("SELECT id FROM courses WHERE id = ?");
    $check_course->bind_param("i", $course);
    $check_course->execute();
    $course_result = $check_course->get_result();
    if ($course_result->num_rows == 0) {
        die("<script>alert('Invalid course selected.'); window.history.back();</script>");
    }
    $check_course->close();

    // File validation
    $allowed_extensions = ['pdf','doc','docx','ppt','pptx'];
    $max_size = 10 * 1024 * 1024; // 10MB

    if (isset($_FILES['syllabus_file']) && $_FILES['syllabus_file']['error'] == 0) {
        $file_name = $_FILES['syllabus_file']['name'];
        $file_tmp  = $_FILES['syllabus_file']['tmp_name'];
        $file_size = $_FILES['syllabus_file']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_extensions)) {
            die("<script>alert('Invalid file type. Allowed: PDF, DOC, DOCX, PPT, PPTX'); window.history.back();</script>");
        }

        if ($file_size > $max_size) {
            die("<script>alert('File is too large. Max 10MB allowed.'); window.history.back();</script>");
        }

        // Generate safe unique filename
        $new_name = uniqid("syllabus_", true) . "." . $ext;
        $destination = $upload_dir . $new_name;
        $relative_path = "uploads/syllabus/" . $new_name;

        if (!is_writable($upload_dir)) {
            die("<script>alert('Upload folder is not writable: " . addslashes($upload_dir) . "'); window.history.back();</script>");
        }

        if (move_uploaded_file($file_tmp, $destination)) {
            // Insert into syllabus table
            $stmt = $conn->prepare("INSERT INTO syllabus (title, university_id, course_id, file_path, uploaded_by, description, upload_date) 
                                    VALUES (?, ?, ?, ?, ?, ?, NOW())");
            if (!$stmt) {
                die("<script>alert('DB Prepare failed: " . addslashes($conn->error) . "'); window.history.back();</script>");
            }

            $stmt->bind_param("siisis", $title, $university, $course, $relative_path, $uploaded_by, $description);

            if ($stmt->execute()) {
                echo "<script>alert('Syllabus uploaded successfully!'); window.location.href='view_syllabus.html';</script>";
            } else {
                if (file_exists($destination)) unlink($destination);
                echo "<script>alert('DB Insert Error: " . addslashes($stmt->error) . "'); window.history.back();</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('File upload failed. Please try again.'); window.history.back();</script>";
        }
    } else {
        $error = $_FILES['syllabus_file']['error'] ?? 'unknown';
        echo "<script>alert('File upload error. Code: $error'); window.history.back();</script>";
    }
} else {
    // Render dynamic form with universities and courses from DB
    $universities = [];
    $courses = [];
    // Fetch universities
    if ($res = $conn->query("SELECT id, name FROM universities ORDER BY name")) {
        while ($row = $res->fetch_assoc()) { $universities[] = $row; }
        $res->free();
    }
    // Fetch courses
    if ($res = $conn->query("SELECT id, name FROM courses ORDER BY name")) {
        while ($row = $res->fetch_assoc()) { $courses[] = $row; }
        $res->free();
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Syllabus - NoteHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background:#f4f6f9; min-height:100vh; display:flex; flex-direction:column; }
    header { background:#024950; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
    .container { max-width: 900px; margin: 30px auto; background:#fff; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.1); padding:24px; }
    h2 { color:#024950; margin-bottom:16px; }
    .form-group { margin-bottom:16px; }
    label { display:block; margin-bottom:6px; font-weight:600; color:#024950; }
    .form-control { width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; }
    .btn { display:inline-block; width:100%; background:#024950; color:#fff; border:none; padding:12px; border-radius:8px; cursor:pointer; font-weight:600; }
    .btn:hover { background:#03616a; }
  </style>
  </head>
  <body>
    <header>
      <div class="logo"><h1>NoteHub</h1></div>
      <nav>
        <ul style="list-style:none; display:flex; gap:16px;">
          <li><a href="index.html" style="color:#fff; text-decoration:none;">Home</a></li>
          <li><a href="view_syllabus.html" style="color:#fff; text-decoration:none;">View Syllabus</a></li>
          <li><a href="auth.html" style="color:#fff; text-decoration:none;">Login</a></li>
        </ul>
      </nav>
    </header>
    <div class="container">
      <h2>Upload Syllabus</h2>
      <form action="uploads_syllabus.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="title">Syllabus Title</label>
          <input type="text" id="title" name="title" class="form-control" required />
        </div>
        <div class="form-group">
          <label for="university">University</label>
          <select id="university" name="university" class="form-control" required>
            <option value="">Select University</option>
            <?php foreach ($universities as $u): ?>
              <option value="<?php echo (int)$u['id']; ?>"><?php echo htmlspecialchars($u['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="course">Course</label>
          <select id="course" name="course" class="form-control" required>
            <option value="">Select Course</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="description">Description (optional)</label>
          <textarea id="description" name="description" class="form-control"></textarea>
        </div>
        <div class="form-group">
          <label for="syllabus_file">Upload Syllabus File</label>
          <input type="file" id="syllabus_file" name="syllabus_file" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx" required />
        </div>
        <button type="submit" class="btn">Upload Syllabus</button>
      </form>
    </div>
  </body>
  </html>
  <?php
}
?>


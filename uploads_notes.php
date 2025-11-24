<?php
session_start();
include 'db_connection.php';
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('You must be logged in to upload notes!'); window.location.href='auth.html';</script>");
}
$upload_dir = __DIR__ . "/uploads/notes/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = trim($_POST['title'] ?? '');
    $subject     = trim($_POST['subject'] ?? '');
    $university  = intval($_POST['university'] ?? 0);
    $course      = intval($_POST['course'] ?? 0);
    $semester    = intval($_POST['semester'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $uploaded_by = intval($_SESSION['user_id']);
    if (empty($title) || empty($subject) || $university <= 0 || $course <= 0 || $semester <= 0) {
        die("<script>alert('Please fill all required fields.'); window.history.back();</script>");
    }
    $check_uni = $conn->prepare("SELECT id FROM universities WHERE id = ?");
    $check_uni->bind_param("i", $university);
    $check_uni->execute();
    if ($check_uni->get_result()->num_rows == 0) {
        die("<script>alert('Invalid university selected.'); window.history.back();</script>");
    }
    $check_uni->close();
    $check_course = $conn->prepare("SELECT id FROM courses WHERE id = ?");
    $check_course->bind_param("i", $course);
    $check_course->execute();
    if ($check_course->get_result()->num_rows == 0) {
        die("<script>alert('Invalid course selected.'); window.history.back();</script>");
    }
    $check_course->close();
    if (!isset($_FILES['notes_file'])) {
        die("<script>alert('No file uploaded.'); window.history.back();</script>");
    }
    $allowed_extensions = ['pdf','doc','docx','ppt','pptx','txt'];
    $max_size = 10 * 1024 * 1024;
    $file_error = $_FILES['notes_file']['error'];
    if ($file_error !== UPLOAD_ERR_OK) {
        die("<script>alert('File upload error.'); window.history.back();</script>");
    }
    $file_name = $_FILES['notes_file']['name'];
    $file_tmp  = $_FILES['notes_file']['tmp_name'];
    $file_size = $_FILES['notes_file']['size'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_extensions)) {
        die("<script>alert('Invalid file type.'); window.history.back();</script>");
    }
    if ($file_size > $max_size) {
        die("<script>alert('File too large. Max 10MB.'); window.history.back();</script>");
    }
    $new_name = uniqid("note_", true) . "." . $ext;
    $destination = $upload_dir . $new_name;
    $relative_path = "uploads/notes/" . $new_name;
    if (!is_writable($upload_dir)) {
        die("<script>alert('Upload folder not writable.'); window.history.back();</script>");
    }
    if (move_uploaded_file($file_tmp, $destination)) {
        $stmt = $conn->prepare("
    INSERT INTO notes 
    (title, description, file_path, university_id, course_id, semester, subject, user_id, upload_date, type) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'note')
");
$stmt->bind_param(
    "sssiiisi", 
    $title, $description, $relative_path, $university, $course, $semester, 
    $subject, $uploaded_by
);
        if ($stmt->execute()) {
            echo "<script>alert('Note uploaded successfully!'); window.location.href='views_notes.html';</script>";
        } else {
            unlink($destination);
            die("<script>alert('Database error: " . addslashes($stmt->error) . "'); window.history.back();</script>");
        }
        $stmt->close();
    } else {
        die("<script>alert('File upload failed.'); window.history.back();</script>");
    }
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Upload Notes - NoteHub</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <style>
        * {margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
        body {background: url("image4.jpg") no-repeat center center/cover; min-height:100vh; display:flex; flex-direction:column;}
        .container { max-width:1200px; margin:0 auto; padding:0 20px; width:100%; }
        header { background: rgba(0, 0, 0, 0.75); color: white; padding: 15px 0; position: sticky; top: 0; z-index: 100; backdrop-filter: blur(6px); }
        .header-container { display:flex; justify-content:space-between; align-items:center; }
        .logo h1 { font-size:26px; font-weight:700; letter-spacing:1px; color:#fff; }
        nav ul { display:flex; list-style:none; gap:20px; }
        nav ul li a { color:white; text-decoration:none; font-weight:500; padding:8px 14px; border-radius:4px; transition: background 0.3s ease; }
        nav ul li a:hover { background-color: rgba(255,255,255,0.15); }
        .main-content { flex:1; padding:50px 20px; display:flex; justify-content:center; align-items:flex-start; }
        .card { background: rgba(0,0,0,0.7); border-radius:12px; color:white; width:100%; max-width:700px; padding:30px; box-shadow:0px 6px 18px rgba(0,0,0,0.3); }
        .card-header { text-align:center; margin-bottom:20px; }
        .card-header h2 { font-size:28px; margin-bottom:8px; font-weight:bold; }
        .card-header p { font-size:16px; color:#AFDDE5; }
        .form-group { margin-bottom:20px; text-align:left; }
        .form-group label { display:block; margin-bottom:8px; font-weight:bold; color:#AFDDE5; }
        .form-control { width:100%; padding:14px; border-radius:8px; border:none; font-size:16px; outline:none; }
        .form-control:focus { box-shadow: 0 0 0 2px rgba(46,204,113,0.4); }
        textarea.form-control { min-height:100px; resize:vertical; }
        .btn { display:inline-block; padding:12px 24px; border-radius:6px; font-size:16px; font-weight:600; cursor:pointer; text-decoration:none; transition:0.3s; width:100%; }
        .btn.primary { background:#024950; color:white; border:none; }
        .btn.primary:hover { background:#01393d; }
        footer { background: rgba(0, 0, 0, 0.75); color: white; padding: 15px 0; backdrop-filter: blur(6px); }
        .footer-content { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:25px; }
        .footer-column h4 { font-size:17px; font-weight:600; margin-bottom:10px; color:#fff; }
        .footer-column p, .footer-column ul li { font-size:15px; line-height:1.5; color:white; }
        .footer-column ul { list-style:none; padding-left:0; }
        .footer-column ul li a { color:white; text-decoration:none; transition: color 0.3s ease; }
        .footer-column ul li a:hover { color:#AFDDE5; }
        .footer-column ul li i { margin-right:6px; color:white; font-size:15px; }
        .copyright { text-align:center; padding-top:20px; border-top:1px solid rgba(255,255,255,0.1); font-size:14px; color:#bdc3c7; }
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
                <li><a href="views_notes.html">View Notes</a></li>
                <li><a href="auth.html">Login</a></li>
              </ul>
            </nav>
          </div>
        </div>
      </header>
      <div class="main-content">
        <div class="card">
          <div class="card-header">
            <h2>Upload Notes</h2>
            <p>Share your notes with the NoteHub community</p>
          </div>
          <div class="card-body">
            <form id="notesForm" action="" method="post" enctype="multipart/form-data">
              <div class="form-group">
                <label for="university">University</label>
                <select id="university" name="university" class="form-control" required>
                  <option value="">Select University</option>
                  <option value="1">MG University</option>
                  <option value="2">Calicut University</option>
                  <option value="3">Kannur University</option>
                  <option value="4">University of Kerala</option>
                </select>
              </div>
              <div class="form-group">
                <label for="course">Course</label>
                <select id="course" name="course" class="form-control" required>
                  <option value="">Select Course</option>
                  <option value="1">BCA</option>
                  <option value="2">BBA</option>
                  <option value="3">BCOM</option>
                  <option value="4">Microbiology</option>
                </select>
              </div>
              <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester" class="form-control" required>
                  <option value="">Select Semester</option>
                  <option value="1">Semester 1</option>
                  <option value="2">Semester 2</option>
                  <option value="3">Semester 3</option>
                  <option value="4">Semester 4</option>
                  <option value="5">Semester 5</option>
                  <option value="6">Semester 6</option>
                </select>
              </div>
              <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="Enter note title" required>
              </div>
              <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject name" required>
              </div>
              <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter description (optional)"></textarea>
              </div>
              <div class="form-group">
                <label for="notes_file">Upload Notes File</label>
                <input type="file" id="notes_file" name="notes_file" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx" required>
                <small>Accepted formats: PDF, DOC, DOCX, PPT, PPTX | Max size: 10MB</small>
              </div>
              <button type="submit" class="btn primary">Upload Notes</button>
            </form>
          </div>
        </div>
      </div>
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
          <div class="copyright">&copy; 2025 NoteHub. All rights reserved.</div>
        </div>
      </footer>
    </body>
    </html>
    <?php
}
?>
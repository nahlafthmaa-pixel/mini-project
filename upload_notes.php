<?php
session_start();
include 'db_connection.php';

// Restrict to logged-in users
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('You must be logged in to upload notes!'); window.location.href='login1.html';</script>");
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

    // Verify university exists
    $check_uni = $conn->prepare("SELECT id FROM universities WHERE id = ?");
    $check_uni->bind_param("i", $university);
    $check_uni->execute();
    if ($check_uni->get_result()->num_rows == 0) {
        die("<script>alert('Invalid university selected.'); window.history.back();</script>");
    }
    $check_uni->close();

    // Verify course exists
    $check_course = $conn->prepare("SELECT id FROM courses WHERE id = ?");
    $check_course->bind_param("i", $course);
    $check_course->execute();
    if ($check_course->get_result()->num_rows == 0) {
        die("<script>alert('Invalid course selected.'); window.history.back();</script>");
    }
    $check_course->close();

    // Subject dictionary table not used; keep subject text only
    $subject_id = null;

    // File upload validation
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
            echo "<script>alert('Note uploaded successfully!'); window.location.href='view_notes.html';</script>";
        } else {
            unlink($destination);
            die("<script>alert('Database error: " . addslashes($stmt->error) . "'); window.history.back();</script>");
        }
        $stmt->close();
    } else {
        die("<script>alert('File upload failed.'); window.history.back();</script>");
    }
} else {
    header("Location: uploads_notes.php");
    exit();
}
?>


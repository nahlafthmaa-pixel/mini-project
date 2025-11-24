<?php
session_start();
include 'db_connection.php'; // Connects to project56 DB

// ✅ Restrict to logged-in users
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('You must be logged in to upload a question paper!'); window.location.href='login1.html';</script>");
}

// Define uploads directory
$upload_dir = __DIR__ . "/uploads/question_papers/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $university = intval($_POST['university']);
    $course     = intval($_POST['course']);
    $semester   = intval($_POST['semester']);
    $year       = intval($_POST['year']);
    $description = trim($_POST['description']);
    $uploaded_by = intval($_SESSION['user_id']); // logged-in user ID

    // Validation
    if ($university <= 0 || $course <= 0 || $semester <= 0 || $year <= 0) {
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

    if (isset($_FILES['qnp_file']) && $_FILES['qnp_file']['error'] == 0) {
        $file_name = $_FILES['qnp_file']['name'];
        $file_tmp  = $_FILES['qnp_file']['tmp_name'];
        $file_size = $_FILES['qnp_file']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_extensions)) {
            die("<script>alert('Invalid file type. Allowed: PDF, DOC, DOCX, PPT, PPTX'); window.history.back();</script>");
        }

        if ($file_size > $max_size) {
            die("<script>alert('File is too large. Max 10MB allowed.'); window.history.back();</script>");
        }

        // Generate safe unique filename
        $new_name = uniqid("qnp_", true) . "." . $ext;
        $destination = $upload_dir . $new_name;
        $relative_path = "uploads/question_papers/" . $new_name;

        if (!is_writable($upload_dir)) {
            die("<script>alert('Upload folder is not writable: " . addslashes($upload_dir) . "'); window.history.back();</script>");
        }

        if (move_uploaded_file($file_tmp, $destination)) {
            // Insert into question_papers table
            $stmt = $conn->prepare("INSERT INTO question_papers 
                (university_id, course_id, semester, year, description, file_path, uploaded_by, upload_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            
            if (!$stmt) {
                die("<script>alert('DB Prepare failed: " . addslashes($conn->error) . "'); window.history.back();</script>");
            }

            $stmt->bind_param("iiiissi", $university, $course, $semester, $year, $description, $relative_path, $uploaded_by);

            if ($stmt->execute()) {
                echo "<script>alert('Question paper uploaded successfully!'); window.location.href='display_qnp.php';</script>";
            } else {
                if (file_exists($destination)) unlink($destination);
                echo "<script>alert('DB Insert Error: " . addslashes($stmt->error) . "'); window.history.back();</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('File upload failed. Please try again.'); window.history.back();</script>";
        }
    } else {
        $error = $_FILES['qnp_file']['error'] ?? 'unknown';
        echo "<script>alert('File upload error. Code: $error'); window.history.back();</script>";
    }
} else {
    header("Location: uploads_qnp.php");
    exit();
}
?>

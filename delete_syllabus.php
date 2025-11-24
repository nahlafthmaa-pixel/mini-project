<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Just delete from DB, keep file on server
    $stmt = $conn->prepare("DELETE FROM syllabus WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Syllabus removed from display successfully!'); window.location.href='view_syllabus.html';</script>";
    } else {
        echo "<script>alert('Error removing syllabus!'); window.location.href='view_syllabus.html';</script>";
    }
    $stmt->close();
}

$conn->close();
?>

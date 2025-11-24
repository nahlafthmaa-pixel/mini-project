<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Delete only from DB (keep file in uploads/notes folder)
    $stmt = $conn->prepare("DELETE FROM notes WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Note deleted successfully!'); window.location.href='view_notes.html';</script>";
    } else {
        echo "<script>alert('Error deleting note!'); window.location.href='view_notes.html';</script>";
    }
    $stmt->close();
}

$conn->close();
?>


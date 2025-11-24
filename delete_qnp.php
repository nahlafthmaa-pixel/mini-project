<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // 🔹 Only delete DB record, keep file in uploads/
    $stmt = $conn->prepare("DELETE FROM question_papers WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Question paper removed successfully!'); window.location.href='view_qnp.html';</script>";
    } else {
        echo "<script>alert('Error deleting question paper!'); window.location.href='view_qnp.html';</script>";
    }
    $stmt->close();
}

$conn->close();
?>

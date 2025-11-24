<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_SESSION['user_id'])) {
        die("Please login to post a review.");
    }

    $user_id = $_SESSION['user_id'];
    $note_id = intval($_POST['note_id']);
    $rating  = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    // Save rating
    $stmt = $conn->prepare("INSERT INTO ratings (note_id, user_id, rating) 
                            VALUES (?, ?, ?) 
                            ON DUPLICATE KEY UPDATE rating=?");
    $stmt->bind_param("iiii", $note_id, $user_id, $rating, $rating);
    $stmt->execute();

    // Save comment
    $stmt2 = $conn->prepare("INSERT INTO comments (note_id, user_id, comment, created_at)
                             VALUES (?, ?, ?, NOW())");
    $stmt2->bind_param("iis", $note_id, $user_id, $comment);
    $stmt2->execute();

    // Redirect back
    $university = intval($_POST['university']);
    $course     = intval($_POST['course']);
    $semester   = intval($_POST['semester']);
    header("Location: display_notes.php?university=$university&course=$course&semester=$semester");
    exit();
}
?>


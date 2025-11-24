<?php
include 'db_connection.php';

header('Content-Type: application/json');

try {
    $sql = "SELECT id, username, email, role, is_active, created_at FROM users ORDER BY id DESC";
    $result = $conn->query($sql);

    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }

    echo json_encode([
        "success" => true,
        "users" => $users
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
$conn->close();
?>


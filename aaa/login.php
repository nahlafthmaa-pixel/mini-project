<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ Hardcoded admin login
    if ($email === "nahala@gmail.com" && $password === "nahala") {
    $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['user_id']  = $admin['id'];   // ✅ use real DB id
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role']     = $admin['role'];
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Admin account not found in database!'); window.location='auth.html';</script>";
    }
}


    // ✅ Database login
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ⚠️ Use password_verify if stored hashed, otherwise plain comparison
        if (password_verify($password, $user['password'])) {
        // if ($password === $user['password']) { // <-- use this if passwords are plain
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];

            if ($user['role'] === "student") {
                header("Location: student_dashboard.php");
            } elseif ($user['role'] === "teacher") {
                header("Location: teacher_dashboard.php");
            } else {
                header("Location: index.html");
            }
            exit();
        } else {
            echo "<script>alert('Invalid password.'); window.location='auth.html';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); window.location='auth.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

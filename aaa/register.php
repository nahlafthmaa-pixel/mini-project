<?php
session_start();
include 'db_connection.php';

$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        $message = "❌ Please fill in all fields!";
        $status = "error";
        echo "<meta http-equiv='refresh' content='3;url=auth.html'>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Invalid email format!";
        $status = "error";
        echo "<meta http-equiv='refresh' content='3;url=auth.html'>";
    } elseif ($password !== $password) {
        $message = "❌ Passwords do not match!";
        $status = "error";
        echo "<meta http-equiv='refresh' content='3;url=auth.html'>";
    } else {
        // Assign admin role for specific email
        if ($email === 'nahala@gmail.com') {
            $role = 'admin';
        }

        // Check if username or email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "❌ Username or Email already exists!";
            $status = "error";
            echo "<meta http-equiv='refresh' content='3;url=auth.html'>";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['name'] = $username;
                $_SESSION['role'] = $role;
                $_SESSION['email'] = $email;

                $message = "✅ Registered successfully! Redirecting...";
                $status = "success";
                echo "<meta http-equiv='refresh' content='3;url=auth.html'>";
            } else {
                // Show MySQL error
                $message = "❌ Registration failed: " . $stmt->error;
                $status = "error";
            }
            $stmt->close();
        }
        $check->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Status</title>
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #3b3939ff;
      font-family: Arial, sans-serif;
    }
    .message-box {
      padding: 20px 30px;
      border-radius: 8px;
      font-size: 18px;
      font-weight: bold;
      text-align: center;
      max-width: 500px;
      width: 100%;
    }
    .success {
      background: #d4edda;
      color: #155724;
      border: 2px solid #c3e6cb;
    }
    .error {
      background: #f8d7da;
      color: #721c24;
      border: 2px solid #f5c6cb;
    }
  </style>
</head>
<body>
  <?php if (!empty($message)) : ?>
    <div class="message-box <?php echo $status; ?>">
      <?php echo $message; ?>
    </div>
  <?php endif; ?>
</body>
</html>


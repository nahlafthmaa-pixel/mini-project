<?php
session_start();
include 'db_connection.php';

// ✅ Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login1.html");
    exit();
}

// ✅ Get user ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid user ID.'); window.location.href='manage_users.php';</script>";
    exit();
}

$user_id = intval($_GET['id']);

// ✅ Fetch user data from database
$stmt = $conn->prepare("SELECT id, username, email, role, is_active, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('User not found.'); window.location.href='manage_users.php';</script>";
    exit();
}

$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View User - NoteHub Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
    body {background:#AFDDE5;min-height:100vh;display:flex;flex-direction:column;}

    header {background:#024950;color:white;padding:10px 20px;display:flex;justify-content:space-between;align-items:center;}
    header .logo {font-size:22px;font-weight:bold;}
    header .header-right img {width:32px;height:32px;border-radius:50%;}

    .dashboard {display:flex;flex:1;}
    .sidebar {width:240px;background:#024950;color:white;padding:20px 0;}
    .sidebar h3 {text-align:center;margin-bottom:20px;}
    .sidebar-menu {list-style:none;}
    .sidebar-menu li {padding:10px 20px;}
    .sidebar-menu li a {color:white;text-decoration:none;display:flex;align-items:center;gap:8px;}
    .sidebar-menu li.active, .sidebar-menu li:hover {background:#03616a;}

    .main-content {flex:1;padding:20px;background:white;}
    .dashboard-header {display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
    .dashboard-header h2 {color:#024950;}

    .user-details {background:#f9f9f9;padding:20px;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);max-width:600px;}
    .user-details h3 {color:#024950;margin-bottom:15px;}
    .user-details p {margin:10px 0;font-size:15px;}
    .label {font-weight:bold;color:#024950;}
    .status {padding:4px 10px;border-radius:15px;font-size:13px;}
    .status.active {background:#d4edda;color:#155724;}
    .status.inactive {background:#f8d7da;color:#721c24;}

    .btn-back {display:inline-block;margin-top:20px;padding:8px 14px;background:#024950;color:white;text-decoration:none;border-radius:4px;}
    .btn-back:hover {background:#03616a;}
  </style>
</head>
<body>
<header>
  <div class="logo">NoteHub</div>
  <div class="header-right">
    <img src="admin.jpg" alt="Admin">
  </div>
</header>

<div class="dashboard">
  <div class="sidebar">
    <h3>Admin Panel</h3>
    <ul class="sidebar-menu">
      <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li><a href="auth.html"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <div class="dashboard-header">
      <h2>View User Details</h2>
    </div>

    <div class="user-details">
      <h3><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['username']); ?></h3>
      <p><span class="label">User ID:</span> <?php echo $user['id']; ?></p>
      <p><span class="label">Email:</span> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><span class="label">Role:</span> <?php echo ucfirst($user['role']); ?></p>
      <p><span class="label">Joined On:</span> <?php echo date("F j, Y, g:i a", strtotime($user['created_at'])); ?></p>

      <a href="manage_users.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Users</a>
    </div>
  </div>
</div>
</body>
</html>


<?php
session_start();
include 'db_connection.php';

// ✅ Restrict access to teachers
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: auth.html");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// ✅ Initialize counters
$totalUsers = 0;
$totalStudents = 0;
$totalNotes = 0;

// ✅ Fetch total users
$queryUsers = "SELECT COUNT(*) AS total FROM users";
$resultUsers = $conn->query($queryUsers);
if ($resultUsers && $resultUsers->num_rows > 0) {
    $row = $resultUsers->fetch_assoc();
    $totalUsers = (int)$row['total'];
}

// ✅ Fetch total students
$queryStudents = "SELECT COUNT(*) AS total FROM users WHERE role='student'";
$resultStudents = $conn->query($queryStudents);
if ($resultStudents && $resultStudents->num_rows > 0) {
    $row = $resultStudents->fetch_assoc();
    $totalStudents = (int)$row['total'];
}

// ✅ Fetch total notes
$queryNotes = "SELECT COUNT(*) AS total FROM notes";
$resultNotes = $conn->query($queryNotes);
if ($resultNotes && $resultNotes->num_rows > 0) {
    $row = $resultNotes->fetch_assoc();
    $totalNotes = (int)$row['total'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NoteHub - Teacher Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background: #f4f6f9; min-height: 100vh; display: flex; flex-direction: column; }
    header { background-color: #024950; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
    .logo { display: flex; align-items: center; gap: 10px; }
    .logo h1 { font-size: 24px; font-weight: 700; }
    nav ul { list-style: none; display: flex; gap: 20px; }
    nav ul li a { color: white; text-decoration: none; font-weight: 500; transition: 0.3s; }
    nav ul li a:hover { text-decoration: underline; }
    .dashboard { display: flex; flex: 1; }
    .sidebar { width: 250px; background: #033d44; color: white; padding: 20px 0; }
    .sidebar h3 { padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
    .sidebar-menu { list-style: none; }
    .sidebar-menu li { padding: 12px 20px; }
    .sidebar-menu li a { color: white; text-decoration: none; display: flex; align-items: center; }
    .sidebar-menu li a i { margin-right: 10px; }
    .sidebar-menu li:hover, .sidebar-menu li.active { background: #046c75; }

    /* Dropdown styles */
    .sidebar-menu .dropdown { position: relative; }
    .sidebar-menu .dropdown-content {
      display: none;
      flex-direction: column;
      background-color: #046c75;
      position: relative;
    }
    .sidebar-menu .dropdown-content li a {
      padding-left: 40px;
      font-size: 15px;
    }
    .sidebar-menu .dropdown:hover .dropdown-content { display: flex; }

    .main-content { flex: 1; padding: 20px; }
    .dashboard-header { display: flex; justify-content: space-between; align-items: center; }
    .dashboard-header h2 { color: #024950; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 20px; }
    .card { background: #fff; border-radius: 8px; padding: 20px; text-align: center; box-shadow: 0 3px 6px rgba(0,0,0,0.1); margin: 10px 0; font-size: 20px; color: #024950; }
    .card i { font-size: 32px; margin-bottom: 10px; }

    .table-container { margin-top: 40px; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
    th { background: #f9f9f9; color: #024950; }
    tr:hover { background: #f4f6f9; }

    footer { background-color: #024950; color: white; padding: 30px 0; margin-top: auto; }
    .footer-content { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; max-width: 1200px; margin: auto; padding: 0 20px; }
    .footer-column h4 { font-size: 18px; font-weight: 600; margin-bottom: 20px; }
    .footer-column ul { list-style: none; }
    .footer-column ul li { margin-bottom: 10px; }
    .footer-column ul li a { color: #bdc3c7; text-decoration: none; transition: color 0.3s ease; }
    .footer-column ul li a:hover { color: #2ecc71; }
    .copyright { text-align: center; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); color: #bdc3c7; font-size: 14px; }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <h1>NoteHub</h1>
    </div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <div class="dashboard">
    <aside class="sidebar">
      <h3>Teacher Panel</h3>
      <ul class="sidebar-menu">
        <li class="active"><a href="teacher_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li class="dropdown">
          <a href="#"><i class="fas fa-upload"></i> Upload <i class="fas fa-caret-down" style="margin-left:auto;"></i></a>
          <ul class="dropdown-content">
            <li><a href="uploads_syllabus.html"><i class="fas fa-book"></i> Syllabus</a></li>
            <li><a href="uploads_notes.html"><i class="fas fa-file-alt"></i> Notes</a></li>
            <li><a href="uploads_qnp.html"><i class="fas fa-question-circle"></i> QNP</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#"><i class="fas fa-folder-open"></i> My Uploads <i class="fas fa-caret-down" style="margin-left:auto;"></i></a>
          <ul class="dropdown-content">
            <li><a href="uploaded_syllabus.php"><i class="fas fa-book"></i> Syllabus</a></li>
            <li><a href="uploaded_notes.php"><i class="fas fa-file-alt"></i> Notes</a></li>
            <li><a href="uploaded_qnp.php"><i class="fas fa-question-circle"></i> QNP</a></li>
          </ul>
        </li>
        <li><a href="teacher_manage_reviews.php"><i class="fas fa-comments"></i> Manage Reviews</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </aside>

    <main class="main-content">
      <div class="dashboard-header">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h2>
        <div><i class="fas fa-user-circle"></i> Teacher</div>
      </div>

      <div class="stats-grid">
        <div class="card"><i class="fas fa-users"></i><p>Total Users: <?php echo $totalUsers; ?></p></div>
        <div class="card"><i class="fas fa-user-graduate"></i><p>Students: <?php echo $totalStudents; ?></p></div>
        <div class="card"><i class="fas fa-file-alt"></i><p>Total Notes: <?php echo $totalNotes; ?></p></div>
      </div>

    
    </main>
  </div>

  </body>
  </html>

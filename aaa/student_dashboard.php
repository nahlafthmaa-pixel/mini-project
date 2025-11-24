<?php
session_start();

// ✅ Ensure student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: auth.html");
    exit();
}

// ✅ Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "note_sharing";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Fetch total users
$totalUsers = 0;
if ($res = $conn->query("SELECT COUNT(*) AS total FROM users")) {
    $row = $res->fetch_assoc();
    $totalUsers = $row['total'] ?? 0;
    $res->free();
}

// ✅ Fetch total teachers
$totalTeachers = ['teacher' => 0];
if ($res = $conn->query("SELECT COUNT(*) AS teacher FROM users WHERE role='teacher'")) {
    $row = $res->fetch_assoc();
    $totalTeachers['teacher'] = $row['teacher'] ?? 0;
    $res->free();
}

// ✅ Fetch total notes
$totalNotes = 0;
if ($res = $conn->query("SELECT COUNT(*) AS total FROM notes")) {
    $row = $res->fetch_assoc();
    $totalNotes = $row['total'] ?? 0;
    $res->free();
}



$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>NoteHub - Student Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
    body{background:#f4f6f9;min-height:100vh;display:flex;flex-direction:column;}
    header{background:#024950;color:#fff;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;}
    .logo h1{font-size:24px}
    nav ul{list-style:none;display:flex;gap:20px}
    nav ul li a{color:#fff;text-decoration:none;font-weight:500}
    .dashboard{display:flex;flex:1}
    .sidebar{width:250px;background:#033d44;color:#fff;padding:20px 0}
    .sidebar h3{padding:0 20px 20px;border-bottom:1px solid rgba(255,255,255,0.1);margin-bottom:20px}
    .sidebar-menu{list-style:none;padding-left:0}
    .sidebar-menu li{padding:12px 20px}
    .sidebar-menu li.active, .sidebar-menu li:hover{background:#046c75;}
    .sidebar-menu li a{color:#fff;text-decoration:none;display:block}
    /* 🔽 Dropdown Styles */
.dropdown-content {
  display: none;
  flex-direction: column;
  background: #024950;
  margin-top: 5px;
}
.dropdown-content li {
  padding: 10px 30px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}
.dropdown-content li:hover {
  background: #046c75;
}
.dropdown.open .dropdown-content {
  display: flex;
}
.sidebar-menu .dropdown > a {
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
}

    .main-content{flex:1;padding:20px}
    .dashboard-header{display:flex;justify-content:space-between;align-items:center;}
    .dashboard-header h2{color:#024950}
    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-top:20px}
    .card{background:#fff;border-radius:8px;padding:20px;text-align:center;box-shadow:0 3px 6px rgba(0,0,0,0.1);color:#024950}
    .card i{font-size:32px;margin-bottom:10px;display:block}
    .table-container{margin-top:40px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1)}
    table{width:100%;border-collapse:collapse;margin-top:10px}
    th,td{padding:12px;border-bottom:1px solid #ddd;text-align:left}
    th{background:#f9f9f9;color:#024950}
    tr:hover{background:#f4f6f9}
    footer{background:#024950;color:#fff;padding:30px 0;margin-top:auto}
    .footer-content{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:30px;max-width:1200px;margin:auto;padding:0 20px}
    .footer-content h4{margin-bottom:10px}
    .footer-content ul{list-style:none;padding-left:0}
    .footer-content a{color:#bdc3c7;text-decoration:none}
    .footer-content a:hover{color:#fff}
  </style>
</head>
<body>
  <header>
    <div class="logo"><h1>NoteHub</h1></div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <div class="dashboard">
<aside class="sidebar">
  <h3>Student Panel</h3>
  <ul class="sidebar-menu">
    <li class="active"><a href="student_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>

    <!-- 🔽 Dropdown Menu -->
    <li class="dropdown">
      <a href="#">
        <span><i class="fas fa-book"></i> Resources</span>
        <i class="fas fa-caret-down"></i>
      </a>
      <ul class="dropdown-content">
        <li><a href="view_syllabus.html"><i class="fas fa-book"></i> Syllabus</a></li>
        <li><a href="view_notes.html"><i class="fas fa-file-alt"></i> Notes</a></li>
        <li><a href="view_qnp.html"><i class="fas fa-question-circle"></i> QNP</a></li>
      </ul>
    </li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</aside>


    <main class="main-content">
      <div class="dashboard-header">
        <h2>Welcome, Student</h2>
        <div><i class="fas fa-user-circle"></i> Student</div>
      </div>

      <div class="stats-grid">
        <div class="card"><i class="fas fa-users"></i><p>Total Users: <?php echo (int)$totalUsers; ?></p></div>
        <div class="card"><i class="fas fa-chalkboard-teacher"></i><p>Teachers: <?php echo (int)$totalTeachers['teacher']; ?></p></div>
        <div class="card"><i class="fas fa-file-alt"></i><p>Total Notes: <?php echo (int)$totalNotes; ?></p></div>
      </div>

    </main>
  </div>

  <script>
  // Sidebar dropdown toggle
  document.querySelectorAll('.dropdown > a').forEach(drop => {
    drop.addEventListener('click', (e) => {
      e.preventDefault();
      drop.parentElement.classList.toggle('open');
    });
  });
</script>

</body>
</html>


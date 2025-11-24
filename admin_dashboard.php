<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "note_sharing";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user counts by role
$userCounts = [];
$roles = ['student', 'teacher', 'admin'];
foreach ($roles as $role) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = ?");
    $stmt->bind_param("s", $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $userCounts[$role] = $result ? $result->fetch_assoc()['count'] : 0;
    $stmt->close();
}

// Get total users
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
$stmt->execute();
$result = $stmt->get_result();
$totalUsers = $result ? $result->fetch_assoc()['total'] : 0;
$stmt->close();

// Get total notes
$noteQuery = "SELECT COUNT(*) AS total FROM notes";
$noteResult = $conn->query($noteQuery);
$totalNotes = 0;
if ($noteResult && $noteResult->num_rows > 0) {
    $row = $noteResult->fetch_assoc();
    $totalNotes = $row['total'];
}

// Fetch recent users
$stmt = $conn->prepare("SELECT id, username, email, role 
                        FROM users ORDER BY id DESC LIMIT 10");
$stmt->execute();
$result = $stmt->get_result();
$users = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
$stmt->close();

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NoteHub - Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
    body {background:#f4f6f9;min-height:100vh;display:flex;flex-direction:column;}
    header  {
      background:#024950;
      color:white;
      padding:10px 20px;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    .logo {display:flex;align-items:center;gap:10px;}
    .logo i {font-size:28px;color:#AFDDE5;}
    .logo h1 {font-size:24px;font-weight:700;}
    nav ul {list-style:none;display:flex;gap:20px;}
    nav ul li a {color:white;text-decoration:none;font-weight:500;transition:0.3s;}
    nav ul li a:hover {text-decoration:underline;}
    .dashboard {display:flex;flex:1;}
    .sidebar {width:240px;background:#024950;color:white;padding:20px 0;}
    .sidebar h3 {text-align:center;margin-bottom:20px;}
    .sidebar-menu {list-style:none;}
    .sidebar-menu li {padding:10px 20px;}
    .sidebar-menu li a {color:white;text-decoration:none;display:flex;align-items:center;gap:8px;}
    .sidebar-menu li a i {margin-right:10px;}
    .sidebar-menu li.active, .sidebar-menu li:hover {background:#03616a;}
    /* Dropdown styles */
.sidebar-menu .dropdown {
  position: relative;
}

.sidebar-menu .submenu {
  display: none;
  list-style: none;
  padding-left: 40px;
  background-color: #03535b;
}

.sidebar-menu .submenu li {
  padding: 8px 0;
}

.sidebar-menu .submenu li a {
  color: #e0f7fa;
  font-size: 15px;
}

.sidebar-menu .dropdown.active .submenu {
  display: block;
}

    .main-content {flex:1;padding:20px;}
    .dashboard-header {display:flex;justify-content:space-between;align-items:center;}
    .dashboard-header h2 {color:#024950;}
    .stats-grid {display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-top:20px;}
    .card {background:#fff;border-radius:8px;padding:20px;text-align:center;box-shadow:0 3px 6px rgba(0,0,0,0.1);margin:10px 0;font-size:22px;color:#024950;}
    .card i {font-size:32px;margin-bottom:10px;}
    .table-container {margin-top:40px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 3px 6px rgba(0,0,0,0.1);}
    table {width:100%;border-collapse:collapse;margin-top:10px;}
    th,td {padding:12px;border-bottom:1px solid #ddd;text-align:left;}
    th {background:#f9f9f9;color:#024950;}
    tr:hover {background:#f4f6f9;}

    /* Footer styles */
    footer {
      background-color: #024950;
      color: white;
      padding: 30px 0;
      margin-top: auto;
    }
    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    .footer-column h4 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 20px;
    }
    .footer-column ul {
      list-style: none;
    }
    .footer-column ul li {
      margin-bottom: 10px;
    }
    .footer-column ul li a {
      color: #bdc3c7;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .footer-column ul li a:hover {
      color: #2ecc71;
    }
    .copyright {
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: #bdc3c7;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <!-- 🔹 Header -->
  <header>
    <div class="logo">
      <h1>NoteHub</h1>
    </div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="auth.html">Login</a></li>
        <li><a href="auth.html">Register</a></li>
      </ul>
    </nav>
  </header>

  <div class="dashboard">
    <aside class="sidebar">
      <h3>Admin Panel</h3>
      <ul class="sidebar-menu">
        <li class="active"><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a></li>
        <li class="dropdown">
  <a href="#"><i class="fas fa-folder-open"></i> Manage Uploads <i class="fas fa-caret-down" style="margin-left:auto;"></i></a>
  <ul class="submenu">
    <li><a href="manage_syllabus.html"><i class="fas fa-file-alt"></i> Syllabus</a></li>
    <li><a href="manage_notes.html"><i class="fas fa-sticky-note"></i> Notes</a></li>
    <li><a href="manage_qnp.html"><i class="fas fa-question-circle"></i> QnP</a></li>
  </ul>
</li>

        <li><a href="admin_manage_reviews.php"><i class="fas fa-comments"></i> Manage Reviews</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </aside>

    <main class="main-content">
      <div class="dashboard-header">
        <h2>Admin Dashboard</h2>
        <div><i class="fas fa-user-circle"></i> Admin</div>
      </div>

      <div class="stats-grid">
        <div class="card"><i class="fas fa-users"></i><p>Total Users: <?php echo $totalUsers; ?></p></div>
        <div class="card"><i class="fas fa-user-graduate"></i><p>Students: <?php echo $userCounts['student']; ?></p></div>
        <div class="card"><i class="fas fa-chalkboard-teacher"></i><p>Teachers: <?php echo $userCounts['teacher']; ?></p></div>
        <div class="card"><i class="fas fa-file-alt"></i><p>Total Notes: <?php echo $totalNotes; ?></p></div>
      </div>

      <div class="table-container">
        <h3>Registered Users</h3>
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Email</th><th>Role</th>
            </tr>
          </thead>
          <tbody>
          <script>
  // Dropdown toggle logic
  document.querySelectorAll('.sidebar-menu .dropdown > a').forEach(menu => {
    menu.addEventListener('click', function (e) {
      e.preventDefault();
      const parent = this.parentElement;
      parent.classList.toggle('active');

      // Smooth open/close animation
      const submenu = parent.querySelector('.submenu');
      if (submenu.style.maxHeight) {
        submenu.style.maxHeight = null;
      } else {
        submenu.style.maxHeight = submenu.scrollHeight + "px";
      }
    });
  });
</script>
            <?php
            if (!empty($users)) {
              foreach ($users as $user) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($user['id'])."</td>";
                echo "<td>".htmlspecialchars($user['username'])."</td>";
                echo "<td>".htmlspecialchars($user['email'])."</td>";
                echo "<td>".ucfirst(htmlspecialchars($user['role']))."</td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='4' style='text-align:center;'>No users found</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>

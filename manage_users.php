<?php
session_start();
include 'db_connection.php';

// Restrict to admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login1.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>NoteHub - Manage Users</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
    body {background:#AFDDE5;min-height:100vh;display:flex;flex-direction:column;}

    header {background:#024950;color:white;padding:10px 20px;display:flex;justify-content:space-between;align-items:center;}
    header .logo {font-size:22px;font-weight:bold;}
    header .header-right {display:flex;align-items:center;gap:20px;}
    header .profile img {width:32px;height:32px;border-radius:50%;}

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
    .user-info {display:flex;align-items:center;gap:8px;color:#024950;}

    .table-container {background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
    .table-header {background:#024950;color:white;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}

    table {width:100%;border-collapse:collapse;}
    th,td {padding:12px 15px;text-align:left;border-bottom:1px solid #eee;}
    th {background:#f0f0f0;color:#024950;}
    tr:hover {background:#f9f9f9;}

  
    .action-btn {padding:5px 10px;border-radius:4px;font-size:12px;text-decoration:none;margin-right:5px;}
    .view {background:#3498db;color:white;}
    .edit {background:#f39c12;color:white;}
    .delete {background:#e74c3c;color:white;}

    .btn {padding:8px 14px;border:none;border-radius:4px;cursor:pointer;}
    .btn-primary {background:#024950;color:white;}
    .btn-success {background:#2ecc71;color:white;}
    .btn-danger {background:#e74c3c;color:white;}
    .btn-primary:hover {background:#03616a;}
    .btn-success:hover {background:#27ae60;}
    .btn-danger:hover {background:#c0392b;}

    select {padding:6px 10px;border:1px solid #ccc;border-radius:4px;}
    .export-btns {display:flex;gap:10px;flex-wrap:wrap;}

    .modal {display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;}
    .modal-content {background:white;padding:20px;border-radius:8px;max-width:400px;width:90%;}
    .modal-header {display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
    .close {cursor:pointer;font-size:20px;}
  </style>
</head>
<body>
<header>
  <div class="logo">NoteHub</div>
  <div class="header-right">
    <div class="profile">
      <img src="admin.jpg" alt="Admin">
    </div>
  </div>
</header>

<div class="dashboard">
  <div class="sidebar">
    <h3>Admin Panel</h3>
    <ul class="sidebar-menu">
      <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li class="active"><a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a></li>
            <li class="dropdown">
  <a href="#"><i class="fas fa-folder-open"></i> Manage Uploads <i class="fas fa-caret-down" style="margin-left:auto;"></i></a>
  <ul class="submenu">
    <li><a href="manage_syllabus.html"><i class="fas fa-file-alt"></i> Syllabus</a></li>
    <li><a href="manage_notes.html"><i class="fas fa-sticky-note"></i> Notes</a></li>
    <li><a href="manage_qnp.html"><i class="fas fa-question-circle"></i> QnP</a></li>
  </ul>
</li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <div class="dashboard-header">
      <h2>Manage Users</h2>
      <div class="user-info"><img src="admin.jpg" alt="Admin"></div>
    </div>

    <div class="table-container">
      <div class="table-header">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
          <h3>Registered Users</h3>
          <select id="roleFilter">
            <option value="all">All Roles</option>
            <option value="student">Students</option>
            <option value="teacher">Teachers</option>
            <option value="admin">Admins</option>
          </select>
        </div>
        <div class="export-btns">
          <button class="btn btn-success" onclick="exportPDF()">Export PDF</button>
          <button class="btn btn-primary" onclick="exportExcel()">Export Excel</button>
          <button class="btn btn-success" onclick="window.location.href='add_user.php'">Add New User</button>
        </div>
      </div>
      <table id="userTable">
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
        </thead>
        <tbody id="usersTableBody">
          <tr><td colspan="7" style="text-align:center;">Loading users...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Confirm Delete</h3>
      <span class="close" id="closeModalBtn">&times;</span>
    </div>
    <p>Are you sure you want to delete user <strong id="deleteUserName"></strong>?</p>
    <div style="margin-top:15px;display:flex;justify-content:flex-end;gap:10px;">
      <button class="btn btn-primary" id="cancelDelete">Cancel</button>
      <button class="btn btn-danger" id="confirmDelete">Delete</button>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  let usersData = [];
  const usersTableBody = document.getElementById('usersTableBody');
  const deleteModal = document.getElementById('deleteModal');
  const deleteUserName = document.getElementById('deleteUserName');
  const roleFilter = document.getElementById('roleFilter');
  let userIdToDelete = null;

  // Fetch and render users
  fetch('fetch_users.php')
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        usersData = data.users;
        renderUsers(usersData);
      } else {
        usersTableBody.innerHTML = '<tr><td colspan="7">Error loading users</td></tr>';
      }
    })
    .catch(() => usersTableBody.innerHTML = '<tr><td colspan="7">Server error</td></tr>');

  function renderUsers(users) {
    usersTableBody.innerHTML = '';
    if (users.length === 0) {
      usersTableBody.innerHTML = '<tr><td colspan="7" style="text-align:center;">No users found.</td></tr>';
      return;
    }
    users.forEach(user => {
      const joined = new Date(user.created_at).toLocaleDateString('en-US');
      usersTableBody.innerHTML += `
        <tr>
          <td>${user.id}</td>
          <td>${user.username}</td>
          <td>${user.email}</td>
          <td>${user.role}</td>
          <td>${joined}</td>
          <td>
            <a href="view_user.php?id=${user.id}" class="action-btn view">View</a>
            <a href="edit_user.php?id=${user.id}" class="action-btn edit">Edit</a>
            <a href="#" class="action-btn delete" data-id="${user.id}" data-name="${user.username}">Delete</a>
          </td>
        </tr>`;
    });
    attachDelete();
  }

  // Filter users by role
  roleFilter.addEventListener('change', () => {
    const selectedRole = roleFilter.value;
    const filtered = selectedRole === 'all' ? usersData : usersData.filter(u => u.role === selectedRole);
    renderUsers(filtered);
  });

  // Delete logic
  function attachDelete() {
    document.querySelectorAll('.action-btn.delete').forEach(btn => {
      btn.onclick = e => {
        e.preventDefault();
        userIdToDelete = btn.getAttribute('data-id');
        deleteUserName.textContent = btn.getAttribute('data-name');
        deleteModal.style.display = 'flex';
      };
    });
  }
  document.getElementById('closeModalBtn').onclick = () => deleteModal.style.display = 'none';
  document.getElementById('cancelDelete').onclick = () => deleteModal.style.display = 'none';
  document.getElementById('confirmDelete').onclick = () => {
    fetch('delete_user.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({user_id:userIdToDelete})
    }).then(res=>res.json()).then(data=>{
      if(data.success){
        usersData = usersData.filter(u=>u.id != userIdToDelete);
        renderUsers(usersData);
      } else { alert(data.message); }
      deleteModal.style.display = 'none';
    });
  };

  // Export PDF
  window.exportPDF = function() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    doc.setFontSize(14);
    doc.text("User Reports", 14, 15);
    const table = document.getElementById("userTable");
    const rows = [...table.rows].map(row => [...row.cells].map(cell => cell.innerText));
    rows.shift(); // remove header
    doc.autoTable({
      head: [['ID', 'Name', 'Email', 'Role', 'Joined']],
      body: rows.map(r => r.slice(0,5)), // exclude Actions
      startY: 25,
    });
    doc.save("users.pdf");
  }

  // Export Excel
  window.exportExcel = function() {
    const table = document.getElementById("userTable");
    const wb = XLSX.utils.table_to_book(table, {sheet:"Users"});
    XLSX.writeFile(wb, "users.xlsx");
  }
});
</script>
</body>
</html>


<?php
// Database connection
$host = 'localhost';
$dbname = 'note_sharing'; // change
$username = 'root';       // change
$password = '';           // change

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("User ID is required");
}

$userId = $_GET['id'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found");
    }

    // Update user
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $role = $_POST['role'];
        $isActive = $_POST['is_active'];

        $update = $pdo->prepare("UPDATE users SET username=?, email=?, role=?, is_active=? WHERE id=?");
        $update->execute([$username, $email, $role, $isActive, $userId]);

        header("Location: manage_users.php");
        exit;
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User - NoteHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #3b3939ff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
      width: 400px;
      border-top: 6px solid #024950;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #024950;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #024950;
    }
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
    }
    .form-group input:focus,
    .form-group select:focus {
      border-color: #024950;
      box-shadow: 0 0 4px rgba(2,73,80,0.3);
    }
    .status-options {
      display: flex;
      align-items: center;
    }
    .status-options label {
      margin: 0;
      font-weight: normal;
      color: #024950;
    }
    .status-options label + label {
      margin-left: 20px;
    }
    .form-actions {
      text-align: center;
      margin-top: 20px;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .btn-success {
      background-color: #2ecc71;
      color: white;
      width: 100%;
    }
    .btn-success:hover {
      background-color: #27ae60;
    }
    .back-link {
  display: block;
  margin-top: 15px;
  text-align: center;
  color: #000; /* changed to black */
  text-decoration: none;
  font-weight: 600;
}
.back-link:hover {
  text-decoration: underline;
}

  </style>
</head>
<body>
  <div class="form-container">
    <h2><i class="fa fa-user-edit"></i> Edit User</h2>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
      </div>
      <div class="form-group">
        <label>Role</label>
        <select name="role" required>
          <option value="student" <?php if($user['role']=='student') echo 'selected'; ?>>Student</option>
          <option value="teacher" <?php if($user['role']=='teacher') echo 'selected'; ?>>Teacher</option>
          <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <div class="status-options">
          <label>
            <input type="radio" name="is_active" value="1" <?php if($user['is_active']==1) echo 'checked'; ?>>
            Active
          </label>
          <label>
            <input type="radio" name="is_active" value="0" <?php if($user['is_active']==0) echo 'checked'; ?>>
            Inactive
          </label>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Update User</button>
      </div>
      <a href="manage_users.php" class="back-link"><i class="fa fa-arrow-left"></i> Back to Users</a>
    </form>
  </div>
</body>
</html>


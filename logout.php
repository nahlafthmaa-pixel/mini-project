<?php
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Logged Out</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:#f4f6f9; font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif; }
    .card { background:#fff; padding:28px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.08); text-align:center; max-width:420px; width:100%; }
    h1 { color:#024950; font-size:22px; margin-bottom:10px; }
    p { color:#333; margin-bottom:18px; }
    .btn { display:inline-block; padding:10px 16px; background:#024950; color:#fff; border-radius:8px; text-decoration:none; font-weight:600; }
    .btn i { margin-right:8px; }
  </style>
</head>
<body>
  <div class="card">
    <h1>You've been logged out</h1>
    <p>Your session has ended. Click below to login again.</p>
    <a class="btn" href="auth.html"><i class="fas fa-sign-in-alt"></i>Login</a>
  </div>
</body>
</html>

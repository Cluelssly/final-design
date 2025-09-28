<?php
session_start();
include "db_connect.php";

// ---------------- ADMIN LOGIN PROCESS ----------------
if (isset($_POST['admin_login'])) {
    $admin_user = $_POST['admin_user'];
    $admin_pass = $_POST['admin_pass'];

    // Example: change these values or fetch from DB
    $admin_username = "admin";
    $admin_password = "12345";  

    if ($admin_user === $admin_username && $admin_pass === $admin_password) {
        $_SESSION['admin'] = $admin_user;
        header("Location: dhb.php");
        exit();
    } else {
        $error = "Invalid Admin Credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #fff9f7ff, #e8f46dff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .admin-box {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      width: 320px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      text-align: center;
    }
    .admin-box h2 {
      margin-bottom: 20px;
      color: #000000ff;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: none;
      background: #f0f0f0;
      border-radius: 8px;
    }
    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background: linear-gradient(135deg, #fff9f7ff, #e8f46dff);
      color: #080707ff;
      font-weight: bold;
      cursor: pointer;
      margin-top: 12px;
    }
    button:hover {
      transform: scale(1.03);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .error {
      color: red;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="admin-box">
    <h2>Admin Login</h2>
    <form action="admin.php" method="POST">
      <input type="text" name="admin_user" placeholder="Admin Username" required>
      <input type="password" name="admin_pass" placeholder="Admin Password" required>
      <button type="submit" name="admin_login">Login</button>
    </form>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
  </div>
</body>
</html>



<?php
session_start();
include "db_connect.php";

// ---------------- LOGIN PROCESS ----------------
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;

        
        header("Location: SHOP.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid Username or Password!";
        header("Location: user.php");
        exit();
    }
}

// ---------------- REGISTER PROCESS ----------------
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $sql = "INSERT INTO users (username, password, address, contact) VALUES ('$username', '$password', '$address' , '$contact')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Registration successful! Please login now.";
        header("Location: user.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
        header("Location: user.php");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title> Login / Register</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: Arial, sans-serif;
     background: linear-gradient(135deg,  #fff9f7ff, #e8f46dff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }

    .container {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.25);
      position: relative;
      overflow: hidden;
      width: 800px;
      max-width: 100%;
      min-height: 500px;
      transition: box-shadow 0.5s ease;
    }
    .container:hover {
      box-shadow: 0 25px 50px rgba(0,0,0,0.35);
    }

    .form-container {
      position: absolute;
      top: 0;
      height: 100%;
      transition: all 0.8s cubic-bezier(.77,0,.18,1);
    }

    .sign-in-container {
      left: 0;
      width: 50%;
      z-index: 2;
    }

    .sign-up-container {
      left: 0;
      width: 50%;
      opacity: 0;
      z-index: 1;
      transform: scale(0.95);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }

    .container.right-panel-active .sign-in-container { 
      transform: translateX(100%);
    }
    .container.right-panel-active .sign-up-container {
      transform: translateX(100%) scale(1);
      opacity: 1;
      z-index: 5;
      animation: fadeInScale 0.8s ease forwards;
    }

    @keyframes fadeInScale {
      from { opacity: 0; transform: translateX(100%) scale(0.9); }
      to { opacity: 1; transform: translateX(100%) scale(1); }
    }

    form {
      background: white;
      display: flex;
      flex-direction: column;
      padding: 0 50px;
      height: 100%;
      justify-content: center;
      align-items: center;
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    input {
      background: #f0f0f0;
      border: none;
      padding: 12px;
      margin: 8px 0;
      width: 100%;
      border-radius: 8px;
      transition: background 0.3s ease, transform 0.2s ease;
    }
    input:focus {
      background: #e8f4ff;
      outline: none;
      transform: scale(1.02);
    }

    button {
      border: none;
      padding: 12px 45px;
      background: linear-gradient(135deg,  #fff9f7ff, #e8f46dff);
      color: #000000ff;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      border-radius: 25px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    button:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(245, 255, 139, 1);
    }

    .overlay-container {
      position: absolute;
      left: 50%;
      width: 50%;
      height: 100%;
      overflow: hidden;
      transition: transform 0.8s cubic-bezier(.77,0,.18,1);
      z-index: 100;
    }

    .container.right-panel-active .overlay-container {
      transform: translateX(-100%);
    }

    .overlay {
   background: linear-gradient(135deg,  #fff9f7ff, #e8f46dff);
      color: #000000ff;
      position: relative;
      left: -100%;
      height: 100%;
      width: 200%;
      transform: translateX(0);
      transition: transform 0.8s cubic-bezier(.77,0,.18,1);
    }

    .container.right-panel-active .overlay {
      transform: translateX(50%);
    }

    .overlay-panel {
      position: absolute;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 0 40px;
      text-align: center;
      top: 0;
      height: 100%;
      width: 50%;
      transition: transform 0.8s cubic-bezier(.77,0,.18,1);
    }

    .overlay-left {
      transform: translateX(-20%);
    }

    .container.right-panel-active .overlay-left {
      transform: translateX(0);
    }

    .overlay-right {
      right: 0;
      transform: translateX(0);
    }

    .container.right-panel-active .overlay-right {
      transform: translateX(20%);
    }
  </style>
</head>
<body>
  <div class="container" id="container">

    <!-- Sign In Form -->
        <!-- Sign In Form -->
    <div class="form-container sign-in-container">
      <form action="user.php" method="POST">
        <h2>Sign In</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" >Login</button>

        <!-- New Admin Login link -->
        <br>
        <a href="admin.php" style="margin-top:10px; display:inline-block; color:#ee4f23; font-weight:bold; text-decoration:none;">
          Login as Admin
        </a>
      </form>
    </div>


    <!-- Sign Up Form -->
    <div class="form-container sign-up-container">
      <form action="user.php" method="POST">
        <h2>Create Account</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="tel" name="contact" placeholder="Contact" required>
        <button type="submit" name="register">Sign Up</button>
      </form>
    </div>

    <!-- Overlay Panels -->
    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h2>Welcome Back!</h2>
          <p>To keep connected with us, please login with your personal info</p>
          <button class="ghost" id="signIn">Sign In</button>
        </div>
        <div class="overlay-panel overlay-right">
          <h2>Hello, Friend!</h2>
          <p>Enter your personal details and start your journey with us</p>
          <button class="ghost" id="signUp">Sign Up</button>
        </div>
      </div>
    </div>

  </div>

  <script>
    const container = document.getElementById('container');
    document.getElementById('signUp').addEventListener('click', () => {
      container.classList.add('right-panel-active');
    });
    document.getElementById('signIn').addEventListener('click', () => {
      container.classList.remove('right-panel-active');
    });
  </script>
</body>
</html>

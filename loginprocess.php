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

        // ✅ Redirect to SHOP.php before any HTML output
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

    $sql = "INSERT INTO users (username, password, address) VALUES ('$username', '$password', '$address')";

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

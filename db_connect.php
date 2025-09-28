<?php
$servername = "localhost";   // default in XAMPP
$username   = "root";        // default username
$password   = "";            // default password is empty
$dbname     = "fuitzydrink"; // <-- your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

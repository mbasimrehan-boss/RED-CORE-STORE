<?php
$host = "localhost";
$user = "root";     // XAMPP default
$pass = "";         // XAMPP default blank hota hai
$dbname = "red_black_store";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
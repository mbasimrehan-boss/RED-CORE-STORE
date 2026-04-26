<?php
session_start();
include('admin/connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // --- 1. ADMIN BYPASS LOGIC (Sab se pehle check hoga) ---
    if ($email == "admin@redcore.com" && $password == "admin123") {
        $_SESSION['role'] = 'admin';
        $_SESSION['admin_name'] = 'Faaiz';
        
        echo "<script>alert('ADMIN_ACCESS_GRANTED'); window.location.href='admin/dashboard.php';</script>";
        exit();
    }

    // --- 2. REGULAR USER LOGIN ---
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $_SESSION['role'] = 'user';
        $_SESSION['user_id'] = $user_data['id'];
        $_SESSION['user_name'] = $user_data['name'];
        
        header("Location: index.php");
    } else {
        echo "<script>alert('INVALID_CREDENTIALS: Access Denied'); window.location.href='login.php';</script>";
    }
}
?>
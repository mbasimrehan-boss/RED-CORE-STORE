<?php 
session_start();
include('admin/connect.php'); // Roadmap: admin folder ke andar connect.php hai

// LOGIN LOGIC (Yahan handle ho raha hai)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // --- 1. ADMIN BYPASS LOGIC ---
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
        header("Location: index.php");
    } else {
        echo "<script>alert('INVALID_CREDENTIALS'); window.location.href='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REDCORE | USER_AUTH</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --neon-red: #ff0000; --glass: rgba(15, 15, 15, 0.95); }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: #050505; color: #fff; font-family: 'Rajdhani', sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background-image: radial-gradient(circle at 50% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 80%);
        }
        .auth-card {
            background: var(--glass); backdrop-filter: blur(20px); border: 1px solid rgba(255, 0, 0, 0.2);
            padding: 45px; width: 100%; max-width: 420px; border-radius: 20px; box-shadow: 0 0 50px rgba(0,0,0,1); text-align: center;
        }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 2.2rem; margin-bottom: 10px; color: #fff; text-decoration: none; display: block; }
        .logo span { color: var(--neon-red); text-shadow: 0 0 15px var(--neon-red); }
        .auth-card p { color: rgba(255,255,255,0.5); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 35px; text-transform: uppercase; }
        .form-group { text-align: left; margin-bottom: 25px; }
        .form-group label { display: block; font-family: 'Orbitron', sans-serif; font-size: 0.75rem; color: var(--neon-red); margin-bottom: 8px; }
        .form-group input {
            width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
            padding: 14px; border-radius: 8px; color: #fff; outline: none; font-family: 'Rajdhani', sans-serif;
        }
        .form-group input:focus { border-color: var(--neon-red); background: rgba(255,255,255,0.08); box-shadow: 0 0 10px rgba(255,0,0,0.2); }
        .auth-btn {
            width: 100%; background: var(--neon-red); color: #fff; border: none; padding: 16px;
            font-family: 'Orbitron', sans-serif; font-weight: 700; text-transform: uppercase;
            border-radius: 8px; cursor: pointer; transition: 0.4s; letter-spacing: 1px;
        }
        .auth-btn:hover { box-shadow: 0 0 30px var(--neon-red); transform: scale(1.02); }
        .footer-link { margin-top: 30px; font-size: 0.9rem; color: rgba(255,255,255,0.4); }
        .footer-link a { color: var(--neon-red); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="auth-card">
        <a href="index.php" class="logo">RED<span>CORE</span></a>
        <p>IDENTIFICATION_REQUIRED</p>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>ACCESS_ID (EMAIL)</label>
                <input type="email" name="email" placeholder="admin@redcore.com" required>
            </div>
            <div class="form-group">
                <label>ENCRYPTION_KEY (PASSWORD)</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="auth-btn">Execute Login</button>
        </form>
        <div class="footer-link">New pilot? <a href="signup.php">CREATE_PROFILE</a></div>
    </div>
</body>
</html>
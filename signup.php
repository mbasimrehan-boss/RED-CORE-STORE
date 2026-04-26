<?php 
// 1. Database connection - Admin folder se connect karein
include('admin/connect.php'); 

// 2. SIGNUP LOGIC (Sirf ek baar handle hoga)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Data clean karein
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 3. Check if email already exists
    $check_user = "SELECT * FROM users WHERE email = '$email'";
    $run_check = mysqli_query($conn, $check_user);

    if (mysqli_num_rows($run_check) > 0) {
        // Agar email pehle se hai
        echo "<script>
                alert('ERROR: IDENTITY_ALREADY_EXISTS! Use a different email.');
                window.location.href='signup.php';
              </script>";
        exit(); // Agla code execute na ho
    } else {
        // 4. Naya user insert karein
        $insert_sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        
        if (mysqli_query($conn, $insert_sql)) {
            echo "<script>
                    alert('SUCCESS: PROFILE_ESTABLISHED! Redirecting to Auth...');
                    window.location.href='login.php';
                  </script>";
            exit();
        } else {
            echo "<script>alert('CRITICAL_ERROR: Database sync failed!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REDCORE | INITIALIZE_SIGNUP</title>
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
            padding: 40px; width: 100%; max-width: 450px; border-radius: 20px; box-shadow: 0 0 50px rgba(0,0,0,1); text-align: center;
        }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 2rem; margin-bottom: 10px; color: #fff; text-decoration: none; display: block; }
        .logo span { color: var(--neon-red); text-shadow: 0 0 15px var(--neon-red); }
        .auth-card p { color: rgba(255,255,255,0.5); font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 30px; text-transform: uppercase; }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; font-family: 'Orbitron', sans-serif; font-size: 0.75rem; color: var(--neon-red); margin-bottom: 8px; }
        .form-group input {
            width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
            padding: 12px 15px; border-radius: 8px; color: #fff; outline: none; font-family: 'Rajdhani', sans-serif;
        }
        .form-group input:focus { border-color: var(--neon-red); background: rgba(255,255,255,0.08); }
        .auth-btn {
            width: 100%; background: var(--neon-red); color: #fff; border: none; padding: 15px;
            font-family: 'Orbitron', sans-serif; font-weight: 700; text-transform: uppercase;
            border-radius: 8px; cursor: pointer; transition: 0.4s; letter-spacing: 1px;
        }
        .auth-btn:hover { box-shadow: 0 0 30px var(--neon-red); transform: scale(1.02); }
        .footer-link { margin-top: 25px; font-size: 0.9rem; color: rgba(255,255,255,0.4); }
        .footer-link a { color: var(--neon-red); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="auth-card">
        <a href="index.php" class="logo">RED<span>CORE</span></a>
        <p>CORE_REGISTRATION_PROTOCOL</p>
        <form action="signup.php" method="POST">
            <div class="form-group">
                <label>FULL_NAME</label>
                <input type="text" name="name" placeholder="Faaiz Alam" required>
            </div>
            <div class="form-group">
                <label>IDENTITY_MAIL</label>
                <input type="email" name="email" placeholder="user@redcore.com" required>
            </div>
            <div class="form-group">
                <label>CREATE_KEY (PASSWORD)</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="auth-btn">Establish Profile</button>
        </form>
        <div class="footer-link">Already a member? <a href="login.php">AUTH_RETURN</a></div>
    </div>
</body>
</html>
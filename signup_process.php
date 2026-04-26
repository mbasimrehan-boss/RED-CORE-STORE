<?php
// Database connection - Aapki roadmap ke mutabiq admin folder mein hai
include('admin/connect.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data lena aur clean karna
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Pehle check karein ke email already exist toh nahi karti
    $check_user = "SELECT * FROM users WHERE email = '$email'";
    $run_check = mysqli_query($conn, $check_user);

    if (mysqli_num_rows($run_check) > 0) {
        // Agar email pehle se hai
        echo "<script>
                alert('ERROR: IDENTITY_ALREADY_EXISTS! Use a different email.');
                window.location.href='signup.php';
              </script>";
    } else {
        // 2. Naya user insert karein
        $insert_sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        
        if (mysqli_query($conn, $insert_sql)) {
            // Success: Login par bhej do
            echo "<script>
                    alert('SUCCESS: PROFILE_ESTABLISHED! Redirecting to Auth...');
                    window.location.href='login.php';
                  </script>";
        } else {
            // Database Error
            echo "<script>
                    alert('CRITICAL_ERROR: Database sync failed!');
                    window.location.href='signup.php';
                  </script>";
        }
    }
} else {
    // Agar koi direct is file par aaye
    header("Location: signup.php");
}
?>
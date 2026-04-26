<?php 
session_start();
include('admin/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Aapke database table (image_b9da0a.jpg) ke mutabiq columns:
    // user_id, total_amount, status
    
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; // Agar login nahi toh 0
    $total = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $status = "PENDING"; // Default status

    // Query jo aapke table structure se match karti hai
    $insert_query = "INSERT INTO orders (user_id, total_amount, status) 
                     VALUES ('$user_id', '$total', '$status')";
    
    if (mysqli_query($conn, $insert_query)) {
        unset($_SESSION['cart']);
        $order_result = "SUCCESS";
    } else {
        $order_result = "ERROR";
        // Debugging ke liye niche wali line use kar sakte hain agar error aaye:
        // echo mysqli_error($conn); 
    }
} else {
    header("Location: shop.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ORDER_STATUS | REDCORE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { background: #050505; color: #fff; font-family: 'Rajdhani', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .status-card { text-align: center; background: #111; padding: 50px; border-radius: 20px; border: 1px solid #ff0000; max-width: 500px; }
        h1 { font-family: 'Orbitron'; color: #ff0000; margin-bottom: 20px; }
        .back-btn { display: inline-block; padding: 12px 30px; border: 1px solid #ff0000; color: #fff; text-decoration: none; font-family: 'Orbitron'; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="status-card">
        <?php if($order_result == "SUCCESS"): ?>
            <i class="fas fa-check-circle" style="font-size: 4rem; color: #ff0000; margin-bottom: 20px;"></i>
            <h1>ORDER_SAVED</h1>
            <p>Aapka order database mein record ho chuka hai. Deployment initiated.</p>
        <?php else: ?>
            <i class="fas fa-times-circle" style="font-size: 4rem; color: #555; margin-bottom: 20px;"></i>
            <h1>SYSTEM_ERROR</h1>
            <p>Database table structure mismatch. Please check your SQL columns.</p>
        <?php endif; ?>
        <a href="shop.php" class="back-btn">RETURN_TO_SHOP</a>
    </div>
</body>
</html>
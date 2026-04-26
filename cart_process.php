<?php
session_start();
include('admin/connect.php');

// Check karein ke ID mili hai ya nahi
if (isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Agar cart pehle se nahi bana toh initialize karein
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Check karein ke product pehle se cart mein hai ya nahi
    // Agar hai toh quantity barha dein (Optional logic)
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        // Pehli baar add ho raha hai toh 1 set karein
        $_SESSION['cart'][$product_id] = 1;
    }

    // Success alert ke saath wapas shop ya cart page par bhej dein
    echo "<script>
        alert('UNIT_ACQUIRED: Hardware successfully added to your vault.');
        window.location.href = 'shop.php';
    </script>";
} else {
    // Agar ID na ho toh wapas bhej dein
    header("Location: shop.php");
    exit();
}
?>
<?php 
session_start();
include('admin/connect.php');

// Agar cart khali hai toh wapas bhej dein
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('ERROR: Your vault is empty. Please select hardware first.'); window.location.href='shop.php';</script>";
    exit();
}

$total_bill = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REDCORE | SECURE_CHECKOUT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --neon-red: #ff0000; --bg: #050505; --card: #111; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: var(--bg); color: #fff; font-family: 'Rajdhani', sans-serif;
            background-image: radial-gradient(circle at 50% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 80%);
        }

        header { padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.8); border-bottom: 1px solid rgba(255,0,0,0.2); }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.8rem; text-decoration: none; color: #fff; letter-spacing: 2px; }
        .logo span { color: var(--neon-red); text-shadow: 0 0 15px var(--neon-red); }

        .checkout-container { padding: 50px 10%; display: grid; grid-template-columns: 1fr 400px; gap: 40px; }
        
        .section-title { font-family: 'Orbitron', sans-serif; color: var(--neon-red); margin-bottom: 30px; letter-spacing: 2px; border-left: 3px solid var(--neon-red); padding-left: 15px; }

        /* Form Styling */
        .billing-form { background: var(--card); padding: 30px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: rgba(255,255,255,0.6); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        input, textarea { 
            width: 100%; padding: 12px; background: #000; border: 1px solid rgba(255,255,255,0.1); 
            color: #fff; border-radius: 5px; font-family: 'Rajdhani'; transition: 0.3s;
        }
        input:focus { border-color: var(--neon-red); outline: none; box-shadow: 0 0 10px rgba(255,0,0,0.2); }

        /* Order Summary */
        .order-summary { background: #000; padding: 30px; border-radius: 15px; border: 1px solid var(--neon-red); height: fit-content; }
        .summary-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .summary-total { margin-top: 20px; font-size: 1.5rem; font-family: 'Orbitron'; color: var(--neon-red); display: flex; justify-content: space-between; }

        .complete-btn { 
            width: 100%; padding: 15px; background: var(--neon-red); color: #fff; border: none; 
            font-family: 'Orbitron'; font-weight: 700; cursor: pointer; margin-top: 30px; 
            border-radius: 5px; transition: 0.4s; text-transform: uppercase;
        }
        .complete-btn:hover { background: #cc0000; box-shadow: 0 0 25px var(--neon-red); transform: translateY(-2px); }

        @media (max-width: 992px) { .checkout-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">RED<span>CORE</span></a>
</header>

<div class="checkout-container">
    <div class="checkout-main">
        <h2 class="section-title">DEPLOYMENT_ADDRESS</h2>
        <form action="order_success.php" method="POST" class="billing-form" id="checkout-form">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required placeholder="Aisha Alam">
            </div>
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="address" rows="3" required placeholder="Unit-4, Sector-C..."></textarea>
            </div>
            <div class="form-group">
                <label>Comm Link (Phone)</label>
                <input type="text" name="phone" required placeholder="+92 XXX XXXXXXX">
            </div>
            <div class="form-group">
                <label>Payment Protocol</label>
                <div style="padding: 10px; background: rgba(255,0,0,0.1); border: 1px dashed var(--neon-red); border-radius: 5px;">
                    <i class="fas fa-truck"></i> Cash on Delivery (COD Enabled)
                </div>
            </div>
        </form>
    </div>

    <div class="order-summary">
        <h2 class="section-title">VAULT_SUMMARY</h2>
        <?php
        foreach ($_SESSION['cart'] as $p_id => $qty) {
            $res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$p_id'");
            $product = mysqli_fetch_assoc($res);
            $subtotal = $product['price'] * $qty;
            $total_bill += $subtotal;
            ?>
            <div class="summary-item">
                <span><?php echo $product['name']; ?> (x<?php echo $qty; ?>)</span>
                <span>Rs. <?php echo number_format($subtotal); ?></span>
            </div>
        <?php } ?>

        <div class="summary-total">
            <span>TOTAL</span>
            <span>Rs. <?php echo number_format($total_bill); ?></span>
        </div>

        <input type="hidden" name="total_amount" form="checkout-form" value="<?php echo $total_bill; ?>">
        <button type="submit" form="checkout-form" class="complete-btn">CONFIRM_ORDER</button>
    </div>
</div>

</body>
</html>
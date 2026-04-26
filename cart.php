<?php 
session_start();
include('admin/connect.php'); 

// Quantity update ya Item remove karne ki logic
if (isset($_GET['action'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$id]);
    } elseif ($_GET['action'] == 'add') {
        $_SESSION['cart'][$id]++;
    } elseif ($_GET['action'] == 'reduce' && $_SESSION['cart'][$id] > 1) {
        $_SESSION['cart'][$id]--;
    }
    header("Location: cart.php");
    exit();
}

$total_bill = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REDCORE | STORAGE_VAULT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --neon-red: #ff0000; --bg: #050505; --card: #111; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: var(--bg); color: #fff; font-family: 'Rajdhani', sans-serif;
            background-image: radial-gradient(circle at 50% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 80%);
        }

        header { padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.8); border-bottom: 1px solid rgba(255,0,0,0.2); position: sticky; top: 0; z-index: 1000; }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.8rem; text-decoration: none; color: #fff; letter-spacing: 2px; }
        .logo span { color: var(--neon-red); text-shadow: 0 0 15px var(--neon-red); }

        .container { padding: 50px 10%; }
        .vault-header { margin-bottom: 40px; border-left: 4px solid var(--neon-red); padding-left: 20px; }
        .vault-header h1 { font-family: 'Orbitron', sans-serif; font-size: 2rem; letter-spacing: 3px; }

        /* Table Styling */
        .cart-table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 15px; overflow: hidden; margin-bottom: 30px; }
        th { background: rgba(255,0,0,0.1); padding: 20px; text-align: left; font-family: 'Orbitron'; font-size: 0.8rem; color: var(--neon-red); }
        td { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); }

        .item-info { display: flex; align-items: center; gap: 15px; }
        .item-img { width: 60px; height: 60px; background: #000; border-radius: 5px; object-fit: contain; }

        .qty-controls { display: flex; align-items: center; gap: 10px; }
        .qty-btn { color: #fff; text-decoration: none; border: 1px solid rgba(255,255,255,0.2); width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; border-radius: 3px; transition: 0.3s; }
        .qty-btn:hover { border-color: var(--neon-red); color: var(--neon-red); }

        .remove-link { color: rgba(255,255,255,0.4); text-decoration: none; font-size: 0.8rem; transition: 0.3s; }
        .remove-link:hover { color: var(--neon-red); }

        /* Summary */
        .cart-footer { display: flex; justify-content: space-between; align-items: center; background: #000; padding: 30px; border: 1px solid var(--neon-red); border-radius: 15px; }
        .total-price { font-family: 'Orbitron'; font-size: 1.8rem; }
        .total-price span { color: var(--neon-red); }

        .checkout-btn { 
            padding: 15px 40px; background: var(--neon-red); color: #fff; text-decoration: none; 
            font-family: 'Orbitron'; font-weight: 700; border-radius: 5px; transition: 0.4s;
            box-shadow: 0 0 20px rgba(255,0,0,0.2);
        }
        .checkout-btn:hover { box-shadow: 0 0 35px var(--neon-red); transform: translateY(-3px); }

        .empty-msg { text-align: center; padding: 100px; opacity: 0.5; font-family: 'Orbitron'; }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">RED<span>CORE</span></a>
    <a href="shop.php" style="color:#fff; text-decoration:none; font-family:'Orbitron'; font-size:0.8rem;">BACK_TO_ARMORY</a>
</header>

<div class="container">
    <div class="vault-header">
        <h1>HARDWARE_VAULT</h1>
        <p>Review your selected components before deployment</p>
    </div>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>COMPONENT</th>
                    <th>PRICE</th>
                    <th>QUANTITY</th>
                    <th>SUBTOTAL</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($_SESSION['cart'] as $id => $qty): 
                    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
                    $product = mysqli_fetch_assoc($res);
                    if ($product):
                        $subtotal = $product['price'] * $qty;
                        $total_bill += $subtotal;
                        // Image path screenshot ke mutabiq
                        $img_path = "uploads/" . $product['image'];
                ?>
                <tr>
                    <td>
                        <div class="item-info">
                            <img src="<?php echo $img_path; ?>" class="item-img" alt="hw">
                            <span><?php echo $product['name']; ?></span>
                        </div>
                    </td>
                    <td>Rs. <?php echo number_format($product['price']); ?></td>
                    <td>
                        <div class="qty-controls">
                            <a href="cart.php?action=reduce&id=<?php echo $id; ?>" class="qty-btn">-</a>
                            <span><?php echo $qty; ?></span>
                            <a href="cart.php?action=add&id=<?php echo $id; ?>" class="qty-btn">+</a>
                        </div>
                    </td>
                    <td>Rs. <?php echo number_format($subtotal); ?></td>
                    <td>
                        <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="remove-link"><i class="fas fa-trash-alt"></i> REMOVE</a>
                    </td>
                </tr>
                <?php endif; endforeach; ?>
            </tbody>
        </table>

        <div class="cart-footer">
            <div class="total-price">TOTAL_ESTIMATE: <span>Rs. <?php echo number_format($total_bill); ?></span></div>
            <a href="checkout.php" class="checkout-btn">PROCEED_TO_CHECKOUT</a>
        </div>

    <?php else: ?>
        <div class="empty-msg">
            <i class="fas fa-box-open fa-4x" style="margin-bottom:20px;"></i>
            <h2>VAULT_IS_EMPTY</h2>
            <p style="margin-top:10px;"><a href="shop.php" style="color:var(--neon-red);">Browse Hardware</a> to add items.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
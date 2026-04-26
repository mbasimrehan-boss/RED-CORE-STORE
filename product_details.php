<?php 
session_start();
include('admin/connect.php'); 

// ID check karna aur sanitize karna
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if(!$product) {
        header("Location: shop.php");
        exit();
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> | REDCORE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --neon-red: #ff0000; --bg-dark: #050505; --card-bg: #111; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: var(--bg-dark); color: #fff; font-family: 'Rajdhani', sans-serif;
            background-image: radial-gradient(circle at 50% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 80%);
            overflow-x: hidden;
        }

        /* Header */
        header { padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.9); border-bottom: 1px solid rgba(255,0,0,0.2); position: sticky; top: 0; z-index: 1000; }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.8rem; text-decoration: none; color: #fff; letter-spacing: 2px; }
        .logo span { color: var(--neon-red); text-shadow: 0 0 15px var(--neon-red); }
        .nav-links a { color: #fff; text-decoration: none; margin-left: 25px; font-weight: 500; text-transform: uppercase; transition: 0.3s; font-size: 0.9rem; }
        .nav-links a:hover { color: var(--neon-red); }

        /* Detail Container */
        .detail-wrapper { padding: 80px 10%; display: flex; gap: 60px; align-items: center; min-height: 80vh; }
        
        .product-visual { flex: 1; background: var(--card-bg); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,0,0,0.1); text-align: center; position: relative; }
        .product-visual img { max-width: 100%; height: auto; border-radius: 10px; transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); filter: drop-shadow(0 0 20px rgba(0,0,0,0.5)); }
        .product-visual:hover img { transform: scale(1.05) translateY(-10px); filter: drop-shadow(0 10px 30px rgba(255,0,0,0.2)); }

        .product-content { flex: 1; }
        .category-tag { color: var(--neon-red); font-family: 'Orbitron', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 3px; margin-bottom: 15px; border-bottom: 1px solid var(--neon-red); display: inline-block; padding-bottom: 5px; }
        .product-title { font-family: 'Orbitron', sans-serif; font-size: 3rem; margin-bottom: 20px; text-transform: uppercase; line-height: 1.1; }
        .product-price { font-size: 2.2rem; color: #fff; font-weight: 700; margin-bottom: 30px; font-family: 'Orbitron'; }
        
        .description-box { background: rgba(255,255,255,0.03); padding: 30px; border-left: 4px solid var(--neon-red); border-radius: 0 15px 15px 0; margin-bottom: 40px; }
        .description-box h3 { font-family: 'Orbitron'; font-size: 0.9rem; color: var(--neon-red); margin-bottom: 15px; text-transform: uppercase; letter-spacing: 2px; }
        .description-box p { color: rgba(255,255,255,0.8); line-height: 1.8; font-size: 1.1rem; }

        .action-btns { display: flex; gap: 20px; }
        .btn { 
            padding: 18px 40px; border-radius: 5px; font-family: 'Orbitron', sans-serif; 
            font-weight: 700; cursor: pointer; transition: 0.4s; text-decoration: none; text-align: center;
            font-size: 0.8rem; letter-spacing: 1px;
        }
        .buy-now { background: var(--neon-red); border: 2px solid var(--neon-red); color: #fff; box-shadow: 0 0 20px rgba(255,0,0,0.4); }
        .buy-now:hover { background: #fff; color: #000; border-color: #fff; box-shadow: 0 0 30px #fff; transform: translateY(-5px); }
        
        .add-cart { background: transparent; border: 2px solid rgba(255,255,255,0.2); color: #fff; }
        .add-cart:hover { border-color: var(--neon-red); color: var(--neon-red); transform: translateY(-5px); }

        /* Footer */
        footer { 
            padding: 60px 10%; 
            background: #000; 
            border-top: 1px solid rgba(255,0,0,0.2); 
            text-align: center;
            margin-top: 100px;
        }
        .footer-logo { font-family: 'Orbitron'; font-size: 1.5rem; color: #fff; text-decoration: none; margin-bottom: 20px; display: block; }
        .footer-logo span { color: var(--neon-red); }
        .social-icons { margin: 20px 0; }
        .social-icons a { color: #555; margin: 0 15px; font-size: 1.2rem; transition: 0.3s; }
        .social-icons a:hover { color: var(--neon-red); }
        .copy-text { font-size: 0.8rem; color: #444; letter-spacing: 2px; }

        @media (max-width: 992px) {
            .detail-wrapper { flex-direction: column; padding: 40px 5%; text-align: center; }
            .action-btns { justify-content: center; }
            .description-box { border-radius: 15px; border-left: none; border-top: 4px solid var(--neon-red); }
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">RED<span>CORE</span></a>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="cart.php">Vault <i class="fas fa-shopping-cart"></i></a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
        <?php endif; ?>
    </nav>
</header>

<div class="detail-wrapper">
    <div class="product-visual">
        <?php 
        $img_path = "uploads/" . $product['image']; 
        if(!empty($product['image']) && file_exists($img_path)): ?>
            <img src="<?php echo $img_path; ?>" alt="<?php echo $product['name']; ?>">
        <?php else: ?>
            <div style="padding: 100px 0; color: #222;">
                <i class="fas fa-microchip fa-6x"></i><br><br>
                <span class="orbitron" style="font-size: 0.7rem; letter-spacing: 2px;">VISUAL_DATA_MISSING</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-content">
        <div class="category-tag">SYSTEM_UNIT // <?php echo isset($product['category']) ? strtoupper($product['category']) : "ELITE_HARDWARE"; ?></div>
        <h1 class="product-title"><?php echo $product['name']; ?></h1>
        <div class="product-price">Rs. <?php echo number_format($product['price']); ?></div>

        <div class="description-box">
            <h3><i class="fas fa-terminal"></i> Tech_Specifications</h3>
            <p><?php echo !empty($product['description']) ? $product['description'] : "No telemetry data available for this component. Standard REDCORE performance guaranteed."; ?></p>
        </div>

        <div class="action-btns">
            <a href="checkout.php?id=<?php echo $product['id']; ?>" class="btn buy-now">INITIALIZE_PURCHASE</a>
            <a href="cart_process.php?id=<?php echo $product['id']; ?>" class="btn add-cart"><i class="fas fa-plus"></i> ADD_TO_VAULT</a>
        </div>
    </div>
</div>

<footer>
    <a href="index.php" class="footer-logo">RED<span>CORE</span> SYSTEMS</a>
    <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-discord"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-github"></i></a>
    </div>
    <p class="copy-text">&copy; 2026 REDCORE SYSTEMS // ALL_RIGHTS_RESERVED // PERFORMANCE_DRIVEN</p>
</footer>

</body>
</html> 
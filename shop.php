<?php 
session_start();
// Database connection - admin folder ke andar se access ho raha hai
include('admin/connect.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REDCORE | ARMORY_SHOP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --neon-red: #ff0000; --glass: rgba(15, 15, 15, 0.9); --card-bg: #111; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: #050505; color: #fff; font-family: 'Rajdhani', sans-serif;
            background-image: radial-gradient(circle at 50% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 80%);
        }
        
        /* Header Styling */
        header { padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.8); border-bottom: 1px solid rgba(255,0,0,0.2); position: sticky; top: 0; z-index: 1000; }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.8rem; text-decoration: none; color: #fff; letter-spacing: 2px; }
        .logo span { color: var(--neon-red); text-shadow: 0 0 15px var(--neon-red); }
        
        .nav-links a { color: #fff; text-decoration: none; margin-left: 25px; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
        .nav-links a:hover { color: var(--neon-red); }

        /* Shop Container */
        .container { padding: 50px 5%; }
        .shop-header { margin-bottom: 40px; border-left: 4px solid var(--neon-red); padding-left: 20px; }
        .shop-header h1 { font-family: 'Orbitron', sans-serif; font-size: 2.5rem; letter-spacing: 3px; }
        .shop-header p { color: rgba(255,255,255,0.5); text-transform: uppercase; font-size: 0.9rem; }

        /* Product Grid */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        
        .product-card { 
            background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 15px; 
            overflow: hidden; transition: 0.4s; position: relative;
        }
        .product-card:hover { transform: translateY(-10px); border-color: var(--neon-red); box-shadow: 0 10px 30px rgba(255,0,0,0.15); }
        
        .product-img { width: 100%; height: 250px; background: #1a1a1a; display: flex; align-items: center; justify-content: center; overflow: hidden; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .product-img img { max-width: 90%; max-height: 90%; object-fit: contain; transition: 0.5s; }
        .product-card:hover .product-img img { transform: scale(1.1); }

        .product-info { padding: 20px; }
        .category { color: var(--neon-red); font-size: 0.7rem; font-weight: 700; text-transform: uppercase; font-family: 'Orbitron', sans-serif; margin-bottom: 8px; }
        .product-name { font-size: 1.2rem; font-weight: 700; margin-bottom: 10px; height: 50px; overflow: hidden; }
        .price { font-size: 1.4rem; color: #fff; font-family: 'Orbitron', sans-serif; font-weight: 700; }
        
        .buy-btn { 
            display: block; width: 100%; padding: 12px; background: transparent; color: #fff; 
            border: 1px solid var(--neon-red); text-align: center; text-decoration: none; 
            font-family: 'Orbitron', sans-serif; font-size: 0.8rem; font-weight: 700; 
            margin-top: 15px; border-radius: 5px; transition: 0.3s;
        }
        .buy-btn:hover { background: var(--neon-red); box-shadow: 0 0 20px var(--neon-red); }

        /* Footer */
       footer { 
        padding: 80px 10% 40px; 
        background: #000; 
        border-top: 2px solid rgba(255,0,0,0.3); 
        margin-top: 100px;
        position: relative;
        overflow: hidden;
    }

    footer::before {
        content: '';
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        width: 300px; height: 1px;
        background: var(--neon-red);
        box-shadow: 0 0 20px var(--neon-red);
    }

    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 50px;
        text-align: left;
        margin-bottom: 50px;
    }

    .footer-brand h2 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }
    .footer-brand h2 span { color: var(--neon-red); }
    .footer-brand p { color: #666; font-size: 0.9rem; line-height: 1.6; }

    .footer-links h3 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1rem;
        color: var(--neon-red);
        margin-bottom: 20px;
        letter-spacing: 2px;
    }

    .footer-links ul { list-style: none; }
    .footer-links ul li { margin-bottom: 12px; }
    .footer-links ul li a { 
        color: #888; 
        text-decoration: none; 
        transition: 0.3s; 
        font-size: 0.9rem;
        text-transform: uppercase;
    }
    .footer-links ul li a:hover { color: #fff; padding-left: 5px; }

    .footer-status {
        background: rgba(255,0,0,0.05);
        padding: 20px;
        border: 1px solid rgba(255,0,0,0.1);
        border-radius: 10px;
    }

    .status-indicator {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #00ff00;
        font-family: 'Orbitron';
        font-size: 0.8rem;
        margin-bottom: 10px;
    }
    .dot { width: 8px; height: 8px; background: #00ff00; border-radius: 50%; box-shadow: 0 0 10px #00ff00; }

    .bottom-bar {
        padding-top: 30px;
        border-top: 1px solid rgba(255,255,255,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .social-btns a {
        color: #fff;
        margin-right: 20px;
        font-size: 1.2rem;
        transition: 0.3s;
    }
    .social-btns a:hover { color: var(--neon-red); transform: scale(1.2); }

    .copy-text { color: #444; font-size: 0.8rem; letter-spacing: 1px; }

    @media (max-width: 768px) {
        .footer-grid { text-align: center; }
        .bottom-bar { justify-content: center; text-align: center; }
    }
</style>
</head>
<body>

<header>
    <a href="index.php" class="logo">RED<span>CORE</span></a>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php" style="color: var(--neon-red);">Shop</a>
        <a href="pc_builder.php">PC Builder</a>
        <?php if(isset($_SESSION['user_id']) || isset($_SESSION['role'])): ?>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <div class="shop-header">
        <h1>AVAILABLE_HARDWARE</h1>
        <p>Equip your rig with elite performance components</p>
    </div>

    <div class="product-grid">
        <?php
        // Database se products uthana
        $query = "SELECT * FROM products ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                // Category check taake undefined error na aaye
                $display_category = isset($row['category']) ? $row['category'] : "HARDWARE";
                
                // Image path fix: admin/uploads folder check karein
                $img_name = $row['image'];
                $img_path = "uploads/" . $img_name;
                ?>
                <div class="product-card">
                    <div class="product-img">
                        <?php if(!empty($img_name) && file_exists($img_path)): ?>
                            <img src="<?php echo $img_path; ?>" alt="<?php echo $row['name']; ?>">
                        <?php else: ?>
                            <div style="color:rgba(255,255,255,0.3); font-size: 0.7rem; text-align: center; padding: 20px;">
                                <i class="fas fa-image-slash" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                                IMAGE_NOT_SYNCED
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="category"><?php echo $display_category; ?></div>
                        <div class="product-name"><?php echo $row['name']; ?></div>
                        <div class="price">Rs. <?php echo number_format($row['price']); ?></div>
                        <a href="product_details.php?id=<?php echo $row['id']; ?>" class="buy-btn">ACQUIRE_UNIT</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div style='grid-column: 1/-1; text-align: center; padding: 50px; background: rgba(255,255,255,0.02); border-radius: 15px;'>
                    <p style='color:rgba(255,255,255,0.5); font-family: Orbitron;'>CRITICAL_EMPTY: No hardware found in database.</p>
                  </div>";
        }
        ?>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <h2>RED<span>CORE</span></h2>
            <p>Providing high-performance hardware for the next generation of gamers and developers. System optimized. Performance guaranteed.</p>
        </div>

        <div class="footer-links">
            <h3>NAVIGATION</h3>
            <ul>
                <li><a href="index.php">Main_Frame</a></li>
                <li><a href="shop.php">Armory_Shop</a></li>
                <li><a href="pc_builder.php">System_Architect</a></li>
                <li><a href="about.php">Mission_Intel</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h3>SUPPORT</h3>
            <ul>
                <li><a href="#">Deployment_Track</a></li>
                <li><a href="#">Warranty_Protocol</a></li>
                <li><a href="#">Secure_Comm Link</a></li>
            </ul>
        </div>

        <div class="footer-status">
            <div class="status-indicator">
                <div class="dot"></div> SYSTEM_OPERATIONAL
            </div>
            <p style="font-size: 0.7rem; color: #555;">Server Location: Karachi, PK<br>Latency: 24ms</p>
        </div>
    </div>

    <div class="bottom-bar">
        <div class="social-btns">
            <a href="#"><i class="fab fa-discord"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-github"></i></a>
        </div>
        <p class="copy-text">&copy; 2026 REDCORE SYSTEMS // DATA_ENCRYPTED // ALL_RIGHTS_RESERVED</p>
    </div>
</footer>

</body>
</html>
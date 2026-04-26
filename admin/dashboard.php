<?php
include('connect.php');

// Counts fetch karna
$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='user'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Admin Panel | Red & Black</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-red: #ff0000;
            --dark-red: #8b0000;
            --bg-black: #0a0a0a;
            --card-bg: #151515;
            --text-gray: #b3b3b3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-black);
            color: #fff;
            display: flex;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #111 0%, #000 100%);
            border-right: 1px solid #333;
            position: fixed;
            transition: 0.4s;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #222;
        }

        .sidebar-header h2 {
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--primary-red);
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .nav-links {
            margin-top: 20px;
            list-style: none;
        }

        .nav-links li a {
            display: flex;
            align-items: center;
            padding: 15px 30px;
            color: var(--text-gray);
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-links li a i {
            margin-right: 15px;
            font-size: 1.1rem;
        }

        .nav-links li a:hover, .nav-links li a.active {
            background: rgba(255, 0, 0, 0.05);
            color: #fff;
            border-left: 4px solid var(--primary-red);
        }

        /* Main Content Styling */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            width: calc(100% - 280px);
        }

        .header-stats {
            margin-bottom: 40px;
        }

        .header-stats h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .welcome-txt {
            color: var(--text-gray);
            font-weight: 300;
        }

        /* Card Styling */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #222;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s, border-color 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-red);
        }

        .stat-card i {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            color: rgba(255, 0, 0, 0.03);
        }

        .stat-card h3 {
            color: var(--text-gray);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
        }

        .stat-card .trend {
            margin-top: 10px;
            font-size: 0.8rem;
            color: var(--primary-red);
        }

        /* Decoration */
        .glow-dot {
            height: 8px;
            width: 8px;
            background-color: var(--primary-red);
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
            box-shadow: 0 0 10px var(--primary-red);
        }

    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>RED<span style="color:#fff">CORE</span></h2>
    </div>
    <ul class="nav-links">
        <li><a href="dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
        <li><a href="manage_products.php"><i class="fas fa-box"></i> Inventory</a></li>
        <li><a href="view_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
        <li><a href="users.php"><i class="fas fa-users"></i> Customers</a></li>
        <li style="margin-top: 50px;">
    <a href="logout.php" style="color: #ff4444; text-decoration: none; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</li>
    </ul>
</div>

<div class="main-content">
    <div class="header-stats">
        <h1>Dashboard Overview</h1>
        <p class="welcome-txt"><span class="glow-dot"></span>System online. Welcome back, Admin.</p>
    </div>
    
    <div class="card-grid">
        <div class="stat-card">
            <i class="fas fa-box"></i>
            <h3>Inventory Size</h3>
            <div class="number"><?php echo $total_products; ?></div>
            <p class="trend">Live Products</p>
        </div>

        <div class="stat-card">
            <i class="fas fa-shopping-bag"></i>
            <h3>Pending Orders</h3>
            <div class="number"><?php echo $total_orders; ?></div>
            <p class="trend">Needs Attention</p>
        </div>

        <div class="stat-card">
            <i class="fas fa-user-friends"></i>
            <h3>Active Users</h3>
            <div class="number"><?php echo $total_users; ?></div>
            <p class="trend">Registered Clients</p>
        </div>
    </div>

    <div style="margin-top: 40px; background: var(--card-bg); padding: 40px; border-radius: 15px; border: 1px solid #222; text-align: center;">
        <p style="color: #444; font-weight: 700; text-transform: uppercase;">Sales Analytics (Coming Soon)</p>
    </div>
</div>

</body>
</html>
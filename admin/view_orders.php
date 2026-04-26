<?php
include('connect.php');

// Orders fetch karna (Users table ke sath join karke taake naam nazar aaye)
$query = "SELECT orders.*, users.username 
          FROM orders 
          JOIN users ON orders.user_id = users.id 
          ORDER BY orders.order_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | RedCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --red: #ff0000; --bg: #0a0a0a; --card: #151515; }
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: var(--bg); color: #fff; display: flex; }
        
        /* Sidebar (Same Consistency) */
        .sidebar { width: 260px; height: 100vh; background: #111; border-right: 1px solid #333; position: fixed; }
        .sidebar h2 { color: var(--red); padding: 30px; text-align: center; letter-spacing: 2px; }
        .sidebar a { display: block; color: #bbb; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,0,0,0.1); color: #fff; border-left: 4px solid var(--red); }

        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        
        /* Table Styling */
        .order-table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 15px; overflow: hidden; border: 1px solid #222; }
        th { background: #222; color: var(--red); text-align: left; padding: 20px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        td { padding: 20px; border-bottom: 1px solid #222; font-size: 0.95rem; }
        
        /* Status Badges */
        .status { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; }
        .pending { background: rgba(255, 165, 0, 0.1); color: #ffa500; border: 1px solid #ffa500; }
        .completed { background: rgba(0, 255, 0, 0.1); color: #00ff00; border: 1px solid #00ff00; }
        .cancelled { background: rgba(255, 0, 0, 0.1); color: #ff0000; border: 1px solid #ff0000; }

        .view-btn { color: #fff; background: #333; padding: 8px 15px; border-radius: 5px; text-decoration: none; transition: 0.3s; font-size: 0.8rem; }
        .view-btn:hover { background: var(--red); }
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
          <a href="logout.php" style="color: #ff4444; text-decoration: none; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>


<div class="main-content">
    <h1 style="margin-bottom: 30px;">Customer <span style="color:var(--red)">Orders</span></h1>

    <table class="order-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
                    // Dynamic class for status color
                    $status_class = strtolower($row['status']);
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><i class="fas fa-user" style="color:var(--red); margin-right:8px;"></i> <?php echo $row['username']; ?></td>
                <td style="font-weight: 600;">Rs. <?php echo number_format($row['total_amount'], 2); ?></td>
                <td><span class="status <?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                <td style="color: #888;"><?php echo date('d M, Y', strtotime($row['order_date'])); ?></td>
                <td>
                    <a href="order_details.php?id=<?php echo $row['id']; ?>" class="view-btn">View Details</a>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center; padding:50px; color:#555;'>No orders found yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
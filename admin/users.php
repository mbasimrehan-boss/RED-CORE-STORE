<?php
include('connect.php');

// Sirf customers ko fetch karna (Admin ko chorr kar)
$query = "SELECT id, username, email, created_at FROM users WHERE role='user' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Directory | RedCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --red: #ff0000; --bg: #0a0a0a; --card: #151515; }
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: var(--bg); color: #fff; display: flex; }
        
        /* Sidebar Consistency */
        .sidebar { width: 260px; height: 100vh; background: #111; border-right: 1px solid #333; position: fixed; }
        .sidebar h2 { color: var(--red); padding: 30px; text-align: center; letter-spacing: 2px; }
        .sidebar a { display: block; color: #bbb; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,0,0,0.1); color: #fff; border-left: 4px solid var(--red); }

        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        
        /* Table Styling */
        .user-table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 15px; overflow: hidden; border: 1px solid #222; }
        th { background: #222; color: var(--red); text-align: left; padding: 20px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        td { padding: 20px; border-bottom: 1px solid #222; font-size: 0.95rem; }
        
        /* User Avatar Circle */
        .user-avatar { 
            width: 40px; height: 40px; background: #333; color: var(--red); 
            display: inline-flex; align-items: center; justify-content: center; 
            border-radius: 50%; margin-right: 12px; font-weight: bold; border: 1px solid #444;
        }

        .email-link { color: #888; text-decoration: none; transition: 0.3s; }
        .email-link:hover { color: var(--red); }

        .delete-btn { color: #555; text-decoration: none; transition: 0.3s; font-size: 1.1rem; }
        .delete-btn:hover { color: var(--red); }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>REDCORE</h2>
    <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="manage_products.php"><i class="fas fa-box"></i> Inventory</a>
    <a href="view_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
    <a href="users.php" style="color:#fff; border-left:4px solid #ff0000; background:rgba(255,0,0,0.1);"><i class="fas fa-users"></i> Customers</a>
     <a href="logout.php" style="color: #ff4444; text-decoration: none; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<div class="main-content">
    <h1 style="margin-bottom: 30px;">Registered <span style="color:var(--red)">Customers</span></h1>

    <table class="user-table">
        <thead>
            <tr>
                <th>Customer Info</th>
                <th>Email Address</th>
                <th>Joined Date</th>
                <th style="text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
                    // Initial nikalo avatar ke liye
                    $initial = strtoupper(substr($row['username'], 0, 1));
            ?>
            <tr>
                <td style="display: flex; align-items: center;">
                    <div class="user-avatar"><?php echo $initial; ?></div>
                    <span style="font-weight: 600;"><?php echo $row['username']; ?></span>
                </td>
                <td>
                    <a href="mailto:<?php echo $row['email']; ?>" class="email-link">
                        <i class="far fa-envelope" style="margin-right: 5px;"></i> <?php echo $row['email']; ?>
                    </a>
                </td>
                <td style="color: #666;">
                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                </td>
                <td style="text-align: center;">
                    <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Is user ko remove karna hai?')">
                        <i class="fas fa-user-minus"></i>
                    </a>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding:50px; color:#555;'>Abhi tak koi customer register nahi hua.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
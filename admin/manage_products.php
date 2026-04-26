<?php
include('connect.php'); // Aapki file ka naam connect.php hai

// --- PRODUCT ADD KARNE KA LOGIC ---
if(isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $stock = $_POST['stock'];
    
    // Image Upload Handling
    $image = $_FILES['image']['name'];
    $target = "../uploads/".basename($image);

    $sql = "INSERT INTO products (name, price, description, image, stock) VALUES ('$name', '$price', '$desc', '$image', '$stock')";
    
    if(mysqli_query($conn, $sql)) {
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        echo "<script>alert('Product Added Successfully!'); window.location='manage_products.php';</script>";
    }
}

// --- DELETE LOGIC ---
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header('location:manage_products.php');
}

// Products fetch karna table ke liye
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management | RedCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --red: #ff0000; --bg: #0a0a0a; --card: #151515; }
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: var(--bg); color: #fff; display: flex; }
        
        /* Sidebar (Same as Dashboard) */
        .sidebar { width: 260px; height: 100vh; background: #111; border-right: 1px solid #333; position: fixed; }
        .sidebar h2 { color: var(--red); padding: 30px; text-align: center; letter-spacing: 2px; }
        .sidebar a { display: block; color: #bbb; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,0,0,0.1); color: #fff; border-left: 4px solid var(--red); }

        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        
        /* Sexy Form Styling */
        .form-container { background: var(--card); padding: 30px; border-radius: 15px; border: 1px solid #222; margin-bottom: 40px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        input, textarea { background: #000; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 8px; width: 100%; outline: none; transition: 0.3s; }
        input:focus { border-color: var(--red); box-shadow: 0 0 10px rgba(255,0,0,0.2); }
        .btn-add { background: var(--red); color: #000; border: none; padding: 15px 30px; border-radius: 8px; font-weight: 700; cursor: pointer; text-transform: uppercase; transition: 0.3s; }
        .btn-add:hover { background: #fff; transform: translateY(-3px); }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 15px; overflow: hidden; }
        th { background: #222; color: var(--red); text-align: left; padding: 15px; text-transform: uppercase; font-size: 0.8rem; }
        td { padding: 15px; border-bottom: 1px solid #222; vertical-align: middle; }
        .prod-img { width: 50px; height: 50px; border-radius: 5px; object-fit: cover; border: 1px solid #444; }
        
        /* Action Buttons */
        .btn-edit { color: #55acee; margin-right: 15px; text-decoration: none; }
        .btn-delete { color: var(--red); text-decoration: none; }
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
    </ul>
</div>

<div class="main-content">
    <h1 style="margin-bottom: 20px;">Inventory <span style="color:var(--red)">Management</span></h1>

    <div class="form-container">
        <h3 style="margin-bottom: 20px; color: var(--red);">Add New Product</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" name="price" placeholder="Price (PKR)" required>
                <input type="number" name="stock" placeholder="Stock Quantity" required>
                <input type="file" name="image" required>
            </div>
            <textarea name="description" placeholder="Product Description" rows="4" style="margin-top:20px;"></textarea>
            <button type="submit" name="add_product" class="btn-add" style="margin-top:20px;">Add Product to Store</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><img src="../uploads/<?php echo $row['image']; ?>" class="prod-img"></td>
                <td><?php echo $row['name']; ?></td>
                <td>Rs. <?php echo $row['price']; ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td>
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i></a>
                    <a href="manage_products.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Pakka delete karna hai?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html> 
<?php
require '../configure/function.php';
session_start();
if (!isset($_SESSION['userID'])) {
    header("Location: ../index.php");
    exit();
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="../style/style.css">
    <title>Client Dashboard</title>

</head>

<body>

    <div class="app">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <span>📝</span> Admin
            </div>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a class="active" href="products.php">Products</a>
                <a href="clients.php">Clients</a>
                <a href="sales.php">Sales</a>
            </nav>
            <div class="grow"></div>
            <a class="signout" href="../configure/logout.php">Sign out</a>
        </aside>

        <!-- Main content -->
        <main class="content">
            <div class="topbar">
                <div class="page-title">Edit Product</div>
                <div class="actions">
                    

                </div>
            </div>

            <section>

                <form action="" method="POST">
                    <?php

                    $id = $_GET['productID'];
                    $select = mysqli_query($conn, "SELECT * FROM products WHERE productID='$id'");
                    $row = mysqli_fetch_assoc($select);
                    $name = $row['proName'];
                    $quantity = $row['quantity'];
                    $type = $row['type'];
                    $price = $row['price'];
                    $status = $row['status'];

                    ?>
                    <div class="form-grid">
                        <input type="hidden" name="productID" value="<?php echo $id; ?>">
                        <label>
                            <span>Product Name</span>
                            <input type="text" placeholder="e.g., Alex Kamanzi" required name="proName"
                                value="<?php echo $name; ?>" />
                        </label>

                        <label>
                            <span>Quantity</span>
                            <input type="text" placeholder="e.g., 40 kgs" required name="quantity"
                                value="<?php echo $quantity ?>" />
                        </label>

                        <label>
                            <span>Type</span>
                            <select name="type" value="<?php echo $type; ?>">
                                <option value="" disabled selected>Select Type</option>
                                <option value="Sacs">Sacs</option>
                                <option value="Pieces">Pieces</option>
                                <option value="Caltons">Caltons</option>
                            </select>
                        </label>
                        <label>
                        <span>Price</span>
                        <input type="text" placeholder="e.g., 499.9" required name="price" value="<?php echo $price; ?>" />
                    </label>
                        <label>
                        <span>Status</span>
                        <select name="status" >
                            <option <?php if ($status == "Available")
                                echo "selected"; ?>>Available</option>
                            <option <?php if($status == 'Not-available')
                                echo "selected"; ?>>Not-available</option>
                        </select>
                    </label>
                    </div>
                    <div class="modal-actions">
                        <a class="btn ghost" href="products.php">Cancel</a>
                        <button class="btn" type="submit" name="prod-update">Update</button>

                    </div>
                </form>
            </section>

        </main>
    </div>
</body>

</html>

<?php

if (isset($_POST['prod-update'])) {
    $id = $_POST['productID'];
    $name = $_POST['proName'];
    $quantity = $_POST['quantity'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $created_at = date('y-m-d H:i:s');

    $update = mysqli_query($conn, "UPDATE products SET proName='$name', quantity='$quantity', type='$type', price='$price', status='$status', created_at='$created_at' WHERE productID='$id'");
    if ($update) {
        header('location: products.php');
    } else {
        echo "<script>alert('Failed To Update');</script>";
        echo "<script>window.location.href='product-update.php';</script>";
    }
}
?>
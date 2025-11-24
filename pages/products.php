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
    <style>
        .table-container {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>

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
                <div class="page-title">Products</div>
                <div class="actions">
                    
                    <a class="btn" href="#add-product">+ Add Product</a>
                </div>
            </div>

            <section class="table-card">
                <div class="table-header">
                    <strong>Products List</strong>
                    <span style="color:var(--muted);font-size:14px"></span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>

                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Product Type</th>
                                <th>Price $</th>
                                <th>Created At</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $select = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
                            if (mysqli_num_rows($select) > 0) {
                                while ($row = mysqli_fetch_array($select)) {
                                    ?>

                                    <tr>
                                        <td><?php echo $row['proName'] ?></td>
                                        <td><?php echo $row['quantity'] ?></td>
                                        <td><?php echo $row['type'] ?></td>
                                        <td><?php echo $row['price'] ?>$</td>
                                        <td><?php echo $row['created_at'] ?></td>
                                        <td><span class="badge active"><?php echo $row['status'] ?></span></td>
                                        <td class="actions-col" style="text-align:right">
                                            <a class="btn ghost" style="background-color: #ef4444; color: white;"
                                                href="../configure/delete.php?productID=<?php echo $row['productID'] ?>">Erase</a>
                                            <a class="btn" style="color: white;"
                                                href="product-Update.php?productID=<?php echo $row['productID'] ?>">EDIT</a>
                                        </td>
                                    </tr>

                                    <?php
                                }
                            } else {
                                echo "<tr><td>No Records Found</td></tr>";
                            }

                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">
                    <span> Showing All Records</span>

                </div>
            </section>
        </main>
    </div>

    <!-- Add Client (CSS-only modal) -->
    <section id="add-product" class="modal" aria-labelledby="addTitle" role="dialog">
        <div class="modal-card">
            <div class="modal-header" name="add-product">
                <h3 id="addTitle">Add Product</h3>
                <a class="close" href="#!">×</a>
            </div>
            <form action="../configure/function.php" method="POST">
                <div class="form-grid">
                    <label>
                        <span>Product Name</span>
                        <input type="text" placeholder="e.g., Rice" required name="proName" />
                    </label>
                    <label>
                        <span>Quantity</span>
                        <input type="text" placeholder="e.g., 40 kgs" required name="quantity" />
                    </label>
                    <label>
                        <span>Type</span>
                        <select name="type">
                            <option value="" disabled selected>Select Type</option>
                            <option value="Sacs">Sacs</option>
                            <option value="Piece">Pieces</option>
                            <option value="Calton">Caltons</option>
                        </select>
                    </label>
                    <label>
                        <span>Price</span>
                        <input type="text" placeholder="e.g., 499.9" required name="quantity" />
                    </label>
                    <label>
                        <span>Status</span>
                        <select name="status">
                            <option value="" disabled selected>Select Status</option>
                            <option value="Available">Available</option>
                            <option value="Not-available">Not Available</option>
                        </select>
                    </label>
                </div>
                <div class="modal-actions">
                    <a class="btn ghost" href="#!">Cancel</a>
                    <button class="btn" type="submit" name="saveProduct">Add Product</button>

                </div>
            </form>
        </div>
    </section>

</body>

</html>
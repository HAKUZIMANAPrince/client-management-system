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
                <a href="products.php">Products</a>
                <a href="clients.php">Clients</a>
                <a class="active" href="sales.php">Sales</a>
            </nav>
            <div class="grow"></div>
            <a class="signout" href="../configure/logout.php">Sign out</a>
        </aside>

        <!-- Main content -->
        <main class="content">
            <div class="topbar">
                <div class="page-title">Sales</div>
                <div class="actions">
                    
                    <a class="btn" href="#add-sale">+ Add Sale</a>
                </div>
            </div>

            <section class="table-card">
                <div class="table-header">
                    <strong>Sales List</strong>
                    <span style="color:var(--muted);font-size:14px"></span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <?php

                            ?>
                            <tr>
                                <th>Sale Number</th>
                                <th>Client Name</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                                <th>Created At</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $select = mysqli_query($conn, "SELECT * FROM sales ORDER BY created_at DESC");
                            if (mysqli_num_rows($select) > 0) {
                                while ($row = mysqli_fetch_assoc($select)) {
                                    $productID = $row['proName'];
                                    $clientID = $row['clientName'];
                                    $selectClient = mysqli_query($conn, "SELECT * FROM client WHERE clientID='$clientID'");
                                    $client = mysqli_fetch_assoc($selectClient);
                                    $selectProduct = mysqli_query($conn, "SELECT * FROM products WHERE productID='$productID'");
                                    $product = mysqli_fetch_assoc($selectProduct);
                                    ?>

                                    <tr>
                                        <td>S-0<?php echo $row['saleID'] ?></td>
                                        <td><?php echo $client['fullName'] ?></td>
                                        <td><?php echo $product['proName'] ?></td>
                                        <td><?php echo $row['quantity'] ?></td>
                                        <td>$ <?php echo $product['price'] ?></td>
                                        <td>$ <?php echo $row['total_price'] ?></td>
                                        <td><?php echo $row['created_at'] ?></td>
                                        <td class="actions-col" style="text-align:right">
                                            <a class="btn ghost" style="background-color: #ef4444; color: white;"
                                                href="../configure/delete.php?saleID=<?php echo $row['saleID'] ?>">Erase</a>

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
                    <span>Showing All Records</span>
                </div>
            </section>
        </main>
    </div>

    <!-- Add Client (CSS-only modal) -->
    <section id="add-sale" class="modal" aria-labelledby="addTitle" role="dialog">
        <div class="modal-card">
            <div class="modal-header" name="add-sale">
                <h3 id="addTitle">Add Sale</h3>
                <a class="close" href="#!">×</a>
            </div>
            <form action="../configure/function.php" method="POST">
                <div class="form-grid">
                    <label>
                        <span>Client Name</span>
                        <select name="clientName">
                            <option value="" disabled selected>Client Name</option>
                            <?php
                            $selectClient = mysqli_query($conn, "SELECT * FROM client WHERE status='Active'");
                            while ($row = mysqli_fetch_assoc($selectClient)) {
                                $selected = $row['clientID'];

                                echo "<option value='$selected'>{$row['fullName']}</option>";
                            }
                            ?>
                        </select>
                    </label>

                    <label>
                        <span>Product Name</span>
                        <select name="product">
                            <option value="" disabled selected>Select Product</option>
                            <?php
                            $selectProduct = mysqli_query($conn, "SELECT * FROM products WHERE status = 'Available'");
                            while ($row = mysqli_fetch_assoc($selectProduct)) {
                                $selected = $row['productID'];
                                echo "<option value='$selected'>{$row['proName']}</option>";
                            }
                            ?>
                        </select>
                    </label>

                    <label>
                        <span>Quantity</span>
                        <input type="text" placeholder="e.g., 40 kgs" required name="formQuantity" />
                    </label>

                </div>
                <div class="modal-actions">
                    <a class="btn ghost" href="#!">Cancel</a>
                    <button class="btn" type="submit" name="saveSale">Add Sale</button>

                </div>
            </form>
        </div>
    </section>

</body>

</html>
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
                <a class="active" href="clients.php">Clients</a>
                <a href="sales.php">Sales</a>
            </nav>
            <div class="grow"></div>
            <a class="signout" href="../configure/logout.php">Sign out</a>
        </aside>

        <!-- Main content -->
        <main class="content">
            <div class="topbar">
                <div class="page-title">Clients</div>
                <div class="actions">
                    
                    <a class="btn" href="#add-client">+ Add Client</a>
                </div>
            </div>

            <section class="table-card">
                <div class="table-header">
                    <strong>Clients List</strong>
                    <span style="color:var(--muted);font-size:14px"></span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>

                            <tr>
                                <th>Full Name</th>
                                <th>Client Email</th>
                                <th>Telephone</th>
                                <th>created_at</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <?php

                        $select = mysqli_query($conn, "SELECT * FROM client ORDER BY created_at DESC");
                        if (mysqli_num_rows($select) > 0) {
                            while ($row = mysqli_fetch_array($select)) {
                                ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $row['fullName'] ?></td>
                                        <td><?php echo $row['clientEmail'] ?></td>
                                        <td><?php echo $row['telephone'] ?></td>
                                        <td><?php echo $row['created_at'] ?></td>
                                        <td><span class="badge active"><?php echo $row['status'] ?></span></td>
                                        <td class="actions-col" style="text-align:right;">
                                            <a class="btn ghost" style="background-color: #ef4444; color: white;"
                                                href="../configure/delete.php?clientID=<?php echo $row['clientID'] ?>">Erase</a>
                                            <a class="btn" style="color: white;"
                                                href="client-update.php?clientID=<?php echo $row['clientID'] ?>">Edit</a>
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
    <section id="add-client" class="modal" aria-labelledby="addTitle" role="dialog">
        <div class="modal-card">
            <div class="modal-header" name="add-client">
                <h3 id="addTitle">Add Client</h3>
                <a class="close" href="#!">×</a>
            </div>
            <form action="../configure/function.php" method="POST">
                <div class="form-grid">
                    <label>
                        <span>Full Name</span>
                        <input type="text" placeholder="e.g., Alex Kamanzi" required name="fullName" />
                    </label>
                    <label>
                        <span>Client Email</span>
                        <input type="email" placeholder="sample@example.com" required name="clientEmail" />
                    </label>
                    <label>
                        <span>Telephone</span>
                        <input type="text" placeholder="e.g., 0785433" required name="telephone" />
                    </label>

                    <label>
                        <span>Status</span>
                        <select name="status">
                            <option value="" disabled selected> Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </label>
                </div>
                <div class="modal-actions">
                    <a class="btn ghost" href="#!">Cancel</a>
                    <button class="btn" type="submit" name="save">Save</button>

                </div>
            </form>
        </div>
    </section>

</body>

</html>
<?php

require '../configure/function.php';
session_start();
if (!isset($_SESSION['userID'])) {
  header("Location: ../testing/index1.php");
  exit();
}

# Get counts for dashboard stats
$client = mysqli_query($conn, "SELECT COUNT(clientID)  FROM client");
$clientCount = mysqli_fetch_array($client)[0];

$product = mysqli_query($conn, "SELECT COUNT(productID)  FROM products");
$productCount = mysqli_fetch_array($product)[0];

$sales = mysqli_query($conn, "SELECT COUNT(saleID)  FROM sales");
$salesCount = mysqli_fetch_array($sales)[0];

$totalSales = mysqli_query($conn, "SELECT SUM(total_price) AS price FROM sales");
$row = mysqli_fetch_array($totalSales);
$revenue = $row['price'];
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
    max-height: 300px;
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
        <a class="active" href="#">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="clients.php">Clients</a>
        <a href="sales.php">Sales</a>
      </nav>
      <div class="grow"></div>
      <a class="signout" href="../configure/logout.php">Sign out</a>
    </aside>

    <!-- Main content -->
    <main class="content">
      <div class="topbar">
        <div class="page-title">Clients Management System</div>
        <div class="actions">
         
        </div>
      </div>

      <section class="stats">
        <div class="card">
          <div class="stat-label">Total Products</div>
          <div class="stat-value"><?php echo $productCount; ?></div>
        </div>
        <div class="card">
          <div class="stat-label">Total Clients</div>
          <div class="stat-value"><?php echo $clientCount; ?></div>
        </div>
        <div class="card">
          <div class="stat-label">Total Sales</div>
          <div class="stat-value"><?php echo $salesCount; ?></div>
        </div>
        <div class="card">
          <div class="stat-label">Total Income</div>
          <div class="stat-value">$ <?php echo $revenue; ?></div>
        </div>
      </section>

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

              </tr>
            </thead>
            <?php

            $select = mysqli_query($conn, "SELECT * FROM client ORDER BY created_at DESC LIMIT 4");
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
          <span>Showing only 1-4</span>
        </div>
      </section>
    </main>
  </div>

</body>

</html>
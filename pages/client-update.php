<?php
require '../configure/function.php';
// $id = "";
// $name = "";
// $email = "";
// $telephone = "";
// $status = "";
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
        <a href="products.php">Products</a>
        <a class="active" href="clients.php">Clients</a>
        <a href="sales.php">Sales</a>
      </nav>
      <div class="grow"></div>
      <a class="signout" href="#">Sign out</a>
    </aside>

    <!-- Main content -->
    <main class="content">
      <div class="topbar">
        <div class="page-title">Edit Clients</div>
        <div class="actions">
        </div>
      </div>

      <section>

        <form action="" method="POST">
          <?php

          $id = $_GET['clientID'];
          $select = mysqli_query($conn, "SELECT * FROM client WHERE clientID='$id'");
          $row = mysqli_fetch_assoc($select);
          $name = $row['fullName'];
          $email = $row['clientEmail'];
          $telephone = $row['telephone'];
          $status = $row['status'];

          ?>
          <div class="form-grid">
            <input type="hidden" name="clientID" value="<?php echo $id; ?>">
            <label>
              <span>Full Name</span>
              <input type="text" placeholder="e.g., Alex Kamanzi" required name="fullName"
                value="<?php echo $name; ?>" />
            </label>

            <label>
              <span>Client Email</span>
              <input type="email" placeholder="sample@example.com" required name="clientEmail"
                value="<?php echo $email; ?>" />
            </label>
            <label>
              <span>Telephone</span>
              <input type="text" placeholder="e.g., 0785433" required name="telephone"
                value="<?php echo $telephone; ?>" />
            </label>

            <label>
              <span>Status</span>
              <select name="status">
                <option <?php if ($status == "Active")
                  echo "selected"; ?>>Active</option>
                <option <?php if ($status == "Inactive")
                  echo "selected"; ?>>Inactive</option>
              </select>
            </label>
          </div>
          <div class="modal-actions">
            <a class="btn ghost" href="clients.php">Cancel</a>
            <button class="btn" type="submit" name="update">Update</button>

          </div>
        </form>
      </section>

    </main>
  </div>
</body>

</html>

<?php

if (isset($_POST['update'])) {
  $id = $_POST['clientID'];
  $name = $_POST['fullName'];
  $email = $_POST['clientEmail'];
  $telephone = $_POST['telephone'];
  $created_at = date('y-m-d H:i:s');
  $status = $_POST['status'];

  $update = mysqli_query($conn, "UPDATE client SET fullName='$name', clientEmail='$email', telephone='$telephone', status='$status', created_at='$created_at' WHERE clientID='$id'");
  if ($update) {
    header('location: clients.php');
  } else {
    echo "<script>alert('Failed To Update');</script>";
    echo "<script>window.location.href='client-update.php';</script>";
  }
}
?>
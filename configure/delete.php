<?php
require 'config.php';

if (isset($_GET['clientID'])) {
    $id = $_GET['clientID'];
    $delete = mysqli_query(mysql: $conn, query: "DELETE FROM client WHERE clientID='$id'");
    if ($delete) {
        echo "<script>window.location.href='../pages/clients.php'</script>";
    } else {
        echo "<script>alert('Failed To Delete');</script>";
        echo "<script>window.location.href='../pages/client.php'</script>";
    }
} 
if (isset($_GET['productID'])) {
    $id = $_GET['productID'];
    $delete = mysqli_query(mysql: $conn, query: "DELETE FROM products WHERE productID='$id'");
    if ($delete) {
        echo "<script>window.location.href='../pages/products.php'</script>";
    } else {
        echo "<script>alert('Failed To Delete');</script>";
        echo "<script>window.location.href='../pages/products.php'</script>";
    }
}

if (isset($_GET['saleID'])) {
    $id = $_GET['saleID'];
    $saleDelete = mysqli_query($conn, "DELETE FROM sales WHERE saleID = '$id'");
    if ($saleDelete) {
        echo "<script>window.location.href='../pages/sales.php'</script>";
    } else {
        echo "<script>alert('Failed To Delete');</script>";
        echo "<script>window.location.href='../pages/sales.php'</script>";
    }
}

?>
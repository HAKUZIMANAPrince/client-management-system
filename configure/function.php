<?php

require 'config.php';

# User Regitration function

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $created_at = date('y-m-d H:i:s');

    $insert = mysqli_query(mysql: $conn, query: "INSERT INTO users(name, email, password, created_at) 
                                                VALUES('$name', '$email', '$password', '$created_at')");
    if ($insert) {
        header('location: ../testing/index.php');
    } else {
        echo "<script>alert('Registration Failed');</script>";
        echo "<script>window.location.href='../index.php';</script>";
    }

}



# SAVING PRODUCTS

if (isset($_POST['saveProduct'])) {
    $name = $_POST['proName'];
    $quantity = $_POST['quantity'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $created_at = date('y-m-d H:i:s');
    $addproduct = mysqli_query(mysql: $conn, query: "INSERT INTO products(productID, proName, quantity, type, price, status, created_at) VALUES ('','$name','$quantity','$type','$price','$status','$created_at')");
    if ($addproduct) {
        echo "<script>window.location.href='../pages/products.php'</script>";
    } else {
        echo "<script>alert('Failed To Save');</script>";
        echo "<script>window.location.href='../pages/products.php';</script>";
    }
}


# SAVING CLIENTS

if (isset($_POST['save'])) {
    $name = $_POST['fullName'];
    $email = $_POST['clientEmail'];
    $telephone = $_POST['telephone'];
    $created_at = date('y-m-d H:i:s');
    $status = $_POST['status'];
    $addclient = mysqli_query(mysql: $conn, query: "INSERT INTO client(clientID, fullName, clientEmail, telephone, created_at, status) VALUES ('','$name','$email','$telephone','$created_at','$status')");
    if ($addclient) {
        echo "<script>window.location.href='../pages/clients.php'</script>";
    } else {
        echo "<script>alert('Failed To Save');</script>";
        echo "<script>window.location.href='../pages/client.php';</script>";
    }
}




# Sales registrtion

if (isset($_POST['saveSale'])) {
    $prod_id = $_POST[''];
    $clientName = $_POST['clientName'];
    $product = $_POST['product'];
    $quantity = $_POST['formQuantity'];
    $created_at = date('y-m-d H:i:s');


    $prodSelect = mysqli_query($conn, "SELECT * from products WHERE productID='$product'");
    if (mysqli_num_rows($prodSelect) > 0) {
        $prod = mysqli_fetch_array($prodSelect);
        $productID = $prod['productID'];

        $price = $prod['price'];
        $total = $price * $quantity;
        $prodQty = $prod['quantity'];
        if ($quantity <= $prodQty) {
            $prodQty -= $quantity;
            $updateProduct = mysqli_query($conn, "UPDATE products SET 
                            quantity = '$prodQty' WHERE productID='$productID'");

            $addsale = mysqli_query($conn, "INSERT INTO sales 
                                            VALUES ('','$clientName','$product','$quantity','$total','$created_at')");
            if ($addsale) {
                header('location: ../pages/sales.php');
            }
        }else {
            echo "<script>alert('Failed To To Add Sale. Please make sure that you have 
            enough quantity for that product and try again!!!!');</script>";
            echo "<script>window.location.href='../pages/products.php';</script>";
        }

    }

}


?>
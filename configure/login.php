<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' LIMIT 1");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        $userPassword = $user['password'];

        // Verify password
        if ($userPassword == $password) {
            // Store user info in session
            $_SESSION['userID'] = $user['userID'];
            $_SESSION['email'] = $user['email'];

            header("Location: ../pages/dashboard.php");
            exit();
        } else {
            echo "<script>alert('❌ Wrong password!');</script>";
            echo "<script>window.location.href='../index.php';</script>";
        }
    } else {
        echo "<script>alert('❌ No user found with that email!');</script>";
        echo "<script>window.location.href='../index.php';</script>";
    }
}
?>

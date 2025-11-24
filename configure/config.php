<?php

// Database connection

$conn = new mysqli(hostname: 'localhost', username: 'root', password: '', database: 'clients');
if (!$conn) {
    echo "<script>alert('Connection Failed');</script>";
}

?>
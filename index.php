<?php

require 'configure/function.php';
session_start();
if (isset($_SESSION['userID'])) {
  header("Location: pages/dashboard.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="style/style.css">
  <title>Login & Register</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #eef3f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      width: 40%;
    }

    h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #333;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #0073b1;
      border: none;
      color: white;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #005582;
    }

    .form-toggle {
      text-align: center;
      margin-top: 15px;
    }

    .form-toggle a {
      color: #0073b1;
      text-decoration: none;
    }
  </style>
</head>

<body>
  

  <div class="form-container" id="loginForm" style="width: 40%">
    
    <form action="configure/login.php" method="POST" >
      <div class="logo" style=";">
        <span>📝</span> 
      
      <h2>Client Management System</h2>
      </div>
      <input type="email" name="email" placeholder="Email to login" required />
      <input type="password" name="password" placeholder="Password" required />
      <button name="login">Login</button>
    </form>
    <div class="form-toggle">
      <p>New here? <a href="#" onclick="toggleForms()">Register</a></p>
    </div>
  </div>
  
    <div class="form-container" id="registerForm" style="display:none; ">
      <form action="configure/function.php" method="POST">
      <div class="logo" style=";">
        <span>📝</span> 
      <h2>Client Management System</h2>
      </div>
      <input type="text" name="name" placeholder="Full Name" required />
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Create Password" required />
      <button type="submit" name="register">Register</button>
      <div class="form-toggle">
        <p>Already have an account? <a href="#" onclick="toggleForms()">Sign In</a></p>
      </div>
      </form>
    </div>
  
  <script>
    function toggleForms() {
      const login = document.getElementById('loginForm');
      const register = document.getElementById('registerForm');
      login.style.display = login.style.display === 'none' ? 'block' : 'none';
      register.style.display = register.style.display === 'none' ? 'block' : 'none';
    }
  </script>
</body>

</html>
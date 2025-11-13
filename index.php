<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Job Portal - Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      margin: 0;
      padding: 0;
      background-color: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
      text-align: center;
    }
    header {
      background-color: #ffffff;
      padding: 20px;
      width: 100%;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      position: absolute;
      top: 0;
      left: 0;
    }
    header h1 {
      margin: 0;
      color: #333;
    }
    .content {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      max-width: 600px;
    }
    .content h2 {
      color: #4CAF50;
      margin-bottom: 16px;
    }
    .content p {
      color: #555;
      margin-bottom: 30px;
    }
    .btn {
      display: inline-block;
      margin: 10px;
      padding: 12px 24px;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-size: 16px;
      transition: background-color 0.3s ease;
    }
    .btn:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <header>
    <h1>Online Job Portal</h1>
  </header>
  <div class="content">
    <h2>Welcome to Our Job Portal</h2>
    <p>Find your dream job or hire top talent. Our portal connects job seekers with employers quickly and easily.</p>
    <a href="login.html" class="btn">Login</a>
    <a href="register.html" class="btn">Register</a>
  </div>
</body>
</html>

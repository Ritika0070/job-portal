<?php
session_start();
include('config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

// Optional: fallback role
$role = $user['role'] ?? 'candidate';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Job Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      margin: 0;
      padding: 0;
      background: #f0f4f8;
    }
    header {
      background-color: #ffffff;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      margin: 0;
      color: #333;
    }
    .logout-btn {
      background-color: #e74c3c;
      color: #fff;
      padding: 10px 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      font-size: 14px;
      transition: background-color 0.3s ease;
    }
    .logout-btn:hover {
      background-color: #c0392b;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    h2 {
      color: #4CAF50;
      margin-bottom: 20px;
    }
    .options {
      margin-top: 30px;
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .card {
      flex: 1 1 250px;
      padding: 20px;
      background: #f9f9f9;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      text-align: center;
      transition: 0.3s ease;
    }
    .card:hover {
      background: #f1f1f1;
    }
    .card a {
      text-decoration: none;
      color: #4CAF50;
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Dashboard</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
  </header>
  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
    <p>You are logged in as a <strong><?php echo ucfirst($role); ?></strong>.</p>

    <div class="options">
      <?php if ($role === 'employer') { ?>
        <div class="card">
          <h3>Post a Job</h3>
          <a href="post_job.html">Go to Post Job</a>
        </div>
        <div class="card">
          <h3>View Applications</h3>
          <a href="applications.php">View Applications</a>
        </div>
      <?php } else if ($role === 'candidate') { ?>
        <div class="card">
          <h3>Browse Jobs</h3>
          <a href="browse_jobs.php">See Available Jobs</a>
        </div>
      <?php } ?>
    </div>
  </div>
</body>
</html>

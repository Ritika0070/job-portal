<?php
session_start();
include('config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}

$user_id = $_SESSION['user_id'];

// Check if user is employer
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);
if ($user['role'] !== 'employer') {
  echo "Access denied.";
  exit();
}

// Handle job post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $company = mysqli_real_escape_string($conn, $_POST['company']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);

  $query = "INSERT INTO jobs (title, company, description, posted_by, created_at)
            VALUES ('$title', '$company', '$description', '$user_id', NOW())";

  mysqli_query($conn, $query);

  echo "<script>alert('Job posted successfully!'); window.location='dashboard.php';</script>";
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Job</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
    body { margin: 0; padding: 0; background: #f0f4f8; }
    header {
      background-color: #fff;
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    header h1 { margin: 0; }
    header a {
      background-color: #4CAF50;
      color: white;
      padding: 10px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      margin-left: 10px;
    }
    .logout-btn { background-color: #e74c3c; }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    h2 { color: #4CAF50; }
    form { margin-top: 20px; }
    input, textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    textarea {
      resize: vertical;
      height: 150px;
    }
    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s ease;
    }
    input[type="submit"]:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <header>
    <h1>Post a Job</h1>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <div class="container">
    <h2>Create New Job</h2>
    <form action="post_job.php" method="POST">
      <input type="text" name="title" placeholder="Job Title" required>
      <input type="text" name="company" placeholder="Company Name" required>
      <textarea name="description" placeholder="Job Description" required></textarea>
      <input type="submit" value="Post Job">
    </form>
  </div>
</body>
</html>

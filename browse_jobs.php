<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}

$jobs = mysqli_query($conn, "SELECT * FROM jobs ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Browse Jobs</title>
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
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    h2 { color: #4CAF50; }
    .job {
      border-bottom: 1px solid #ddd;
      padding: 20px 0;
    }
    .job:last-child { border-bottom: none; }
    .job h3 { margin: 0; }
    .job p { margin: 5px 0 10px; }
    .apply-btn {
      background-color: #4CAF50;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <header>
    <h1>Browse Jobs</h1>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <div class="container">
    <h2>Available Jobs</h2>
    <?php while ($job = mysqli_fetch_assoc($jobs)) { ?>
      <div class="job">
        <h3><?= htmlspecialchars($job['title']) ?></h3>
        <p><strong>Company:</strong> <?= htmlspecialchars($job['company']) ?></p>
        <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
        <a class="apply-btn" href="apply.php?job_id=<?= $job['id'] ?>">Apply</a>
      </div>
    <?php } ?>
  </div>
</body>
</html>

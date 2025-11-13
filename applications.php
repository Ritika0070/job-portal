<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}

$user_id = $_SESSION['user_id'];

$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);
if ($user['role'] !== 'employer') {
  echo "Access denied.";
  exit();
}

$query = "
  SELECT a.*, j.title AS job_title 
  FROM applications a 
  JOIN jobs j ON a.job_id = j.id 
  WHERE j.posted_by = '$user_id'
  ORDER BY a.applied_at DESC
";
$applications = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Applications</title>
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
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table th, table td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: left;
    }
    table th { background-color: #f7f7f7; color: #333; }
    .resume-link {
      color: #4CAF50;
      font-weight: bold;
      text-decoration: none;
    }
    .resume-link:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <header>
    <h1>Applications</h1>
    <div>
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <div class="container">
    <h2>Applications for Your Posted Jobs</h2>
    <?php if (mysqli_num_rows($applications) > 0): ?>
      <table>
        <tr>
          <th>Job Title</th>
          <th>Name</th>
          <th>Email</th>
          <th>Resume</th>
          <th>Applied At</th>
        </tr>
        <?php while ($app = mysqli_fetch_assoc($applications)) { ?>
          <tr>
            <td><?= htmlspecialchars($app['job_title']) ?></td>
            <td><?= htmlspecialchars($app['name']) ?></td>
            <td><?= htmlspecialchars($app['email']) ?></td>
            <td><a class="resume-link" href="uploads/<?= htmlspecialchars($app['resume']) ?>" target="_blank">Download</a></td>
            <td><?= htmlspecialchars($app['applied_at']) ?></td>
          </tr>
        <?php } ?>
      </table>
    <?php else: ?>
      <p>No applications found.</p>
    <?php endif; ?>
  </div>
</body>
</html>

<?php
session_start();
include('config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $job_id = $_POST['job_id'];
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $user_id = $_SESSION['user_id'];

  // Handle resume upload
  $resume = $_FILES['resume'];
  $resume_name = time() . "_" . basename($resume['name']);
  $target_dir = "uploads/";
  $target_file = $target_dir . $resume_name;
  move_uploaded_file($resume['tmp_name'], $target_file);

  // Save to DB
  $query = "INSERT INTO applications (job_id, user_id, name, email, resume)
            VALUES ('$job_id', '$user_id', '$name', '$email', '$resume_name')";
  mysqli_query($conn, $query);

  echo "<script>alert('Application submitted successfully!'); window.location='browse_jobs.php';</script>";
  exit();
}

// Fetch job info
if (isset($_GET['job_id'])) {
  $job_id = $_GET['job_id'];
  $job = mysqli_query($conn, "SELECT * FROM jobs WHERE id='$job_id'");
  $job_data = mysqli_fetch_assoc($job);
} else {
  echo "Job not found.";
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Job</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
    }
    body {
      margin: 0;
      padding: 0;
      background: #f0f4f8;
    }
    header {
      background: #fff;
      padding: 20px;
      display: flex;
      justify-content: space-between;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    header h1 {
      margin: 0;
    }
    .logout-btn {
      background-color: #e74c3c;
      color: white;
      padding: 10px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    h2 {
      color: #4CAF50;
    }
    form {
      margin-top: 20px;
    }
    input, textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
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
    <h1>Apply Job</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
  </header>
  <div class="container">
    <h2><?php echo htmlspecialchars($job_data['title']); ?></h2>
    <p><strong>Company:</strong> <?php echo htmlspecialchars($job_data['company']); ?></p>
    <p><?php echo nl2br(htmlspecialchars($job_data['description'])); ?></p>

    <form action="apply.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="job_id" value="<?php echo $job_data['id']; ?>">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <label>Upload Resume (PDF, DOC):</label>
      <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
      <input type="submit" value="Submit Application">
    </form>
  </div>
</body>
</html>

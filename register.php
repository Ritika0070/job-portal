<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name     = trim($_POST['name']);
  $email    = trim($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $role     = $_POST['role'];

  // Check if email already exists
  $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "Email already registered.";
    exit;
  }

  // Insert new user
  $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $password, $role);

  if ($stmt->execute()) {
    header("Location: login.html");
    exit;
  } else {
    echo "Registration failed. Try again.";
  }
}
?>

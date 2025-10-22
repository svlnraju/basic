<?php
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<script>alert('Username already exists!'); window.history.back();</script>";
} else {
  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
  $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registration successful! You can now login.'); window.location='index.html';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}

$conn->close();
?>
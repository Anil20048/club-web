<?php
session_start();
$conn = new mysqli("localhost", "root", "", "club_website");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['register'])) {
  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO users (fullname, email, phone, password) 
          VALUES ('$fullname', '$email', '$phone', '$password')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registered Successfully!'); window.location.href='booking.php';</script>";
  } else {
    echo "<script>alert('Email already exists!'); window.location.href='booking.php';</script>";
  }
}
if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user;
      header("Location: booking.php");
      exit();
    } else {
      echo "<script>alert('Invalid password'); window.location.href='booking.php';</script>";
    }
  } else {
    echo "<script>alert('User not found'); window.location.href='bookinh.php';</script>";
  }
}
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: booking.php");
  exit();
}
?>

<?php
session_start();
$conn = new mysqli("localhost", "root", "", "club_website");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }


if (isset($_POST['register'])) {
  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $check = $conn->query("SELECT * FROM users WHERE email='$email'");
  if ($check->num_rows > 0) {
    echo "<script>alert('Email already exists!');history.back();</script>";
  } else {
    $conn->query("INSERT INTO users (fullname, email, phone, password) VALUES ('$fullname', '$email', '$phone', '$password')");
    echo "<script>alert('Registration successful. Please login.');history.back();</script>";
  }
}


if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $result = $conn->query("SELECT * FROM users WHERE email='$email'");
  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user;
      header("Location: home.php");
      exit();
    } else {
      echo "<script>alert('Incorrect password!');history.back();</script>";
    }
  } else {
    echo "<script>alert('User not found!');history.back();</script>";
  }
}


if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: home.php");
}
?>

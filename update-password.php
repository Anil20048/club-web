<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "club_website";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Register
if (isset($_POST['register'])) {
  $fullname = $conn->real_escape_string($_POST['fullname']);
  $email    = $conn->real_escape_string($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $token    = md5(rand());

  $check = $conn->query("SELECT * FROM `club-user` WHERE email='$email'");
  if ($check->num_rows > 0) {
    echo "<script>alert('Email already exists!');</script>";
  } else {
    $conn->query("INSERT INTO `club-user` (fullname, email, password, status, token) VALUES ('$fullname', '$email', '$password', 'pending', '$token')");

    $mail = new PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host       = 'smtp.gmail.com';
      $mail->SMTPAuth   = true;
      $mail->Username   = 'yadav962140@gmail.com';  // your gmail
      $mail->Password   = 'rvyx fmmu jtjz qrns';    // your app password
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port       = 587;

      $mail->setFrom('yadav962140@gmail.com', 'Club Website');
      $mail->addAddress($email, $fullname);

      $mail->isHTML(true);
      $mail->Subject = 'Verify Your Email';

      $link = "http://localhost/club-project/login_register.php?verify=$token";
      $mail->Body = "Hi $fullname,<br><br>Click below to verify your email:<br><a href='$link'>Verify Now</a>";

      $mail->send();
      echo "<script>alert('Registration successful. Check your email to verify.');</script>";
    } catch (Exception $e) {
      echo "Mailer Error: {$mail->ErrorInfo}";
    }
  }
}

// Email Verify
if (isset($_GET['verify'])) {
  $token = $_GET['verify'];
  $checkToken = $conn->query("SELECT * FROM `club-user` WHERE token='$token'");
  if ($checkToken->num_rows > 0) {
    $conn->query("UPDATE `club-user` SET status='verified', token=NULL WHERE token='$token'");
    echo "<script>alert('Email verified successfully! You can now login.'); window.location='login_register.php';</script>";
  } else {
    echo "<script>alert('Invalid or expired link.');</script>";
  }
}

// Login
if (isset($_POST['login'])) {
  $email    = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];

  $result = $conn->query("SELECT * FROM `club-user` WHERE email='$email'");
  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if ($user['status'] != 'verified') {
      echo "<script>alert('Please verify your email first.');</script>";
    } elseif (password_verify($password, $user['password'])) {
      $_SESSION['user']     = $user;
      $_SESSION['fullname'] = $user['fullname'];
      $_SESSION['phone']    = $user['phone'];
      $_SESSION['email']    = $user['email'];

      header("Location: dashboard.php");
      exit();
    } else {
      echo "<script>alert('Incorrect password.');</script>";
    }
  } else {
    echo "<script>alert('User not found.');</script>";
  }
}
?>

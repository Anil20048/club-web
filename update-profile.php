<?php
session_start();
include 'config.php';
if (!isset($_SESSION['email'])) {
  header("Location: login_register.php");
  exit();
}
$email = $_SESSION['email'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $phone    = trim($_POST['phone']);
  if (empty($fullname)) {
    echo "<script>alert('❌ Full name cannot be empty'); window.location='dashboard.php';</script>";
    exit();
  }
  $stmt = $conn->prepare("UPDATE `club-user` SET fullname = ?, phone = ? WHERE email = ?");
  $stmt->bind_param("sss", $fullname, $phone, $email);
  if ($stmt->execute()) {
    echo "<script>alert('✅ Profile updated successfully'); window.location='dashboard.php';</script>";
  } else {
    echo "<script>alert('❌ Failed to update profile'); window.location='dashboard.php';</script>";
  }
}
?>

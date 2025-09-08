<?php
$conn = new mysqli("localhost", "root", "", "club_website");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (isset($_GET['email'])) {
  $email = $_GET['email'];
  $result = $conn->query("UPDATE users SET status='verified' WHERE email='$email'");
  if ($result) {
    echo "<h2>Email Verified Successfully!</h2><a href='login_register.php'>Login Now</a>";
  } else {
    echo "<h2>Verification Failed!</h2>";
  }
}
?>

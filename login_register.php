<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$conn = new mysqli("localhost", "root", "", "club_website");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ==================== EMAIL VERIFICATION =====================
if (isset($_GET['verify'])) {
  $token = $_GET['verify'];
  $check = $conn->query("SELECT * FROM `club-user` WHERE verification_token='$token'");
  if ($check->num_rows > 0) {
    $conn->query("UPDATE `club-user` SET is_verified='verified', verification_token=NULL WHERE verification_token='$token'");
    echo "<script>alert('Email verified successfully! You can now login.'); window.location='login_register.php';</script>";
  } else {
    echo "<script>alert('Invalid or expired verification link.'); window.location='login_register.php';</script>";
  }
}

// ==================== REGISTRATION =====================
if (isset($_POST['register'])) {
  $fullname = $conn->real_escape_string($_POST['fullname']);
  $email    = $conn->real_escape_string($_POST['email']);
  $phone    = $conn->real_escape_string($_POST['phone']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $token    = md5(rand());

  $check = $conn->query("SELECT * FROM `club-user` WHERE email='$email'");
  if ($check->num_rows > 0) {
    echo "<script>alert('Email already exists!');</script>";
  } else {
    $conn->query("INSERT INTO `club-user` (fullname, email, phone, password, verification_token, is_verified) 
                  VALUES ('$fullname', '$email', '$phone', '$password', '$token', 'pending')");

    $mail = new PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host       = 'smtp.gmail.com';
      $mail->SMTPAuth   = true;
      $mail->Username   = 'yadav962140@gmail.com'; 
      $mail->Password   = 'rvyx fmmu jtjz qrns';   
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port       = 587;

      $mail->setFrom('yadav962140@gmail.com', 'Midnight Club');
      $mail->addAddress($email, $fullname);
      $mail->isHTML(true);
      $mail->Subject = 'Verify Your Email';

      $verifyURL = "http://localhost/club-project/login_register.php?verify=$token";
      $mail->Body = "Hi <b>$fullname</b>,<br><br>Please verify your email:<br><a href='$verifyURL'>Verify Now</a>";

      $mail->send();
      echo "<script>alert('Registration successful! Please check your email to verify.');</script>";
    } catch (Exception $e) {
      echo "Mailer Error: {$mail->ErrorInfo}";
    }
  }
}

// ==================== LOGIN =====================
if (isset($_POST['login'])) {
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];

  $res = $conn->query("SELECT * FROM `club-user` WHERE email='$email'");
  if ($res->num_rows > 0) {
    $user = $res->fetch_assoc();
    if ($user['is_verified'] != 'verified') {
      echo "<script>alert('Please verify your email first.');</script>";
    } elseif (password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user;
      $_SESSION['fullname'] = $user['fullname'];
      $_SESSION['email'] = $user['email'];
      $_SESSION['phone'] = $user['phone'];
      header("Location: home.php");
      exit();
    } else {
      echo "<script>alert('Incorrect password.');</script>";
    }
  } else {
    echo "<script>alert('User not found.');</script>";
  }
}
?>

<!-- ================== FRONTEND HTML ================== -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Club Login & Register</title>
  <style>
    body {
    margin: 0; 
    padding: 0; 
    font-family: sans-serif; 
    background: linear-gradient(135deg, #667eea, #764ba2); 
    height: 100vh; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
  }
    .form-box { 
      position: relative; 
      background: #fff; 
      padding: 30px; 
      border-radius: 10px; 
      box-shadow: 0 8px 20px rgba(0,0,0,0.3); 
      max-width: 350px; 
      width: 100%; 
      text-align: center; 
    }
    .form-box h2 { 
      margin-bottom: 20px; 
      color: #333; 
    }
    .form-box input {
       width: 90%; 
       padding: 12px; 
       margin: 10px 0; 
       border: 1px solid #ccc; 
       border-radius: 5px; 
      }
    .form-box button { 
      width: 95%; 
      padding: 12px;
       background: #667eea; 
       color: #fff; 
       border: none; 
       border-radius: 5px; 
       font-weight: bold; 
       cursor: pointer; 
      }
    .form-box button:hover { 
      background: #556cd6; 
    }
    .form-box a { 
      display: block; 
      margin-top: 12px; 
      color: #667eea; 
      text-decoration: none; 
    }
    .form-box a:hover { 
      text-decoration: underline; 
    }
    .close-btn { 
      position: absolute; 
      top: 10px; 
      right: 20px; 
      font-size: 28px; 
      color: #999; 
      cursor: pointer; 
      font-weight: bold; 
    }
    .close-btn:hover {
       color: #ff3333; 
      }
     /* ✅ Responsive Design */
@media (max-width: 480px) {
  .form-box {
    padding: 20px 15px;
    max-width: 90%;
  }

  .form-box h2 {
    font-size: 20px;
  }

  .form-box input,
  .form-box button {
    font-size: 14px;
    padding: 10px;
  }

  .form-box a {
    font-size: 13px;
  }

  .close-btn {
    font-size: 24px;
    top: 8px;
    right: 15px;
  }
}
  </style>
</head>
<body>

<div class="form-box" id="loginBox">
  <span class="close-btn" onclick="window.location='home.php'">&times;</span>
  <h2>Login</h2>
  <form method="POST">
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="password" name="password" placeholder="Your Password" required>
    <button type="submit" name="login">Login</button>
  </form>
  <a href="#" onclick="showRegister()">New user? Register here</a>
</div>

<div class="form-box" id="registerBox" style="display:none;">
  <span class="close-btn" onclick="window.location='home.php'">&times;</span>
  <h2>Register</h2>
  <form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
  </form>
  <a href="#" onclick="showLogin()">Already registered? Login here</a>
</div>

<script>
function showRegister() {
  document.getElementById('loginBox').style.display = 'none';
  document.getElementById('registerBox').style.display = 'block';
}
function showLogin() {
  document.getElementById('loginBox').style.display = 'block';
  document.getElementById('registerBox').style.display = 'none';
}
</script>

</body>
</html>

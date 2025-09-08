<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login_register.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch latest user details
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $_SESSION['user'] = $user; // latest session data
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['phone'] = $user['phone'];
} else {
    echo "<script>alert('User not found.'); window.location='login_register.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <style>
    .form-card { padding: 30px; background: #f9f9f9; width: 400px; margin: 50px auto; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input[type="text"], input[type="email"], input[type="tel"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
    .save-btn { background: #3399cc; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    .save-btn:hover { background: #258cbf; }
  </style>
</head>
<body>

<div class="form-card">
  <h2>Profile Settings</h2>
  <form action="update-profile.php" method="POST">
    <div class="form-group">
      <label>Name</label>
      <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" value="<?php echo $user['email']; ?>" disabled>
    </div>
    <div class="form-group">
      <label>Phone</label>
      <input type="tel" name="phone" value="<?php echo $user['phone']; ?>">
    </div>
    <button type="submit" class="save-btn">Save</button>
  </form>
</div>

</body>
</html>

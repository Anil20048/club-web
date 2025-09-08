<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login_register.php");
    exit();
}

$email = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);

    $sql = "UPDATE users SET fullname='$fullname', phone='$phone' WHERE email='$email'";
    if ($conn->query($sql)) {
        echo "<script>alert('Profile updated successfully'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating profile'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Profile Settings</title>
    <link rel="stylesheet" href="my-booking.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>

<body>
    <button class="menu-toggle" id="menuToggle">☰</button>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Menu</h2>
            </div>
            <ul class="sidebar-links">
                <li><a href="update-profile.php" class="active">Profile Settings</a></li>
                <li><a href="update-password.php">Update Password</a></li>
                <li><a href="my-booking.php">My Booking</a></li>
                <li><a href="logout.php">Sign Out</a></li>
            </ul>
        </aside>
        <div class="overlay" id="sidebarOverlay"></div>

        <main class="main-content">
            <div class="form-card">
                <h2>Profile Settings</h2>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="message" style="color: #0f0; text-align: center;">
                        <?= $_SESSION['message']; unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullName" value="<?= htmlspecialchars($user['name']) ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" />
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" value="<?= htmlspecialchars($user['dob'] ?? '') ?>" />
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Country</label>
                        <input type="text" name="country" value="<?= htmlspecialchars($user['country'] ?? '') ?>" />
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>" />
                    </div>
                    <div class="actions">
                        <button type="submit" class="save-btn">Save</button>
                        <a href="dashboard.php" class="cancel-btn">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
      const menuToggle = document.getElementById('menuToggle');
      const sidebar = document.querySelector('.sidebar');
      const overlay = document.getElementById('sidebarOverlay');

      menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
      });

      overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
      });
    </script>
</body>
</html>
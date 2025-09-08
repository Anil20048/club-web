<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Club Website</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: sans-serif;
      margin-top: 20px;
    }

    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #222;
      padding: 12px 20px;
      color: #fff;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 9999;
      height: 77px;
    }

    .logo img {
      width: 100px;
      height: auto;
    }

    .navbar {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .navbar a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
    }

    .navbar a:hover {
      color: #f90;
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .account-btn,
    .user-btn {
      background: #f90;
      color: #000;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
    }

    .account-btn:hover,
    .user-btn:hover {
      background: #ffa833;
    }

    .user-dropdown {
      display: none;
      position: absolute;
      top: 60px;
      right: 30px;
      background: #333;
      color: #fff;
      border-radius: 5px;
      overflow: hidden;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
      z-index: 10000;
    }

    .user-dropdown a {
      display: block;
      padding: 10px 15px;
      color: #fff;
      text-decoration: none;
    }

    .user-dropdown a:hover {
      background: #444;
    }

    .menu-icon {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }

    .menu-icon span {
      height: 3px;
      width: 25px;
      background: #fff;
      border-radius: 2px;
    }

    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        position: fixed;
        top: 70px;
        right: -250px;
        width: 200px;
        height: 44vh;
        background: #222;
        padding: 20px;
        gap: 20px;
        transition: right 0.3s ease;
        z-index: 999;
      }

      .navbar.active {
        right: 0;
      }

      .menu-icon {
        display: flex;
      }

      .header-right {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 10px;
      }
    }
  </style>
</head>

<body>

  <header class="main-header">
    <div class="logo">
      <img src="./img/club_01.png" alt="Logo">
    </div>

    <nav class="navbar" id="navbar">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="events.php">Events</a>
      <a href="members.php">Members</a>
      <a href="gallery.php">Gallery</a>
      <a href="booking.php">Booking</a>
      <a href="contact.php">Contact</a>
    </nav>

    <div class="header-right">
<?php if (isset($_SESSION['user'])): ?>
  <div class="user-btn" onclick="toggleDropdown()">
    <?php echo $_SESSION['user']['fullname']; ?> ▼
  </div>
  <div class="user-dropdown" id="userDropdown">
    <a href="dashboard.php">Profile</a>
    <a href="auth_process.php?logout=true">Logout</a>
  </div>
<?php else: ?>
  <div class="account-btn" onclick="window.location='login_register.php'">Login / Register</div>
<?php endif; ?>


      <!-- Hamburger menu button moved here -->
      <div class="menu-icon" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>

  <script>
    function toggleMenu() {
      document.getElementById('navbar').classList.toggle('active');
    }

    function toggleDropdown() {
      const dropdown = document.getElementById('userDropdown');
      dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    window.onclick = function (e) {
      if (!e.target.matches('.user-btn')) {
        const dropdown = document.getElementById("userDropdown");
        if (dropdown && dropdown.style.display === "block") {
          dropdown.style.display = "none";
        }
      }
    }
  </script>

</body>

</html>
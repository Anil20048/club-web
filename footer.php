<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Club Footer</title>

  <!-- Font Awesome for Social Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .club-footer {
      background-color: #000000ff;
      color: #222;
      padding: 50px 20px 20px;
    }

    .footer-container {
      max-width: 1200px;
      margin: auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 40px;
    }

    .footer-box {
      flex: 1 1 220px;
    }

    .footer-logo-title {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 10px;
    }

    .footer-logo-title img {
      height: 50px;
    }

    .footer-logo-title h3 {
      margin: 0;
      font-size: 22px;
      color: #fff;
    }

    .footer-box p {
      color: #fff;
      font-size: 15px;
      line-height: 1.6;
    }

    .footer-box h4 {
      font-size: 17px;
      margin-bottom: 15px;
      color: #fff;
      margin-left: 20px;
   
    }

    .footer-box ul {
      list-style: none;
      padding: 0;
    margin-left: 30px;
    }

    .footer-box ul li {
      margin-bottom: 10px;
    }

    .footer-box ul li a {
      text-decoration: none;
      color: #fff;
      font-size: 15px;
      transition: color 0.3s;
    }

    .footer-box ul li a:hover {
      color: #ff6600;
    }

    .footer-box p strong {
      color: #fff;
      margin-right: 4px;
    }

    .social-icons {
      display: flex;
      gap: 15px;
      margin-top: 10px;
    }
    .social-icons a {
      color: #fff;
      font-size: 18px;
      transition: color 0.3s;
    }
    .social-icons a:hover {
      color: #ff6600;
    }
    .footer-bottom {
      text-align: center;
      border-top: 1px solid #ccc;
      margin-top: 40px;
      padding-top: 20px;
      color: #fff;
      font-size: 14px;
    }
    @media (max-width: 768px) {
      .footer-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }
      .footer-box {
         flex: 1 1 0px;
      }
      .footer-logo-title {
        justify-content: center;
      }
      .social-icons {
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <footer class="club-footer">
    <div class="footer-container">
      <!-- Logo and Title Box -->
      <div class="footer-box">
        <div class="footer-logo-title">
          <img src="./img/club_01.png" alt="Club Logo" />
          <h3>Midnight Club</h3>
        </div>
        <p>Midnight Club is your premier nightlife destination electrifying events, unforgettable memories, and a community like no other.</p>
      </div>

      <!-- Quick Links -->
      <div class="footer-box">
        <h4>QUICK LINKS</h4>
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="events.php">Events</a></li>
          <li><a href="gallery.php">Gallery</a></li>
          <li><a href="members.php">Members</a></li>
          <li><a href="booking.php">Booking</a></li>
          <!-- <li><a href="contact.php">Contact</a></li> -->
        </ul>
      </div>

      <!-- Contact -->
      <div class="footer-box">
        <h4>GET IN TOUCH</h4>
        <p><strong>Phone:</strong> +91 9876543210</p>
        <p><strong>Email:</strong> info@midnightclub.com</p>
        <p><strong>Address</strong>Sector 18, Noida, Uttar Pradesh</p>
      </div>

      <!-- Social Media -->
      <div class="footer-box">
        <h4>FOLLOW US</h4>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 Midnight Club. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>

<?php
// session_start();
include 'config.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['email'])) {
  header("Location: login_register.php");
  exit();
}

$email = $_SESSION['email'];
$message = "";

// ✅ FORM SUBMISSIONS HANDLING
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // 🔹 UPDATE PROFILE
  if (isset($_POST['update_profile'])) {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $stmt = $conn->prepare("UPDATE `club-user` SET fullname=?, phone=? WHERE email=?");
    if (!$stmt) {
      die("Prepare failed (profile update): " . $conn->error);
    }

    $stmt->bind_param("sss", $fullname, $phone, $email);
    $_SESSION['message'] = $stmt->execute() ? "✅ Profile updated successfully!" : "❌ Profile update failed.";
    $stmt->close();

    header("Location: dashboard.php?section=profile");
    exit();
  }

  // 🔹 UPDATE PASSWORD
  if (isset($_POST['update_password'])) {
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    $result = $conn->query("SELECT password FROM `club-user` WHERE email='$email'");
    if (!$result) {
      die("Password fetch error: " . $conn->error);
    }

    $user = $result->fetch_assoc();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
      $_SESSION['message'] = "❌ Current password is incorrect.";
    } elseif ($newPassword !== $confirmPassword) {
      $_SESSION['message'] = "❌ New passwords do not match.";
    } else {
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

      $stmt = $conn->prepare("UPDATE `club-user` SET password=? WHERE email=?");
      if (!$stmt) {
        die("Prepare failed (password update): " . $conn->error);
      }

      $stmt->bind_param("ss", $hashedPassword, $email);
      $_SESSION['message'] = $stmt->execute() ? "✅ Password updated successfully." : "❌ Password update failed.";
      $stmt->close();
    }

    header("Location: dashboard.php?section=password");
    exit();
  }

  // 🔹 ADD MEMBER
  if (isset($_POST['add_member'])) {
    $member_name = $conn->real_escape_string($_POST['member_name']);
    $member_email = $conn->real_escape_string($_POST['member_email']);
    $member_phone = $conn->real_escape_string($_POST['member_phone']);
    $member_address = $conn->real_escape_string($_POST['member_address']);

    // Check if address column exists (it must be created in DB)
    $stmt = $conn->prepare("INSERT INTO members (name, email, phone, address) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
      die("Prepare failed (add member): " . $conn->error);
    }

    $stmt->bind_param("ssss", $member_name, $member_email, $member_phone, $member_address);

    $_SESSION['message'] = $stmt->execute() ? "✅ Member added successfully." : "❌ Failed to add member.";
    $stmt->close();

    header("Location: add-member.php?section=add-member");
    exit();
  }
}

// ✅ FETCH LOGGED-IN USER DETAILS
$result = $conn->query("SELECT * FROM `club-user` WHERE email='$email'");
if (!$result) {
  die("Query error (fetch user): " . $conn->error);
}
$user = $result->fetch_assoc();

// ✅ FETCH MEMBERSHIP PAYMENTS
$memberships = $conn->query("
  SELECT mp.*, cu.fullname 
  FROM membership_payments mp 
  JOIN `club-user` cu ON mp.email = cu.email 
  WHERE mp.email = '$email'
  ORDER BY mp.id DESC
");

// ✅ FETCH USER BOOKINGS
$clubBookings = $conn->query("SELECT * FROM bookings WHERE email = '$email' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Club Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
     margin: 0; 
     /* font-family: Arial, sans-serif;  */
     background: #000; color: #fff; 
     }
   /* .menu-toggle {
  position: fixed;
  top: 15px;
  left: 15px;
  font-size: 26px;
  background: #3399cc;
  color: #fff;
  padding: 6px 12px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  z-index: 999;
} */
.sidebar-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 20px;
}

.sidebar-logo {
  width: 65px;
  height: 65px;
  object-fit: contain;
}

    .sidebar { 
    width: 250px; 
    background: #000; 
    color: #fff; 
    position: fixed;
     top: 0; 
     left: 0px; 
     height: 100%; 
     overflow-y: auto; 
     transition: 0.3s ease; 
     padding-top: 20px; 
     z-index: 998;
     }
    .sidebar.open { 
    left: 0;
     }
    .sidebar h3 { 
    text-align: center; 
    font-size: 30px; 
    /* color: #fff; */
    color: goldenrod;
     }
    .sidebar-links { 
    list-style: none;
    font-family:play fair display; 
    padding: 0;
    margin: 0;
    }
    .sidebar-links li {
     padding: 10px 20px;
      }
    .sidebar-links a {
     color: #fff; 
     text-decoration: none; 
     display: block; 
     transition: background 0.2s ease;
      }
    .sidebar-links a.active, .sidebar-links a:hover { 
    background: #444;
    }
    .container { 
    margin-left: 270px;
     padding: 40px 20px;
      margin-top: 20px;
       }
    .form-card {
     background: #111;
      color: #fff; 
      padding: 30px; 
      border-radius: 8px;
      margin-bottom: 30px; 
      max-width: 800px; 
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
       }
    .form-card h2 { 
    margin-bottom: 20px; 
    }
    .form-group {
     margin-bottom: 15px; 
     }
    .form-group label { 
    display: block;
     margin-bottom: 5px;
      }
    .form-group input, .form-group textarea { 
    width: 60%; 
    padding: 10px; 
    border: 1px solid #fff; 
    background: #000; 
    color: #fff; 
    border-radius: 5px; 
    font-size: 16px;
     }
    .actions { 
    margin-top: 20px; 
    }
    .save-btn {
     background: #3399cc; 
     color: #fff; 
     padding: 10px 20px;
      border: none; 
      border-radius: 5px;
       cursor: pointer; 
       }
    .hidden {
     display: none;
      }
    .message { 
    text-align: center;
     padding: 10px;
      margin-bottom: 20px; 
      font-weight: bold; 
      border-radius: 5px; 
      }
    .success { 
    background: #28a745;
     color: white;
      }
    .error { 
    background: #dc3545; 
    color: white; 
    }
    .membership-box, .booking-card { 
    background-color: #1e1e1e; 
    border-radius: 12px;
     padding: 25px; 
     color:#fff; 
     margin-bottom: 25px; 
     position: relative; 
     }
    .membership-box h3, .booking-card h3 {
     color: gold; 
     font-size: 20px; 
     margin-bottom: 15px; 
     }
    .status-badge, .confirmed-badge { 
    position: absolute; 
    top: 20px; 
    right: 20px; 
    background: #28a745; 
    color: white; 
    padding: 6px 12px; 
    border-radius: 20px; 
    font-size: 14px; 
    font-weight: bold; 
    }
    .no-record, .no-booking { 
    background: #2a2a2a;
     padding: 20px; 
     text-align: center; 
     color: #ccc; 
     border-radius: 10px; 
     font-weight: bold; 
     }
     /* =============================
   RESPONSIVE STYLES
============================= */

/* Tablets */
@media (max-width: 992px) {
  .container {
    margin-left: 0;
    padding: 20px;
  }

  .sidebar {
    position: relative;
    width: 100%;
    height: auto;
  }

  .sidebar-links li {
    text-align: left;
    margin-left: 30px     ;
  }

  .form-card {
    max-width: 100%;
    padding: 20px;
  }
}

/* Phones */
@media (max-width: 576px) {
  .form-card {
    padding: 15px;
  }

  .form-group input,
  .form-group textarea {
    font-size: 14px;
  }

  .save-btn {
    width: 50%;
    padding: 12px;
  }

  .sidebar-links li {
    padding: 8px 10px;
  }

  .membership-box,
  .booking-card {
    padding: 15px;
  }

  .status-badge,
  .confirmed-badge {
    top: 10px;
    right: 10px;
    font-size: 12px;
    padding: 4px 8px;
  }
  
}
  </style>
</head>
<body>

<!-- Sidebar -->
<!-- <button class="menu-toggle" id="menuToggle">☰</button> -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <img src="./img/club_01.png" alt="Logo" class="sidebar-logo">
    <h3>Welcome</h3>
  </div>
  <ul class="sidebar-links">
    <li><a href="profile-setting.php" id="profileLink" class="active">Profile Settings</a></li>
    <li><a href="update-password.php" id="passwordLink">Update Password</a></li>
    <li><a href="members.php" id="bookingLink">My Memberships</a></li>
    <li><a href="my-bookings.php" id="clubBookingLink">Club Bookings</a></li>
    <li><a href="add-member.php" id="membershipPlanLink">Add Member</a></li> 
    <li><a href="logout.php">Sign Out</a></li>
  </ul>
</div>


<div class="container">
  <?php if (isset($_SESSION['message'])): ?>
    <div class="message <?= strpos($_SESSION['message'], '✅') === 0 ? 'success' : 'error' ?>">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <!-- Profile Section -->
  <div class="form-card" id="profileSection">
    <h2>Profile Settings</h2>
    <form method="POST">
      <input type="hidden" name="update_profile" value="1">
      <div class="form-group"><label>Full Name</label><input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']); ?>" required></div>
      <div class="form-group"><label>Email</label><input type="email" value="<?= htmlspecialchars($user['email']); ?>" disabled></div>
      <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']); ?>"></div>
      <div class="actions"><button type="submit" class="save-btn">Save</button></div>
    </form>
  </div>

  <!-- Password Section -->
  <div class="form-card hidden" id="passwordSection">
    <h2>Update Password</h2>
    <form method="POST">
      <input type="hidden" name="update_password" value="1">
      <div class="form-group"><label>Current Password</label><input type="password" name="currentPassword" required></div>
      <div class="form-group"><label>New Password</label><input type="password" name="newPassword" required></div>
      <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirmPassword" required></div>
      <div class="actions"><button type="submit" class="save-btn">Change Password</button></div>
    </form>
  </div>

  <!-- Memberships Section -->
  <div class="form-card hidden" id="bookingSection">
    <h2>MY MEMBERSHIP DETAILS</h2>
    <?php if ($memberships && $memberships->num_rows > 0): ?>
      <?php while ($row = $memberships->fetch_assoc()): ?>
        <div class="membership-box">
          <div class="status-badge">Confirmed</div>
          <h3><?= htmlspecialchars($row['fullname']); ?> (<?= htmlspecialchars($row['email']); ?>)</h3>
          <p><strong>Plan:</strong> <?= htmlspecialchars($row['plan']); ?></p>
          <p><strong>Payment ID:</strong> <?= $row['payment_id']; ?></p>
          <p><strong>Amount:</strong> ₹<?= $row['amount']; ?></p>
          <p><strong>Date:</strong> <?= $row['payment_date']; ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-record">No membership records found.</div>
    <?php endif; ?>
  </div>

  <!-- Bookings Section -->
  <div class="form-card hidden" id="clubBookingSection">
    <h2>MY CLUB BOOKINGS</h2>
    <?php if ($clubBookings && $clubBookings->num_rows > 0): ?>
      <?php while ($row = $clubBookings->fetch_assoc()): ?>
        <div class="booking-card">
          <div class="confirmed-badge">Confirmed</div>
          <h3><?= htmlspecialchars($row['name']) ?> (<?= htmlspecialchars($row['email']) ?>)</h3>
          <p><strong>Service:</strong> <?= htmlspecialchars($row['booking_type']) ?></p>
          <p><strong>People Count:</strong> <?= htmlspecialchars($row['people_count']) ?></p>
          <p><strong>Payment ID:</strong> <?= htmlspecialchars($row['payment_id']) ?></p>
          <p><strong>Amount:</strong> ₹<?= htmlspecialchars($row['amount']) ?></p>
          <p><strong>Date:</strong> <?= htmlspecialchars($row['booking_datetime']) ?></p>
          <?php if (!empty($row['special_requests'])): ?>
            <p><strong>Special Requests:</strong> <?= htmlspecialchars($row['special_requests']) ?></p>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-booking">No club bookings found.</div>
    <?php endif; ?>
  </div>

  <!-- Add Member Section -->
  <div class="form-card hidden" id="membershipPlanSection">
    <h2>Add a New Member</h2>
    <form method="POST">
      <input type="hidden" name="add_member" value="1">
      <div class="form-group"><label>Full Name</label><input type="text" name="member_name" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="member_email" required></div>
      <div class="form-group"><label>Phone</label><input type="tel" name="member_phone" required></div>
      <div class="form-group"><label>Address</label><input type="text" name="member_address" required></div>
      <div class="actions"><button type="submit" class="save-btn">Add Member</button></div>
    </form>
  </div>
</div>

<script>
  // document.getElementById('menuToggle').addEventListener('click', () => {
  //   document.getElementById('sidebar').classList.toggle('open');
  // });

  const sections = {
    profile: document.getElementById('profileSection'),
    password: document.getElementById('passwordSection'),
    booking: document.getElementById('bookingSection'),
    club: document.getElementById('clubBookingSection'),
    member: document.getElementById('membershipPlanSection')
  };
  const links = {
    profile: document.getElementById('profileLink'),
    password: document.getElementById('passwordLink'),
    booking: document.getElementById('bookingLink'),
    club: document.getElementById('clubBookingLink'),
    member: document.getElementById('membershipPlanLink')
  };

  function showSection(key) {
    Object.values(sections).forEach(s => s.classList.add('hidden'));
    Object.values(links).forEach(l => l.classList.remove('active'));
    sections[key].classList.remove('hidden');
    links[key].classList.add('active');
  }

  links.profile.addEventListener('click', e => { e.preventDefault(); showSection('profile'); });
  links.password.addEventListener('click', e => { e.preventDefault(); showSection('password'); });
  links.booking.addEventListener('click', e => { e.preventDefault(); showSection('booking'); });
  links.club.addEventListener('click', e => { e.preventDefault(); showSection('club'); });
  links.member.addEventListener('click', e => { e.preventDefault(); showSection('member'); });

  // Show correct section on reload if needed
  const urlParams = new URLSearchParams(window.location.search);
  const section = urlParams.get('section');
  if (section && sections[section]) {
    showSection(section);
  }
</script>
</body>
</html>

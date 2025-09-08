<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
  header("Location: login_register.php");
  exit();
}
$email = $_SESSION['user']['email'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Bookings</title>
  <style>
    body { font-family: sans-serif; background: #f9f9f9; padding: 20px; }
    h1 { text-align: center; color: #333; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 12px; text-align: left; }
    th { background: #333; color: #fff; }
    tr:nth-child(even) { background: #f2f2f2; }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #ff6600;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h1>Your Bookings</h1>

<table>
  <tr>
    <th>S.No</th>
    <th>Service</th>
    <th>Amount</th>
    <th>Payment ID</th>
    <th>Booked At</th>
  </tr>

  <?php
  $res = $conn->query("SELECT * FROM bookings WHERE email = '$email' ORDER BY id DESC");
  $s=1;
  while($row = $res->fetch_assoc()){
    echo "<tr>
      <td>".$s++."</td>
      <td>".$row['booking_type']."</td>
      <td>₹".$row['amount']."</td>
      <td>".$row['payment_id']."</td>
      <td>".$row['booking_datetime']."</td>
    </tr>";
  }
  ?>
</table>

<!-- Back to Home button -->
<a href="home.php" class="btn">← Back to Home</a>

</body>
</html>

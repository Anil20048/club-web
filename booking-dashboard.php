<?php
include 'config.php';
?>
<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background: #f9f9f9;
    padding: 20px;
  }
  h1 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
  }
  table {
    border-collapse: collapse;
    width: 100%;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    border-radius: 8px;
    overflow: hidden;
  }
  th, td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #eee;
  }
  th {
    background: #333;
    color: #fff;
    font-weight: 600;
  }
  tr:nth-child(even) {
    background: #fafafa;
  }
  tr:hover {
    background: #f1f1f1;
  }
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

<h1>All Bookings</h1>
<table border="1">
<tr>
<th>S.No</th><th>Name</th><th>Email</th><th>Service</th><th>Amount</th><th>Payment ID</th><th>Booked At</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
$s=1;
while($row = $res->fetch_assoc()){
  echo "<tr><td>".$s++."</td><td>".$row['name']."</td><td>".$row['email']."</td><td>".$row['booking_type']."</td><td>₹".$row['amount']."</td><td>".$row['payment_id']."</td><td>".$row['booking_datetime']."</td></tr>";
}
?>
</table>

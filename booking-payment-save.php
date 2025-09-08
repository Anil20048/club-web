<?php
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';


$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
  echo "No data received!";
  exit;
}


$payment_id       = $data['payment_id'];
$name             = $data['name'];
$mobile           = $data['mobile'];
$email            = $data['email'];
$booking_type     = $data['booking_type'];
$booking_datetime = $data['booking_datetime'];
$people_count     = $data['people_count'];
$special_requests = $data['special_requests'];
$amount           = $data['amount'];


$sql = "INSERT INTO bookings (payment_id, name, mobile, email, booking_type, booking_datetime, people_count, special_requests, amount) 
VALUES ('$payment_id', '$name', '$mobile', '$email', '$booking_type', '$booking_datetime', '$people_count', '$special_requests', '$amount')";

if (mysqli_query($conn, $sql)) {

 
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yadav962140@gmail.com'; 
    $mail->Password   = 'qsns ddml bbho kyap';     
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;


    $mail->setFrom('yadav962140@gmail.com', 'Midnight Club');
    $mail->addAddress($email, $name); 
    $mail->addAddress('yadav962140@gmail.com', 'Admin'); 

   
    $mail->isHTML(true);
    $mail->Subject = 'Your Booking is Confirmed - Midnight Club';
    $mail->Body    = "
      <h2 style='color: #000;'>Booking Successful!</h2>
      <p><b>Name:</b> $name</p>
      <p><b>Payment ID:</b> $payment_id</p>
      <p><b>Amount Paid:</b> ₹$amount</p>
      <p><b>Booking Type:</b> $booking_type</p>
      <p><b>Date & Time:</b> $booking_datetime</p>
      <hr>
      <p>Thank you for choosing Midnight Club. See you soon!</p>
    ";

    $mail->send();
    echo "Booking saved & confirmation email sent!";

  } catch (Exception $e) {
    file_put_contents("mail_error_log.txt", $mail->ErrorInfo, FILE_APPEND);
    echo "Booking saved but email failed: {$mail->ErrorInfo}";
  }

} else {
  echo "Database Error: " . mysqli_error($conn);
}
?>

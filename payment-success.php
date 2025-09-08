<?php
include 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';


$data = json_decode(file_get_contents("php://input"), true);
file_put_contents("log.txt", print_r($data, true));


if (!$data) {
  echo "No data received!";
  exit;
}

$payment_id = $data['payment_id'];
$name       = $data['name'];
$phone      = $data['phone'];
$email      = $data['email'];
$plan       = $data['plan'];
$amount     = $data['amount'];
$message    = $data['message'] ?? ''; 


$sql = "INSERT INTO membership_payments (email, plan, amount, payment_id) 
        VALUES ('$email', '$plan', '$amount', '$payment_id')";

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

    $mail->setFrom('yadav962140@gmail.com', 'Club Website');
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->Subject = 'Membership Payment Confirmation';

    
    $mail->Body = "
      <h3>Hi $name,</h3>
      <p>Thank you for your payment for the <b>$plan</b> membership.</p>
      <p><strong>Payment ID:</strong> $payment_id</p>
      <p><strong>Amount Paid:</strong> ₹$amount</p>
      <p><strong>Phone:</strong> $phone</p>" .
      (!empty($message) ? "<p><strong>Message:</strong> $message</p>" : "") .
      "<br><p>Welcome to the Midnight Club!</p>
    ";

    $mail->send();
    echo "Payment saved & email sent!";
  } catch (Exception $e) {
    echo "Payment saved, but email failed. Error: {$mail->ErrorInfo}";
  }

} else {
  echo "Database Error: " . mysqli_error($conn);
}
?>

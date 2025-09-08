<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


$alertMessage = '';
$alertType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name    = $_POST['name'];
  $email   = $_POST['email'];
  $mobile  = $_POST['mobile'];
  $message = $_POST['message'];


  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yadav962140@gmail.com';
    $mail->Password   = 'qsns ddml bbho kyap';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('yadav962140@gmail.com', 'Club Website');
    $mail->addAddress('yadav962140@gmail.com', 'Club Admin');

    $mail->isHTML(true);
    $mail->Subject = 'New Contact Message from ' . $name;
    $mail->Body    = "
      <h2>New Contact Message</h2>
      <p><strong>Name:</strong> $name</p>
      <p><strong>Email:</strong> $email</p>
      <p><strong>Mobile:</strong> $mobile</p>
      <p><strong>Message:</strong><br>$message</p>
    ";

    $mail->send();
    $alertMessage = "Message sent successfully!";
    $alertType = "success";

  } catch (Exception $e) {
    $alertMessage = "Message could not be sent. Error: {$mail->ErrorInfo}";
    $alertType = "error";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Website</title>
     <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- -----hader------------ -->
<?php include("hader.php"); ?>
    <section class="contact-us-hero-section">
  <div class="contact-us-hero-overlay">
    <div class="contact-us-hero-content">
   
    </div>
  </div>
</section>
<section class="contact-us-info-section">
  <h2 class="contact-us-info-title">Get in Touch</h2>
  <div class="contact-us-info-container">
    
    <div class="contact-us-info-item">
      <h3>📞 Phone</h3>
      <p>+91 9876543210</p>
    </div>

    <div class="contact-us-info-item">
      <h3>📧 Email</h3>
      <p>info@yourclub.com</p>
    </div>

    <div class="contact-us-info-item">
      <h3>📍 Address</h3>
      <p>Sector 18, Noida, Uttar Pradesh</p>
    </div>

    <div class="contact-us-info-item">
      <h3>⏰ Open Hours</h3>
      <p>Mon-Sun: 11 AM - 2 AM</p>
    </div>

  </div>
</section>

<section class="contact-us-form-map-section">
  <div class="contact-us-form-container">

  
    <form action="#" method="post" class="contact-us-form">
      <h2 class="contact-us-form-title">Send Us a Message</h2>

      <input type="text" name="name" class="contact-us-form-input" placeholder="Your Name" required>
      <input type="email" name="email" class="contact-us-form-input" placeholder="Your Email" required>
      <input type="tel" name="mobile" class="contact-us-form-input" placeholder="Mobile Number" required>
      <textarea name="message" class="contact-us-form-textarea" placeholder="Your Message" required></textarea>

      <button type="submit" class="contact-us-form-button">Send Message</button>
    </form>

  </div>


  <div class="contact-us-map-container">
    <iframe class="contact-us-map"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14009.04844755037!2d77.3587648383997!3d28.627392402466286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce58f52443c9d%3A0xfdbd6e9f54c1a1e0!2sNoida%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1686314571423!5m2!1sen!2sin"
      allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</section>


<!-- -----hader------------ -->
<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if (!empty($alertMessage)) : ?>
  Swal.fire({
    icon: '<?php echo $alertType; ?>',
    title: '<?php echo $alertMessage; ?>',
    showConfirmButton: false,
    timer: 2500
  });
<?php endif; ?>
</script>


</body>
</html>
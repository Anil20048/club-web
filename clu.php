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
<title>Contact Us</title>
<!-- <link rel="stylesheet" href="css/style.css"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* HERO */
.contact-hero {
  background: url('../images/contact-bg.jpg') no-repeat center/cover;
  height: 300px;
  position: relative;
}
.hero-overlay {
  background: rgba(0,0,0,0.6);
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.hero-content {
  text-align: center;
  color: white;
}
.hero-content h1 {
  font-size: 40px;
  margin-bottom: 10px;
}
.hero-content p {
  font-size: 16px;
}
.hero-content p a {
  color: gold;
  text-decoration: none;
}

/* INFO CARDS */
.contact-info {
  display: flex;
  justify-content: center;
  gap: 20px;
  padding: 40px 20px;
  flex-wrap: wrap;
}

.info-card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
  flex: 1 1 250px;
  text-align: left; /* left align */
}

.info-card h3 {
  display: flex; 
  align-items: center;
  gap: 10px;
  font-size: 18px;
  margin-bottom: 8px;
}

.info-card i {
  font-size: 20px; 
  color: #007bff;
}

.info-card p {
  font-size: 14px;
  margin: 0;
}


/* FORM + MAP */
.contact-form-map {
  display: flex;
  gap: 20px;
  padding: 40px 20px;
  flex-wrap: wrap;
}
.contact-form {
  flex: 1 1 400px;
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}
.contact-form h2 {
  margin-bottom: 20px;
}
.contact-form input,
.contact-form textarea {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 6px;
  border: 1px solid #ccc;
}
.contact-form button {
  background: #007bff;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  width: 100%;
}
.map {
  flex: 1 1 400px;
}
.map iframe {
  width: 100%;
  height: 100%;
  border: 0;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .contact-info {
    flex-direction: column;
  }
  .contact-form-map {
    flex-direction: column;
  }
}

</style>
<body>

<?php include("hader.php"); ?>

<!-- HERO SECTION -->
<section class="contact-hero">
  <div class="hero-overlay">
    <div class="hero-content">
      <h1>Contact Us</h1>
      <p><a href="index.php">Home</a> / About us</p>
    </div>
  </div>
</section>

<!-- INFO CARDS -->
<section class="contact-info">
  <div class="info-card">
    <h3><i class="fas fa-phone-alt"></i> Phone Number</h3>
    <p>+91 98765 43210</p>
  </div>
  <div class="info-card">
    <h3><i class="fas fa-envelope"></i> Email Address</h3>
    <p>pss@gmail.com</p>
  </div>
  <div class="info-card">
    <h3><i class="fas fa-map-marker-alt"></i> Location</h3>
    <p>Noida, India</p>
  </div>
  <div class="info-card">
    <h3><i class="fas fa-clock contact-icon"></i> Open Hours</h3>
    <p>Mon-Sun: 11 AM - 2 AM</p>
  </div>
</section>



<!-- FORM + MAP -->
<section class="contact-form-map">
  <form action="#" method="post" class="contact-form">
    <h2>Send Us a Message</h2>
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="tel" name="mobile" placeholder="Mobile Number" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>

  <div class="map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!..." allowfullscreen loading="lazy"></iframe>
  </div>
</section>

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

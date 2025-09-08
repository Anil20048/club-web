<?php
include 'auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $mobile = $_POST['mobile'];
  $email = $_POST['email'];
  $booking_type = $_POST['booking_type'];
  $booking_datetime = $_POST['booking_datetime'];
  $people_count = $_POST['people_count'];
  $special_requests = $_POST['special_requests'];

  $stmt = $conn->prepare("INSERT INTO bookings (name, mobile, email, booking_type, booking_datetime, people_count, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssis", $name, $mobile, $email, $booking_type, $booking_datetime, $people_count, $special_requests);

  if ($stmt->execute()) {
    echo "<script>window.onload = function() { showCustomPopup('Booking successful!'); }</script>";
  } else {
    echo "<script>window.onload = function() { showCustomPopup('Booking failed. Try again.'); }</script>";
  }

  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Club Website</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
   

   

  </style>
</head>

<?php include("hader.php"); ?>
<body>

<section class="booking-hero-section">
  <div class="booking-hero-overlay">
    <div class="booking-hero-content">
      <h1 class="booking-hero-title">Welcome to Booking Club</h1>
      <!-- <p class="booking-hero-subtitle">Book Your Exclusive Moments With Us</p> -->
    </div>
  </div>
</section>

 <section class="booking-service-section">
    <h2 class="booking-service-title">Our Booking Services</h2>
    <table class="booking-service-table">
      <thead>
        <tr><th>Service</th><th>Description</th></tr>
      </thead>
      <tbody>
        <tr>
          <td data-label="Service">Party Hall Booking</td>
          <td data-label="Description">Birthday, anniversary, corporate events</td>
        </tr>
        <tr>
          <td data-label="Service">DJ Night Booking</td>
          <td data-label="Description">Theme night ya special DJ event</td>
        </tr>
        <tr>
          <td data-label="Service">Table Reservation</td>
          <td data-label="Description">Premium table for personal parties</td>
        </tr>
        <tr>
          <td data-label="Service">Private Lounge Booking</td>
          <td data-label="Description">Members-only exclusive lounge</td>
        </tr>
        <tr>
          <td data-label="Service">Special Guest Meet Booking</td>
          <td data-label="Description">Celebrity ya special event ka meet & greet</td>
        </tr>
        <tr>
          <td data-label="Service">Award Night Table</td>
          <td data-label="Description">Award ceremony ke liye VIP booking</td>
        </tr>
        <tr>
          <td data-label="Service">Theme Night Entry</td>
          <td data-label="Description">Special event entry passes</td>
        </tr>
      </tbody>
    </table>
  </section>

<section class="booking-form-section">
  <h2>Book Your Event</h2>
  <div class="booking-form-container">
    <form id="bookingForm" class="booking-form-left">
      <input type="text" id="name" placeholder="Your Name" required>
      <input type="tel" id="mobile" placeholder="Mobile Number" required>
      <input type="email" id="email" placeholder="Email Address" required>
      <select id="booking_type" required>
        <option value="">Select Booking Type</option>
        <option value="Party Hall Booking">Party Hall Booking</option>
        <option value="DJ Night Booking">DJ Night Booking</option>
        <option value="Table Reservation">Table Reservation</option>
        <option value="Private Lounge Booking">Private Lounge Booking</option>
        <option value="Special Guest Meet Booking">Special Guest Meet Booking</option>
        <option value="Award Night Table">Award Night Table</option>
        <option value="Theme Night Entry">Theme Night Entry</option>
      </select>
      <input type="datetime-local" id="booking_datetime" required>
      <input type="number" id="people_count" placeholder="Number of People" required>
      <textarea id="special_requests" placeholder="Special Requests (if any)"></textarea>
      <button type="button" onclick="payBooking()">Book & Pay</button>
    </form>
    <div class="booking-form-right">
     <iframe
  class="booking-form-map"
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14016.478716436314!2d77.353776!3d28.583777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce558a66f0d3d%3A0x13c9e2e63d7a220!2sMidnight%20Club%2C%20Noida!5e0!3m2!1sen!2sin!4v1721630600000!5m2!1sen!2sin"></iframe>
    </div>
  </div>
</section>

<section class="booking-gallery-section">
  <h2 class="booking-gallery-title">Gallery Highlights</h2>
  <div class="booking-gallery-grid">
    <div class="booking-gallery-item"><img src="https://media.istockphoto.com/id/2026872920/photo/group-of-diverse-energetic-and-attractive-women-dancing-friends-enjoying-night-party-young.jpg?s=612x612&w=0&k=20&c=bIiVGi2vQobfDgne4yJrof2kzL0u4EBH4g-S_E2DanY=" class="booking-gallery-img" onclick="bookingOpenPopup(this.src)"></div>
    <div class="booking-gallery-item"><img src="https://media.istockphoto.com/id/1094826590/photo/night-club-party.jpg?s=612x612&w=0&k=20&c=JZdy5OYjfmAbAEnhwkH9sBbFbr-p2bPDiFNvrp9cFZU=" class="booking-gallery-img" onclick="bookingOpenPopup(this.src)"></div>
    <div class="booking-gallery-item"><img src="https://media.istockphoto.com/id/1641786598/photo/group-of-female-friends-dancing-in-the-club.jpg?s=612x612&w=0&k=20&c=c9plfL2mYLDvMbNphycbZNAqmGeZoTXMtYPhQTXZor0=" class="booking-gallery-img" onclick="bookingOpenPopup(this.src)"></div>
    <div class="booking-gallery-item"><img src="https://media.istockphoto.com/id/1051244972/photo/beautiful-nice-attractive-winsome-charming-gorgeous-cool-bright-shiny-elegant-cheerful-glad.jpg?s=612x612&w=0&k=20&c=pm9RQcYQ5qtsVfWhhp02dNfBN9jO01mon79C9WoJEjw=" class="booking-gallery-img" onclick="bookingOpenPopup(this.src)"></div>
  </div>
  <div class="booking-gallery-popup" id="bookingPopup">
    <span class="booking-gallery-close" onclick="bookingClosePopup()">&times;</span>
    <img src="" id="bookingPopupImg" class="booking-gallery-popup-img">
  </div>
</section>

<!-- Custom Center Popup -->
<div id="customPopup" class="custom-popup-overlay">
  <div class="custom-popup-box">
    <p id="customPopupMessage">This is a popup message.</p>
    <button onclick="closeCustomPopup()">OK</button>
  </div>
</div>

<?php include("footer.php"); ?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function bookingOpenPopup(src) {
  document.getElementById("bookingPopup").style.display = "flex";
  document.getElementById("bookingPopupImg").src = src;
}

function bookingClosePopup() {
  document.getElementById("bookingPopup").style.display = "none";
}

function showCustomPopup(message) {
  document.getElementById('customPopupMessage').innerText = message;
  document.getElementById('customPopup').style.display = 'flex';
}

function closeCustomPopup() {
  document.getElementById('customPopup').style.display = 'none';
}

function payBooking() {
  let name = document.getElementById('name').value;
  let mobile = document.getElementById('mobile').value;
  let email = document.getElementById('email').value;
  let booking_type = document.getElementById('booking_type').value;

  if (!name || !mobile || !email || !booking_type) {
    showCustomPopup("Please fill all required fields!");
    return;
  }

  let amount = 0;
  if (booking_type == 'Party Hall Booking') amount = 500000;
  else if (booking_type == 'DJ Night Booking') amount = 300000;
  else if (booking_type == 'Table Reservation') amount = 200000;
  else if (booking_type == 'Private Lounge Booking') amount = 700000;
  else if (booking_type == 'Special Guest Meet Booking') amount = 1000000;
  else if (booking_type == 'Award Night Table') amount = 800000;
  else if (booking_type == 'Theme Night Entry') amount = 100000;

  var options = {
    "key": "rzp_test_41Nyj6VrclMlo7",
    "amount": amount,
    "currency": "INR",
    "name": "Midnight Club",
    "description": booking_type + " Payment",
    "handler": function (response){
      showCustomPopup("Payment Successful! Payment ID: " + response.razorpay_payment_id);

      let formData = {
        name, mobile, email, booking_type,
        booking_datetime: document.getElementById('booking_datetime').value,
        people_count: document.getElementById('people_count').value,
        special_requests: document.getElementById('special_requests').value,
        payment_id: response.razorpay_payment_id,
        amount: amount / 100
      };

      fetch("booking-payment-save.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(formData)
      }).then(res => res.text()).then(data => {
        showCustomPopup("Booking Confirmed Successfully!");
        document.getElementById('bookingForm').reset();

        var form = document.createElement("form");
        form.setAttribute("method", "POST");
        form.setAttribute("action", "booking-receipt.php");

        for (var key in formData) {
          if (formData.hasOwnProperty(key)) {
            var hiddenField = document.createElement("input");
            hiddenField.setAttribute("type", "hidden");
            hiddenField.setAttribute("name", key);
            hiddenField.setAttribute("value", formData[key]);
            form.appendChild(hiddenField);
          }
        }

        document.body.appendChild(form);
        form.submit();
      });
    },
    "prefill": { name, email, contact: mobile },
    "theme": { "color": "#ff6600" }
  };

  var rzp = new Razorpay(options);
  rzp.open();
}
</script>
</body>
</html>

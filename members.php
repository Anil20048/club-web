<?php
session_start();
$isLoggedIn = isset($_SESSION['email']);
?>
<input type="hidden" id="isLoggedIn" value="<?php echo $isLoggedIn ? '1' : '0'; ?>">
<input type="hidden" id="session_name" value="<?php echo $_SESSION['name'] ?? ''; ?>">
<input type="hidden" id="session_phone" value="<?php echo $_SESSION['phone'] ?? ''; ?>">
<input type="hidden" id="session_email" value="<?php echo $_SESSION['email'] ?? ''; ?>">


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Website</title>
          <link rel="stylesheet" href="css/style.css">
          
</head>
<body>
<style>
    <style>
  .member-01 {
  padding: 60px 20px;
  /* background: #f5f7fa; */
  font-family: 'Poppins', sans-serif;
}

.members-container {
  max-width: 1200px;
  margin: 0 auto;
}

.members-title {
  text-align: center;
  font-size: 36px;
  color: #fff;
  margin-bottom: 40px;
  font-weight: 700;
}

.members-plan-card {
  background: #000;
  border: 1px solid #ffffffff;
  border-radius: 12px;
  padding: 25px;
   color: #fff;
  margin: 15px;
  display: inline-block;
  width: 350px;
  vertical-align: top;
  text-align: center;
  box-shadow: 0 6px 14px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.members-plan-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 22px rgba(0,0,0,0.15);
}

.members-plan-card h3 {
  font-size: 26px;
  margin-bottom: 12px;
  color: #fff;
  font-weight: 600;
}

.members-plan-card p {
  font-size: 20px;
  
   color: #fff;
  margin-bottom: 18px;
  font-weight: 500;
}

.members-plan-card ul {
  padding: 0;
  margin: 0 0 20px 0;
  list-style: none;
  text-align: left;
   color: #fff;
}

.members-plan-card ul li {
  font-size: 15px;
  padding: 8px 0;
  border-bottom: 1px dashed #e0e0e0;
   color: #fff;
}

.members-plan-card ul li:last-child {
  border-bottom: none;
}

.members-plan-card button {
  padding: 12px 20px;
  background: #3399cc;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.members-plan-card button:hover {
  background: #2879a6;
}

  </style>
</style>
<!-- -----hader------------ -->
<?php include("hader.php"); ?>

   <section class="members-hero-bg">
  <div class="members-overlay">
    <h1>Meet Our Club Members</h1>
    <!-- <p>Discover our vibrant community of passionate, fun-loving members who make every event unforgettable.</p> -->
     <p>Meet our vibrant club members – passionate individuals who bring energy, talent, and unity to every event. Together, they shape unforgettable experiences and create a welcoming, inclusive club community.</p>
  </div>
</section>
<section class="club-split-section">
  <div class="club-split-video">
    <video autoplay muted loop>
      <source src="./img/video-09.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>

  <div class="club-split-content">
    <h2>Enter the Ultimate Nightlife Zone</h2>
    <p>Join us for high-energy nights filled with music, dancing, dazzling lights, and unforgettable memories. Witness the magic of our electrifying parties and premium ambience like never before.</p>
    <a href="events.php" class="club-split-btn">Explore Events</a>
  </div>
</section>

<!-- <div class="member-01">
  <div class="members-container">
    <h1 class="members-title">Choose Your Membership Plan</h1>


<input type="hidden" id="isLoggedIn" value="<?php echo isset($_SESSION['email']) ? '1' : '0'; ?>">
<?php if(isset($_SESSION['email'])) { ?>
  <input type="hidden" id="session_name" value="<?php echo $_SESSION['fullname']; ?>">
  <input type="hidden" id="session_phone" value="<?php echo $_SESSION['phone']; ?>">
  <input type="hidden" id="session_email" value="<?php echo $_SESSION['email']; ?>">
<?php } ?>



<div style="text-align:center;">

<div class="members-plan-card">
  <h3>Basic</h3>
  <p>₹2000</p>
  <ul>
    <li>✔ 2 Events / Month</li>
    <li>✔ Community Access</li>
    <li>✔ Club Newsletter</li>
    <li>✖ VIP Events</li>
  </ul>
  <button onclick="selectPlan('Basic')">Select Plan</button>
</div>

<div class="members-plan-card">
  <h3>Premium</h3>
  <p>₹5000</p>
  <ul>
    <li>✔ All Basic Features</li>
    <li>✔ Unlimited Events</li>
    <li>✔ 15% Discounts</li>
    <li>✔ Priority Access</li>
  </ul>
  <button onclick="selectPlan('Premium')">Select Plan</button>
</div>

<div class="members-plan-card">
  <h3>Luxury</h3>
  <p>₹12000</p>
  <ul>
    <li>✔ All Premium Features</li>
    <li>✔ VIP Events</li>
    <li>✔ Swag Box + Gifts</li>
    <li>✔ Concierge Service</li>
  </ul>
  <button onclick="selectPlan('Luxury')">Select Plan</button>
</div>

</div> -->

 <section class="club-marquee">
    <div class="marquee-track" id="marquee-track">
      🔥 Live DJ Night This Saturday | 🎉 Free Drinks for Members | 💥 Bollywood Retro Night Coming Soon | 🎶 Book Your Tables Now | 🥂 Midnight Bash Every Weekend |
    </div>
  </section>
<section class="home-parallax-section">
  <div class="home-parallax-content">
    <h2>Experience the Night Like Never Before</h2>
    <p>Vibrant lights, pulsating music, and an electrifying crowd — this is where unforgettable memories are made. Join the madness tonight!</p>
    <a href="events.php" class="home-parallax-btn">Explore Events</a>
  </div>
</section>
<section class="members-image-content-section">
  <div class="members-image-content-container">
    
    <div class="members-image-box">
      <img src="https://media.istockphoto.com/id/2064398046/photo/dj-musician-man-playing-and-mixing-a-song-with-a-turntable-and-headphone-dance-party-excited.jpg?s=612x612&w=0&k=20&c=2jY9OfcPzqJV5bI1L48OQMiXK-2RYO7Vlu-c7i7n7S8=" alt="About Our Members">
    </div>

    <div class="members-content-box">
      <h2>Meet Our Vibrant Club Members</h2>
      <p>Our members are the heart of Midnight Club — artists, DJs, party lovers, and city influencers. Every face has a story and every night brings new memories.</p>
      <a href="members.php" class="members-section-btn">View All Members</a>
    </div>

  </div>
</section>
<section class="member-showcase-section">
  <h2 class="member-section-title">🌟 Our Esteemed Members</h2>

  <div class="member-card-wrapper">

    <div class="member-card">
      <img src="https://media.istockphoto.com/id/2220483396/photo/group-of-friends-celebrating-a-birthday-together-indoors-with-party-hats-cake-and-decorations.jpg?s=612x612&w=0&k=20&c=aaUWJNMQUZ1mle6nj1wi-35qkUV7_xulg18hzFLdHEY=" alt="Anil Yadav">
      <h3>Anil Yadav</h3>
      <p>President</p>
    </div>

    <div class="member-card">
      <img src="https://media.istockphoto.com/id/1596024141/photo/modern-group-of-caucasian-friends-dancing-during-an-house-party.jpg?s=612x612&w=0&k=20&c=KUc1DYZSxRzOpCNF1s19fWtFBzKrAfeBmIk9eRWw-WA=" alt="Priya Mehta">
      <h3>Priya Mehta</h3>
      <p>Vice President</p>
    </div>

    <div class="member-card">
      <img src="https://media.istockphoto.com/id/1572129889/photo/house-party.jpg?s=612x612&w=0&k=20&c=TNRft5sY6JPf3h3qiYvqlXCT5pvC0B_4co05BQ8LuYw=" alt="Ravi Sharma">
      <h3>Ravi Sharma</h3>
      <p>Event Manager</p>
    </div>

  </div>
</section>
<section class="member-intro-section">
  <div class="member-intro-content">
    <h1>Welcome to Our Club Family</h1>
    <p>
      Join a vibrant community of passionate members who live for great music,
      electrifying events, and memorable nights. Be part of exclusive parties, member perks,
      and premium experiences only at Midnight Club.
    </p>
    <a href="booking.php" class="join-btn">Book Now</a>
  </div>

  <div class="member-intro-image">
    <img src="https://media.istockphoto.com/id/1428722861/photo/happy-friends-with-glasses-of-sparkling-wine-celebrating-new-year-on-black-background.jpg?s=612x612&w=0&k=20&c=1HwxrWhdXHGPWcPKzFWQ4rQzF7oyqbSz1JwFJEcZSjo=" alt="Club Members">
  </div>
</section>

<section class="board-members-section">
  <h2 class="section-title">✨ Club Board Members</h2>

  <div class="board-members-grid">

    <div class="board-card">
      <div class="board-img">
        <img src="https://media.istockphoto.com/id/1862186632/photo/smiling-young-muslim-male-businessman-using-tablet-while-standing-near-office-building.jpg?s=612x612&w=0&k=20&c=yY36i54RI6FDzj_9cVAakhVX9cVekZ0BRLvUITmQUl8=" alt="Anil Yadav">
      </div>
      <div class="board-details">
        <h3>Anil Yadav</h3>
        <p>Founder & President</p>
      </div>
    </div>

    <div class="board-card">
      <div class="board-img">
        <img src="https://media.istockphoto.com/id/2213198338/photo/young-woman-using-phone-and-enjoying-steamed-dumpling-dim-sum-momo-and-drinking-cocktail-at.jpg?s=612x612&w=0&k=20&c=35YnA9BfRI0z66wB_ANAsCCCQxWFum2_truH9_5OwcE=" alt="Priya Mehta">
      </div>
      <div class="board-details">
        <h3>Priya Mehta</h3>
        <p>Vice President</p>
      </div>
    </div>

    <div class="board-card">
      <div class="board-img">
        <img src="https://media.istockphoto.com/id/1427016426/photo/businessman-holding-tablet-and-making-a-phone-call-in-front-of-the-corporation-business.jpg?s=612x612&w=0&k=20&c=WhGqhj7Knt24gWZUKZt8agusbxg9TPYW4ZjhsbRhQV8=" alt="Ravi Sharma">
      </div>
      <div class="board-details">
        <h3>Ravi Sharma</h3>
        <p>Event Director</p>
      </div>
    </div>

  </div>
</section>

<!-- -----hader------------ -->
<?php include("footer.php"); ?>
<script>


 const marquee = document.getElementById('marquee-track');
    const content = marquee.innerHTML;
    marquee.innerHTML += ' ' + content; 

    let position = 0;
    function moveMarquee() {
      position -= 1; 
      marquee.style.transform = `translateX(${position}px)`;

      if (Math.abs(position) >= marquee.scrollWidth / 2) {
        position = 0;
      }

      requestAnimationFrame(moveMarquee);
    }

    moveMarquee();

    
</script>
<script>
  var selectedPlan = "";

function openPopup(event, plan) {
  event.stopPropagation();
  selectedPlan = plan;

  var isLoggedIn = document.getElementById("isLoggedIn").value;

  if (isLoggedIn == "1") {
    // Direct payment if logged in
    submitApplication();
  } else {
    // Open popup form for new users
    document.getElementById("popup-plan-title").innerText = "Apply for " + plan + " Membership";
    document.getElementById("members-popup").style.display = "block";
  }
}

</script>
<script>


var selectedPlan = "";

function selectPlan(plan) {
  var isLoggedIn = document.getElementById("isLoggedIn").value;
  selectedPlan = plan;

  if (isLoggedIn == "1") {
    submitApplication();
  } else {
    alert("Please login to continue!");
    window.location.href = "login_register.php";
  }
}

function submitApplication() {
  var name  = document.getElementById("session_name").value;
  var phone = document.getElementById("session_phone").value;
  var email = document.getElementById("session_email").value;

  let amount = 0;
  if (selectedPlan == 'Basic') amount = 2000;
  else if (selectedPlan == 'Premium') amount = 5000;
  else if (selectedPlan == 'Luxury') amount = 12000;

  var options = {
    "key": "rzp_test_41Nyj6VrclMlo7", // Replace with your Razorpay Key
    "amount": amount * 100,
    "currency": "INR",
    "name": "Midnight Club",
    "description": selectedPlan + " Membership",
    "handler": function (response) {
      alert("Payment successful! Payment ID: " + response.razorpay_payment_id);

      fetch("payment-success.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
          payment_id: response.razorpay_payment_id,
          name: name,
          phone: phone,
          email: email,
          plan: selectedPlan,
          amount: amount
        })
      })
      .then(res => res.text())
      .then(data => {
        console.log(data);
        var form = document.createElement("form");
        form.setAttribute("method", "POST");
        form.setAttribute("action", "payment-receipt.php");

        var fields = {
          payment_id: response.razorpay_payment_id,
          name: name,
          phone: phone,
          email: email,
          plan: selectedPlan,
          amount: amount
        };

        for (var key in fields) {
          var hiddenField = document.createElement("input");
          hiddenField.setAttribute("type", "hidden");
          hiddenField.setAttribute("name", key);
          hiddenField.setAttribute("value", fields[key]);
          form.appendChild(hiddenField);
        }

        document.body.appendChild(form);
        form.submit();
      });
    },
    "prefill": {
      "name": name,
      "email": email,
      "contact": phone
    },
    "theme": {
      "color": "#3399cc"
    }
  };

  var rzp = new Razorpay(options);
  rzp.open();
}



</script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

</body>
</html>
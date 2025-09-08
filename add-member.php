<?php
session_start();
$isLoggedIn = isset($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Choose Membership Plan</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <style>
    body {
      margin: 0;
      font-family: sans-serif;
      background: #f4f4f4;
    }
    .member-01 {
      padding: 50px 20px;
      text-align: center;
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: #fff;
    }
    .members-title {
      font-size: 2.5em;
      margin-bottom: 40px;
    }
    .members-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    .members-plan-card {
      background: #fff;
      color: #000;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      padding: 30px;
      width: 280px;
      transition: transform 0.3s;
    }
    .members-plan-card:hover {
      transform: scale(1.05);
    }
    .members-plan-card h3 {
      font-size: 1.8em;
      margin-bottom: 10px;
    }
    .members-plan-card p {
      font-size: 1.5em;
      margin-bottom: 20px;
    }
    .members-plan-card ul {
      list-style: none;
      padding: 0;
      margin: 0 0 20px 0;
      text-align: left;
    }
    .members-plan-card ul li {
      margin: 10px 0;
    }
    .members-plan-card button {
      padding: 10px 20px;
      background: #2c5364;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }
    .members-plan-card button:hover {
      background: #203a43;
    }
  </style>
</head>
<body>


<input type="hidden" id="isLoggedIn" value="<?php echo $isLoggedIn ? '1' : '0'; ?>">
<input type="hidden" id="session_name" value="<?php echo $_SESSION['fullname'] ?? ''; ?>">
<input type="hidden" id="session_phone" value="<?php echo $_SESSION['phone'] ?? ''; ?>">
<input type="hidden" id="session_email" value="<?php echo $_SESSION['email'] ?? ''; ?>">

<div class="member-01">
  <h1 class="members-title">Choose Your Membership Plan</h1>

  <div class="members-container">
    <div class="members-plan-card">
      <h3>Basic</h3>
      <p>₹2000</p>
      <ul>
        <li>✔ 2 Events / Month</li>
        <li>✔ Community Access</li>
        <li>✔ Club Newsletter</li>
        <li>✖ VIP Events</li>
      </ul>
      <button onclick="selectPlan('Basic', 2000)">Select Plan</button>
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
      <button onclick="selectPlan('Premium', 5000)">Select Plan</button>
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
      <button onclick="selectPlan('Luxury', 12000)">Select Plan</button>
    </div>
  </div>
</div>

<script>
var selectedPlan = "";

function selectPlan(plan, amount) {
  var isLoggedIn = document.getElementById("isLoggedIn").value;
  selectedPlan = plan;
  if (isLoggedIn === "1") {
    submitApplication(amount);
  } else {
    alert("Please login to continue!");
    window.location.href = "login_register.php";
  }
}

function submitApplication(amount) {
  var name  = document.getElementById("session_name").value;
  var phone = document.getElementById("session_phone").value;
  var email = document.getElementById("session_email").value;

  var options = {
    "key": "rzp_test_41Nyj6VrclMlo7", 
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
        
        var form = document.createElement("form");
        form.setAttribute("method", "POST");
        form.setAttribute("action", "payment-receipt.php");
        form.setAttribute("target", "downloadFrame");

        var fields = {
          payment_id: response.razorpay_payment_id,
          name: name,
          phone: phone,
          email: email,
          plan: selectedPlan,
          amount: amount
        };

        for (var key in fields) {
          var input = document.createElement("input");
          input.type = "hidden";
          input.name = key;
          input.value = fields[key];
          form.appendChild(input);
        }

       
        var iframe = document.createElement("iframe");
        iframe.name = "downloadFrame";
        iframe.style.display = "none";
        document.body.appendChild(iframe);

        document.body.appendChild(form);
        form.submit();

        
        setTimeout(() => {
          window.location.href = "dashboard.php";
        }, 3000);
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

</body>
</html>

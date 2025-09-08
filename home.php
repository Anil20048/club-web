<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Club</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- -----hader------------ -->
<?php include("hader.php"); ?>

<div class="video-background">
  <video autoplay muted loop playsinline>
    <source src="./img/video-06.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>
<section class="home">
  <section class="home-event-highlight">
    <div class="home-event-content">
      <h2>Club Annual Music Night</h2>
      <!-- <p class="home-event-date">📅 July 20, 2025</p> -->
      <p>Get ready for an epic night of non-stop music, dance, and dazzling performances at our Club Annual Music Night! Experience the city’s hottest DJs, sensational live acts, and a party ambience like no other. Groove to electrifying beats under neon lights, enjoy exclusive member perks, and create unforgettable memories with friends. Don’t miss the biggest, boldest, and most awaited clubbing event of the year!</p>
      <!-- <a href="#" class="home-register-btn">Register Now</a> -->
    </div>
    <div class="home-event-image">
      <img src="https://plus.unsplash.com/premium_photo-1708589337999-45bea0bc74f8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE4fHx8ZW58MHx8fHx8" alt="Music Night">
    </div>
  </section>
<section class="home-gallery">
  <h2>Nightlife Moments</h2>
  <p>Step into the world of Midnight Club’s unforgettable nightlife moments. From electrifying music, dazzling lights, every moment is designed to leave you breathless. Relive the highlights of our most happening nights and experience the magic that makes our club the ultimate destination for party lovers.</p>
  <div class="home-gallery-container">

    <div class="home-gallery-item"
    
         data-video ="img\video-05.mp4"
         data-title="Annual Music Night 2025"
         data-description="An unforgettable evening filled with soulful music performances.">
      <img src="https://images.unsplash.com/photo-1632008649281-0846891f76bd?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDEwfHx8ZW58MHx8fHx8" alt="Event 1">
    </div>

    <div class="home-gallery-item"
         data-video="img\video-06.mp4"
         data-title="Club Dance Mania"
         data-description="A night of energy-packed dance performances by club members.">
      <img src="https://plus.unsplash.com/premium_photo-1684525625520-a6e6dbe28612?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDh8fHxlbnwwfHx8fHw%3D" alt="Event 2">
    </div>

    <div class="home-gallery-item"
         data-video="img/video-14.mp4"
         data-title="Award Ceremony Highlights"
         data-description="Celebrating the achievements and contributions of our talented members.">
      <img src="https://images.unsplash.com/photo-1584352877607-71a560ec69e4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDV8fHxlbnwwfHx8fHw%3D" alt="Event 3">
    </div>

  </div>
</section>
<div class="home-modal" id="home-modal">
  <div class="home-modal-content">
    <span class="home-close-btn-01" id="home-close-btn-01">&times;</span>
    <h3 id="home-modal-title"></h3>
    <video  autoplay muted loop playsinline controls id="home-video-player">
     
      <source src="" type="video/mp4">
      
    </video>
    <p id="home-modal-description"></p>
  </div>
</div>
<section class="home-card-gallery">
  <h2>Top Club Events</h2>
  <p>Discover the most exciting nights at Midnight Club with our Top Club Events. From electrifying DJ parties and live music concerts to exclusive themed nights and dance battles, every event promises unforgettable energy, vibrant crowds, and non-stop entertainment. Don’t miss the thrill — join the action today!</p>
  <div class="home-card-gallery-container">
    <div class="home-card">
      <img src="https://media.istockphoto.com/id/2176217132/photo/a-couple-poses-at-a-new-years-party-they-have-fun-with-the-funny-reindeer-ears-and-mouth.webp?a=1&b=1&s=612x612&w=0&k=20&c=9ev7Odnam2JdNoVTDR_rc68SvndXldGFxLnCpJVpR_I=" alt="Event 1">
      <h3>Electro Pulse Party</h3>
      <p>Get ready for Electro Pulse Party a night of thumping bass, electrifying beats, neon vibes, and unstoppable energy. Join the ultimate dancefloor experience and party till sunrise with the coolest crowd!</p>
    </div>
    <div class="home-card">
      <img src="https://media.istockphoto.com/id/1171088871/photo/nice-looking-attractive-lovely-glamorous-adorable-cheerful-positive-elegant-stylish-ladies.jpg?s=612x612&w=0&k=20&c=mP7XaV9Lv6b_2yeuuRB5d-XXD9PZFDy5XRilkidTTVk=" alt="Event 2">
      <h3>Groove Night</h3>
      <p>Join us for Groove Night, where electrifying beats, dazzling lights, and nonstop dance moves create unforgettable memories. Let the music take over and vibe with the coolest crowd in town!</p>
    </div>
    <div class="home-card">
      <img src="https://media.istockphoto.com/id/1357434487/photo/diverse-esport-team-winner-of-the-video-games-tournament-celebrates-victory-cheering-and.jpg?s=612x612&w=0&k=20&c=HXH0VfjqBWSV2etqocmCIpjemoP9qDunv06Dcxw6jUM=" alt="Event 3">
      <h3>Award Ceremony</h3>
      <p>Celebrate excellence at our Award Ceremony, honoring outstanding talent, vibrant members, and unforgettable achievements. Join a night of applause, recognition, and pride with electrifying performances and memorable moments.</p>
    </div>
  </div>
</section>
<section class="home-split-section">
  <div class="home-split-content">
    <h2>Experience the Club Pulse Tonight</h2>
    <p>Experience the Club Pulse Tonight, where electrifying beats, dazzling lights, and an unstoppable vibe take over the floor. Join the city’s most happening crowd for a night of nonstop music, dance, and unforgettable moments. Celebrate the energy, feel the pulse, and be a part of an exclusive club experience that defines nightlife at its finest.</p>
    <!-- <button>Book Your Spot</button> -->
  </div>
  <div class="home-split-image">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Event Banner">
  </div>
</section>
<section class="home-image-viewer">
  <div class="home-thumbnails">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Img 1" onclick="showImage(this)">
   
    <img src="https://images.unsplash.com/photo-1645730826845-cd2ddec9984f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8RGFuY2UlMjBNYW5pYSUyMGNsdWJ8ZW58MHx8MHx8fDA%3D" alt="Img 2" onclick="showImage(this)">
    <img src="https://images.unsplash.com/photo-1649730837323-a6e68ce1b62e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjN8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Img 3" onclick="showImage(this)">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Img 4" onclick="showImage(this)">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Img 1" onclick="showImage(this)">
    <img src="https://images.unsplash.com/photo-1645730826845-cd2ddec9984f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8RGFuY2UlMjBNYW5pYSUyMGNsdWJ8ZW58MHx8MHx8fDA%3D" alt="Img 2" onclick="showImage(this)">
    <img src="https://images.unsplash.com/photo-1649730837323-a6e68ce1b62e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjN8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Img 3" onclick="showImage(this)">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Img 4" onclick="showImage(this)">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Img 1" onclick="showImage(this)">
    <img src="https://images.unsplash.com/photo-1645730826845-cd2ddec9984f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8RGFuY2UlMjBNYW5pYSUyMGNsdWJ8ZW58MHx8MHx8fDA%3D" alt="Img 2" onclick="showImage(this)">
    <img src="https://images.unsplash.com/photo-1649730837323-a6e68ce1b62e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjN8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Img 3" onclick="showImage(this)">
    <img src="https://plus.unsplash.com/premium_photo-1708589337834-89e45b4b1172?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Img 4" onclick="showImage(this)">
  </div>
  <div class="home-main-image">
    <img src="https://plus.unsplash.com/premium_photo-1698169828345-ba0185d4de53?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" id="mainImage" alt="Main Display">
  </div>
</section>
<div class="home-modal" id="imageModal">
  <div class="home-modal-content">
    <span class="home-close-btn" onclick="closeModalhome()">&times;</span>

    <div class="home-modal-thumbnails">
      <img src="https://plus.unsplash.com/premium_photo-1745626565625-27ee9c7452d6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NDV8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 1" onclick="showInModal(this)">
      <img src="https://images.unsplash.com/photo-1708094018395-76f466d43a68?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NzF8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 2" onclick="showInModal(this)">
      <img src="https://plus.unsplash.com/premium_photo-1698169828335-73cc0d426722?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NTd8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 3" onclick="showInModal(this)">
      <img src="https://images.unsplash.com/photo-1575836007804-8757eeda239c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Njd8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 4" onclick="showInModal(this)">
       <img src="https://plus.unsplash.com/premium_photo-1745626565625-27ee9c7452d6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NDV8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 1" onclick="showInModal(this)">
      <img src="https://images.unsplash.com/photo-1708094018395-76f466d43a68?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NzF8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 2" onclick="showInModal(this)">
      <img src="https://plus.unsplash.com/premium_photo-1698169828335-73cc0d426722?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NTd8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 3" onclick="showInModal(this)">
      <img src="https://images.unsplash.com/photo-1575836007804-8757eeda239c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Njd8fERhbmNlJTIwTWFuaWElMjBjbHVifGVufDB8fDB8fHww" alt="Thumb 4" onclick="showInModal(this)">
    </div>

   <div class="home-modal-main">
      <img src="https://plus.unsplash.com/premium_photo-1719066378331-780791f12ae7?w=600" id="modalMainImage" alt="Modal Display">
    </div>
  </div>
</div>
<section class="home-content-video">
  <div class="home-content">
    <h2>Enter the Ultimate Nightlife Zone</h2>
    <p>Enter the Ultimate Nightlife Zone, where every night transforms into an unforgettable celebration. From heart-pounding beats and dazzling light shows to energetic crowds and electrifying performances, this is the place where true party lovers gather. Dance till dawn, vibe with the best DJs, and create memories that last forever. Join the city’s most happening nightlife experience and be a part of the madness you’ll never forget.</p>
    <!-- <a href="about.html" class="home-btn">Learn More</a> -->
  </div>

  <div class="home-video">
    <video controls autoplay muted loop playsinline>
      <source src="./img/video-07.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>
</section>

<section class="home-testimonials">
  <h2>What Our Members Say</h2>
  <div class="home-testimonials-container">

    <div class="home-testimonial-card">
      <div class="home-testimonial-top">
        <img src="./img/testi-4.jpg" alt="Member 1">
        <div>
          <h3>Rohit Sharma</h3>
          <p class="home-member-role">Senior Member</p>
        </div>
      </div>
      <p class="home-member-review">"Amazing club atmosphere! Events are always well organized and the staff is super friendly."</p>
    </div>

    <div class="home-testimonial-card">
      <div class="home-testimonial-top">
        <img src="./img/hi1.jpeg" alt="Member 2">
        <div>
          <h3>Rahul Pal</h3>
          <p class="home-member-role">Premium Member</p>
        </div>
      </div>
      <p class="home-member-review">"I love the community vibes here. Made so many great friends through the events."</p>
    </div>

    <div class="home-testimonial-card">
      <div class="home-testimonial-top">
        <img src="./img/hi3.jpeg" alt="Member 3">
        <div>
          <h3>Alok Yadav</h3>
          <p class="home-member-role">Club Member</p>
        </div>
      </div>
      <p class="home-member-review">"Best club in town! From music nights to sports events, everything is top notch."</p>
    </div>

  </div>
</section>

<!-- -----hader------------ -->
<?php include("footer.php"); ?>
<script>
  const galleryItems = document.querySelectorAll(".home-gallery-item");
  const modal = document.getElementById("home-modal");
  const videoPlayer = document.getElementById("home-video-player");
  const videoSource = videoPlayer.querySelector("source");
  const closeBtn = document.getElementById("home-close-btn-01");
  const modalTitle = document.getElementById("home-modal-title");
  const modalDescription = document.getElementById("home-modal-description");

  galleryItems.forEach(item => {
    item.addEventListener("click", () => {
      const videoSrc = item.getAttribute("data-video");
      const title = item.getAttribute("data-title");
      const description = item.getAttribute("data-description");

      videoSource.src = videoSrc;
      videoPlayer.load();
      modalTitle.textContent = title;
      modalDescription.textContent = description;

      modal.classList.add("active");
    });
  });

  closeBtn.addEventListener("click", () => {
    modal.classList.remove("active");
    videoPlayer.pause();
    videoPlayer.currentTime = 0;
  });

  modal.addEventListener("click", (e) => {
    if (e.target === modal) {
      modal.classList.remove("active");
      videoPlayer.pause();
      videoPlayer.currentTime = 0;
    }
  });
    function showImage(imgElement) {
    document.getElementById('mainImage').src = imgElement.src;
  }

  function showInModal(imgElement) {
    document.getElementById('modalMainImage').src = imgElement.src;
  }

  function closeModalhome() {
    document.getElementById('imageModal').style.display = 'none';
  }

  document.getElementById('mainImage').onclick = function() {
    document.getElementById('imageModal').style.display = 'flex';
  }
</script>
</body>
</html>

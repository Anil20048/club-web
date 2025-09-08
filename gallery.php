
<?php include 'config.php'; ?>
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
    <section class="gallerys-hero-banner">
  <div class="gallerys-hero-content">
    <!-- <h1>Our Club Gallery</h1>
    <p>Relive the wildest nights, epic parties, and unforgettable memories captured at Midnight Club.</p> -->
  </div>
</section>
<section class="gallerys-image-grid">
  <h2 class="gallery-section-title">Event Posters & Flyers</h2>

  <div class="gallerys-grid-container">

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/1172845438/photo/happy-group-of-people-dancing-at-a-nightclub-and-celebrating-a-birthday.jpg?s=612x612&w=0&k=20&c=_U454N38qUfSB6eLFGAoEwPNoPgyabQBpb-ZaZfubRY="
        alt="Poster 1"
        onclick="openGallerysLightbox(this.src)">
    </div>

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/1310291771/photo/young-friends-dancing-and-having-fun-together-in-nightclub.jpg?s=612x612&w=0&k=20&c=-9oQ3Uk6Hmn1DLk-Gl8Fq-J9sWVc8nrpVlha9WDIclc="
        alt="Poster 2"
        onclick="openGallerysLightbox(this.src)">
    </div>

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/1500495393/photo/multiracial-couple-dancing-in-club.jpg?s=612x612&w=0&k=20&c=UM7mNmdJTNSoInyea-EYbcIH6Y0jBFsOFE_6oUOanbw="
        alt="Poster 3"
        onclick="openGallerysLightbox(this.src)">
    </div>

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/171083569/photo/friends-dancing-at-nightclub.jpg?s=612x612&w=0&k=20&c=S7emgcDhhNjWj7CPxGFPdEwqWZbtoAAqYpcR4Gg33cM="
        alt="Poster 4"
        onclick="openGallerysLightbox(this.src)">
    </div>
 <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/1150014831/photo/young-people-dancing-in-night-club.jpg?s=612x612&w=0&k=20&c=ssbgz8Or7K3AXUQj7VB5zcNh9F_1lWh-zBv0mMrYAMY="
        alt="Poster 1"
        onclick="openGallerysLightbox(this.src)">
    </div>

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/869492768/photo/people-have-fun-at-the-new-years-party-in-the-foreground-a-guy-and-a-girl-are-dancing.jpg?s=612x612&w=0&k=20&c=DhFbzCPiRhagWFQunPWFlapI7ohT72sK45a02MoVeew="
        alt="Poster 2"
        onclick="openGallerysLightbox(this.src)">
    </div>

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/171083564/photo/portrait-of-friends-at-nightclub.jpg?s=612x612&w=0&k=20&c=CjCLhaKTjzx-rwQDZkCJzlt0ASGWLgEU7gXrtd9X7LY="
        alt="Poster 3"
        onclick="openGallerysLightbox(this.src)">
    </div>

    <div class="gallerys-grid-card">
      <img src="https://media.istockphoto.com/id/700515770/photo/happy-friends-dancing.jpg?s=612x612&w=0&k=20&c=2BBHUF1DezvUeJZKqZeYFHuFl8_eh58g1KTHUs0MjgE="
        alt="Poster 4"
        onclick="openGallerysLightbox(this.src)">
    </div>
  </div>
</section>

<div class="gallerys-lightbox" id="openGallerysLightbox">
  <span class="gallerys-close-btn" onclick="closeGallerysLightbox()">×</span>
  <img id="gallerysLightboxImg" src="" alt="Poster View">
</div>
<section class="gallery-video-gallery-section">
  <h2 class="gallery-section-title">Video Gallery</h2>

  <div class="gallery-video-gallery">

    <div class="gallery-video-item">
      <video src="./img/video-10.mp4" onclick="openVideo('./img/video-10.mp4')" muted autoplay loop></video>
      <h4>Neon Party Highlights</h4>
    </div>

    <div class="gallery-video-item">
      <video src="./img/video-09.mp4" onclick="openVideo('./img/video-09.mp4')" muted autoplay loop></video>
      <h4>Bollywood Night</h4>
    </div>

    <div class="gallery-video-item">
      <video src="./img/video-08.mp4" onclick="openVideo('./img/video-08.mp4')" muted autoplay loop></video>
      <h4>DJ Evening</h4>
    </div>

  </div>
</section>

<!-- Video Popup -->
<div class="gallery-video-popup" id="videoPopup">
  <span class="gallery-close-btn" onclick="closeVideo()">×</span>
  <video id="popupVideo" controls autoplay></video>
</div>
<section class="gallery-event-gallery-section">
  <h2 class="gallery-section-title-01">Event Posters & Flyers</h2>

  <div class="gallery-event-gallery">

    <div class="gallery-event-item">
      <img src="https://images.unsplash.com/photo-1675876029104-d5fd6930ed99?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDM0fHx8ZW58MHx8fHx8" alt="Poster 1" onclick="openPoster('https://images.unsplash.com/photo-1675876029104-d5fd6930ed99?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDM0fHx8ZW58MHx8fHx8')">
    </div>

    <div class="gallery-event-item">
      <img src="https://images.unsplash.com/photo-1628551019301-70b9e885b68f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDM3fHx8ZW58MHx8fHx8" alt="Poster 2" onclick="openPoster('https://images.unsplash.com/photo-1628551019301-70b9e885b68f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDM3fHx8ZW58MHx8fHx8')">
    </div>

    <div class="gallery-event-item">
      <img src="https://images.unsplash.com/photo-1562203221-84a4acfddcd8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDQ3fHx8ZW58MHx8fHx8" alt="Poster 3" onclick="openPoster('https://images.unsplash.com/photo-1562203221-84a4acfddcd8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDQ3fHx8ZW58MHx8fHx8')">
    </div>

    <div class="gallery-event-item">
      <img src="https://images.unsplash.com/photo-1746564464773-318916fe7c77?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDU5fHx8ZW58MHx8fHx8" alt="Poster 4" onclick="openPoster('https://images.unsplash.com/photo-1746564464773-318916fe7c77?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDU5fHx8ZW58MHx8fHx8')">
    </div>

  </div>
</section>

<!-- Poster Lightbox Popup -->
<div class="gallery-event-popup" id="posterPopup">
  <span class="gallery-event-close-btn" onclick="closePoster()">×</span>
  <img id="popupPoster" src="" alt="Poster View">
</div>
<section class="gallery-performance-gallery-section">
  <h2 class="gallery-section-title-02">Special Performances</h2>

  <div class="gallery-performance-gallery">

    <div class="gallery-performance-item">
      <img src="https://plus.unsplash.com/premium_photo-1683299265463-34e08b21c12f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDEzfHx8ZW58MHx8fHx8" alt="Performance 1" onclick="openPerformance('https://plus.unsplash.com/premium_photo-1683299265463-34e08b21c12f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDEzfHx8ZW58MHx8fHx8')">
      <h4>DJ Sonic Live</h4>
    </div>

    <div class="gallery-performance-item">
      <img src="https://images.unsplash.com/photo-1731596152912-249a2511f966?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D" alt="Performance 2" onclick="openPerformance('https://images.unsplash.com/photo-1731596152912-249a2511f966?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D')">
      <h4>Bollywood Night</h4>
    </div>

    <div class="gallery-performance-item">
      <img src="https://plus.unsplash.com/premium_photo-1661759013744-4754d402459d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDU3fHx8ZW58MHx8fHx8" alt="Performance 3" onclick="openPerformance('https://plus.unsplash.com/premium_photo-1661759013744-4754d402459d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDU3fHx8ZW58MHx8fHx8')">
      <h4>Fire Dance Act</h4>
    </div>

    <div class="gallery-performance-item">
      <img src="https://plus.unsplash.com/premium_photo-1698505302278-4ebc0222fd0a?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Q2VsZWJyaXR5JTIwR3Vlc3QlMjBTdGFyJTIwcGFydHklMjBjbHVifGVufDB8fDB8fHww" alt="Performance 4" onclick="openPerformance('https://plus.unsplash.com/premium_photo-1698505302278-4ebc0222fd0a?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Q2VsZWJyaXR5JTIwR3Vlc3QlMjBTdGFyJTIwcGFydHklMjBjbHVifGVufDB8fDB8fHww')">
      <h4>Celebrity Guest Star</h4>
    </div>

  </div>
</section>
<section class="club-gallery-video-content-section">
  <div class="club-gallery-video-content-container">

    <!-- Left Video -->
    <div class="club-gallery-video-content-video">
      <video controls poster ="images/video-thumb3.jpg" muted autoplay loop>
        <source src="./img/video16.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>

    <!-- Right Text Content -->
    <div class="club-gallery-video-content-text">
      <h2 class="club-gallery-video-content-title">Exclusive Club Tour</h2>
      <p class="club-gallery-video-content-description">
        Experience the vibe of our club through this exclusive video tour — from the electrifying dance floor to the luxurious VIP lounges, pulsating lights, and themed night events. Whether you’re looking for music, glamour, or unforgettable memories, this video captures it all!
      </p>
    </div>

  </div>
</section>

<!-- Performance Lightbox Popup -->
<div class="gallery-performance-popup" id="performancePopup">
  <span class="gallery-performance-close-btn" onclick="closePerformance()">×</span>
  <img id="popupPerformance" src="" alt="Performance View">
</div>
<section class="gallery-award-gallery-section">
  <h2 class="gallery-section-title-03">Awards & Trophies</h2>

  <div class="gallery-award-gallery">

    <div class="gallery-award-item">
      <img src="https://images.unsplash.com/photo-1675116268708-fc6e94f4ced8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDMxfHx8ZW58MHx8fHx8" alt="Award 1" onclick="openAward('https://images.unsplash.com/photo-1675116268708-fc6e94f4ced8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDMxfHx8ZW58MHx8fHx8')">
      <h4>Best Night Club 2024</h4>
    </div>

    <div class="gallery-award-item">
      <img src="https://images.unsplash.com/photo-1713450607807-2463fd4e0aae?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDIyfHx8ZW58MHx8fHx8" alt="Award 2" onclick="openAward('https://images.unsplash.com/photo-1713450607807-2463fd4e0aae?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDIyfHx8ZW58MHx8fHx8')">
      <h4>DJ Party Excellence</h4>
    </div>

    <div class="gallery-award-item">
      <img src="https://plus.unsplash.com/premium_photo-1667514668700-9be133c3dc20?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8U2FmZXR5JTIwQXdhcmQlMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D" alt="Award 3" onclick="openAward('https://plus.unsplash.com/premium_photo-1667514668700-9be133c3dc20?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8U2FmZXR5JTIwQXdhcmQlMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D')">
      <h4>Safety Award</h4>
    </div>

    <div class="gallery-award-item">
      <img src="https://plus.unsplash.com/premium_photo-1661288526400-05012bbf8475?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDY2fHx8ZW58MHx8fHx8" alt="Award 4" onclick="openAward('https://plus.unsplash.com/premium_photo-1661288526400-05012bbf8475?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDY2fHx8ZW58MHx8fHx8')">
      <h4>Event of the Year</h4>
    </div>

  </div>
</section>

<!-- Award Lightbox Popup -->
<div class="gallery-award-popup" id="awardPopup">
  <span class="gallery-award-close-btn" onclick="closeAward()">×</span>
  <img id="popupAward" src="" alt="Award View">
</div>
<section class="gallery-party-gallery-section">
  <h2 class="gallery-section-title-04">Member Party Moments</h2>

  <div class="gallery-party-gallery">

    <div class="gallery-party-item">
      <img src="https://plus.unsplash.com/premium_photo-1711392741145-27815ca61e1c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8TWVtYmVyJTIwUGFydHklMjBNb21lbnRzJTIwY2x1YiUyMHBhcnR5fGVufDB8fDB8fHww" alt="Party 1" onclick="openParty('https://plus.unsplash.com/premium_photo-1711392741145-27815ca61e1c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8TWVtYmVyJTIwUGFydHklMjBNb21lbnRzJTIwY2x1YiUyMHBhcnR5fGVufDB8fDB8fHww')">
    </div>

    <div class="gallery-party-item">
      <img src="https://plus.unsplash.com/premium_photo-1693266696734-f7cad111728e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fE1lbWJlciUyMFBhcnR5JTIwTW9tZW50cyUyMGNsdWIlMjBwYXJ0eXxlbnwwfHwwfHx8MA%3D%3D" alt="Party 2" onclick="openParty('https://plus.unsplash.com/premium_photo-1693266696734-f7cad111728e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fE1lbWJlciUyMFBhcnR5JTIwTW9tZW50cyUyMGNsdWIlMjBwYXJ0eXxlbnwwfHwwfHx8MA%3D%3D')">
    </div>

    <div class="gallery-party-item">
      <img src="https://plus.unsplash.com/premium_photo-1693266696888-c102139c3ae6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDR8fHxlbnwwfHx8fHw%3D" alt="Party 3" onclick="openParty('https://plus.unsplash.com/premium_photo-1693266696888-c102139c3ae6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDR8fHxlbnwwfHx8fHw%3D')">
    </div>

    <div class="gallery-party-item">
      <img src="https://plus.unsplash.com/premium_photo-1724260602564-78f868702062?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8" alt="Party 4" onclick="openParty('https://plus.unsplash.com/premium_photo-1724260602564-78f868702062?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE2fHx8ZW58MHx8fHx8')">
    </div>

  </div>
</section>
<section class="club-gallery-video-section">
  <h2 class="club-gallery-video-title">Club Video Highlights</h2>

  <div class="club-gallery-video-grid">

    <!-- Video Item 1 -->
    <div class="club-gallery-video-item">
      <video controls poster  ="images/video-thumb1.jpg" muted autoplay loop>
        <source src="./img/video17.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
      <h4>New Year Party Highlights</h4>
      <p>Enjoy the electrifying moments from our epic New Year’s bash — with live DJ, dance-offs, and celebrity appearances!</p>
    </div>

    <!-- Video Item 2 -->
    <div class="club-gallery-video-item">
      <video controls  ="images/video-thumb2.jpg" muted autoplay loop>
        <source src="./img/video-13.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
      <h4>Halloween Bash 2024</h4>
      <p>Relive the scariest, craziest, and most fun-filled Halloween party in town — only at our club!</p>
    </div>
    <div class="club-gallery-video-item">
      <video controls  ="images/video-thumb2.jpg" muted autoplay loop>
        <source src="./img/video-14.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
      <h4>Halloween Bash 2024</h4>
      <p>Relive the scariest, craziest, and most fun-filled Halloween party in town — only at our club!</p>
    </div>

</section>

<section class="gallery-theme-gallery-section">
  <h2 class="gallery-section-title-05">Theme Night Galleries</h2>

  <div class="gallery-theme-gallery">

    <div class="gallery-theme-item">
      <img src="https://images.unsplash.com/photo-1722520515902-c278983f9c19?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDd8fHxlbnwwfHx8fHw%3D" alt="Theme 1" onclick="openTheme('https://images.unsplash.com/photo-1722520515902-c278983f9c19?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDd8fHxlbnwwfHx8fHw%3D')">
      <h4>Neon Night</h4>
    </div>

    <div class="gallery-theme-item">
      <img src="https://media.istockphoto.com/id/2026872920/photo/group-of-diverse-energetic-and-attractive-women-dancing-friends-enjoying-night-party-young.jpg?s=612x612&w=0&k=20&c=bIiVGi2vQobfDgne4yJrof2kzL0u4EBH4g-S_E2DanY=" alt="Theme 2" onclick="openTheme('https://media.istockphoto.com/id/2026872920/photo/group-of-diverse-energetic-and-attractive-women-dancing-friends-enjoying-night-party-young.jpg?s=612x612&w=0&k=20&c=bIiVGi2vQobfDgne4yJrof2kzL0u4EBH4g-S_E2DanY=')">
      <h4>Bollywood Bash</h4>
    </div>

    <div class="gallery-theme-item">
      <img src="https://media.istockphoto.com/id/1180091510/photo/dancing-through-the-night.jpg?s=612x612&w=0&k=20&c=lXBLnH3-9icoNMj9tmVK9RaJcVrxubzHHlETLeXxl00=" alt="Theme 3" onclick="openTheme('https://media.istockphoto.com/id/1180091510/photo/dancing-through-the-night.jpg?s=612x612&w=0&k=20&c=lXBLnH3-9icoNMj9tmVK9RaJcVrxubzHHlETLeXxl00=')">
      <h4>Retro Night</h4>
    </div>

    <div class="gallery-theme-item">
      <img src="https://images.unsplash.com/photo-1717185358810-a17fe71b1f27?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fEhhbGxvd2VlbiUyMEJhc2glMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D" alt="Theme 4" onclick="openTheme('https://images.unsplash.com/photo-1717185358810-a17fe71b1f27?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fEhhbGxvd2VlbiUyMEJhc2glMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D')">
      <h4>Halloween Bash</h4>
    </div>

  </div>
</section>
<section class="club-gallery-section-intro">
  <div class="club-gallery-intro-container">

    <div class="club-gallery-intro-content">
      <h2 class="club-gallery-intro-title">Welcome to Our Club Gallery</h2>
      <p class="club-gallery-intro-description">
        Step into the world of electrifying nights, unforgettable parties, theme events, and celebrity moments — captured forever in our exclusive photo & video gallery. Explore award nights, member celebrations, theme parties, and more. Relive the memories, and feel the vibe of the city's hottest club, right here in our gallery!
      </p>
    </div>

    <div class="club-gallery-intro-image-wrapper">
      <img src="https://media.istockphoto.com/id/1172716978/photo/smiling-girls-taking-selfie-in-a-night-club.jpg?s=612x612&w=0&k=20&c=-5Hb4T6ABCO3vMtHf4qTZcuIozaz5NUbxpoTkH_xQbw=" alt="Club Gallery Overview" class="club-gallery-intro-image">
    </div>

  </div>
</section>


<div class="gallery-theme-popup" id="themePopup">
  <span class="gallery-theme-close-btn" onclick="closeTheme()">×</span>
  <img id="popupTheme" src="" alt="Theme View">
</div>


<div class="gallery-party-popup" id="partyPopup">
  <span class="gallery-party-close-btn" onclick="closeParty()">×</span>
  <img id="popupParty" src="" alt="Party View">
</div>
<!-- <section class="gallery-week-section">
  <h2 class="gallery-section-title">Photo of the Week</h2>

  <div class="gallery-week-highlight">
    <img src="https://images.unsplash.com/photo-1723209945923-081d1ebdd148?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDM0fHx8ZW58MHx8fHx8" alt="Photo of the Week" onclick="openWeekPhoto('https://images.unsplash.com/photo-1723209945923-081d1ebdd148?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDM0fHx8ZW58MHx8fHx8')">
    <h4>Celebration Moment - July Week 1</h4>
  </div>
</section> -->

<!-- Photo of the Week Popup -->
<!-- <div class="gallery-week-popup" id="weekPopup">
  <span class="gallery-week-close-btn" onclick="closeWeekPhoto()">×</span>
  <img id="popupWeekPhoto" src="" alt="Photo of the Week View">
</div> -->
<section class="gallery-guest-gallery-section">
  <h2 class="gallery-section-title-07">Special Guest Visits</h2>

  <div class="gallery-guest-gallery">

    <div class="gallery-guest-item">
      <img src="https://images.unsplash.com/photo-1728488260966-f8bb66288a8f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fERKJTIwQWxleCUyMEdsb2JhbCUyMFNwZWNpYWwlMjBHdWVzdCUyMFZpc2l0cyUyMGNsdWIlMjBwYXJ0eXxlbnwwfHwwfHx8MA%3D%3D" alt="Guest 1" onclick="openGuest('https://images.unsplash.com/photo-1728488260966-f8bb66288a8f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fERKJTIwQWxleCUyMEdsb2JhbCUyMFNwZWNpYWwlMjBHdWVzdCUyMFZpc2l0cyUyMGNsdWIlMjBwYXJ0eXxlbnwwfHwwfHx8MA%3D%3D')">
      <h4>DJ Alex Global</h4>
    </div>

    <div class="gallery-guest-item">
      <img src="https://images.unsplash.com/photo-1612307302592-e726f6272450?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fEJvbGx5d29vZCUyMFN0YXIlMjBTcGVjaWFsJTIwR3Vlc3QlMjBWaXNpdHMlMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D" alt="Guest 2" onclick="openGuest('https://images.unsplash.com/photo-1612307302592-e726f6272450?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fEJvbGx5d29vZCUyMFN0YXIlMjBTcGVjaWFsJTIwR3Vlc3QlMjBWaXNpdHMlMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D')">
      <h4>Bollywood Star</h4>
    </div>

    <div class="gallery-guest-item">
      <img src="https://plus.unsplash.com/premium_photo-1726869970310-be802d863df0?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8SW5mbHVlbmNlciUyME1lZXQlMjBTcGVjaWFsJTIwR3Vlc3QlMjBWaXNpdHMlMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D" alt="Guest 3" onclick="openGuest('https://plus.unsplash.com/premium_photo-1726869970310-be802d863df0?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8SW5mbHVlbmNlciUyME1lZXQlMjBTcGVjaWFsJTIwR3Vlc3QlMjBWaXNpdHMlMjBjbHViJTIwcGFydHl8ZW58MHx8MHx8fDA%3D')">
      <h4>Influencer Meet</h4>
    </div>

    <div class="gallery-guest-item">
      <img src="https://images.unsplash.com/photo-1733348924853-e8b956994a10?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8RmFzaGlvbiUyMENlbGVicml0eSUyMFNwZWNpYWwlMjBHdWVzdCUyMFZpc2l0cyUyMGNsdWIlMjBwYXJ0eXxlbnwwfHwwfHx8MA%3D%3D" alt="Guest 4" onclick="openGuest('https://images.unsplash.com/photo-1733348924853-e8b956994a10?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8RmFzaGlvbiUyMENlbGVicml0eSUyMFNwZWNpYWwlMjBHdWVzdCUyMFZpc2l0cyUyMGNsdWIlMjBwYXJ0eXxlbnwwfHwwfHx8MA%3D%3D')">
      <h4>Fashion Celebrity</h4>
    </div>

  </div>
</section>

<!-- Guest Lightbox Popup -->
<div class="gallery-guest-popup" id="guestPopup">
  <span class="gallery-guest-close-btn" onclick="closeGuest()">×</span>
  <img id="popupGuest" src="" alt="Guest View">
</div>
<!-- -----hader------------ -->
<?php include("footer.php"); ?>
<script>
  function openGallerysLightbox(src) {
    document.getElementById("gallerysLightboxImg").src = src;
    document.getElementById("openGallerysLightbox").style.display = "flex";
  }

  function closeGallerysLightbox() {
    document.getElementById("openGallerysLightbox").style.display = "none";
  }


function openVideo(videoSrc) {
  document.getElementById("popupVideo").src = videoSrc;
  document.getElementById("videoPopup").style.display = "flex";
}

function closeVideo() {
  var video = document.getElementById("popupVideo");
  video.pause();
  video.src = "";
  document.getElementById("videoPopup").style.display = "none";
}
function openPoster(posterSrc) {
  document.getElementById("popupPoster").src = posterSrc;
  document.getElementById("posterPopup").style.display = "flex";
}

function closePoster() {
  document.getElementById("posterPopup").style.display = "none";
}
function openPerformance(performanceSrc) {
  document.getElementById("popupPerformance").src = performanceSrc;
  document.getElementById("performancePopup").style.display = "flex";
}

function closePerformance() {
  document.getElementById("performancePopup").style.display = "none";
}
function openAward(awardSrc) {
  document.getElementById("popupAward").src = awardSrc;
  document.getElementById("awardPopup").style.display = "flex";
}

function closeAward() {
  document.getElementById("awardPopup").style.display = "none";
}
function openParty(partySrc) {
  document.getElementById("popupParty").src = partySrc;
  document.getElementById("partyPopup").style.display = "flex";
}

function closeParty() {
  document.getElementById("partyPopup").style.display = "none";
}
function openTheme(themeSrc) {
  document.getElementById("popupTheme").src = themeSrc;
  document.getElementById("themePopup").style.display = "flex";
}

function closeTheme() {
  document.getElementById("themePopup").style.display = "none";
}

function openGuest(guestSrc) {
  document.getElementById("popupGuest").src = guestSrc;
  document.getElementById("guestPopup").style.display = "flex";
}

function closeGuest() {
  document.getElementById("guestPopup").style.display = "none";
}

</script>
</body>
</html>
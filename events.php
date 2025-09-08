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


    <section class="hero-section-Events">
  <img src="https://media.istockphoto.com/id/2221282420/photo/young-people-dancing-at-the-club-indoors.jpg?s=612x612&w=0&k=20&c=ZZuNcdaTQZT8AXi37yMvG_4lYkO0GC_NOKZJALy6pjY=" alt="Hero Banner" class="hero-img-Events">
  <div class="hero-content-Events">
    <!-- <h1>Welcome to Midnight Events</h1> -->
  </div>
</section>
<section class="upcoming-events">
  <h2 class="section-title"> Upcoming Club Events</h2>
  <div class="events-wrapper">

    <div class="event-card">
      <img src="https://media.istockphoto.com/id/592021442/photo/fun-time-party-time.jpg?s=612x612&w=0&k=20&c=jcADkgOhVAu8zdqT2mydoZBTDTKZ3WFP_zjbE5mKJ2E=" alt="DJ Night">
      <div class="event-info">
        <h3>DJ Night Fever</h3>
        <p class="event-date">📆 July 15, 2025</p>
        <p>Non-stop EDM, Hip-hop & Bollywood mixes by top DJs.</p>
        <p class="event-time">🕒 9:00 PM onwards</p>
        <p class="event-price">🎟️ ₹799 per head</p>
        <a href="booking.php" class="event-btn">Book Now</a>
      </div>
    </div>

    <div class="event-card">
      <img src="https://media.istockphoto.com/id/1596024141/photo/modern-group-of-caucasian-friends-dancing-during-an-house-party.jpg?s=612x612&w=0&k=20&c=KUc1DYZSxRzOpCNF1s19fWtFBzKrAfeBmIk9eRWw-WA=" alt="Ladies Night">
      <div class="event-info">
        <h3>Ladies Night</h3>
        <p class="event-date">📆 July 20, 2025</p>
        <p>Free drinks for ladies & special music <br/> lineup.</p>
        <p class="event-time">🕒 8:00 PM onwards</p>
        <p class="event-price">🎟️ ₹499 per head</p>
        <a href="booking.php" class="event-btn">Book Now</a>
      </div>
    </div>

    <div class="event-card">
      <img src="https://media.istockphoto.com/id/840343610/photo/unity-in-modern-band.jpg?s=612x612&w=0&k=20&c=Jlr2b05VMPE50Gch2423PH5CmH4ZrMfwv_vlZFYImDE=" alt="Live Band Performance">
      <div class="event-info">
        <h3>Live Band Jam</h3>
        <p class="event-date">📆 July 25, 2025</p>
        <p>Enjoy soulful live performances & acoustic sessions.</p>
        <p class="event-time">🕒 7:30 PM onwards</p>
        <p class="event-price">🎟️ ₹599 per head</p>
        <a href="booking.php" class="event-btn">Book Now</a>
      </div>
    </div>

  </div>
</section>
<section class="event-highlights">
  <div class="highlight-video">
    <video   autoplay muted loop controls poster="./images/event-thumb.jpg">
      <source src="./img/video-08.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>

  <div class="highlight-content">
    <h2 class="highlight-title">Club Night Recap</h2>
    <p class="highlight-text">
     "Relive the magic of our electrifying club nights with this vibrant recap. From heart-pounding DJ beats to dazzling neon lights and ecstatic dance floors, every moment was a celebration. Witness unforgettable memories, laughter, and wild party vibes as our members came together for a night of music, energy, and pure entertainment. You’ll wish you were there!"
    </p>
    <a href="gallery.php" class="highlight-btn">View Event Gallery</a>
  </div>
</section>
<section class="why-join-events">
  <h2 class="section-title-events">Why Join Our Events?</h2>
  <div class="why-wrapper-events">

    <div class="why-card-events">
      <div class="why-card-top-events">
        <img src="https://media.istockphoto.com/id/2064400144/photo/dj-musician-man-playing-and-mixing-a-song-with-a-turntable-and-headphone-dance-party-excited.jpg?s=612x612&w=0&k=20&c=yUfv5Wr1bHhDkGRuhKbJL3h3rpKFXrq7Gz4UvT9ITcw=" alt="DJ Icon">
        <h3>Top DJs & Live Performances</h3>
      </div>
      <p>Dance to electrifying beats by India’s best DJs & experience thrilling live acts.</p>
    </div>

    <div class="why-card-events">
      <div class="why-card-top-events">
        <img src="https://media.istockphoto.com/id/1230490549/photo/cheerful-young-company-celebrates-birthday-in-a-nightclub.jpg?s=612x612&w=0&k=20&c=Yw9bx816gb47etLy0d7hF8-J5ktFxHATtgqjq4qGP6g=" alt="Party Icon">
        <h3>Exclusive Theme Parties</h3>
      </div>
      <p>From Neon Paint Parties to Masquerade Balls — every weekend has a new vibe!</p>
    </div>

    <div class="why-card-events">
      <div class="why-card-top-events">
        <img src="https://media.istockphoto.com/id/1363586742/vector/night-club-big-sale-neon-text-vector-illustration.jpg?s=612x612&w=0&k=20&c=NbiE3BbzGpS6VR2eDDCqpJhgutyjqc89pf3BggRWt3s=" alt="Offer Icon">
        <h3>Special Offers & Discounts</h3>
      </div>
      <p>Exciting free drinks, lucky draws & event-night combos for members & groups.</p>
    </div>

    <div class="why-card-events">
      <div class="why-card-top-events">
        <img src="https://media.istockphoto.com/id/1288545604/photo/group-of-people-dance-in-disco-night-club-to-the-beat-of-music-from-dj-on-stage.jpg?s=612x612&w=0&k=20&c=m2n5vlU-xlG_iFuC0dsm5oxEVLwr4RfUOcDZ9ENxCHs=" alt="Safety Icon">
        <h3>Safe & Premium Ambience</h3>
      </div>
      <p>100% safe environment, bouncers, valet parking & hygienic food & drinks service.</p>
    </div>

  </div>
</section>

<section class="past-events-gallery">
  <h2 class="past-events-gallery-title"> Past Event Highlights</h2>

  <div class="past-events-gallery-wrapper">

    <div class="past-events-gallery-item">
      <img src="https://media.istockphoto.com/id/1299657418/photo/group-of-people-dance-in-disco-night-club-to-the-beat-of-music-from-dj-on-stage.jpg?s=612x612&w=0&k=20&c=8VyuAIx-TeqASLXhqihUmx21JnrmjCF9BQ2u6zJr-d8=" alt="Event 1">
    </div>

    <div class="past-events-gallery-item">
      <img src="https://media.istockphoto.com/id/504525466/photo/brides-squad.jpg?s=612x612&w=0&k=20&c=KPPgCM6aM5krVUElYZyz43jAq0vK87Mh2ITzeS1RCCo=" alt="Event 2">
    </div>

    <div class="past-events-gallery-item">
      <img src="https://media.istockphoto.com/id/488089044/photo/keep-calm-its-ladies-night.jpg?s=612x612&w=0&k=20&c=fsJhcqWKv0jwlZcINFGd17T1OTdM3xS7tqNG9LzA7C8=" alt="Event 3">
    </div>

    <div class="past-events-gallery-item">
      <img src="https://media.istockphoto.com/id/184953421/photo/party-friends.jpg?s=612x612&w=0&k=20&c=jzdUFDiZm4cy2QKf_KF-PW1dXmZ0cy9pGbNoPHg_gG8=" alt="Event 4">
    </div>

  </div>

  <a href="gallery.php" class="past-events-gallery-btn">View Full Gallery</a>
</section>
<section class="events-booking-cta">
  <div class="events-cta-wrapper">

    <div class="events-cta-image">
      <img src="https://media.istockphoto.com/id/171083570/photo/friends-dancing-at-nightclub.jpg?s=612x612&w=0&k=20&c=fi4T8uhwznEF0zF9nogFf4CQdzQbTUY8BlAciizD1Nk=" alt="Event Booking">
    </div>

    <div class="events-cta-content">
      <h2>Reserve Your Spot for the Next Party</h2>
      <p>Reserve your spot for the next electrifying party at Midnight Club! Don’t miss out on an unforgettable night filled with high-energy DJ beats, dazzling lights, delicious drinks, and an awesome crowd. Whether you're coming solo or with friends, secure your place now and be part of the city's most happening nightlife experience!</p>
      <a href="booking.php" class="events-book-btn">Book Now</a>
    </div>
  </div>
</section>


<section class="club-events-testimonials">
  <h2 class="club-events-section-title"> What Our Members Say</h2>

  <div class="club-events-testimonials-wrapper">

    <div class="club-events-testimonial-card">
      <div class="club-events-card-top">
        <img src="https://media.istockphoto.com/id/2064514672/photo/dj-musician-man-playing-and-mixing-a-song-with-a-turntable-and-headphone-dance-party-excited.jpg?s=612x612&w=0&k=20&c=QWmNvY43W0sC3TT-mGcYvv82klR1Cg6HBZw3DzNdhmM=" alt="Member 1">
        <h3>Rohan Mehra</h3>
      </div>
      <p>"One of the best nightlife experiences in town. Great music, safe ambience, and excellent staff!"</p>
    </div>

    <div class="club-events-testimonial-card">
      <div class="club-events-card-top">
        <img src="https://media.istockphoto.com/id/1220765086/photo/holidays-nightlife-drinks-people-and-luxury-concept-beautiful-young-woman-drinking-champagne.jpg?s=612x612&w=0&k=20&c=p8m3GA9s89dNKvUM8I9oL8yz9faW3Sf9aJg7lnHdUEI=" alt="Member 2">
        <h3>Sneha Kapoor</h3>
      </div>
      <p>"Love the unique theme nights and the vibe here. It's my go-to place for weekend fun."</p>
    </div>

    <div class="club-events-testimonial-card">
      <div class="club-events-card-top">
        <img src="https://media.istockphoto.com/id/1391395317/photo/happiness-laughing-portrait-of-young-indian-man-with-beard-in-red-background.jpg?s=612x612&w=0&k=20&c=3qZcWKjYAtCzpGQ2OLnUyu6fqg3GVsFBraUVAeLS8KQ=" alt="Member 3">
        <h3>Akash Patel</h3>
      </div>
      <p>"Amazing DJ nights and special offers. Great crowd and perfect for weekend parties!"</p>
    </div>

  </div>
</section>


<!-- -----hader------------ -->
<?php include("footer.php"); ?>

</body>
</html>
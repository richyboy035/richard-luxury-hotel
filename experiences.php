<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/service_catalog.php';

$services = [];
try {
    $services = db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {
    // Keep this page available before database setup.
}

$serviceCatalog = hotel_service_catalog();
$serviceCards = [];

if ($services) {
    foreach ($services as $service) {
        $name = (string)$service['name'];
        $slug = hotel_service_slug_from_name($name, $serviceCatalog) ?? hotel_service_slug($name);
        $catalogEntry = $serviceCatalog[$slug] ?? null;
        $serviceCards[] = [
            'id' => (int)$service['id'],
            'slug' => $slug,
            'name' => $name,
            'description' => $catalogEntry['intro'] ?? (string)$service['description'],
            'image' => $catalogEntry['card_image'] ?? 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200',
            'price_label' => hotel_service_price_label($service),
        ];
    }
} else {
    foreach ($serviceCatalog as $slug => $details) {
        $serviceCards[] = [
            'id' => 0,
            'slug' => $slug,
            'name' => (string)$details['name'],
            'description' => (string)$details['intro'],
            'image' => (string)$details['card_image'],
            'price_label' => 'On request',
        ];
    }
}

$primaryExperienceSlug = $serviceCards[0]['slug'] ?? 'airport-pickup';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Discover dining, wellness and concierge experiences crafted around your stay at Richard Luxury Hotel.">
<title>Experiences | Richard Luxury Hotel</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/Homepage-warm.css">
<link rel="stylesheet" href="assets/css/pages-warm.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="rooms.php">Rooms &amp; Suites</a>
    <a href="spaces.php">Spaces</a>
    <a href="experiences.php" class="is-active" aria-current="page">Experiences</a>
    <a href="gallery.php">Gallery</a>
    <a href="booking.php">Reservations</a>
    <a href="contact.php">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<main>
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">DINING, WELLNESS &amp; CONCIERGE</p>
      <h1>Experiences curated<br><em>around you.</em></h1>
      <p>Beyond your room, explore elevated moments designed for restoration, celebration and effortless movement through Lagos.</p>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">FEATURED SERVICES</p>
        <h2>Personalised hotel experiences.</h2>
      </div>
      <p>Our service portfolio is designed to support business and leisure guests with thoughtful flexibility and premium care.</p>
    </div>
    <div class="listing-grid">
      <?php foreach ($serviceCards as $service): ?>
        <article class="listing-card">
          <figure>
            <img src="<?= e($service['image']) ?>" alt="<?= e($service['name']) ?> at Richard Luxury Hotel">
          </figure>
          <div class="listing-copy">
            <p class="room-collection">SIGNATURE EXPERIENCE</p>
            <h3><?= e($service['name']) ?></h3>
            <p><?= e($service['description']) ?></p>
            <div class="listing-meta">
              <span><strong><?= e($service['price_label']) ?></strong></span>
            </div>
            <div class="listing-meta">
              <a href="experience-details.php?service=<?= e($service['slug']) ?>">View experience &nearr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="page-section">
    <div class="media-two-column">
      <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200" alt="Fine dining experience at a luxury hotel">
      <div class="content-panel">
        <p class="eyebrow">SIGNATURE MOMENTS</p>
        <h3>From morning calm to midnight indulgence.</h3>
        <p>Our teams coordinate culinary, relaxation and local discovery moments so your itinerary feels elevated without becoming complicated.</p>
        <ul>
          <li>Private dining and celebratory table experiences</li>
          <li>In-room service tailored to your schedule</li>
          <li>Wellness routines and restorative downtime support</li>
          <li>Local transportation and concierge planning</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">PERFECT FOR</p>
        <h2>How guests use these experiences.</h2>
      </div>
      <p>We adapt each service to your purpose, timing and preferred level of privacy.</p>
    </div>
    <div class="pill-grid">
      <div class="pill">Business Travel Support</div>
      <div class="pill">Romantic Getaways</div>
      <div class="pill">Celebration Weekends</div>
      <div class="pill">Extended Stays</div>
    </div>
  </section>

  <section class="cta-band">
    <div>
      <h2>Need a tailored experience plan?</h2>
      <p>Tell us what kind of stay you want, and we will help shape your ideal itinerary.</p>
    </div>
    <a class="btn btn-gold" href="experience-details.php?service=<?= e($primaryExperienceSlug) ?>">Start an experience request <span>&nearr;</span></a>
  </section>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

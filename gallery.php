<?php
require __DIR__ . '/config/bootstrap.php';

$galleryCategories = [
    'Rooms & Suites' => [
        ['src' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1200', 'alt' => 'Luxury suite with warm lighting and elegant textures'],
        ['src' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=1200', 'alt' => 'Refined hotel bedroom with curated details'],
        ['src' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1200', 'alt' => 'Modern guest room interior'],
        ['src' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=1200', 'alt' => 'Sophisticated suite lounge'],
    ],
    'Spaces & Events' => [
        ['src' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=1200', 'alt' => 'Elegant event arrangement in a private venue'],
        ['src' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1200', 'alt' => 'Celebration-ready private event hall'],
        ['src' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=1200', 'alt' => 'Curated venue setup for a luxury gathering'],
        ['src' => 'https://images.unsplash.com/photo-1431540015161-0bf868a2d407?w=1200', 'alt' => 'Professional meeting setup with premium ambience'],
    ],
    'Dining & Leisure' => [
        ['src' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200', 'alt' => 'Fine dining table presentation'],
        ['src' => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=1200', 'alt' => 'Luxury hotel pool and relaxation deck'],
        ['src' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1200', 'alt' => 'Poolside lounge area in a luxury hotel'],
        ['src' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200', 'alt' => 'Signature hospitality scene'],
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Explore curated hotel photography of rooms, spaces, dining and leisure at Richard Luxury Hotel, Lagos.">
<title>Gallery | Richard Luxury Hotel</title>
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
    <a href="experiences.php">Experiences</a>
    <a href="gallery.php" class="is-active" aria-current="page">Gallery</a>
    <a href="booking.php">Reservations</a>
    <a href="contact.php">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<main>
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">VISUAL JOURNEY</p>
      <h1>A closer look at<br><em>Richard Luxury Hotel.</em></h1>
      <p>Browse curated galleries across our rooms, events, dining and leisure spaces to get a vivid sense of your upcoming stay.</p>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">CATEGORISED GALLERY</p>
        <h2>Explore by experience.</h2>
      </div>
      <p>Each collection highlights a different side of our hotel experience, from private retreats to social moments.</p>
    </div>

    <?php foreach ($galleryCategories as $category => $images): ?>
      <article class="category-block">
        <h3><?= e($category) ?></h3>
        <div class="gallery-mosaic">
          <?php foreach ($images as $image): ?>
            <a href="<?= e($image['src']) ?>" target="_blank" rel="noopener">
              <img src="<?= e($image['src']) ?>" alt="<?= e($image['alt']) ?>">
            </a>
          <?php endforeach; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <section class="cta-band">
    <div>
      <h2>Ready to experience it in person?</h2>
      <p>Secure your preferred dates and let us curate a stay that matches what you see.</p>
    </div>
    <a class="btn btn-gold" href="booking.php">Reserve your stay <span>&nearr;</span></a>
  </section>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

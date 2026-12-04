<?php
require __DIR__ . '/config/bootstrap.php';

$spaces = [];
try {
    $spaces = db()->query("SELECT * FROM spaces WHERE is_active=1 ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {
    // Keep this page available before database setup.
}

$spaceFallback = [
    ['name' => 'Private Event Hall', 'description' => 'An elegant setting for celebrations, receptions and private events.', 'price' => 150000, 'capacity' => 120, 'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=900'],
    ['name' => 'Executive Meeting Room', 'description' => 'A focused and comfortable space for board discussions and client meetings.', 'price' => 45000, 'capacity' => 12, 'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=900'],
    ['name' => 'Private Dining Room', 'description' => 'A beautifully intimate setting for memorable dining moments.', 'price' => 80000, 'capacity' => 16, 'image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=900'],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Host events, meetings and private gatherings in premium spaces at Richard Luxury Hotel, Lagos.">
<title>Spaces | Richard Luxury Hotel</title>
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
    <a href="spaces.php" class="is-active" aria-current="page">Spaces</a>
    <a href="experiences.php">Experiences</a>
    <a href="gallery.php">Gallery</a>
    <a href="booking.php">Reservations</a>
    <a href="contact.php">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<main>
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1478147427282-58a87a120781?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">EVENTS &amp; PRIVATE VENUES</p>
      <h1>Host every occasion<br><em>beautifully.</em></h1>
      <p>From executive meetings to milestone celebrations, our versatile spaces are designed for memorable experiences with attentive service at every step.</p>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">VENUES</p>
        <h2>Flexible spaces for every format.</h2>
      </div>
      <p>Choose from private halls, intimate dining rooms and professional meeting settings, each tailored to your event flow and guest needs.</p>
    </div>
    <div class="listing-grid">
      <?php foreach (($spaces ?: $spaceFallback) as $i => $space): ?>
        <?php $spaceId = (int)($space['id'] ?? 0); ?>
        <article class="listing-card">
          <figure><img src="<?= e($space['image'] ?? $spaceFallback[$i % count($spaceFallback)]['image']) ?>" alt="<?= e($space['name']) ?>"></figure>
          <div class="listing-copy">
            <h3><?= e($space['name']) ?></h3>
            <p><?= e($space['description']) ?></p>
            <div class="listing-meta">
              <span>
                <strong>
                  <?= ((float)($space['price_per_hour'] ?? $space['price'])) > 0 ? money($space['price_per_hour'] ?? $space['price']) . ' / hour' : 'On request' ?>
                </strong>
              </span>
              <span>Up to <?= (int)($space['capacity'] ?? 10) ?> guests</span>
            </div>
            <div class="listing-meta">
              <a href="booking.php?booking_type=space<?= $spaceId > 0 ? '&amp;space_id=' . $spaceId : '' ?>">Reserve this space &nearr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="page-section">
    <div class="media-two-column">
      <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=1200" alt="Elegant event setup in a luxury venue">
      <div class="content-panel">
        <p class="eyebrow">PLANNING SUPPORT</p>
        <h3>From concept to close.</h3>
        <p>Our events and hospitality teams help shape each detail so your gathering feels seamless, polished and true to your vision.</p>
        <ul>
          <li>Venue styling and room setup support</li>
          <li>Curated food and beverage planning</li>
          <li>Dedicated on-site coordination for your event</li>
          <li>Flexible layouts for meetings, dinners and celebrations</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">IDEAL FOR</p>
        <h2>Occasions we host regularly.</h2>
      </div>
      <p>Our spaces are structured for both private and corporate formats, with adaptable service levels.</p>
    </div>
    <div class="pill-grid">
      <div class="pill">Private Celebrations</div>
      <div class="pill">Executive Meetings</div>
      <div class="pill">Product Launches</div>
      <div class="pill">Intimate Dinners</div>
    </div>
  </section>

  <section class="cta-band">
    <div>
      <h2>Planning an event in Lagos?</h2>
      <p>Send your date, guest count and preferred setup. We will help you find the right space.</p>
    </div>
    <a class="btn btn-gold" href="booking.php?booking_type=space">Request a venue <span>&nearr;</span></a>
  </section>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

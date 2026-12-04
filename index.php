<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/room_catalog.php';
require __DIR__ . '/config/service_catalog.php';

$rooms = [];
$services = [];
try {
    $rooms = db()->query("SELECT * FROM rooms WHERE is_active=1 ORDER BY sort_order, id LIMIT 6")->fetchAll();
    $services = db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order, id LIMIT 6")->fetchAll();
} catch (Throwable $e) {
    // The landing page remains viewable before the database is configured.
}

$roomFallback = [
    ['name' => 'Deluxe City Room', 'description' => 'A calm, beautifully appointed retreat with thoughtful modern comforts.', 'price' => 185000, 'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900'],
    ['name' => 'Executive Suite', 'description' => 'Extra space, elevated details and a separate lounge for longer stays.', 'price' => 320000, 'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900'],
    ['name' => 'Presidential Suite', 'description' => 'An exceptional private residence for your most memorable Lagos stay.', 'price' => 650000, 'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900'],
];

$experienceFallback = [
    ['name' => 'Sunrise Wellness', 'description' => 'Private wellness and recovery rituals to start your Lagos mornings in calm focus.'],
    ['name' => 'Signature Dining', 'description' => 'Chef-curated dining journeys inspired by local ingredients and global techniques.'],
    ['name' => 'Concierge Curations', 'description' => 'Tailored city moments, private transfers and bespoke itineraries crafted around you.'],
];

$gallery = [
    'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1000',
    'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1000',
    'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1000',
    'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1000',
];

$heroVideoRelativePath = 'assets/media/hotel-hero.mp4';
$heroVideoAbsolutePath = __DIR__ . '/' . $heroVideoRelativePath;
$heroVideoExists = is_file($heroVideoAbsolutePath);
$roomCatalog = hotel_room_catalog();
$serviceCatalog = hotel_service_catalog();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Discover refined hospitality at Richard Luxury Hotel in Lagos. Explore rooms, private spaces and tailored hotel services.">
<title>Richard Luxury Hotel | A Lagos Luxury Experience</title>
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
    <a href="index.php" class="is-active" aria-current="page">Home</a>
    <a href="rooms.php">Rooms &amp; Suites</a>
    <a href="spaces.php">Spaces</a>
    <a href="experiences.php">Experiences</a>
    <a href="gallery.php">Gallery</a>
    <a href="booking.php">Reservations</a>
    <a href="contact.php">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<main>
<section class="hero">
  <div class="hero-media">
    <video class="hero-video" autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800">
      <?php if ($heroVideoExists): ?>
        <source src="<?= e($heroVideoRelativePath) ?>" type="video/mp4">
      <?php endif; ?>
    </video>
  </div>
  <div class="hero-shade"></div>
  <div class="hero-content">
    <p class="eyebrow light">A NEW STANDARD OF LAGOS HOSPITALITY</p>
    <h1>Arrive as a guest.<br><em>Leave with a story.</em></h1>
    <p class="hero-copy">Discover thoughtful luxury, exceptional spaces and warm Nigerian hospitality in the heart of Lagos.</p>
    <div class="hero-actions"><a class="btn btn-gold" href="booking.php">Book your experience <span>&nearr;</span></a><a class="text-link light-link" href="experiences.php">Discover the hotel <span>&darr;</span></a></div>
  </div>
  <div class="hero-bottom"><span>LAGOS, NIGERIA</span><span>HOSPITALITY, REIMAGINED</span></div>
</section>

<section class="booking-strip" id="booking">
  <div class="booking-intro"><span class="eyebrow">PLAN YOUR VISIT</span><h2>Your stay starts here.</h2></div>
  <form class="booking-form" action="booking.php" method="get">
    <label>Check in<input type="date" name="check_in" required></label>
    <label>Check out<input type="date" name="check_out" required></label>
    <label>Guests<select name="guests"><option>1</option><option selected>2</option><option>3</option><option>4</option><option>5</option><option>6</option></select></label>
    <button class="btn btn-dark" type="submit">Find your stay <span>&rarr;</span></button>
  </form>
</section>

<section class="section intro-section">
 <div class="intro-image"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200" alt="Elegant luxury hotel lounge"></div>
 <div class="intro-copy"><p class="eyebrow">THE RICHARD EXPERIENCE</p><h2>Luxury is not just where you stay. <em>It's how you feel.</em></h2><p>From the first welcome to the final farewell, every detail is designed around you. Find a peaceful retreat, host an important gathering or make your time in Lagos truly unforgettable.</p><a class="text-link" href="contact.php">Get to know us <span>&nearr;</span></a></div>
</section>

<section class="section dark-section" id="featured-stays">
 <div class="section-heading"><div><p class="eyebrow light">REST, REDEFINED</p><h2>Find your <em>perfect stay.</em></h2></div><p>Spaces made for switching off, settling in and enjoying every moment.</p></div>
 <div class="room-grid">
 <?php foreach (($rooms ?: $roomFallback) as $i => $room): ?>
  <?php
    $roomName = (string)($room['name'] ?? '');
    $roomSlug = hotel_room_slug_from_name($roomName, $roomCatalog) ?? array_keys($roomCatalog)[$i % count($roomCatalog)];
    $spec = $roomCatalog[$roomSlug];
    $capacity = (int)($room['capacity'] ?? $spec['max_guests']);
    $price = $room['price_per_night'] ?? $room['price'];
    $roomId = (int)($room['id'] ?? 0);
    $reserveHref = 'booking.php?room=' . rawurlencode($roomSlug);
    if ($roomId > 0) {
      $reserveHref .= '&room_id=' . $roomId;
    }
  ?>
  <article class="room-card">
    <div class="room-image">
      <img src="<?= e($room['image'] ?? $spec['hero_image']) ?>" alt="<?= e($roomName) ?>">
      <span class="room-number">0<?= $i + 1 ?></span>
    </div>
    <div class="room-info">
      <div>
        <p class="room-collection"><?= e($spec['category']) ?></p>
        <h3><?= e($roomName) ?></h3>
        <p><?= e($room['description']) ?></p>
      </div>
      <ul class="room-specs">
        <li><?= (int)$spec['size_sqm'] ?>m²</li>
        <li><?= e($spec['bed_configuration']) ?></li>
        <li><?= (int)$spec['bathrooms'] ?> bath</li>
        <li><?= $capacity ?> guests</li>
      </ul>
      <div class="room-bottom">
        <strong><?= money($price) ?><small> / night</small></strong>
        <div class="room-actions">
          <a class="btn-text light-link" href="room-details.php?room=<?= e($roomSlug) ?>">View Room <span>&nearr;</span></a>
          <a href="<?= e($reserveHref) ?>" aria-label="Reserve <?= e($roomName) ?>">Reserve <span>&nearr;</span></a>
        </div>
      </div>
    </div>
  </article>
 <?php endforeach; ?>
 </div>
 <div class="center-action"><a class="btn btn-outline-light" href="rooms.php">Explore all rooms <span>&nearr;</span></a></div>
</section>

<section class="section spaces-section" id="featured-spaces">
 <div class="section-heading"><div><p class="eyebrow">MORE THAN A ROOM</p><h2>A space for <em>every occasion.</em></h2></div><p>Book a private space for a few hours, host an event or reserve the entire property for an exclusive experience.</p></div>
 <div class="space-grid">
  <article class="space-card space-large"><img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=1200" alt="Elegant private event venue"><div><span>01 / GATHER</span><h3>Events &amp; celebrations</h3><p>Memorable settings for intimate celebrations and special occasions.</p><a href="spaces.php">Enquire about this space &nearr;</a></div></article>
  <article class="space-card"><img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1000" alt="Private meeting room"><div><span>02 / CONNECT</span><h3>Meeting &amp; work spaces</h3><p>Professional spaces for productive conversations.</p><a href="spaces.php">Reserve a space &nearr;</a></div></article>
  <article class="space-card"><img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1000" alt="Fine dining restaurant"><div><span>03 / INDULGE</span><h3>Dining experiences</h3><p>Beautiful moments around the table.</p><a href="experiences.php">Explore dining &nearr;</a></div></article>
 </div>
</section>

<section class="section experiences-section" id="featured-experiences">
  <div class="section-heading"><div><p class="eyebrow">CURATED FOR YOU</p><h2>Featured <em>experiences.</em></h2></div><p>From quiet restoration to celebratory evenings, discover moments designed around your stay.</p></div>
  <div class="experience-grid">
    <?php foreach (($services ?: $experienceFallback) as $i => $service): ?>
      <?php
        $serviceName = (string)($service['name'] ?? '');
        $serviceSlug = hotel_service_slug_from_name($serviceName, $serviceCatalog);
        if (!$serviceSlug) {
          $serviceSlug = array_keys($serviceCatalog)[$i % count($serviceCatalog)];
        }
      ?>
      <article class="experience-card">
        <span class="experience-index">0<?= $i + 1 ?></span>
        <h3><?= e($serviceName) ?></h3>
        <p><?= e($service['description'] ?? $experienceFallback[$i % count($experienceFallback)]['description']) ?></p>
        <a href="experience-details.php?service=<?= e($serviceSlug) ?>">View experience &nearr;</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="feature-band"><img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1800" alt="Luxury hotel pool"><div><p class="eyebrow light">MAKE TIME FOR YOURSELF</p><h2>Every moment,<br><em>beautifully considered.</em></h2><a class="btn btn-gold" href="booking.php">Plan your escape &nearr;</a></div></section>

<section class="section gallery-section" id="featured-gallery"><div class="section-heading"><div><p class="eyebrow">A GLIMPSE INSIDE</p><h2>See the <em>difference.</em></h2></div><p>A first look at the spaces and moments waiting for you.</p></div>
<div class="gallery-grid"><?php foreach ($gallery as $i => $img): ?><a href="<?= e($img) ?>" target="_blank" rel="noopener"><img src="<?= e($img) ?>" alt="Richard Luxury Hotel inspiration image <?= $i + 1 ?>"></a><?php endforeach; ?></div>
<div class="center-action"><a class="btn btn-dark" href="gallery.php">Visit full gallery <span>&nearr;</span></a></div></section>

<section class="quote-section"><p class="eyebrow light">THE ART OF HOSPITALITY</p><blockquote>"The finest luxury is feeling completely at home, wherever you are."</blockquote><span>RICHARD LUXURY HOTEL</span></section>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body></html>

<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/room_catalog.php';

$catalog = hotel_room_catalog();
$slug = hotel_room_slug((string)($_GET['room'] ?? ''));
$roomExists = $slug !== '' && array_key_exists($slug, $catalog);
$checkIn = trim((string)($_GET['check_in'] ?? ''));
$checkOut = trim((string)($_GET['check_out'] ?? ''));
$hasDateQuery = false;

$room = null;
$notFoundMessage = '';

if ($roomExists) {
    $room = $catalog[$slug];
    $room['slug'] = $slug;
    $room['description'] = 'A refined sanctuary designed for calm evenings, restorative sleep and elegant mornings in Lagos.';
    $room['price_per_night'] = 0;
    $room['db_id'] = null;

    try {
        $stmt = db()->prepare("SELECT * FROM rooms WHERE is_active=1 AND name=:name LIMIT 1");
        $stmt->execute(['name' => $room['name']]);
        $dbRoom = $stmt->fetch();
        if ($dbRoom) {
            $room['db_id'] = (int)$dbRoom['id'];
            $room['description'] = (string)$dbRoom['description'];
            $room['price_per_night'] = (float)$dbRoom['price_per_night'];
            $room['max_guests'] = (int)$dbRoom['capacity'];
            if (!empty($dbRoom['image'])) {
                $room['hero_image'] = (string)$dbRoom['image'];
                $room['gallery'][0] = (string)$dbRoom['image'];
            }
        }
    } catch (Throwable $e) {
        // Keep details page usable without DB.
    }

    if ($room['price_per_night'] <= 0) {
        $fallbackPrices = [
            'deluxe-city-room' => 185000,
            'executive-suite' => 320000,
            'presidential-suite' => 650000,
        ];
        $room['price_per_night'] = (float)($fallbackPrices[$slug] ?? 0);
    }

    $startDate = DateTime::createFromFormat('Y-m-d', $checkIn) ?: null;
    $endDate = DateTime::createFromFormat('Y-m-d', $checkOut) ?: null;
    if ($startDate && $endDate && $startDate->format('Y-m-d') === $checkIn && $endDate->format('Y-m-d') === $checkOut && $endDate > $startDate) {
        $hasDateQuery = true;
    }

    $room['gallery'] = hotel_room_gallery_images($room);
} else {
    $notFoundMessage = 'We could not find the requested room. Please return to the rooms collection to continue exploring.';
}

$galleryFallbackImage = hotel_room_fallback_image();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Explore room details, amenities and reservation information at Richard Luxury Hotel.">
<title><?= $room ? e($room['name']) . ' | Richard Luxury Hotel' : 'Room Not Found | Richard Luxury Hotel' ?></title>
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
    <a href="rooms.php" class="is-active" aria-current="page">Rooms &amp; Suites</a>
    <a href="spaces.php">Spaces</a>
    <a href="experiences.php">Experiences</a>
    <a href="gallery.php">Gallery</a>
    <a href="booking.php">Reservations</a>
    <a href="contact.php">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<main>
<?php if (!$room): ?>
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">ROOM NOT FOUND</p>
      <h1>This room is not available<br><em>for viewing.</em></h1>
      <p><?= e($notFoundMessage) ?></p>
      <div class="hero-actions"><a class="btn btn-gold" href="rooms.php">Back to rooms <span>&nearr;</span></a><a class="text-link light-link" href="booking.php">Go to reservations <span>&nearr;</span></a></div>
    </div>
  </section>
<?php else: ?>
  <section class="page-hero" style="--hero-image:url('<?= e($room['hero_image']) ?>');">
    <div class="page-hero-content">
      <p class="eyebrow light"><?= e($room['category']) ?></p>
      <h1><?= e($room['name']) ?><br><em>crafted for elevated rest.</em></h1>
      <p><?= e($room['description']) ?></p>
      <?php
        $reserveHref = 'booking.php?room=' . rawurlencode($room['slug']);
        if (!empty($room['db_id'])) {
            $reserveHref .= '&room_id=' . (int)$room['db_id'];
        }
        if ($hasDateQuery) {
            $reserveHref .= '&check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut);
        }
      ?>
      <div class="hero-actions"><a class="btn btn-gold" href="<?= e($reserveHref) ?>">Reserve this room <span>&nearr;</span></a><a class="text-link light-link" href="rooms.php<?= $hasDateQuery ? '?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) : '' ?>">View all rooms <span>&nearr;</span></a></div>
    </div>
  </section>

  <section class="page-section room-detail-layout">
    <div class="room-gallery" data-room-gallery>
      <figure class="room-gallery-main">
        <img id="room-main-image" src="<?= e($room['gallery'][0]) ?>" alt="<?= e($room['name']) ?> main view" onerror="this.onerror=null;this.src='<?= e($galleryFallbackImage) ?>';">
      </figure>
      <div class="room-gallery-thumbs" role="list">
        <?php foreach ($room['gallery'] as $i => $image): ?>
          <button type="button" class="room-thumb" data-room-thumb data-full="<?= e($image) ?>" data-fallback="<?= e($galleryFallbackImage) ?>" data-alt="<?= e($room['name']) ?> image <?= $i + 1 ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>">
            <img src="<?= e($image) ?>" alt="<?= e($room['name']) ?> thumbnail <?= $i + 1 ?>" onerror="this.onerror=null;this.src='<?= e($galleryFallbackImage) ?>';">
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <aside class="room-detail-panel">
      <p class="eyebrow">ROOM OVERVIEW</p>
      <h2><?= e($room['name']) ?></h2>
      <p><?= e($room['description']) ?></p>
      <ul class="room-specs room-specs-light room-specs-stack">
        <li><strong>Size:</strong> <?= (int)$room['size_sqm'] ?>m²</li>
        <li><strong>Bed:</strong> <?= e($room['bed_configuration']) ?></li>
        <li><strong>Bathrooms:</strong> <?= (int)$room['bathrooms'] ?></li>
        <li><strong>Guests:</strong> Up to <?= (int)$room['max_guests'] ?></li>
        <li><strong>View:</strong> <?= e($room['view']) ?></li>
      </ul>
    </aside>
  </section>

  <section class="page-section room-detail-grid">
    <article class="content-panel">
      <p class="eyebrow">AMENITIES</p>
      <h3>Included comforts</h3>
      <ul class="amenity-grid">
        <?php foreach ($room['amenities'] as $amenity): ?>
          <li><?= e($amenity) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
    <article class="content-panel">
      <p class="eyebrow">BATHROOM DETAILS</p>
      <h3>Private wellness touches</h3>
      <ul>
        <?php foreach ($room['bathroom_details'] as $detail): ?>
          <li><?= e($detail) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </section>

  <section class="page-section room-reservation-wrap">
    <div class="room-reservation-panel">
      <p class="eyebrow">RESERVATION DETAILS</p>
      <h3><?= e($room['name']) ?></h3>
      <p class="room-price"><?= money($room['price_per_night']) ?><small> / night</small></p>
      <p>Maximum <?= (int)$room['max_guests'] ?> guests · Check-in from 2:00 PM · Check-out by 12:00 PM</p>
      <div class="room-reserve-actions">
        <a class="btn btn-gold" href="<?= e($reserveHref) ?>">Reserve this room <span>&nearr;</span></a>
        <a class="btn-text" href="booking.php<?= $hasDateQuery ? '?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) : '' ?>">Open reservation form <span>&nearr;</span></a>
      </div>
    </div>
  </section>
<?php endif; ?>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

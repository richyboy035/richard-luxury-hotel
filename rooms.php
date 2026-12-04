<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/room_catalog.php';

$rooms = [];
$dbInventoryAvailable = true;
try {
    $rooms = db()->query("SELECT * FROM rooms WHERE is_active=1 ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {
    $dbInventoryAvailable = false;
    // Keep this page available before database setup.
}

$roomFallback = [
    ['name' => 'Deluxe City Room', 'description' => 'A calm, beautifully appointed retreat with thoughtful modern comforts.', 'price' => 185000, 'capacity' => 2, 'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900'],
    ['name' => 'Executive Suite', 'description' => 'Extra space, elevated details and a separate lounge for longer stays.', 'price' => 320000, 'capacity' => 2, 'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900'],
    ['name' => 'Presidential Suite', 'description' => 'An exceptional private residence for your most memorable Lagos stay.', 'price' => 650000, 'capacity' => 4, 'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=900'],
];
$roomCatalog = hotel_room_catalog();

$checkIn = trim((string)($_GET['check_in'] ?? ''));
$checkOut = trim((string)($_GET['check_out'] ?? ''));
$availabilityRequested = $checkIn !== '' || $checkOut !== '';
$availabilityErrors = [];
$availabilityStart = DateTime::createFromFormat('Y-m-d', $checkIn) ?: null;
$availabilityEnd = DateTime::createFromFormat('Y-m-d', $checkOut) ?: null;
$availabilitySearchValid = false;
$blockedRoomIds = [];
$today = new DateTime('today');

if ($availabilityRequested) {
    if (!$availabilityStart || $availabilityStart->format('Y-m-d') !== $checkIn) {
        $availabilityErrors[] = 'Enter a valid check-in date.';
    }

    if (!$availabilityEnd || $availabilityEnd->format('Y-m-d') !== $checkOut) {
        $availabilityErrors[] = 'Enter a valid check-out date.';
    }

    if (!$availabilityErrors) {
        if ($availabilityStart < $today) {
            $availabilityErrors[] = 'Check-in cannot be in the past.';
        }

        if ($availabilityEnd <= $availabilityStart) {
            $availabilityErrors[] = 'Check-out must be after check-in.';
        }
    }

    if (!$availabilityErrors) {
        $availabilitySearchValid = true;
        if ($dbInventoryAvailable) {
            try {
                $overlapStmt = db()->prepare("SELECT room_id, COUNT(*) AS reservations FROM bookings WHERE booking_type='room' AND status='confirmed' AND room_id IS NOT NULL AND start_date < :end_date AND end_date > :start_date GROUP BY room_id");
                $overlapStmt->execute([
                    ':start_date' => $checkIn,
                    ':end_date' => $checkOut,
                ]);
                foreach ($overlapStmt->fetchAll() as $row) {
                    $blockedRoomIds[(int)$row['room_id']] = (int)$row['reservations'];
                }
            } catch (Throwable $e) {
                $dbInventoryAvailable = false;
                $blockedRoomIds = [];
            }
        }
    }
}

$dateQuery = '';
if ($availabilitySearchValid) {
    $dateQuery = '&check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Explore refined rooms and suites at Richard Luxury Hotel, designed for restful nights and memorable Lagos stays.">
<title>Rooms & Suites | Richard Luxury Hotel</title>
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
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">ROOMS &amp; SUITES</p>
      <h1>Spaces designed<br><em>for deep rest.</em></h1>
      <p>Every room at Richard Luxury Hotel blends calm textures, thoughtful service and contemporary comfort for a stay that feels effortless from check-in to checkout.</p>
    </div>
  </section>

  <section class="page-section">
    <div class="availability-search-card">
      <div>
        <p class="eyebrow">DATE-BASED AVAILABILITY</p>
        <h3>Check room availability by stay dates.</h3>
        <p>Search availability before you reserve. Only confirmed reservations block inventory.</p>
      </div>
      <form class="availability-search-form" action="rooms.php" method="get">
        <label>Check-in date<input type="date" name="check_in" min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkIn) ?>"></label>
        <label>Check-out date<input type="date" name="check_out" min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkOut) ?>"></label>
        <button class="btn btn-gold" type="submit">Search availability <span>&nearr;</span></button>
      </form>
      <?php if ($availabilityErrors): ?>
        <div class="notice error">
          <strong>Check your dates before searching.</strong>
          <ul><?php foreach ($availabilityErrors as $availabilityError): ?><li><?= e($availabilityError) ?></li><?php endforeach; ?></ul>
        </div>
      <?php elseif ($availabilitySearchValid): ?>
        <div class="notice notice-neutral">
          <strong>Showing availability for:</strong> <?= e($checkIn) ?> to <?= e($checkOut) ?>.
          <?php if (!$dbInventoryAvailable): ?><br>Availability could not be confirmed because inventory data is currently unavailable.<?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="section-intro">
      <div>
        <p class="eyebrow">YOUR PRIVATE RETREAT</p>
        <h2>Choose your perfect suite.</h2>
      </div>
      <p>From elegant city-facing rooms to expansive suites, each stay includes premium linens, high-speed connectivity and attentive hospitality.</p>
    </div>
    <div class="listing-grid">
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
          if ($availabilitySearchValid) {
              $reserveHref .= $dateQuery;
          }
          $viewHref = 'room-details.php?room=' . rawurlencode($roomSlug);
          if ($availabilitySearchValid) {
              $viewHref .= '&check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut);
          }

          $availabilityLabel = 'Availability not confirmed';
          $availabilityClass = 'availability-unknown';
          if ($availabilitySearchValid && $dbInventoryAvailable) {
              if ($roomId <= 0) {
                  $availabilityLabel = 'Unavailable';
                  $availabilityClass = 'availability-unavailable';
              } elseif (isset($blockedRoomIds[$roomId])) {
                  $availabilityLabel = 'Reserved for selected dates';
                  $availabilityClass = 'availability-reserved';
              } else {
                  $availabilityLabel = 'Available';
                  $availabilityClass = 'availability-available';
              }
          } elseif ($availabilitySearchValid && !$dbInventoryAvailable) {
              $availabilityLabel = 'Availability not confirmed';
              $availabilityClass = 'availability-unknown';
          }
        ?>
        <article class="listing-card room-directory-card">
          <figure><img src="<?= e($room['image'] ?? $spec['hero_image']) ?>" alt="<?= e($roomName) ?>"></figure>
          <div class="listing-copy">
            <p class="room-collection"><?= e($spec['category']) ?></p>
            <h3><?= e($roomName) ?></h3>
            <p><?= e($room['description']) ?></p>
            <ul class="room-specs room-specs-light">
              <li><?= (int)$spec['size_sqm'] ?>m²</li>
              <li><?= e($spec['bed_configuration']) ?></li>
              <li><?= (int)$spec['bathrooms'] ?> bath</li>
              <li><?= $capacity ?> guests</li>
            </ul>
            <div class="listing-meta">
              <span><strong><?= money($price) ?></strong> / night</span>
              <span><?= e($spec['view']) ?></span>
            </div>
            <p class="availability-tag <?= e($availabilityClass) ?>"><?= e($availabilityLabel) ?></p>
            <div class="listing-meta room-cta-row">
              <a class="btn-text" href="<?= e($viewHref) ?>">View Room <span>&nearr;</span></a>
              <?php if ($availabilitySearchValid && $dbInventoryAvailable && $roomId > 0 && isset($blockedRoomIds[$roomId])): ?>
                <span class="cta-disabled" aria-disabled="true">Reserved for selected dates</span>
              <?php else: ?>
                <a href="<?= e($reserveHref) ?>">Reserve Room <span>&nearr;</span></a>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="page-section">
    <div class="media-two-column">
      <img src="https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=1200" alt="Elegant Richard Luxury Hotel suite interior">
      <div class="content-panel">
        <p class="eyebrow">WHAT TO EXPECT</p>
        <h3>Comfort with character.</h3>
        <p>Our interiors combine contemporary Nigerian warmth with discreet luxury details so every room feels inviting, polished and deeply restful.</p>
        <ul>
          <li>Plush bedding and curated in-room amenities</li>
          <li>Dedicated concierge and personalised guest assistance</li>
          <li>Flexible room categories for short and extended stays</li>
          <li>Seamless access to dining, wellness and private spaces</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">STAY BENEFITS</p>
        <h2>Included in every reservation.</h2>
      </div>
      <p>Thoughtful services designed to make each stay smooth, private and memorable.</p>
    </div>
    <div class="pill-grid">
      <div class="pill">24/7 Front Desk</div>
      <div class="pill">High-Speed Wi-Fi</div>
      <div class="pill">Housekeeping</div>
      <div class="pill">Concierge Support</div>
    </div>
  </section>

  <section class="cta-band">
    <div>
      <h2>Ready to reserve your stay?</h2>
      <p>Share your travel dates and preferences. Our team will guide you through the booking options.</p>
    </div>
    <a class="btn btn-gold" href="booking.php<?= $availabilitySearchValid ? '?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) : '' ?>">Start reservation <span>&nearr;</span></a>
  </section>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

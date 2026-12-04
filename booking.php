<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/room_catalog.php';

$rooms = [];
$spaces = [];
$services = [];
$roomSelectionNotice = '';
$dbAvailable = true;
try {
    $rooms = db()->query("SELECT id,name FROM rooms WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    $spaces = db()->query("SELECT id,name FROM spaces WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    $services = db()->query("SELECT id,name FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
} catch (Throwable $e) {
    $dbAvailable = false;
    // Keep booking page accessible before database setup.
}

$success = isset($_GET['success']);
$minDate = date('Y-m-d');
$roomCatalog = hotel_room_catalog();

$checkInFromQuery = (string)($_GET['check_in'] ?? $_GET['start_date'] ?? '');
$checkOutFromQuery = (string)($_GET['check_out'] ?? $_GET['end_date'] ?? '');
$checkInDate = DateTime::createFromFormat('Y-m-d', $checkInFromQuery) ?: null;
$checkOutDate = DateTime::createFromFormat('Y-m-d', $checkOutFromQuery) ?: null;
$prefillStartDate = '';
$prefillEndDate = '';
if ($checkInDate && $checkOutDate) {
    if ($checkInDate->format('Y-m-d') === $checkInFromQuery && $checkOutDate->format('Y-m-d') === $checkOutFromQuery && $checkOutDate > $checkInDate) {
        $prefillStartDate = $checkInFromQuery;
        $prefillEndDate = $checkOutFromQuery;
    }
}

$selectedRoomId = 0;
$selectedSpaceId = 0;
$selectedServiceId = 0;
$selectedRoomSlug = hotel_room_slug((string)($_GET['room'] ?? ''));
if ($selectedRoomSlug && !array_key_exists($selectedRoomSlug, $roomCatalog)) {
    $selectedRoomSlug = '';
}

$roomsById = [];
foreach ($rooms as $roomOption) {
    $roomsById[(int)$roomOption['id']] = $roomOption;
}

$roomIdFromQuery = (int)($_GET['room_id'] ?? 0);
if ($roomIdFromQuery > 0 && isset($roomsById[$roomIdFromQuery])) {
    $selectedRoomId = $roomIdFromQuery;
}

if ($selectedRoomSlug && array_key_exists($selectedRoomSlug, $roomCatalog)) {
    $selectedRoomName = $roomCatalog[$selectedRoomSlug]['name'];
    foreach ($rooms as $roomOption) {
        $roomOptionName = (string)$roomOption['name'];
        if (
            strcasecmp($roomOptionName, $selectedRoomName) === 0
            || hotel_room_slug($roomOptionName) === $selectedRoomSlug
        ) {
            $selectedRoomId = (int)$roomOption['id'];
            break;
        }
    }
}

if ($selectedRoomSlug && $selectedRoomId === 0 && !$dbAvailable) {
    $selectedRoomName = $roomCatalog[$selectedRoomSlug]['name'];
    $roomSelectionNotice = "Room preselection for {$selectedRoomName} could not be completed because room inventory is unavailable.";
}

$spaceIdFromQuery = (int)($_GET['space_id'] ?? 0);
if ($spaceIdFromQuery > 0) {
    foreach ($spaces as $spaceOption) {
        if ((int)$spaceOption['id'] === $spaceIdFromQuery) {
            $selectedSpaceId = $spaceIdFromQuery;
            break;
        }
    }
}

$serviceIdFromQuery = (int)($_GET['service_id'] ?? 0);
if ($serviceIdFromQuery > 0) {
    foreach ($services as $serviceOption) {
        if ((int)$serviceOption['id'] === $serviceIdFromQuery) {
            $selectedServiceId = $serviceIdFromQuery;
            break;
        }
    }
}

$allowedBookingTypes = ['room', 'space', 'whole_hotel', 'service'];
$requestedBookingType = (string)($_GET['booking_type'] ?? '');
$defaultBookingType = '';
if ($selectedRoomId > 0 || $selectedRoomSlug !== '') {
    $defaultBookingType = 'room';
} elseif (in_array($requestedBookingType, $allowedBookingTypes, true)) {
    $defaultBookingType = $requestedBookingType;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Submit a reservation request for rooms, spaces and services at Richard Luxury Hotel, Lagos.">
<title>Make a Reservation | Richard Luxury Hotel</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/Homepage-warm.css">
<link rel="stylesheet" href="assets/css/pages-warm.css">
</head>
<body class="booking-page">
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="rooms.php">Rooms &amp; Suites</a>
    <a href="spaces.php">Spaces</a>
    <a href="experiences.php">Experiences</a>
    <a href="gallery.php">Gallery</a>
    <a href="booking.php" class="is-active" aria-current="page">Reservations</a>
    <a href="contact.php">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<section class="booking-hero">
  <p class="eyebrow light">YOUR EXPERIENCE BEGINS HERE</p>
  <h1>Make it <em>memorable.</em></h1>
  <p>Tell us what you have in mind. Our reservations team will confirm availability and the next steps.</p>
</section>

<main class="form-wrap">
<?php if ($success): ?>
  <div class="notice success"><strong>Your request has been received.</strong><br>Our reservations team will contact you to confirm availability and payment arrangements.</div>
<?php endif; ?>
<?php if ($roomSelectionNotice): ?>
  <div class="notice notice-neutral"><strong>Room selection notice:</strong><br><?= e($roomSelectionNotice) ?></div>
<?php endif; ?>

<form class="reservation-form" action="submit_booking.php" method="post">
  <div class="form-heading"><div><p class="eyebrow">RESERVATION REQUEST</p><h2>Let's plan your stay.</h2></div><span>01 — 03</span></div>
  <div class="form-grid">
    <label class="wide">What would you like to book?
      <select name="booking_type" required><option value="">Choose an experience</option><option value="room" <?= $defaultBookingType === 'room' ? 'selected' : '' ?>>A room or suite</option><option value="space" <?= $defaultBookingType === 'space' ? 'selected' : '' ?>>A private space</option><option value="whole_hotel" <?= $defaultBookingType === 'whole_hotel' ? 'selected' : '' ?>>The entire hotel</option><option value="service" <?= $defaultBookingType === 'service' ? 'selected' : '' ?>>A hotel service</option></select>
    </label>
    <label>Check-in / start date<input type="date" name="start_date" min="<?= e($minDate) ?>" value="<?= e($prefillStartDate) ?>" required></label>
    <label>Check-out / end date<input type="date" name="end_date" min="<?= e($minDate) ?>" value="<?= e($prefillEndDate) ?>" required></label>
    <label>Room / suite<select name="room_id"><option value="">Not applicable</option><?php foreach ($rooms as $r): ?><option value="<?= (int)$r['id'] ?>" <?= $selectedRoomId === (int)$r['id'] ? 'selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?></select></label>
    <label>Private space<select name="space_id"><option value="">Not applicable</option><?php foreach ($spaces as $s): ?><option value="<?= (int)$s['id'] ?>" <?= $selectedSpaceId === (int)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
    <label>Service<select name="service_id"><option value="">Not applicable</option><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>" <?= $selectedServiceId === (int)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
    <label>Number of guests<select name="guests" required><?php for ($i = 1; $i <= 20; $i++): ?><option value="<?= $i ?>" <?= $i === 2 ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></label>
  </div>

  <div class="form-heading second-heading"><div><p class="eyebrow">GUEST DETAILS</p><h2>Who are we welcoming?</h2></div><span>02 — 03</span></div>
  <div class="form-grid">
    <label>Full name<input name="guest_name" autocomplete="name" required maxlength="120" placeholder="Your full name"></label>
    <label>Email address<input type="email" name="email" autocomplete="email" required maxlength="190" placeholder="you@example.com"></label>
    <label>Phone / WhatsApp<input name="phone" autocomplete="tel" required maxlength="40" placeholder="+234..."></label>
    <label>Country of residence<input name="country" maxlength="100" placeholder="Country"></label>
    <label class="wide">Special requests<textarea name="notes" rows="4" maxlength="2000" placeholder="Airport pickup, accessibility needs, occasion or anything we should know..."></textarea></label>
  </div>

  <div class="form-footer"><p>03 — REVIEW<br><small>Submitting this form sends a reservation request, not a confirmed booking. No payment is taken here.</small></p><button class="btn btn-dark" type="submit">Send reservation request <span>&nearr;</span></button></div>
</form>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

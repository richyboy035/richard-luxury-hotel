<?php
require __DIR__ . '/config/bootstrap.php';
$rooms = []; $spaces = []; $services = [];
try {
 $rooms = db()->query("SELECT id,name FROM rooms WHERE is_active=1 ORDER BY sort_order")->fetchAll();
 $spaces = db()->query("SELECT id,name FROM spaces WHERE is_active=1 ORDER BY sort_order")->fetchAll();
 $services = db()->query("SELECT id,name FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
} catch(Throwable $e) {}
$success = isset($_GET['success']);
$minDate = date('Y-m-d');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Make a Reservation | Richard Luxury Hotel</title><link rel="stylesheet" href="assets/css/style.css"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet"></head><body class="booking-page">
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><a class="header-cta" href="index.php">← Back to hotel</a></header>
<section class="booking-hero"><p class="eyebrow light">YOUR EXPERIENCE BEGINS HERE</p><h1>Make it <em>memorable.</em></h1><p>Tell us what you have in mind. Our reservations team will confirm availability and the next steps.</p></section>
<main class="form-wrap">
<?php if($success): ?><div class="notice success"><strong>Your request has been received.</strong><br>Our reservations team will contact you to confirm availability and payment arrangements.</div><?php endif; ?>
<form class="reservation-form" action="submit_booking.php" method="post">
<div class="form-heading"><div><p class="eyebrow">RESERVATION REQUEST</p><h2>Let's plan your stay.</h2></div><span>01 — 03</span></div>
<div class="form-grid">
<label class="wide">What would you like to book?
<select name="booking_type" required><option value="">Choose an experience</option><option value="room">A room or suite</option><option value="space">A private space</option><option value="whole_hotel">The entire hotel</option><option value="service">A hotel service</option></select></label>
<label>Check-in / start date<input type="date" name="start_date" min="<?= e($minDate) ?>" required></label><label>Check-out / end date<input type="date" name="end_date" min="<?= e($minDate) ?>" required></label>
<label>Room / suite<select name="room_id"><option value="">Not applicable</option><?php foreach($rooms as $r): ?><option value="<?= (int)$r['id'] ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></label>
<label>Private space<select name="space_id"><option value="">Not applicable</option><?php foreach($spaces as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Service<select name="service_id"><option value="">Not applicable</option><?php foreach($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Number of guests<select name="guests" required><?php for($i=1;$i<=20;$i++): ?><option value="<?= $i ?>" <?= $i===2?'selected':'' ?>><?= $i ?></option><?php endfor; ?></select></label>
</div>
<div class="form-heading second-heading"><div><p class="eyebrow">GUEST DETAILS</p><h2>Who are we welcoming?</h2></div><span>02 — 03</span></div>
<div class="form-grid"><label>Full name<input name="guest_name" autocomplete="name" required maxlength="120" placeholder="Your full name"></label><label>Email address<input type="email" name="email" autocomplete="email" required maxlength="190" placeholder="you@example.com"></label><label>Phone / WhatsApp<input name="phone" autocomplete="tel" required maxlength="40" placeholder="+234..."></label><label>Country of residence<input name="country" maxlength="100" placeholder="Country"></label><label class="wide">Special requests<textarea name="notes" rows="4" maxlength="2000" placeholder="Airport pickup, accessibility needs, occasion or anything we should know..."></textarea></label></div>
<div class="form-footer"><p>03 — REVIEW<br><small>Submitting this form sends a reservation request, not a confirmed booking. No payment is taken here.</small></p><button class="btn btn-dark" type="submit">Send reservation request ↗</button></div>
</form></main><footer class="simple-footer">© <?= date('Y') ?> Richard Luxury Hotel · Lagos, Nigeria</footer></body></html>

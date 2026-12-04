<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/service_catalog.php';

$serviceCatalog = hotel_service_catalog();
$services = [];
$dbAvailable = true;
try {
    $services = db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {
    $dbAvailable = false;
}

$servicesBySlug = [];
foreach ($services as $service) {
    $slug = hotel_service_slug_from_name((string)$service['name'], $serviceCatalog);
    if ($slug) {
        $servicesBySlug[$slug] = $service;
    }
}

$requestedSlug = hotel_service_slug((string)($_GET['service'] ?? ''));
$serviceDetails = null;
$serviceRecord = null;
$serviceNotFound = false;

if ($requestedSlug !== '' && isset($serviceCatalog[$requestedSlug])) {
    $serviceDetails = $serviceCatalog[$requestedSlug];
    $serviceRecord = $servicesBySlug[$requestedSlug] ?? null;
    if ($dbAvailable && $services && !$serviceRecord) {
        $serviceNotFound = true;
    }
} else {
    $serviceNotFound = true;
}

if ($serviceNotFound) {
    http_response_code(404);
}

$requestSuccess = (string)($_GET['request'] ?? '') === 'success';
$returnToUrl = $serviceDetails ? 'experience-details.php?service=' . $requestedSlug : 'experiences.php';

function service_field_value(string $key): string {
    return trim((string)($_GET[$key] ?? ''));
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Discover personalised experience services at Richard Luxury Hotel, including airport transfer, in-room dining and concierge support.">
<title><?= $serviceDetails ? e($serviceDetails['name']) . ' | Richard Luxury Hotel' : 'Experience Not Found | Richard Luxury Hotel' ?></title>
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
<?php if ($serviceNotFound): ?>
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">EXPERIENCE NOT FOUND</p>
      <h1>This experience is not currently<br><em>available.</em></h1>
      <p>We could not find the requested service. Please return to the experiences directory to continue exploring.</p>
      <div class="hero-actions"><a class="btn btn-gold" href="experiences.php">Back to experiences <span>&nearr;</span></a></div>
    </div>
  </section>
<?php else: ?>
  <?php
    $priceLabel = $serviceRecord ? hotel_service_price_label($serviceRecord) : 'On request';
    $serviceId = (int)($serviceRecord['id'] ?? 0);
    $related = array_values(array_filter(array_keys($serviceCatalog), static function (string $slug) use ($requestedSlug): bool {
        return $slug !== $requestedSlug;
    }));
    $related = array_slice($related, 0, 2);
  ?>
  <section class="page-hero" style="--hero-image:url('<?= e($serviceDetails['hero_image']) ?>');">
    <div class="page-hero-content">
      <p class="eyebrow light">SERVICE EXPERIENCE</p>
      <h1><?= e($serviceDetails['name']) ?><br><em>tailored for your stay.</em></h1>
      <p><?= e($serviceDetails['intro']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-gold" href="#experience-request-form">Request this experience <span>&nearr;</span></a>
        <a class="text-link light-link" href="experiences.php">Return to experiences <span>&nearr;</span></a>
      </div>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">OVERVIEW</p>
        <h2>Experience details.</h2>
      </div>
      <p><?= e($serviceDetails['description']) ?></p>
    </div>

    <div class="room-detail-grid">
      <article class="content-panel">
        <p class="eyebrow">WHAT'S INCLUDED</p>
        <h3>Service scope</h3>
        <ul>
          <?php foreach ($serviceDetails['includes'] as $item): ?>
            <li><?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
      <article class="content-panel">
        <p class="eyebrow">BENEFITS</p>
        <h3>Why guests choose this service</h3>
        <ul>
          <?php foreach ($serviceDetails['benefits'] as $item): ?>
            <li><?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">OPTIONS &amp; PRICING</p>
        <h2>Available options.</h2>
      </div>
      <p><?= e($priceLabel) ?> · Final pricing is confirmed by the reservations team after request review.</p>
    </div>
    <div class="pill-grid">
      <?php foreach ($serviceDetails['options'] as $option): ?>
        <div class="pill"><?= e($option) ?></div>
      <?php endforeach; ?>
    </div>
    <article class="content-panel experience-info-panel">
      <p class="eyebrow">IMPORTANT INFORMATION</p>
      <ul>
        <?php foreach ($serviceDetails['important_information'] as $item): ?>
          <li><?= e($item) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </section>

  <section class="page-section">
    <?php if ($requestSuccess): ?>
      <div class="notice success"><strong>Your experience request has been received.</strong><br>Our team will review your details and contact you to confirm timing and final arrangements.</div>
    <?php endif; ?>
    <?php if (!$dbAvailable): ?>
      <div class="notice notice-neutral"><strong>Service request unavailable:</strong><br>Experience requests are temporarily unavailable because service inventory cannot be loaded right now.</div>
    <?php elseif (!$serviceRecord): ?>
      <div class="notice notice-neutral"><strong>Service request unavailable:</strong><br>This service is not currently active in inventory, so requests are temporarily disabled.</div>
    <?php endif; ?>

    <form id="experience-request-form" class="contact-form experience-request-form" action="submit_booking.php" method="post">
      <div class="section-intro">
        <div>
          <p class="eyebrow">SERVICE REQUEST</p>
          <h2>Request this experience.</h2>
        </div>
        <p>This request is submitted as a pending service booking. Availability and timing are confirmed by the team after review.</p>
      </div>
      <input type="hidden" name="booking_type" value="service">
      <input type="hidden" name="service_slug" value="<?= e($requestedSlug) ?>">
      <input type="hidden" name="service_id" value="<?= $serviceId > 0 ? $serviceId : '' ?>">
      <input type="hidden" name="return_to" value="<?= e($returnToUrl) ?>">

      <div class="contact-grid">
        <label>Full name
          <input name="guest_name" autocomplete="name" required maxlength="120" placeholder="Your full name">
        </label>
        <label>Email address
          <input type="email" name="email" autocomplete="email" required maxlength="190" placeholder="you@example.com">
        </label>
        <label>Phone / WhatsApp
          <input name="phone" autocomplete="tel" required maxlength="40" placeholder="+234...">
        </label>
        <label>Country of residence
          <input name="country" maxlength="100" placeholder="Country">
        </label>

        <?php if ($requestedSlug === 'airport-pickup'): ?>
          <label class="wide">Pickup location
            <input name="pickup_location" required maxlength="190" placeholder="Airport terminal or pickup point">
          </label>
          <label class="wide">Destination
            <input name="destination" required maxlength="190" placeholder="Hotel address or custom destination">
          </label>
          <label>Arrival date
            <input type="date" name="arrival_date" min="<?= e(date('Y-m-d')) ?>" required>
          </label>
          <label>Arrival time
            <input type="time" name="arrival_time" required>
          </label>
          <label>Flight number (optional)
            <input name="flight_number" maxlength="50" placeholder="e.g. QR1432">
          </label>
          <label>Number of passengers
            <select name="passengers" required>
              <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
              <?php endfor; ?>
            </select>
          </label>
          <label>Number of vehicles
            <select name="vehicles" required>
              <?php for ($i = 1; $i <= 4; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
              <?php endfor; ?>
            </select>
          </label>
          <label>Luggage quantity
            <input type="number" min="0" max="40" name="luggage_quantity" required placeholder="0">
          </label>
          <label>Vehicle preference
            <select name="vehicle_preference" required>
              <?php foreach ($serviceDetails['options'] as $option): ?>
                <option value="<?= e($option) ?>"><?= e($option) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="wide">Additional instructions
            <textarea name="service_instructions" rows="4" maxlength="2000" placeholder="Arrival notes, accessibility needs or transfer preferences"></textarea>
          </label>
        <?php elseif ($requestedSlug === 'in-room-dining'): ?>
          <label>Number of guests
            <select name="dining_guests" required>
              <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
              <?php endfor; ?>
            </select>
          </label>
          <label>Preferred date
            <input type="date" name="preferred_date" min="<?= e(date('Y-m-d')) ?>" required>
          </label>
          <label>Preferred delivery time
            <input type="time" name="preferred_time" required>
          </label>
          <label>Meal preference
            <select name="meal_preference" required>
              <?php foreach ($serviceDetails['options'] as $option): ?>
                <option value="<?= e($option) ?>"><?= e($option) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="wide">Dietary requirements
            <input name="dietary_requirements" maxlength="190" placeholder="Allergies, restrictions or preferences">
          </label>
          <label class="wide">Special instructions
            <textarea name="service_instructions" rows="4" maxlength="2000" placeholder="Room setup requests, celebration notes or timing details"></textarea>
          </label>
        <?php else: ?>
          <label>Service selection
            <select name="concierge_service_selection" required>
              <?php foreach ($serviceDetails['options'] as $option): ?>
                <option value="<?= e($option) ?>"><?= e($option) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>Laundry bags/items
            <input type="number" min="0" max="50" name="laundry_quantity" required placeholder="0">
          </label>
          <label>Collection date
            <input type="date" name="collection_date" min="<?= e(date('Y-m-d')) ?>" required>
          </label>
          <label>Preferred collection time
            <input type="time" name="collection_time" required>
          </label>
          <label>Delivery preference
            <select name="delivery_preference" required>
              <option value="same_day_if_available">Same day if available</option>
              <option value="next_day">Next day</option>
              <option value="custom_timing">Custom timing</option>
            </select>
          </label>
          <label class="wide">Additional concierge instructions
            <textarea name="service_instructions" rows="4" maxlength="2000" placeholder="Concierge support details, garment care notes or delivery instructions"></textarea>
          </label>
        <?php endif; ?>

        <label class="wide">General notes
          <textarea name="notes" rows="4" maxlength="2000" placeholder="Anything else we should know for this request"></textarea>
        </label>
      </div>
      <div class="form-footer">
        <p>Submitting this form creates a pending request, not a confirmed booking.</p>
        <button class="btn btn-dark" type="submit"<?= (!$dbAvailable || !$serviceRecord) ? ' disabled aria-disabled="true"' : '' ?>>Send experience request <span>&nearr;</span></button>
      </div>
    </form>
  </section>

  <?php if ($related): ?>
    <section class="page-section">
      <div class="section-intro">
        <div>
          <p class="eyebrow">RELATED EXPERIENCES</p>
          <h2>Continue exploring.</h2>
        </div>
        <p>Discover other service experiences available during your stay.</p>
      </div>
      <div class="listing-grid">
        <?php foreach ($related as $relatedSlug): ?>
          <?php $relatedDetails = $serviceCatalog[$relatedSlug]; ?>
          <article class="listing-card">
            <figure>
              <img src="<?= e($relatedDetails['card_image']) ?>" alt="<?= e($relatedDetails['name']) ?> preview">
            </figure>
            <div class="listing-copy">
              <p class="room-collection">RELATED SERVICE</p>
              <h3><?= e($relatedDetails['name']) ?></h3>
              <p><?= e($relatedDetails['intro']) ?></p>
              <div class="listing-meta">
                <span><strong>On request</strong></span>
              </div>
              <div class="listing-meta">
                <a href="experience-details.php?service=<?= e($relatedSlug) ?>">View experience &nearr;</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
<?php endif; ?>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

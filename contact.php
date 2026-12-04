<?php
require __DIR__ . '/config/bootstrap.php';

$errors = [];
$notice = '';
$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $value) {
        $formData[$key] = trim((string)($_POST[$key] ?? ''));
    }

    if ($formData['name'] === '') {
        $errors[] = 'Please enter your full name.';
    }
    if ($formData['email'] === '' || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($formData['subject'] === '') {
        $errors[] = 'Please provide an enquiry subject.';
    }
    if ($formData['message'] === '' || strlen($formData['message']) < 20) {
        $errors[] = 'Please include at least 20 characters in your message.';
    }
    if ($formData['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{7,40}$/', $formData['phone'])) {
        $errors[] = 'Phone number format appears invalid. Use digits and symbols like +, -, or spaces.';
    }

    if (!$errors) {
        $notice = 'Thank you for your enquiry details. This form is currently set up for validation only and does not send submissions yet. Please contact us by phone or email for immediate assistance.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Contact Richard Luxury Hotel for reservations, events and private guest enquiries in Lagos.">
<title>Contact | Richard Luxury Hotel</title>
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
    <a href="gallery.php">Gallery</a>
    <a href="booking.php">Reservations</a>
    <a href="contact.php" class="is-active" aria-current="page">Contact</a>
  </nav>
  <a class="header-cta" href="booking.php">Reserve a stay <span>&nearr;</span></a>
</header>

<main>
  <section class="page-hero" style="--hero-image:url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1800');">
    <div class="page-hero-content">
      <p class="eyebrow light">CONTACT RICHARD LUXURY HOTEL</p>
      <h1>We're here to help<br><em>you plan beautifully.</em></h1>
      <p>Reach our team for reservation guidance, private events and personalised hospitality support in Lagos.</p>
    </div>
  </section>

  <section class="page-section">
    <div class="section-intro">
      <div>
        <p class="eyebrow">GET IN TOUCH</p>
        <h2>Reservations and enquiries.</h2>
      </div>
      <p>For immediate booking support, please use our reservation flow or call our team directly.</p>
    </div>

    <?php if ($errors): ?>
      <div class="notice error">
        <strong>Please review the form:</strong>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php elseif ($notice !== ''): ?>
      <div class="notice notice-neutral">
        <?= e($notice) ?>
      </div>
    <?php endif; ?>

    <div class="contact-layout">
      <aside class="contact-card">
        <h3>Direct channels</h3>
        <div class="contact-detail">
          <p><strong>Email</strong><br><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a></p>
          <p><strong>Phone</strong><br><a href="tel:+2340000000000">+234 (0) 000 000 0000</a></p>
          <p><strong>Address</strong><br>Richard Luxury Hotel<br>Lagos, Nigeria</p>
          <p><strong>Guest Services Hours</strong><br>Monday - Sunday, 24/7 reservations support</p>
        </div>
      </aside>

      <form class="contact-form" method="post" action="contact.php" novalidate>
        <h3>Send an enquiry</h3>
        <div class="contact-grid">
          <label>Full name
            <input type="text" name="name" maxlength="120" required value="<?= e($formData['name']) ?>">
          </label>
          <label>Email address
            <input type="email" name="email" maxlength="190" required value="<?= e($formData['email']) ?>">
          </label>
          <label>Phone (optional)
            <input type="text" name="phone" maxlength="40" value="<?= e($formData['phone']) ?>">
          </label>
          <label>Subject
            <input type="text" name="subject" maxlength="150" required value="<?= e($formData['subject']) ?>">
          </label>
          <label class="wide">Message
            <textarea name="message" maxlength="3000" required><?= e($formData['message']) ?></textarea>
          </label>
        </div>
        <button class="btn btn-dark" type="submit">Validate enquiry details <span>&nearr;</span></button>
        <p class="contact-disclaimer">Submitting this form validates your details in the browser response only. No message is sent or stored until a backend submission handler is implemented.</p>
      </form>
    </div>
  </section>

  <section class="cta-band">
    <div>
      <h2>Prefer to reserve right away?</h2>
      <p>Use our reservation page to submit a booking request for rooms, spaces or services.</p>
    </div>
    <a class="btn btn-gold" href="booking.php">Go to reservations <span>&nearr;</span></a>
  </section>
</main>

<footer id="contact"><div class="footer-main"><div><a class="brand footer-brand" href="index.php"><span class="brand-mark">R</span><span>RICHARD <small>LUXURY HOTEL</small></span></a><p>Thoughtful luxury. Genuine hospitality.<br>Lagos, Nigeria.</p></div><div><span class="footer-label">EXPLORE</span><a href="rooms.php">Rooms &amp; suites</a><a href="spaces.php">Private spaces</a><a href="experiences.php">Experiences</a><a href="gallery.php">Gallery</a></div><div><span class="footer-label">GET IN TOUCH</span><a href="mailto:reservations@richardluxuryhotel.com">reservations@richardluxuryhotel.com</a><a href="tel:+2340000000000">+234 (0) 000 000 0000</a><a href="contact.php">Contact page</a><span>Lagos, Nigeria</span></div><div><span class="footer-label">YOUR NEXT CHAPTER</span><p>Make your reservation today.</p><a class="btn btn-gold" href="booking.php">Book now &nearr;</a></div></div><div class="footer-bottom"><span>&copy; <?= date('Y') ?> Richard Luxury Hotel. All rights reserved.</span><span>Designed for memorable stays.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>

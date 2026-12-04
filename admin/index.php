<?php
require __DIR__ . '/../config/bootstrap.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$bookings = db()->query(
    "SELECT b.*, r.name AS room_name, s.name AS space_name, v.name AS service_name
     FROM bookings b
     LEFT JOIN rooms r ON r.id=b.room_id
     LEFT JOIN spaces s ON s.id=b.space_id
     LEFT JOIN services v ON v.id=b.service_id
     ORDER BY b.created_at DESC
     LIMIT 100"
)->fetchAll();

$count = db()->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

function bookingExperienceLabel(array $booking): string {
    $type = ucwords(str_replace('_', ' ', (string)$booking['booking_type']));
    $item = $booking['room_name'] ?? $booking['space_name'] ?? $booking['service_name'] ?? '';
    return trim($type . ($item ? ' — ' . $item : ''));
}

function bookingRequestDetails(array $booking): array {
    $notes = trim((string)($booking['notes'] ?? ''));
    if ($notes === '') {
        return [];
    }

    $details = [];
    $lines = preg_split('/\R+/', $notes) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line === 'Service details:' || $line === 'Guest note:') {
            continue;
        }
        if (strpos($line, 'Experience request:') === 0) {
            $details[] = $line;
            continue;
        }
        if (strpos($line, '- ') === 0) {
            $details[] = substr($line, 2);
            continue;
        }
    }

    if (!$details) {
        $details[] = substr($notes, 0, 220);
    }

    return $details;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Hotel Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
  <header class="dash-header">
    <a class="brand" href="../index.php"><span class="brand-mark">R</span><span>RICHARD <small>MANAGEMENT</small></span></a>
    <div>Signed in as <?= e($_SESSION['admin_name'] ?? 'Admin') ?> · <a href="logout.php">Sign out</a></div>
  </header>

  <main class="dash-main">
    <p class="eyebrow">OVERVIEW</p>
    <h1>Reservations</h1>
    <div class="stat-card">
      <span>Total reservation requests</span>
      <strong><?= (int)$count ?></strong>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Guest</th>
            <th>Experience</th>
            <th>Dates</th>
            <th>Guests</th>
            <th>Request details</th>
            <th>Contact</th>
            <th>Status</th>
            <th>Update</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $booking): ?>
          <?php $detailLines = bookingRequestDetails($booking); ?>
          <tr>
            <td>
              <strong><?= e($booking['guest_name']) ?></strong>
              <small><?= e($booking['country']) ?></small>
            </td>
            <td><?= e(bookingExperienceLabel($booking)) ?></td>
            <td>
              <?= e($booking['start_date']) ?>
              <small>to <?= e($booking['end_date']) ?></small>
            </td>
            <td><?= (int)$booking['guests'] ?></td>
            <td>
              <?php if ($detailLines): ?>
                <?php foreach ($detailLines as $line): ?>
                  <small><?= e($line) ?></small>
                <?php endforeach; ?>
              <?php else: ?>
                <small>No additional details</small>
              <?php endif; ?>
            </td>
            <td>
              <?= e($booking['email']) ?>
              <small><?= e($booking['phone']) ?></small>
            </td>
            <td><span class="status"><?= e($booking['status']) ?></span></td>
            <td>
              <form action="update_booking.php" method="post" class="status-form">
                <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
                <select name="status">
                  <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                  <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                  <option value="completed" <?= $booking['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
                <button>Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php if (!$bookings): ?>
        <p>No reservation requests yet.</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>

<?php
require __DIR__ . '/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: booking.php'); exit; }
$types = ['room','space','whole_hotel','service'];
$type = $_POST['booking_type'] ?? '';
$name = trim($_POST['guest_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';
$guests = filter_var($_POST['guests'] ?? 0, FILTER_VALIDATE_INT);
$errors = [];
if (!in_array($type, $types, true)) $errors[] = 'Choose a valid booking type.';
if ($name === '' || strlen($name)>120) $errors[] = 'Enter your name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if ($phone === '' || strlen($phone)>40) $errors[] = 'Enter a valid phone number.';
if (!$guests || $guests < 1 || $guests > 20) $errors[] = 'Choose between 1 and 20 guests.';
$d1 = DateTime::createFromFormat('Y-m-d', $start); $d2 = DateTime::createFromFormat('Y-m-d', $end);
if (!$d1 || !$d2 || $d1->format('Y-m-d') !== $start || $d2->format('Y-m-d') !== $end || $d1 < new DateTime('today') || $d2 <= $d1) $errors[] = 'Choose valid dates. End date must be after start date.';
if ($errors) { http_response_code(422); echo '<h1>Please check your details</h1><ul>'; foreach($errors as $err) echo '<li>'.e($err).'</li>'; echo '</ul><a href="javascript:history.back()">Go back</a>'; exit; }
try {
 $stmt = db()->prepare("INSERT INTO bookings (booking_type, room_id, space_id, service_id, guest_name, email, phone, country, guests, start_date, end_date, notes, status) VALUES (:type,:room,:space,:service,:name,:email,:phone,:country,:guests,:start,:end,:notes,'pending')");
 $stmt->execute([
  ':type'=>$type, ':room'=>($_POST['room_id']??'') ?: null, ':space'=>($_POST['space_id']??'') ?: null,
  ':service'=>($_POST['service_id']??'') ?: null, ':name'=>$name, ':email'=>$email, ':phone'=>$phone,
  ':country'=>trim($_POST['country']??''), ':guests'=>$guests, ':start'=>$start, ':end'=>$end,
  ':notes'=>trim($_POST['notes']??'')
 ]);
 header('Location: booking.php?success=1'); exit;
} catch(Throwable $e) {
 http_response_code(500);
 echo '<h1>We could not submit your request</h1><p>Please try again later or contact the hotel directly.</p><a href="booking.php">Return to booking</a>';
}

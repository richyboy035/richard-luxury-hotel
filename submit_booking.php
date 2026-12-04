<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/config/service_catalog.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: booking.php'); exit; }
$types = ['room','space','whole_hotel','service'];
$type = $_POST['booking_type'] ?? '';
$name = trim($_POST['guest_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';
$guests = filter_var($_POST['guests'] ?? 0, FILTER_VALIDATE_INT);
$roomId = filter_var($_POST['room_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$spaceId = filter_var($_POST['space_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$serviceId = filter_var($_POST['service_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$serviceSlug = hotel_service_slug((string)($_POST['service_slug'] ?? ''));
$serviceCatalog = hotel_service_catalog();
$returnTo = trim((string)($_POST['return_to'] ?? ''));
$safeReturnTo = '';
if ($returnTo !== '' && preg_match('/^experience-details\.php\?service=[a-z0-9-]+$/', $returnTo)) {
 $safeReturnTo = $returnTo;
}
$errors = [];
if (!in_array($type, $types, true)) $errors[] = 'Choose a valid booking type.';
if ($name === '' || strlen($name)>120) $errors[] = 'Enter your name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if ($phone === '' || strlen($phone)>40) $errors[] = 'Enter a valid phone number.';
if ($type === 'room' && !$roomId) $errors[] = 'Select a room before submitting your request.';
if ($type === 'space' && !$spaceId) $errors[] = 'Select a private space before submitting your request.';
if ($type === 'service' && !$serviceId) $errors[] = 'Select a service before submitting your request.';

$isExperienceRequest = $type === 'service' && $serviceSlug !== '';
if ($isExperienceRequest && !array_key_exists($serviceSlug, $serviceCatalog)) {
 $errors[] = 'Choose a valid experience before submitting your request.';
}

$serviceDate = '';
$serviceTime = '';
$serviceNotes = '';
$serviceGuests = $guests;

if ($isExperienceRequest && !$errors) {
 if ($serviceSlug === 'airport-pickup') {
  $pickupLocation = trim((string)($_POST['pickup_location'] ?? ''));
  $destination = trim((string)($_POST['destination'] ?? ''));
  $serviceDate = trim((string)($_POST['arrival_date'] ?? ''));
  $serviceTime = trim((string)($_POST['arrival_time'] ?? ''));
  $flightNumber = trim((string)($_POST['flight_number'] ?? ''));
  $passengers = filter_var($_POST['passengers'] ?? 0, FILTER_VALIDATE_INT);
  $vehicles = filter_var($_POST['vehicles'] ?? 0, FILTER_VALIDATE_INT);
  $luggageQuantity = filter_var($_POST['luggage_quantity'] ?? null, FILTER_VALIDATE_INT);
  $vehiclePreference = trim((string)($_POST['vehicle_preference'] ?? ''));
  $instructions = trim((string)($_POST['service_instructions'] ?? ''));
  if ($pickupLocation === '') $errors[] = 'Provide a pickup location.';
  if ($destination === '') $errors[] = 'Provide a destination.';
  if ($serviceTime === '') $errors[] = 'Provide an arrival time.';
  if (!$passengers || $passengers < 1 || $passengers > 12) $errors[] = 'Select between 1 and 12 passengers.';
  if (!$vehicles || $vehicles < 1 || $vehicles > 4) $errors[] = 'Select between 1 and 4 vehicles.';
  if ($luggageQuantity === false || $luggageQuantity < 0 || $luggageQuantity > 40) $errors[] = 'Enter a luggage quantity between 0 and 40.';
  if ($vehiclePreference === '') $errors[] = 'Choose a vehicle preference.';
  $serviceGuests = (int)$passengers;
  $serviceNotes = "Service details:\n"
   . "- Pickup location: {$pickupLocation}\n"
   . "- Destination: {$destination}\n"
   . "- Arrival date: {$serviceDate}\n"
   . "- Arrival time: {$serviceTime}\n"
   . "- Flight number: " . ($flightNumber !== '' ? $flightNumber : 'Not provided') . "\n"
   . "- Passengers: {$passengers}\n"
   . "- Vehicles: {$vehicles}\n"
   . "- Luggage quantity: {$luggageQuantity}\n"
   . "- Vehicle preference: {$vehiclePreference}\n"
   . "- Additional instructions: " . ($instructions !== '' ? $instructions : 'None');
 } elseif ($serviceSlug === 'in-room-dining') {
  $diningGuests = filter_var($_POST['dining_guests'] ?? 0, FILTER_VALIDATE_INT);
  $serviceDate = trim((string)($_POST['preferred_date'] ?? ''));
  $serviceTime = trim((string)($_POST['preferred_time'] ?? ''));
  $mealPreference = trim((string)($_POST['meal_preference'] ?? ''));
  $dietaryRequirements = trim((string)($_POST['dietary_requirements'] ?? ''));
  $instructions = trim((string)($_POST['service_instructions'] ?? ''));
  if (!$diningGuests || $diningGuests < 1 || $diningGuests > 12) $errors[] = 'Select between 1 and 12 dining guests.';
  if ($serviceTime === '') $errors[] = 'Provide a preferred delivery time.';
  if ($mealPreference === '') $errors[] = 'Choose a meal preference.';
  $serviceGuests = (int)$diningGuests;
  $serviceNotes = "Service details:\n"
   . "- Dining guests: {$diningGuests}\n"
   . "- Preferred date: {$serviceDate}\n"
   . "- Preferred delivery time: {$serviceTime}\n"
   . "- Meal preference: {$mealPreference}\n"
   . "- Dietary requirements: " . ($dietaryRequirements !== '' ? $dietaryRequirements : 'None provided') . "\n"
   . "- Special instructions: " . ($instructions !== '' ? $instructions : 'None');
 } elseif ($serviceSlug === 'laundry-concierge') {
  $serviceSelection = trim((string)($_POST['concierge_service_selection'] ?? ''));
  $laundryQuantity = filter_var($_POST['laundry_quantity'] ?? null, FILTER_VALIDATE_INT);
  $serviceDate = trim((string)($_POST['collection_date'] ?? ''));
  $serviceTime = trim((string)($_POST['collection_time'] ?? ''));
  $deliveryPreference = trim((string)($_POST['delivery_preference'] ?? ''));
  $instructions = trim((string)($_POST['service_instructions'] ?? ''));
  if ($serviceSelection === '') $errors[] = 'Choose a service selection.';
  if ($laundryQuantity === false || $laundryQuantity < 0 || $laundryQuantity > 50) $errors[] = 'Enter a laundry quantity between 0 and 50.';
  if ($serviceTime === '') $errors[] = 'Provide a preferred collection time.';
  if ($deliveryPreference === '') $errors[] = 'Choose a delivery preference.';
  $serviceGuests = 1;
  $serviceNotes = "Service details:\n"
   . "- Service selection: {$serviceSelection}\n"
   . "- Laundry bags/items: {$laundryQuantity}\n"
   . "- Collection date: {$serviceDate}\n"
   . "- Collection time: {$serviceTime}\n"
   . "- Delivery preference: {$deliveryPreference}\n"
   . "- Additional concierge instructions: " . ($instructions !== '' ? $instructions : 'None');
 }
}

if ($isExperienceRequest) {
 $serviceDateObj = DateTime::createFromFormat('Y-m-d', $serviceDate);
 if (!$serviceDateObj || $serviceDateObj->format('Y-m-d') !== $serviceDate || $serviceDateObj < new DateTime('today')) {
  $errors[] = 'Choose a valid service date that is today or later.';
 } else {
  $start = $serviceDateObj->format('Y-m-d');
  $end = (clone $serviceDateObj)->modify('+1 day')->format('Y-m-d');
 }
 if (!$serviceGuests || $serviceGuests < 1 || $serviceGuests > 20) {
  $errors[] = 'Choose between 1 and 20 guests.';
 }
} else {
 if (!$guests || $guests < 1 || $guests > 20) $errors[] = 'Choose between 1 and 20 guests.';
 $d1 = DateTime::createFromFormat('Y-m-d', $start); $d2 = DateTime::createFromFormat('Y-m-d', $end);
 if (!$d1 || !$d2 || $d1->format('Y-m-d') !== $start || $d2->format('Y-m-d') !== $end || $d1 < new DateTime('today') || $d2 <= $d1) $errors[] = 'Choose valid dates. End date must be after start date.';
}

if ($errors) { http_response_code(422); echo '<h1>Please check your details</h1><ul>'; foreach($errors as $err) echo '<li>'.e($err).'</li>'; echo '</ul><a href="javascript:history.back()">Go back</a>'; exit; }
try {
 $roomIsValid = true;
 $spaceIsValid = true;
 $serviceIsValid = true;
 if ($roomId) {
  $roomStmt = db()->prepare("SELECT id FROM rooms WHERE id=:id AND is_active=1");
  $roomStmt->execute([':id' => $roomId]);
  $roomIsValid = (bool)$roomStmt->fetchColumn();
 }
 if ($spaceId) {
  $spaceStmt = db()->prepare("SELECT id FROM spaces WHERE id=:id AND is_active=1");
  $spaceStmt->execute([':id' => $spaceId]);
  $spaceIsValid = (bool)$spaceStmt->fetchColumn();
 }
 if ($serviceId) {
  $serviceStmt = db()->prepare("SELECT id,name FROM services WHERE id=:id AND is_active=1");
  $serviceStmt->execute([':id' => $serviceId]);
  $dbService = $serviceStmt->fetch();
  $serviceIsValid = (bool)$dbService;
  if ($serviceIsValid && $isExperienceRequest) {
   $matchedSlug = hotel_service_slug_from_name((string)$dbService['name'], $serviceCatalog);
   if ($matchedSlug !== $serviceSlug) {
    $serviceIsValid = false;
   }
  }
 }

 if (!$roomIsValid || !$spaceIsValid || !$serviceIsValid) {
  http_response_code(422);
  echo '<h1>Please check your selection</h1><p>One or more selected options are not available.</p><a href="javascript:history.back()">Go back</a>';
  exit;
 }

 if ($type === 'room' && $roomId) {
  $availabilityStmt = db()->prepare("SELECT COUNT(*) FROM bookings WHERE booking_type='room' AND room_id=:room_id AND status='confirmed' AND start_date < :end_date AND end_date > :start_date");
  $availabilityStmt->execute([
   ':room_id' => $roomId,
   ':start_date' => $start,
   ':end_date' => $end,
  ]);
  if ((int)$availabilityStmt->fetchColumn() > 0) {
   http_response_code(422);
   echo '<h1>Room not available for selected dates</h1><p>Please choose another date range or a different room.</p><a href="javascript:history.back()">Go back</a>';
   exit;
  }
 }

 $notes = trim($_POST['notes']??'');
 if ($isExperienceRequest) {
  $serviceName = $serviceCatalog[$serviceSlug]['name'] ?? 'Service';
  $notes = "Experience request: {$serviceName}\n{$serviceNotes}\n\nGuest note:\n" . ($notes !== '' ? $notes : 'None');
 }

 $stmt = db()->prepare("INSERT INTO bookings (booking_type, room_id, space_id, service_id, guest_name, email, phone, country, guests, start_date, end_date, notes, status) VALUES (:type,:room,:space,:service,:name,:email,:phone,:country,:guests,:start,:end,:notes,'pending')");
 $stmt->execute([
  ':type'=>$type, ':room'=>$roomId, ':space'=>$spaceId,
  ':service'=>$serviceId, ':name'=>$name, ':email'=>$email, ':phone'=>$phone,
  ':country'=>trim($_POST['country']??''), ':guests'=>($isExperienceRequest ? $serviceGuests : $guests), ':start'=>$start, ':end'=>$end,
  ':notes'=>$notes
 ]);
 if ($isExperienceRequest && $safeReturnTo !== '') {
  header('Location: ' . $safeReturnTo . '&request=success');
  exit;
 }
 header('Location: booking.php?success=1'); exit;
} catch(Throwable $e) {
 http_response_code(500);
 echo '<h1>We could not submit your request</h1><p>Please try again later or contact the hotel directly.</p><a href="booking.php">Return to booking</a>';
}

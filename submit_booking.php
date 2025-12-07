<?php
header('Content-Type: application/json');
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/auth.php'; require __DIR__.'/inc/csrf.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit(json_encode(['success'=>false,'error'=>'Invalid']));
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) exit(json_encode(['success'=>false,'error'=>'Invalid CSRF']));
if (empty($_SESSION['user'])) exit(json_encode(['success'=>false,'error'=>'Login required']));

$user = $_SESSION['user'];
$car_id = (int)($_POST['car_id'] ?? 0);
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';

if (!$car_id || !$start || !$end) exit(json_encode(['success'=>false,'error'=>'Fill all fields']));
$sd = date_create($start); $ed = date_create($end);
if (!$sd || !$ed || $sd >= $ed) exit(json_encode(['success'=>false,'error'=>'Invalid dates']));

// check overlapping approved bookings for that car
$stmt=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE car_id=:cid AND status='approved' AND NOT (end_datetime<=:start OR start_datetime>=:end)");
$stmt->execute([':cid'=>$car_id,':start'=>$sd->format('Y-m-d H:i:s'),':end'=>$ed->format('Y-m-d H:i:s')]);
if ($stmt->fetchColumn() > 0) exit(json_encode(['success'=>false,'error'=>'Car not available for that period']));

// compute price: hours (ceiling to nearest 0.5 hour or 1 hour — choose 1 hour)
$diff = $ed->getTimestamp() - $sd->getTimestamp();
$hours = ceil($diff / 3600); // rounding up to next full hour

// get car hourly
$stmt=$pdo->prepare("SELECT cars.*, car_types.base_price_per_hour FROM cars JOIN car_types ON cars.type_id=car_types.id WHERE cars.id=:id");
$stmt->execute([':id'=>$car_id]); $car = $stmt->fetch();
if (!$car) exit(json_encode(['success'=>false,'error'=>'Car not found']));
$hourly = $car['base_price_per_hour'] * $car['price_modifier'];
$total = $hourly * $hours;

// check user past approved bookings count (completed/approved) for discount
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id=:uid AND status='approved' AND end_datetime < NOW()");
$stmt->execute([':uid'=>$user['id']]); $pastCount = (int)$stmt->fetchColumn();
$discountApplied = 0;
if ($pastCount >= 10) { $total = $total * 0.90; $discountApplied = 1; }

try {
  $stmt = $pdo->prepare("INSERT INTO bookings (user_id,car_id,start_datetime,end_datetime,total_price,discount_applied) VALUES (:u,:c,:s,:e,:t,:d)");
  $stmt->execute([
    ':u'=>$user['id'],':c'=>$car_id,':s'=>$sd->format('Y-m-d H:i:s'),
    ':e'=>$ed->format('Y-m-d H:i:s'),':t'=>round($total,2),':d'=>$discountApplied
  ]);
  echo json_encode(['success'=>true]);
} catch (Exception $e) {
  echo json_encode(['success'=>false,'error'=>'DB error']);
}

<?php
require __DIR__.'/inc/db.php';
$stmt = $pdo->query("SELECT bookings.*, cars.name as car_name FROM bookings JOIN cars ON bookings.car_id = cars.id ORDER BY start_datetime");
$rows = $stmt->fetchAll();
$out = [];
foreach($rows as $r){
  $out[] = [
    'id'=>$r['id'],
    'car_id'=>$r['car_id'],
    'car_name'=>$r['car_name'],
    'start'=>$r['start_datetime'],
    'end'=>$r['end_datetime'],
    'status'=>$r['status'],
  ];
}
header('Content-Type: application/json'); echo json_encode($out);

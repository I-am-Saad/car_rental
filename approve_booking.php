<?php
header('Content-Type: application/json');
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/auth.php';
if (session_status()===PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user']) || empty($_SESSION['user']['is_admin'])) exit(json_encode(['success'=>false,'error'=>'Unauthorized']));
$id = (int)($_POST['id'] ?? 0);
if (!$id) exit(json_encode(['success'=>false,'error'=>'Invalid']));
try {
  // set approved but ensure no overlaps with existing approved
  $stmt=$pdo->prepare("SELECT car_id,start_datetime,end_datetime FROM bookings WHERE id=:id LIMIT 1"); $stmt->execute([':id'=>$id]); $b=$stmt->fetch();
  if(!$b) exit(json_encode(['success'=>false,'error'=>'Not found']));
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE car_id=:cid AND status='approved' AND id!=:id AND NOT (end_datetime<=:start OR start_datetime>=:end)");
  $stmt->execute([':cid'=>$b['car_id'],':id'=>$id,':start'=>$b['start_datetime'],':end'=>$b['end_datetime']]);
  if ($stmt->fetchColumn()>0) exit(json_encode(['success'=>false,'error'=>'Overlaps another approved booking']));
  $up = $pdo->prepare("UPDATE bookings SET status='approved' WHERE id=:id"); $up->execute([':id'=>$id]);
  echo json_encode(['success'=>true]);
} catch(Exception $e){ echo json_encode(['success'=>false,'error'=>'DB error']); }

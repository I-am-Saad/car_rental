<?php
// cancel_booking.php - JSON response endpoint
header('Content-Type: application/json');

require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
if (!$user) {
    echo json_encode(['success'=>false,'error'=>'Login required']);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['success'=>false,'error'=>'Invalid booking id']);
    exit;
}

// fetch booking
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=:id LIMIT 1");
$stmt->execute([':id'=>$id]);
$b = $stmt->fetch();
if (!$b) {
    echo json_encode(['success'=>false,'error'=>'Booking not found']);
    exit;
}

// authorization: user who booked or admin
if (($b['user_id'] != $user['id']) && empty($user['is_admin'])) {
    echo json_encode(['success'=>false,'error'=>'Not authorized']);
    exit;
}

// cannot cancel already cancelled/completed
if ($b['status'] === 'cancelled' || $b['status'] === 'completed') {
    echo json_encode(['success'=>false,'error'=>'Booking cannot be cancelled']);
    exit;
}

// IMPORTANT: if booking is approved and its start time has already started (or is equal to now), disallow cancel
$now = new DateTime('now');
$start = new DateTime($b['start_datetime']);

if ($b['status'] === 'approved' && $now >= $start) {
    echo json_encode(['success'=>false,'error'=>'Cannot cancel — booking time has started']);
    exit;
}

// Otherwise allow cancel and compute 95% refund amount
$refund = round($b['total_price'] * 0.95, 2);

try {
    $up = $pdo->prepare("UPDATE bookings SET status='cancelled', refunded_amount=:r WHERE id=:id");
    $up->execute([':r'=>$refund, ':id'=>$id]);
    echo json_encode(['success'=>true,'refund'=>$refund, 'message'=>'Booking cancelled; refund processed (simulated).']);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'error'=>'Database error']);
}

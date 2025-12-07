<?php require_once __DIR__.'/inc/header.php';
require_login();
$user = current_user();
$stmt = $pdo->prepare("SELECT bookings.*, cars.name as car_name FROM bookings JOIN cars ON bookings.car_id=cars.id WHERE bookings.user_id=:uid ORDER BY created_at DESC");
$stmt->execute([':uid'=>$user['id']]); $bookings = $stmt->fetchAll();
?>
<div class="card">
  <h2>Hello, <?php echo htmlspecialchars($user['name']); ?></h2>
  <p class="small">Your bookings (current & past)</p>
  <table class="table">
    <thead><tr><th>#</th><th>Car</th><th>Start</th><th>End</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($bookings as $b): ?>
        <tr>
          <td><?php echo $b['id']; ?></td>
          <td><?php echo htmlspecialchars($b['car_name']); ?></td>
          <td><?php echo $b['start_datetime']; ?></td>
          <td><?php echo $b['end_datetime']; ?></td>
          <td>$<?php echo $b['total_price']; ?></td>
          <td><?php echo $b['status']; if($b['refunded_amount']>0) echo " (refunded $".$b['refunded_amount'].")"; ?></td>
          <td>
            <?php if($b['status'] !== 'cancelled' && $b['status'] !== 'completed'): ?>
              <button onclick="cancelBooking(<?php echo $b['id']; ?>)">Cancel</button>
            <?php else: echo '-'; endif;?>
          </td>
        </tr>
      <?php endforeach;?>
    </tbody>
  </table>
</div>

<script>
function cancelBooking(id) {
  if (!confirm('Cancel booking?')) return;
  fetch('/car_rental/cancel_booking.php', {method:'POST', body: new URLSearchParams({id:id})})
    .then(r => r.json()).then(j => {
      if (j.success) location.reload(); else alert(j.error || 'Could not cancel');
    });
}
</script>

<?php require_once __DIR__.'/inc/footer.php'; ?>

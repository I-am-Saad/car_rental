<?php
// admin.php
// Ensure DB and auth are available before any queries
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/header.php';

require_admin(); // redirect non-admins

// Pending bookings for admin action
$pending = $pdo->query("
  SELECT bookings.*, cars.name as car_name, users.name as user_name
  FROM bookings
  JOIN cars ON bookings.car_id = cars.id
  JOIN users ON bookings.user_id = users.id
  WHERE bookings.status = 'pending'
  ORDER BY created_at ASC
")->fetchAll();

// Weekly availability grid (next 7 days)
$days = [];
$today = new DateTime('today');
for ($i = 0; $i < 7; $i++) {
    $d = clone $today;
    $d->modify("+$i day");
    $days[] = $d;
}

$cars_list = $pdo->query("SELECT id, name FROM cars ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$startRange = $today->format('Y-m-d 00:00:00');
$endRange = (clone $today)->modify('+6 days')->format('Y-m-d 23:59:59');

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE status='approved' AND NOT (end_datetime < :start OR start_datetime > :end)");
$stmt->execute([':start' => $startRange, ':end' => $endRange]);
$bookings = $stmt->fetchAll();

// map bookings by car and day
$bookings_map = [];
foreach ($bookings as $b) {
    $carId = $b['car_id'];
    foreach ($days as $d) {
        $dayStart = $d->format('Y-m-d') . ' 00:00:00';
        $dayEnd   = $d->format('Y-m-d') . ' 23:59:59';
        if (!($b['end_datetime'] < $dayStart || $b['start_datetime'] > $dayEnd)) {
            $bookings_map[$carId][$d->format('Y-m-d')][] = $b;
        }
    }
}
?>

<div class="card">
  <h2>Admin Panel</h2>

  <h3>Pending Requests</h3>
  <?php if (empty($pending)): ?>
    <p>No pending requests</p>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>ID</th><th>Car</th><th>User</th><th>Start</th><th>End</th><th>Total</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($pending as $p): ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo htmlspecialchars($p['car_name']); ?></td>
            <td><?php echo htmlspecialchars($p['user_name']); ?></td>
            <td><?php echo $p['start_datetime']; ?></td>
            <td><?php echo $p['end_datetime']; ?></td>
            <td>$<?php echo $p['total_price']; ?></td>
            <td><button onclick="approve(<?php echo $p['id']; ?>)">Approve</button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <h3>Weekly Availability (per car)</h3>
  <div class="card" style="overflow:auto">
    <table class="table" style="min-width:900px">
      <thead>
        <tr>
          <th>Car</th>
          <?php foreach ($days as $d): ?>
            <th><?php echo $d->format('D, M j'); ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cars_list as $car): ?>
          <tr>
            <td><?php echo htmlspecialchars($car['name']); ?></td>
            <?php foreach ($days as $d): $key = $d->format('Y-m-d'); ?>
              <td>
                <?php if (!empty($bookings_map[$car['id']][$key])): ?>
                  <?php foreach ($bookings_map[$car['id']][$key] as $b): ?>
                    <div class="booking-pill status-approved">
                      <?php echo htmlspecialchars(substr($b['start_datetime'],11,5) . '→' . substr($b['end_datetime'],11,5)); ?>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div style="color:green;font-weight:600">Available</div>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function approve(id) {
  if (!confirm('Approve booking #' + id + '?')) return;
  fetch('/car_rental/approve_booking.php', { method: 'POST', body: new URLSearchParams({ id: id }) })
    .then(r => r.json()).then(j => {
      if (j.success) location.reload(); else alert(j.error || 'Error');
    });
}
</script>

<?php require_once __DIR__ . '/inc/footer.php'; ?>

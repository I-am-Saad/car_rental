<?php
require_once __DIR__ . '/inc/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT cars.*, car_types.base_price_per_hour, car_types.name AS type_name FROM cars JOIN car_types ON cars.type_id=car_types.id WHERE cars.id=:id");
$stmt->execute([':id'=>$id]); $car = $stmt->fetch();
if (!$car) { echo "<div class='card'>Car not found</div>"; require_once __DIR__ . '/inc/footer.php'; exit; }

$hourly = $car['base_price_per_hour'] * $car['price_modifier'];
$csrf = generate_csrf_token();

// helper to show image (reuse same check used earlier)
$imgPath = __DIR__ . '/' . $car['image'];
if (empty($car['image']) || !file_exists($imgPath)) {
    $imgUrl = file_exists(__DIR__.'/uploads/default.png') ? '/car_rental/uploads/default.png' : '';
} else {
    $imgUrl = '/car_rental/' . $car['image'];
}
?>
<div class="card">
  <div class="car-row">
    <div class="left"><img src="<?php echo $imgUrl; ?>" alt=""></div>
    <div class="right">
      <h2><?php echo htmlspecialchars($car['name']); ?></h2>
      <div class="small"><?php echo htmlspecialchars($car['type_name']); ?> — Seats: <?php echo (int)$car['seats']; ?></div>
      <p>Hourly price: $<?php echo number_format($hourly,2); ?></p>
      <p>Simple rules: booking is a request — admin must approve. If you cancel, 95% is returned.</p>
    </div>
  </div>

  <hr>
  <h3>Request Rent</h3>
  <?php if(empty($_SESSION['user'])): ?>
    <p>Please <a href="/car_rental/login.php">login</a> to book.</p>
  <?php else: ?>
    <form id="booking-form" class="card">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
      <label>Start (local)</label>
      <input type="datetime-local" name="start" required>
      <label>End (local)</label>
      <input type="datetime-local" name="end" required>
      <button type="submit">Send Request</button>
      <p id="booking-msg" style="margin-top:8px"></p>
    </form>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>

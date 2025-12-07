<?php
require_once __DIR__ . '/inc/header.php';

// fetch car types for filter dropdown
$types = $pdo->query("SELECT * FROM car_types")->fetchAll();

// filters & search
$where = [];
$params = [];
$typeFilter = $_GET['type'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$search = trim($_GET['q'] ?? '');
$availableNow = isset($_GET['available_now']) ? 1 : 0;

if ($typeFilter) { $where[] = "cars.type_id = :tid"; $params[':tid'] = $typeFilter; }
if ($maxPrice !== '') { $where[] = " (car_types.base_price_per_hour * cars.price_modifier) <= :mx"; $params[':mx'] = $maxPrice; }
if ($search !== '') { $where[] = " (cars.name LIKE :q OR car_types.name LIKE :q)"; $params[':q'] = '%' . $search . '%'; }

// base sql
$sql = "SELECT cars.*, car_types.name as type_name, car_types.base_price_per_hour FROM cars JOIN car_types ON cars.type_id = car_types.id";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY cars.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// helper: next approved booking end for a car (earliest end after now)
function next_available($pdo, $car_id) {
    $stmt = $pdo->prepare("SELECT end_datetime FROM bookings WHERE car_id=:cid AND status='approved' AND end_datetime > NOW() ORDER BY end_datetime ASC LIMIT 1");
    $stmt->execute([':cid'=>$car_id]);
    $r = $stmt->fetch();
    if ($r) return $r['end_datetime'];
    return null;
}

// helper: image path
function show_image_url($img) {
    // expected store value: uploads/car1.jpg or uploads/default.png
    $try = __DIR__ . '/' . $img;
    if ($img && file_exists($try)) {
        return '/car_rental/' . $img;
    }
    // fallback defaults
    $fallback = __DIR__ . '/uploads/default.png';
    if (file_exists($fallback)) return '/car_rental/uploads/default.png';
    // final fallback: no-image data URL (simple gray)
    return 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="400" height="240"><rect width="100%" height="100%" fill="#ddd"/><text x="50%" y="50%" fill="#888" font-size="20" text-anchor="middle" dominant-baseline="central">No image</text></svg>');
}
?>

<div class="card">
  <h2>Available cars</h2>

  <form method="get" class="card" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
    <select name="type">
      <option value="">All types</option>
      <?php foreach ($types as $t): ?>
        <option value="<?php echo $t['id']; ?>" <?php if ($typeFilter == $t['id']) echo 'selected'; ?>><?php echo htmlspecialchars($t['name']); ?></option>
      <?php endforeach; ?>
    </select>

    <input name="q" placeholder="Search by name or type" value="<?php echo htmlspecialchars($search); ?>">
    <input name="max_price" placeholder="Max hourly price" value="<?php echo htmlspecialchars($maxPrice); ?>">
    <label style="display:inline-flex;align-items:center;gap:6px"><input type="checkbox" name="available_now" value="1" <?php if($availableNow) echo 'checked'; ?>> Available now</label>

    <button type="submit">Filter</button>
    <a href="/car_rental/cars.php" style="margin-left:auto;color:#666;text-decoration:none">Reset</a>
  </form>

  <?php if (empty($cars)): ?>
    <p>No cars found.</p>
  <?php else: ?>
    <?php foreach ($cars as $car):
      $imgUrl = show_image_url($car['image']);
      $hourly = number_format($car['base_price_per_hour'] * $car['price_modifier'], 2);
      $na = next_available($pdo, $car['id']);
      $isAvailableNow = $na === null;
      if ($availableNow && !$isAvailableNow) continue; // filter client side
    ?>
      <div class="car-row card">
        <div class="left"><img src="<?php echo $imgUrl; ?>" alt="<?php echo htmlspecialchars($car['name']); ?>"></div>
        <div class="right">
          <h3><?php echo htmlspecialchars($car['name']); ?></h3>
          <div class="small"><?php echo htmlspecialchars($car['type_name']); ?> — Seats: <?php echo (int)$car['seats']; ?></div>
          <p>Hourly: $<?php echo $hourly; ?></p>
          <p class="small">
            <?php if ($isAvailableNow): ?>
              <strong style="color:green">Available now</strong>
            <?php else: ?>
              Booked until <?php echo htmlspecialchars($na); ?>
            <?php endif; ?>
          </p>
          <p><a href="/car_rental/car_view.php?id=<?php echo $car['id']; ?>"><button>View & Book</button></a></p>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>

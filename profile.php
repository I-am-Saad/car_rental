<?php
require_once __DIR__.'/inc/header.php';
require_login();

$user = current_user();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name === '') $errors[] = 'Name required';
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET name=:n, phone=:p WHERE id=:id");
        $stmt->execute([':n'=>$name, ':p'=>$phone, ':id'=>$user['id']]);
        $_SESSION['user']['name'] = $name; // update session
        $success = 'Profile updated';
        $user = current_user();
    }
}
?>

<div class="card">
  <h2>Your profile</h2>
  <?php if ($errors) foreach ($errors as $e) echo "<div style='color:red'>$e</div>"; ?>
  <?php if ($success) echo "<div style='color:green'>$success</div>"; ?>
  <form method="post" class="form-grid">
    <label>Name</label>
    <input name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
    <label>Email</label>
    <input value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
    <label>Phone</label>
    <input name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
    <div></div>
    <div><button type="submit">Save</button></div>
  </form>
</div>

<?php require_once __DIR__.'/inc/footer.php'; ?>

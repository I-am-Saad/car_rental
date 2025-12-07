<?php require_once __DIR__.'/inc/header.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  if (!$email || !$pass) $err = 'Please enter email & password';
  else {
    $stmt = $pdo->prepare("SELECT id,name,email,password,is_admin FROM users WHERE email=:e LIMIT 1");
    $stmt->execute([':e'=>$email]); $u = $stmt->fetch();
    if ($u && password_verify($pass, $u['password'])) {
      $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'is_admin'=>$u['is_admin']];
      header('Location:/car_rental/'); exit;
    } else $err='Invalid credentials';
  }
}
?>
<div class="card">
  <h2>Login</h2>
  <?php if ($err) echo "<div style='color:red'>$err</div>"; ?>
  <form method="post" class="form-grid">
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <div></div>
    <div><button>Login</button></div>
  </form>
</div>
<?php require_once __DIR__.'/inc/footer.php'; ?>

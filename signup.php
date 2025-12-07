<?php require_once __DIR__.'/inc/header.php';
$errors=[]; if($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $pass=$_POST['password']??'';
  if(!$name||!$email||!$pass) $errors[]='Fill all required fields';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Invalid email';
  if(empty($errors)) {
    $hash=password_hash($pass,PASSWORD_DEFAULT);
    try {
      $stmt = $pdo->prepare("INSERT INTO users (name,email,password,phone) VALUES (:n,:e,:p,:ph)");
      $stmt->execute([':n'=>$name,':e'=>$email,':p'=>$hash,':ph'=>$phone]);
      $uid = $pdo->lastInsertId();
      $_SESSION['user']=['id'=>$uid,'name'=>$name,'email'=>$email,'is_admin'=>0];
      header('Location:/car_rental/'); exit;
    } catch (Exception $e) { $errors[] = 'Email may be already registered'; }
  }
}
?>
<div class="card">
  <h2>Sign up</h2>
  <?php if($errors) foreach($errors as $er) echo "<div style='color:red'>$er</div>"; ?>
  <form method="post" class="form-grid">
    <label>Name</label><input name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
    <label>Email</label><input name="email" type="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
    <label>Phone</label><input name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
    <label>Password</label><input name="password" type="password" required>
    <div></div>
    <div><button>Sign up</button></div>
  </form>
</div>
<?php require_once __DIR__.'/inc/footer.php'; ?>

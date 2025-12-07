<?php
// inc/header.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';

$user = current_user();
$cssfile = __DIR__ . '/../css/style.css';
$cssver = file_exists($cssfile) ? filemtime($cssfile) : time();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CarRent</title>
  <link rel="stylesheet" href="/car_rental/css/style.css?v=<?php echo $cssver; ?>">
</head>
<body>
  <div class="site-shell">
    <header class="topbar">
      <div class="wrap">
        <div class="brand-wrap">
          <!-- logo on the LEFT of the brand text -->
          <img src="/car_rental/uploads/logo.png" alt="CarRent" class="nav-logo" onerror="this.style.display='none'">
          <a class="brand" href="/car_rental/">CarRent</a>
        </div>

        <nav class="main-nav">
          <a href="/car_rental/cars.php">Cars</a>
          <?php if ($user): ?>
            <a href="/car_rental/dashboard.php">Dashboard</a>
            <?php if (!empty($user['is_admin'])): ?><a href="/car_rental/admin.php">Admin</a><?php endif; ?>
            <a href="/car_rental/profile.php" class="nav-user">Hi, <?php echo htmlspecialchars($user['name']); ?></a>
            <a href="/car_rental/logout.php">Logout</a>
          <?php else: ?>
            <a href="/car_rental/login.php">Login</a>
            <a href="/car_rental/signup.php">Sign up</a>
          <?php endif; ?>
        </nav>
      </div>
    </header>
    <main class="container">

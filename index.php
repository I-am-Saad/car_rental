<?php require_once __DIR__ . '/inc/header.php'; ?>

<!-- HERO: background image visible, with two translucent boxes on top -->
<section class="hero-bg" style="background-image: url('/car_rental/uploads/hero.jpg');">
  <!-- subtle overall overlay so text is readable but image remains visible -->
  <div class="hero-overlay"></div>

  <div class="container-hero">
    <div class="hero-grid">
      <!-- left box: main headline + CTA -->
      <div class="hero-box hero-box-left">
        <h1>CarRent — rent a car, drive happy</h1>
        <p class="small">Private cars, mini buses, trucks and bikes. Simple booking + admin approval.</p>
        <p><a href="/car_rental/cars.php"><button>Browse Cars</button></a></p>
      </div>

      <!-- right box: quick features or a short form -->
      <div class="hero-box hero-box-right">
        <h3>Quick info</h3>
        <ul class="small">
          <li>Hourly & daily pricing</li>
          <li>Admin approval for bookings</li>
          <li>95% refund on cancel (before start)</li>
          <li>Weekly availability at admin panel</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- keep the normal page content below -->
<div class="card">
  <h3>Why CarRent?</h3>
  <p class="small">Fast booking, transparent pricing, admin-managed availability and friendly support.</p>
</div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Beranda';
$services = getServices();
require __DIR__ . '/includes/header.php';
?>
<section class="hero-section rounded-4 p-4 p-lg-5 mb-5">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <span class="badge text-bg-primary mb-3">Solusi Digital untuk Bisnis</span>
      <h1 class="display-5 fw-bold">Bangun Masa Depan Bisnis Bersama <span class="text-primary">NexaTech</span></h1>
      <p class="lead text-secondary mt-3">Kami membantu perusahaan berkembang melalui teknologi, desain, dan strategi digital yang tepat.</p>
      <a href="#layanan" class="btn btn-primary btn-lg mt-2">Jelajahi Layanan</a>
      <a href="login.php" class="btn btn-outline-dark btn-lg mt-2 ms-2">Login</a>
    </div>
    <div class="col-lg-5 text-center">
      <div class="hero-art"><i class="bi bi-cpu-fill"></i><span>INNOVATE • CREATE • GROW</span></div>
    </div>
  </div>
</section>
<section id="layanan" class="mb-5">
  <div class="text-center mb-4">
    <span class="text-primary fw-semibold">LAYANAN KAMI</span>
    <h2 class="fw-bold mt-2">Solusi untuk Setiap Kebutuhan</h2>
    <p class="text-secondary">Pilih layanan untuk melihat informasi lebih lengkap.</p>
  </div>
  <div class="row g-4">
    <?php foreach ($services as $service): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card service-card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="service-icon mb-3"><i class="bi <?= htmlspecialchars($service['icon']) ?>"></i></div>
            <h5 class="fw-bold"><?= htmlspecialchars($service['name']) ?></h5>
            <p class="text-secondary"><?= htmlspecialchars($service['summary']) ?></p>
            <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int)$service['id'] ?>">Lihat Detail <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<section class="row g-3 mb-5">
  <div class="col-md-4"><div class="stat-box"><h3>50+</h3><p>Proyek Digital</p></div></div>
  <div class="col-md-4"><div class="stat-box"><h3>30+</h3><p>Klien Terbantu</p></div></div>
  <div class="col-md-4"><div class="stat-box"><h3>5 Tahun</h3><p>Pengalaman Tim</p></div></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
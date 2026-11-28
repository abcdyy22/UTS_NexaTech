<?php
session_start();
if (empty($_SESSION['user_email'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Menu Utama';
$services = getServices();
require __DIR__ . '/includes/header.php';
?>
<div class="p-4 p-lg-5 rounded-4 hero-section mb-4">
  <span class="badge text-bg-success mb-2">Login berhasil</span>
  <h1 class="fw-bold">Halo, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
  <p class="lead text-secondary mb-0">Selamat datang di Menu Utama NexaTech Solutions.</p>
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="fw-bold mb-0">Menu Layanan</h3><a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a></div>
<div class="row g-3">
<?php foreach ($services as $service): ?><div class="col-md-6 col-lg-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><h5><?= htmlspecialchars($service['name']) ?></h5><p class="text-secondary"><?= htmlspecialchars($service['summary']) ?></p><a href="detail.php?id=<?= (int)$service['id'] ?>" class="btn btn-outline-primary btn-sm">Lihat layanan</a></div></div></div><?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
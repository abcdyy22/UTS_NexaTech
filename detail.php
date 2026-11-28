<?php
require_once __DIR__ . '/includes/data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$service = $id ? getServiceById($id) : null;
if (!$service) { http_response_code(404); }
$pageTitle = $service ? $service['name'] : 'Informasi Tidak Ditemukan';
require __DIR__ . '/includes/header.php';
?>
<?php if ($service): ?>
  <a href="index.php" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
  <div class="card border-0 shadow-sm mt-3">
    <div class="card-body p-4 p-lg-5">
      <div class="service-icon mb-3"><i class="bi <?= htmlspecialchars($service['icon']) ?>"></i></div>
      <span class="badge text-bg-primary mb-2">Layanan NexaTech</span>
      <h1 class="fw-bold"><?= htmlspecialchars($service['name']) ?></h1>
      <p class="lead text-secondary"><?= htmlspecialchars($service['summary']) ?></p>
      <hr>
      <h5 class="fw-bold">Deskripsi Layanan</h5>
      <p><?= htmlspecialchars($service['description']) ?></p>
      <h5 class="fw-bold mt-4">Manfaat</h5>
      <ul><?php foreach ($service['benefits'] as $benefit): ?><li><?= htmlspecialchars($benefit) ?></li><?php endforeach; ?></ul>
      <a href="login.php" class="btn btn-primary mt-3">Konsultasi Sekarang</a>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Informasi tidak ditemukan. <a href="index.php">Kembali ke beranda</a>.</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
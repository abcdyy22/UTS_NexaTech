<?php
session_start();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    $file = __DIR__ . '/data/users.json';
    $users = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $users = is_array($users) ? $users : [];
    foreach ($users as $user) if (strtolower($user['email']) === strtolower($email)) $errors[] = 'Email sudah terdaftar.';
    if (!$errors) {
        $users[] = ['name'=>$name, 'email'=>$email, 'password'=>password_hash($password, PASSWORD_DEFAULT)];
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
        $_SESSION['flash'] = 'Registrasi berhasil. Silakan login.';
        header('Location: login.php'); exit;
    }
}
$pageTitle = 'Registrasi';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center py-4"><div class="col-md-7 col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body p-4 p-lg-5">
  <h2 class="fw-bold text-center">Buat Akun</h2><p class="text-secondary text-center mb-4">Daftar untuk mengakses menu utama.</p>
  <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endforeach; ?>
  <form method="post" id="registerForm" novalidate>
    <div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></div>
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
    <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="6" required></div>
    <button class="btn btn-primary w-100">Daftar</button>
  </form>
  <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Login</a></p>
</div></div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
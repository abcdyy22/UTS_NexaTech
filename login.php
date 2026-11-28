<?php
session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $usersFile = __DIR__ . '/data/users.json';
    $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
    foreach ($users ?: [] as $user) {
        if (strtolower($user['email']) === strtolower($email) && password_verify($password, $user['password'])) {
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: menu.php'); exit;
        }
    }
    $error = 'Email atau password belum sesuai. Silakan coba lagi.';
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center py-4"><div class="col-md-7 col-lg-5">
  <div class="card border-0 shadow-sm"><div class="card-body p-4 p-lg-5">
    <div class="text-center mb-4"><div class="service-icon mx-auto mb-3"><i class="bi bi-person-lock"></i></div><h2 class="fw-bold">Selamat Datang</h2><p class="text-secondary">Login ke akun NexaTech kamu.</p></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" id="loginForm" novalidate>
      <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" required placeholder="nama@email.com"><div class="invalid-feedback">Masukkan email yang valid.</div></div>
      <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"><div class="invalid-feedback">Password wajib diisi (minimal 6 karakter).</div></div>
      <button class="btn btn-primary w-100" type="submit">Login</button>
    </form>
    <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
  </div></div>
</div></div>
<script>
document.getElementById('loginForm').addEventListener('submit', function(event) {
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  let valid = true;
  if (!email.includes('@') || !email.includes('.')) { document.getElementById('email').classList.add('is-invalid'); valid = false; }
  else { document.getElementById('email').classList.remove('is-invalid'); }
  if (password.length < 6) { document.getElementById('password').classList.add('is-invalid'); valid = false; }
  else { document.getElementById('password').classList.remove('is-invalid'); }
  if (!valid) event.preventDefault();
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
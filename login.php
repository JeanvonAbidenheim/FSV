<?php
require 'config/auth.php';
if (!empty($_SESSION['nim'])) { header('Location: pages/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim    = trim($_POST['nim'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $users  = baca_json(DB_USERS);
    if (isset($users[$nim]) && $users[$nim]['password'] === $pass) {
        $_SESSION['nim']  = $nim;
        $_SESSION['role'] = $users[$nim]['role'];
        header('Location: pages/dashboard.php'); exit;
    }
    $error = 'NIM atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Fasilkom Narotama 2024</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
  <div class="auth-wrap">
    <div class="auth-brand">
      <div class="auth-logo">🎓</div>
      <h1>Fasilkom Narotama</h1>
      <p>Angkatan 2024</p>
    </div>
    <div class="auth-card">
      <h2>Masuk ke Akun</h2>
      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label>NIM</label>
          <input type="text" name="nim" placeholder="Contoh: 2024001" required autofocus>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Password kamu" required>
        </div>
        <button class="btn btn-primary btn-full" type="submit">Masuk</button>
      </form>
      <p class="auth-hint">Default password: nama_depan + 123 (contoh: rizky123)</p>
    </div>
  </div>
</body>
</html>

<?php
require '../config/auth.php';
cek_login();
$user  = user_sekarang();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users = baca_json(DB_USERS);
    $nim   = $_SESSION['nim'];

    // Update password
    if (!empty($_POST['password_baru'])) {
        $lama = $_POST['password_lama'] ?? '';
        if ($users[$nim]['password'] !== $lama) {
            $pesan = 'error:Password lama salah!';
        } else {
            $users[$nim]['password'] = $_POST['password_baru'];
        }
    }

    // Update foto
    $foto_baru = upload_foto('foto', UPLOAD_PROFILE);
    if ($foto_baru) {
        if ($users[$nim]['foto']) @unlink(UPLOAD_PROFILE . $users[$nim]['foto']);
        $users[$nim]['foto'] = $foto_baru;
    }

    if (!$pesan) {
        simpan_json(DB_USERS, $users);
        $_SESSION['pesan'] = 'Profil berhasil diperbarui!';
        header('Location: profil.php'); exit;
    }
}

if (isset($_SESSION['pesan'])) {
    $pesan = 'success:' . $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}
$user = user_sekarang(); // reload
$role_label = ['super' => 'Ketua Angkatan', 'power' => 'Ketua Prodi', 'user' => 'Mahasiswa'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Profil Saya — Fasilkom Narotama 2024</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<main class="container container-sm">
  <div class="page-header">
    <h1 class="page-title">Profil Saya</h1>
  </div>

  <?php if ($pesan): [$tipe, $msg] = explode(':', $pesan, 2); ?>
    <div class="alert alert-<?= $tipe ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <div class="profil-wrap">
    <div class="profil-foto-section">
      <?php if (!empty($user['foto']) && file_exists('../uploads/profile/' . $user['foto'])): ?>
        <img src="../uploads/profile/<?= $user['foto'] ?>" alt="foto" class="profil-foto">
      <?php else: ?>
        <div class="profil-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
      <?php endif; ?>
      <div class="profil-name"><?= htmlspecialchars($user['nama']) ?></div>
      <div class="profil-nim"><?= $user['nim'] ?></div>
      <span class="badge badge-blue"><?= $role_label[$user['role']] ?? 'Mahasiswa' ?></span>
    </div>

    <div class="profil-detail">
      <div class="detail-row"><span class="detail-label">Program Studi</span><span><?= htmlspecialchars($user['prodi']) ?></span></div>
      <div class="detail-row"><span class="detail-label">Jabatan</span><span><?= htmlspecialchars($user['jabatan']) ?></span></div>
      <div class="detail-row"><span class="detail-label">Role</span><span><?= $role_label[$user['role']] ?? '-' ?></span></div>
    </div>

    <form method="POST" enctype="multipart/form-data" class="profil-form">
      <h3>Ubah Foto Profil</h3>
      <div class="form-group">
        <input type="file" name="foto" accept="image/*">
      </div>

      <h3 style="margin-top:20px">Ubah Password</h3>
      <div class="form-group">
        <label>Password Lama</label>
        <input type="password" name="password_lama" placeholder="Password sekarang">
      </div>
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password_baru" placeholder="Password baru (kosongkan jika tidak ingin ubah)">
      </div>
      <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
    </form>
  </div>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>

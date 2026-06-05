<?php
require '../config/auth.php';
cek_login();
if (!is_super()) { header('Location: anggota.php'); exit; }
$user  = user_sekarang();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users = baca_json(DB_USERS);
    $nim   = trim($_POST['nim']);
    if (isset($users[$nim])) {
        $error = 'NIM sudah terdaftar!';
    } else {
        $foto = upload_foto('foto', UPLOAD_PROFILE);
        $users[$nim] = [
            'nim'     => $nim,
            'nama'    => trim($_POST['nama']),
            'password'=> trim($_POST['password']),
            'role'    => $_POST['role'],
            'jabatan' => trim($_POST['jabatan']),
            'prodi'   => $_POST['prodi'],
            'foto'    => $foto,
        ];
        simpan_json(DB_USERS, $users);
        header('Location: anggota.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Tambah Anggota</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<main class="container container-sm">
  <div class="page-header">
    <div>
      <h1 class="page-title">Tambah Anggota Baru</h1>
      <p class="page-sub"><a href="anggota.php">← Kembali ke daftar anggota</a></p>
    </div>
  </div>
  <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <div class="card-form">
    <form method="POST" enctype="multipart/form-data">
      <div class="form-row">
        <div class="form-group"><label>NIM</label><input type="text" name="nim" required placeholder="2024022"></div>
        <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required placeholder="Nama mahasiswa"></div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Program Studi</label>
          <select name="prodi" required>
            <option value="Rekayasa Informatika">Rekayasa Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Sistem Komputer">Sistem Komputer</option>
          </select>
        </div>
        <div class="form-group">
          <label>Role</label>
          <select name="role">
            <option value="user">Mahasiswa</option>
            <option value="power">Ketua Prodi</option>
            <option value="super">Ketua Angkatan</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Jabatan</label><input type="text" name="jabatan" value="Anggota" required></div>
        <div class="form-group"><label>Password Awal</label><input type="text" name="password" required placeholder="nama_depan + 123"></div>
      </div>
      <div class="form-group"><label>Foto Profil</label><input type="file" name="foto" accept="image/*"></div>
      <div class="form-actions">
        <a href="anggota.php" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Tambah Anggota</button>
      </div>
    </form>
  </div>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>

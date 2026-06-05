<?php
require '../config/auth.php';
cek_login();
$user   = user_sekarang();
$users  = baca_json(DB_USERS);

// Handle tambah/hapus (super user only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_super()) {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus') {
        $nim = $_POST['nim'] ?? '';
        if (isset($users[$nim]) && $nim !== $_SESSION['nim']) {
            unset($users[$nim]);
            simpan_json(DB_USERS, $users);
        }
    }
    header('Location: anggota.php'); exit;
}

$prodis = ['semua' => 'Semua Prodi', 'Rekayasa Informatika' => 'Rekayasa Informatika',
           'Sistem Informasi' => 'Sistem Informasi', 'Sistem Komputer' => 'Sistem Komputer'];
$filter = $_GET['prodi'] ?? 'semua';
$cari   = trim($_GET['cari'] ?? '');

$tampil = array_filter($users, function($u) use ($filter, $cari) {
    $cocok_prodi = $filter === 'semua' || $u['prodi'] === $filter;
    $cocok_cari  = !$cari || stripos($u['nama'], $cari) !== false || stripos($u['nim'], $cari) !== false;
    return $cocok_prodi && $cocok_cari;
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Anggota — Fasilkom Narotama 2024</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<main class="container">
  <div class="page-header">
    <div>
      <h1 class="page-title">Data Anggota</h1>
      <p class="page-sub"><?= count($tampil) ?> dari <?= count($users) ?> mahasiswa ditampilkan</p>
    </div>
    <?php if (is_super()): ?>
    <a href="tambah_anggota.php" class="btn btn-primary">+ Tambah Anggota</a>
    <?php endif; ?>
  </div>

  <div class="filter-bar">
    <form method="GET" class="filter-form">
      <input type="text" name="cari" placeholder="Cari nama atau NIM..." value="<?= htmlspecialchars($cari) ?>" class="input-search">
      <select name="prodi" onchange="this.form.submit()">
        <?php foreach ($prodis as $val => $label): ?>
          <option value="<?= $val ?>" <?= $filter === $val ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-secondary" type="submit">Cari</button>
    </form>
  </div>

  <div class="member-grid">
    <?php foreach ($tampil as $m): ?>
    <div class="member-card">
      <div class="member-foto-wrap">
        <?php if (!empty($m['foto']) && file_exists('../uploads/profile/' . $m['foto'])): ?>
          <img src="../uploads/profile/<?= $m['foto'] ?>" alt="foto" class="member-foto">
        <?php else: ?>
          <div class="member-avatar"><?= strtoupper(substr($m['nama'], 0, 1)) ?></div>
        <?php endif; ?>
      </div>
      <div class="member-info">
        <div class="member-nama"><?= htmlspecialchars($m['nama']) ?></div>
        <div class="member-nim"><?= $m['nim'] ?></div>
        <div class="member-prodi"><?= htmlspecialchars($m['prodi']) ?></div>
        <div class="member-jabatan">
          <span class="badge <?= $m['role'] === 'super' ? 'badge-gold' : ($m['role'] === 'power' ? 'badge-blue' : 'badge-gray') ?>">
            <?= htmlspecialchars($m['jabatan']) ?>
          </span>
        </div>
      </div>
      <?php if (is_super() && $m['nim'] !== $_SESSION['nim']): ?>
      <form method="POST" class="member-del" onsubmit="return confirm('Hapus anggota ini?')">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="nim" value="<?= $m['nim'] ?>">
        <button class="btn-icon-del" type="submit" title="Hapus">✕</button>
      </form>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (!$tampil): ?>
      <p class="empty-state">Tidak ada anggota ditemukan.</p>
    <?php endif; ?>
  </div>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>

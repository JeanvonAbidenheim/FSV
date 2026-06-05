<?php
require '../config/auth.php';
cek_login();
$user     = user_sekarang();
$semua    = baca_json(DB_PENGUMUMAN);

// Tambah pengumuman
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_power()) {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $baru = [
            'id'      => 'peng' . uniqid(),
            'judul'   => trim($_POST['judul']),
            'isi'     => trim($_POST['isi']),
            'tanggal' => date('Y-m-d'),
            'penulis' => $user['nama'],
            'prodi'   => is_super() ? ($_POST['prodi'] ?? 'semua') : $user['prodi'],
        ];
        $semua[] = $baru;
        simpan_json(DB_PENGUMUMAN, $semua);
    } elseif ($aksi === 'hapus' && is_super()) {
        $id    = $_POST['id'] ?? '';
        $semua = array_values(array_filter($semua, fn($p) => $p['id'] !== $id));
        simpan_json(DB_PENGUMUMAN, $semua);
    }
    header('Location: pengumuman.php'); exit;
}

$tampil = array_reverse($semua);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Pengumuman — Fasilkom Narotama 2024</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<main class="container">
  <div class="page-header">
    <div>
      <h1 class="page-title">Pengumuman</h1>
      <p class="page-sub"><?= count($semua) ?> pengumuman tersedia</p>
    </div>
    <?php if (is_power()): ?>
    <button class="btn btn-primary" onclick="toggleModal('modal-tambah')">+ Buat Pengumuman</button>
    <?php endif; ?>
  </div>

  <div class="peng-list">
    <?php foreach ($tampil as $p): ?>
    <div class="peng-item">
      <div class="peng-item-head">
        <span class="badge <?= $p['prodi'] === 'semua' ? 'badge-blue' : 'badge-purple' ?>">
          <?= $p['prodi'] === 'semua' ? 'Semua Prodi' : htmlspecialchars($p['prodi']) ?>
        </span>
        <span class="peng-date"><?= date('d M Y', strtotime($p['tanggal'])) ?></span>
      </div>
      <h3 class="peng-item-judul"><?= htmlspecialchars($p['judul']) ?></h3>
      <p class="peng-item-isi"><?= nl2br(htmlspecialchars($p['isi'])) ?></p>
      <div class="peng-item-footer">
        <span>oleh <?= htmlspecialchars($p['penulis']) ?></span>
        <?php if (is_super()): ?>
        <form method="POST" style="display:inline" onsubmit="return confirm('Hapus pengumuman ini?')">
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="btn-text-del">Hapus</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</main>

<?php if (is_power()): ?>
<div class="modal-overlay" id="modal-tambah">
  <div class="modal">
    <div class="modal-head">
      <h3>Buat Pengumuman Baru</h3>
      <button onclick="toggleModal('modal-tambah')" class="modal-close">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="aksi" value="tambah">
      <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" required placeholder="Judul pengumuman">
      </div>
      <?php if (is_super()): ?>
      <div class="form-group">
        <label>Target Prodi</label>
        <select name="prodi">
          <option value="semua">Semua Prodi</option>
          <option value="Rekayasa Informatika">Rekayasa Informatika</option>
          <option value="Sistem Informasi">Sistem Informasi</option>
          <option value="Sistem Komputer">Sistem Komputer</option>
        </select>
      </div>
      <?php endif; ?>
      <div class="form-group">
        <label>Isi Pengumuman</label>
        <textarea name="isi" rows="5" required placeholder="Tulis isi pengumuman..."></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="toggleModal('modal-tambah')">Batal</button>
        <button type="submit" class="btn btn-primary">Kirim</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<script src="../assets/js/script.js"></script>
</body>
</html>

<?php
require '../config/auth.php';
cek_login();
$user  = user_sekarang();
$semua = baca_json(DB_DOKUMENTASI);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_power()) {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $foto = upload_foto('foto', UPLOAD_DOCS);
        $baru = [
            'id'            => 'dok' . uniqid(),
            'nama_kegiatan' => trim($_POST['nama_kegiatan']),
            'tanggal'       => $_POST['tanggal'],
            'deskripsi'     => trim($_POST['deskripsi']),
            'foto'          => $foto,
            'prodi'         => is_super() ? ($_POST['prodi'] ?? 'semua') : $user['prodi'],
            'penulis'       => $user['nama'],
        ];
        $semua[] = $baru;
        simpan_json(DB_DOKUMENTASI, $semua);
    } elseif ($aksi === 'hapus' && is_super()) {
        $id = $_POST['id'] ?? '';
        foreach ($semua as $d) {
            if ($d['id'] === $id && $d['foto']) @unlink(UPLOAD_DOCS . $d['foto']);
        }
        $semua = array_values(array_filter($semua, fn($d) => $d['id'] !== $id));
        simpan_json(DB_DOKUMENTASI, $semua);
    }
    header('Location: dokumentasi.php'); exit;
}

$tampil = array_reverse($semua);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Dokumentasi — Fasilkom Narotama 2024</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<main class="container">
  <div class="page-header">
    <div>
      <h1 class="page-title">Dokumentasi Kegiatan</h1>
      <p class="page-sub"><?= count($semua) ?> kegiatan terdokumentasi</p>
    </div>
    <?php if (is_power()): ?>
    <button class="btn btn-primary" onclick="toggleModal('modal-dok')">+ Tambah Dokumentasi</button>
    <?php endif; ?>
  </div>

  <div class="dok-grid">
    <?php foreach ($tampil as $d): ?>
    <div class="dok-card">
      <div class="dok-foto-wrap">
        <?php if (!empty($d['foto']) && file_exists('../uploads/dokumentasi/' . $d['foto'])): ?>
          <img src="../uploads/dokumentasi/<?= $d['foto'] ?>" alt="dokumentasi" class="dok-foto">
        <?php else: ?>
          <div class="dok-foto-placeholder">📷</div>
        <?php endif; ?>
        <span class="dok-prodi-badge badge <?= $d['prodi'] === 'semua' ? 'badge-blue' : 'badge-purple' ?>">
          <?= $d['prodi'] === 'semua' ? 'Semua Prodi' : htmlspecialchars($d['prodi']) ?>
        </span>
      </div>
      <div class="dok-body">
        <div class="dok-tgl"><?= date('d M Y', strtotime($d['tanggal'])) ?></div>
        <h3 class="dok-nama"><?= htmlspecialchars($d['nama_kegiatan']) ?></h3>
        <p class="dok-desk"><?= htmlspecialchars($d['deskripsi']) ?></p>
        <div class="dok-footer">
          <span class="dok-by">oleh <?= htmlspecialchars($d['penulis']) ?></span>
          <?php if (is_super()): ?>
          <form method="POST" style="display:inline" onsubmit="return confirm('Hapus dokumentasi ini?')">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" value="<?= $d['id'] ?>">
            <button class="btn-text-del">Hapus</button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</main>

<?php if (is_power()): ?>
<div class="modal-overlay" id="modal-dok">
  <div class="modal">
    <div class="modal-head">
      <h3>Tambah Dokumentasi</h3>
      <button onclick="toggleModal('modal-dok')" class="modal-close">✕</button>
    </div>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="aksi" value="tambah">
      <div class="form-group">
        <label>Nama Kegiatan</label>
        <input type="text" name="nama_kegiatan" required placeholder="Nama kegiatan">
      </div>
      <div class="form-group">
        <label>Tanggal</label>
        <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
      </div>
      <?php if (is_super()): ?>
      <div class="form-group">
        <label>Prodi</label>
        <select name="prodi">
          <option value="semua">Semua Prodi</option>
          <option value="Rekayasa Informatika">Rekayasa Informatika</option>
          <option value="Sistem Informasi">Sistem Informasi</option>
          <option value="Sistem Komputer">Sistem Komputer</option>
        </select>
      </div>
      <?php endif; ?>
      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3" placeholder="Ceritakan kegiatannya..."></textarea>
      </div>
      <div class="form-group">
        <label>Foto Kegiatan</label>
        <input type="file" name="foto" accept="image/*">
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="toggleModal('modal-dok')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<script src="../assets/js/script.js"></script>
</body>
</html>

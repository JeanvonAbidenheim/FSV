<?php
require '../config/auth.php';
cek_login();
$user        = user_sekarang();
$semua_user  = baca_json(DB_USERS);
$pengumuman  = baca_json(DB_PENGUMUMAN);
$dokumentasi = baca_json(DB_DOKUMENTASI);

$total = count($semua_user);
$per_prodi = array_count_values(array_column($semua_user, 'prodi'));
$peng_terbaru = array_slice(array_reverse($pengumuman), 0, 3);
$dok_terbaru  = array_slice(array_reverse($dokumentasi), 0, 2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Dashboard — Fasilkom Narotama 2024</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '_navbar.php'; ?>
<main class="container">
  <div class="page-header">
    <div>
      <h1 class="page-title">Selamat datang, <?= htmlspecialchars(explode(' ', $user['nama'])[0]) ?>! 👋</h1>
      <p class="page-sub">Fakultas Ilmu Komputer — Universitas Narotama — Angkatan 2024</p>
    </div>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">👥</div>
      <div class="stat-val"><?= $total ?></div>
      <div class="stat-label">Total Mahasiswa</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📚</div>
      <div class="stat-val">3</div>
      <div class="stat-label">Program Studi</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📣</div>
      <div class="stat-val"><?= count($pengumuman) ?></div>
      <div class="stat-label">Pengumuman</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📸</div>
      <div class="stat-val"><?= count($dokumentasi) ?></div>
      <div class="stat-label">Dokumentasi</div>
    </div>
  </div>

  <div class="dash-grid">
    <section class="dash-section">
      <div class="section-head">
        <h2>Pengumuman Terbaru</h2>
        <a href="pengumuman.php" class="link-more">Lihat semua →</a>
      </div>
      <?php foreach ($peng_terbaru as $p): ?>
      <div class="peng-card">
        <div class="peng-meta">
          <span class="badge <?= $p['prodi'] === 'semua' ? 'badge-blue' : 'badge-gray' ?>">
            <?= $p['prodi'] === 'semua' ? 'Semua Prodi' : htmlspecialchars($p['prodi']) ?>
          </span>
          <span class="peng-date"><?= date('d M Y', strtotime($p['tanggal'])) ?></span>
        </div>
        <h3 class="peng-title"><?= htmlspecialchars($p['judul']) ?></h3>
        <p class="peng-isi"><?= htmlspecialchars(mb_substr($p['isi'], 0, 120)) ?>...</p>
      </div>
      <?php endforeach; ?>
    </section>

    <aside class="dash-aside">
      <div class="section-head"><h2>Sebaran Prodi</h2></div>
      <?php
      $prodis = ['Rekayasa Informatika','Sistem Informasi','Sistem Komputer'];
      $colors = ['#1d4ed8','#0891b2','#7c3aed'];
      foreach ($prodis as $i => $pr):
        $jml = $per_prodi[$pr] ?? 0;
        $pct = $total > 0 ? round($jml / $total * 100) : 0;
      ?>
      <div class="prodi-bar">
        <div class="prodi-bar-label">
          <span><?= $pr ?></span>
          <span class="prodi-count"><?= $jml ?> mhs</span>
        </div>
        <div class="bar-track">
          <div class="bar-fill" style="width:<?= $pct ?>%;background:<?= $colors[$i] ?>"></div>
        </div>
      </div>
      <?php endforeach; ?>

      <div class="section-head" style="margin-top:24px"><h2>Dokumentasi Terbaru</h2></div>
      <?php foreach ($dok_terbaru as $d): ?>
      <div class="dok-mini">
        <div class="dok-mini-icon">📷</div>
        <div>
          <div class="dok-mini-nama"><?= htmlspecialchars($d['nama_kegiatan']) ?></div>
          <div class="dok-mini-tgl"><?= date('d M Y', strtotime($d['tanggal'])) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </aside>
  </div>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>

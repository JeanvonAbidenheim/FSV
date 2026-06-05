<?php
$user    = $user ?? user_sekarang();
$halaman = basename($_SERVER['PHP_SELF'], '.php');
$base    = strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '';
function nav_active($page, $current) { return $page === $current ? 'active' : ''; }
?>
<nav class="navbar">
  <div class="nav-inner">
    <a href="<?= $base ?>pages/dashboard.php" class="nav-brand">
      <span class="nav-logo">🎓</span>
      <span class="nav-brand-text">Fasilkom <span>2024</span></span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>

    <div class="nav-links" id="navLinks">
      <a href="<?= $base ?>pages/dashboard.php"    class="nav-link <?= nav_active('dashboard', $halaman) ?>">Dashboard</a>
      <a href="<?= $base ?>pages/anggota.php"      class="nav-link <?= nav_active('anggota', $halaman) ?>">Anggota</a>
      <a href="<?= $base ?>pages/pengumuman.php"   class="nav-link <?= nav_active('pengumuman', $halaman) ?>">Pengumuman</a>
      <a href="<?= $base ?>pages/dokumentasi.php"  class="nav-link <?= nav_active('dokumentasi', $halaman) ?>">Dokumentasi</a>
    </div>

    <div class="nav-user">
      <a href="<?= $base ?>pages/profil.php" class="nav-profil">
        <?php if (!empty($user['foto']) && file_exists($base . 'uploads/profile/' . $user['foto'])): ?>
          <img src="<?= $base ?>uploads/profile/<?= $user['foto'] ?>" alt="foto">
        <?php else: ?>
          <div class="nav-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
        <?php endif; ?>
        <span><?= htmlspecialchars(explode(' ', $user['nama'])[0]) ?></span>
      </a>
      <a href="<?= $base ?>logout.php" class="btn-logout">Keluar</a>
    </div>
  </div>
</nav>

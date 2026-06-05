<?php
session_start();

// Role constants
define('ROLE_SUPER', 'super');    // Ketua Angkatan
define('ROLE_POWER', 'power');    // Ketua Prodi
define('ROLE_USER',  'user');     // Mahasiswa

// File paths
define('DB_USERS',        __DIR__ . '/../database/users.json');
define('DB_ANGGOTA',      __DIR__ . '/../database/anggota.json');
define('DB_PENGUMUMAN',   __DIR__ . '/../database/pengumuman.json');
define('DB_DOKUMENTASI',  __DIR__ . '/../database/dokumentasi.json');
define('UPLOAD_PROFILE',  __DIR__ . '/../uploads/profile/');
define('UPLOAD_DOCS',     __DIR__ . '/../uploads/dokumentasi/');

function baca_json($file) {
    if (!file_exists($file)) return [];
    return json_decode(file_get_contents($file), true) ?? [];
}

function simpan_json($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function cek_login() {
    if (empty($_SESSION['nim'])) {
        header('Location: /login.php'); exit;
    }
}

function user_sekarang() {
    if (empty($_SESSION['nim'])) return null;
    $users = baca_json(DB_USERS);
    return $users[$_SESSION['nim']] ?? null;
}

function is_super() { return ($_SESSION['role'] ?? '') === ROLE_SUPER; }
function is_power() { return in_array($_SESSION['role'] ?? '', [ROLE_SUPER, ROLE_POWER]); }

function upload_foto($file_input, $folder) {
    if (empty($_FILES[$file_input]['name'])) return '';
    $ext     = strtolower(pathinfo($_FILES[$file_input]['name'], PATHINFO_EXTENSION));
    $boleh   = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $boleh)) return '';
    $nama    = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES[$file_input]['tmp_name'], $folder . $nama);
    return $nama;
}
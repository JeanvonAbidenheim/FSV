# 🎓 Website Angkatan Fasilkom Narotama 2024

Website internal angkatan Fakultas Ilmu Komputer Universitas Narotama.

## Stack
- **Frontend**: HTML + CSS (Plus Jakarta Sans) + Vanilla JS
- **Backend**: PHP Native
- **Database**: JSON File

## Cara Menjalankan

```bash
# Dari folder root project:
php -S localhost:8000

# Buka browser:
# http://localhost:8000
```

## Akun Default

| NIM     | Nama               | Role         | Password    |
|---------|--------------------|--------------|-------------|
| 2024001 | Rizky Firmansyah   | Ketua Angkatan | rizky123  |
| 2024002 | Dewi Ayu Lestari   | Ketua Prodi RI | dewi123   |
| 2024003 | Fajar Nugroho      | Ketua Prodi SI | fajar123  |
| 2024004 | Laila Rahma        | Ketua Prodi SK | laila123  |
| 2024005 | Andi Saputra       | Mahasiswa    | andi123     |
| ...     | (17 mahasiswa lain)| Mahasiswa    | nama123     |

## Hak Akses

| Fitur                        | Mahasiswa | Ketua Prodi | Ketua Angkatan |
|------------------------------|:---------:|:-----------:|:--------------:|
| Lihat anggota                | ✅        | ✅          | ✅             |
| Tambah/hapus anggota         | ❌        | ❌          | ✅             |
| Lihat pengumuman             | ✅        | ✅          | ✅             |
| Buat pengumuman              | ❌        | ✅ (prodi)  | ✅ (semua)     |
| Lihat dokumentasi            | ✅        | ✅          | ✅             |
| Upload dokumentasi           | ❌        | ✅ (prodi)  | ✅ (semua)     |
| Ubah profil sendiri          | ✅        | ✅          | ✅             |

## Struktur File

```
angkatan-fasilkom/
├── index.php         → redirect otomatis
├── login.php         → halaman login
├── logout.php        → logout
├── config/
│   └── auth.php      → helper fungsi (baca_json, simpan_json, dll)
├── pages/
│   ├── _navbar.php   → komponen navbar (di-include semua halaman)
│   ├── dashboard.php → beranda setelah login
│   ├── anggota.php   → daftar + cari + filter anggota
│   ├── pengumuman.php→ daftar + buat pengumuman
│   ├── dokumentasi.php→ galeri dokumentasi kegiatan
│   ├── profil.php    → profil pribadi + ubah password/foto
│   └── tambah_anggota.php → form tambah anggota (super user)
├── assets/
│   ├── css/style.css → styling utama
│   └── js/script.js  → interaksi (modal, navbar mobile, search)
├── database/
│   ├── users.json     → data akun + profil
│   ├── pengumuman.json
│   └── dokumentasi.json
└── uploads/
    ├── profile/       → foto profil
    └── dokumentasi/   → foto kegiatan
```

## Pengembangan V2 (Ide)
- [ ] Forum diskusi per prodi
- [ ] Sistem absensi kegiatan
- [ ] Agenda / kalender angkatan
- [ ] Notifikasi pengumuman
- [ ] Export data ke PDF/Excel
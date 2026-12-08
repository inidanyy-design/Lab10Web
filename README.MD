Praktikum 11 — Autentikasi dan Manajemen Sesi PHP (lab10_php_oop)Kelanjutan dari proyek modular PHP OOP Praktikum 10 yang menambahkan fitur registrasi, login, logout, manajemen session, proteksi route, dan pembatasan hak akses berbasis role (user / admin) tanpa mengubah struktur dasar maupun CRUD artikel yang sudah ada.1. Struktur Folder Utamalab10_php_oop/
├── .htaccess
├── config.php
├── index.php                  # Front controller: session_start(), routing, & proteksi akses
├── README.MD
├── class/
│   ├── Auth.php               # Helper autentikasi & otorisasi (check, user, requireLogin, requireRole)
│   ├── Database.php           # Koneksi DB, CRUD artikel, findUserByEmail(), & registerUser()
│   └── Form.php
├── module/
│   ├── admin/
│   │   └── kelola.php         # Halaman khusus role admin
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   └── user/
│       └── profil.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php            # Menu navigasi dinamis sesuai status login & role
2. Perubahan Skema DatabasePastikan database aktif (misalnya latihan_opp) memiliki tabel users dengan struktur berikut:ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

ALTER TABLE users
  ADD UNIQUE KEY uq_users_email (email);
3. Daftar Route UtamaRouteAksesKeteranganartikel/indexPublikDaftar artikelauth/registerPublikForm & proses registrasi akun baru (role default user, password di-hash dengan password_hash())auth/loginPublikForm & proses login (password_verify(), session_regenerate_id(true), simpan $_SESSION['user'])auth/logoutSession aktifHapus $_SESSION, hapus cookie session, session_destroy(), lalu redirect ke logindashboard/indexWajib LoginHalaman dashboard pengguna setelah loginuser/profilWajib LoginHalaman profil pengguna aktifartikel/tambahWajib LoginTambah artikel baruartikel/ubahWajib LoginUbah artikeladmin/kelolaKhusus adminHalaman pengelolaan khusus role admin (selain admin mendapat respons 403)4. Cara Menjalankan & MengujiJalankan Apache dan MySQL/MariaDB melalui XAMPP/Laragon.Pastikan konfigurasi koneksi di config.php / class/Database.php sesuai dengan database Anda (latihan_opp).Buka aplikasi di browser melalui http://localhost/lab10_php_oop/auth/register untuk mendaftarkan akun baru.Uji login, akses halaman terproteksi (dashboard/index, user/profil, artikel/tambah) saat belum login maupun sesudah login, refresh halaman, serta logout.Untuk menguji route admin/kelola, ubah kolom role pada salah satu akun di tabel users menjadi 'admin' melalui SQL/phpMyAdmin:UPDATE users SET role = 'admin' WHERE email = 'email_akun_uji@example.com';

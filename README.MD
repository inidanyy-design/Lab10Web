# Lab10Web — PHP OOP & Framework Modular

Aplikasi web praktikum berbasis **PHP Object-Oriented Programming (OOP)**, **MySQL/MariaDB**, dan **arsitektur modular** dengan *front controller* (`index.php`) serta *URL rewriting* (`.htaccess`) di lingkungan lokal XAMPP.

## Deskripsi Project
Project ini dibangun secara bertahap mulai dari pengenalan konsep OOP (`Mobil`, `Mahasiswa`, dan class `Form` dinamis), pembuatan class `Database` berbasis *prepared statement* dengan operasi CRUD pada tabel `users`, hingga penerapan arsitektur modular dan CRUD lengkap pada modul `artikel` menggunakan layout terpusat (`header`, `sidebar`, dan `footer`).

## Kebutuhan Perangkat
- **Web Server & Database:** XAMPP (Apache & MySQL/MariaDB, PHP 8.x)
- **Code Editor:** Visual Studio Code
- **Browser:** Google Chrome / Microsoft Edge
- **Version Control:** Git & akun GitHub

## Instalasi & Konfigurasi Database
1. Pastikan modul **Apache** dan **MySQL** sudah aktif di XAMPP Control Panel.
2. Letakkan folder project di `C:\xampp\htdocs\lab10_php_oop\`.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) dan buat database bernama `latihan_opp`.
4. Jalankan perintah SQL berikut pada database `latihan_opp`:

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
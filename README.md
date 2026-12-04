# Web Profil & Sistem Manajemen Masjid Besar Nashruddin Malang

[![PHP](https://img.shields.io/badge/PHP-PDO_REST_API-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6_Modular-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![MySQL](https://img.shields.io/badge/MySQL-PDO-005C84?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

Website profil publik dan sistem Content Management System (CMS) terintegrasi untuk **Masjid Besar Nashruddin (Kedungkandang, Kota Malang)**. Aplikasi ini dirancang menggunakan arsitektur modern yang memisahkan frontend interaktif (*Single Page Application style*) dengan backend berbasis **PHP PDO RESTful JSON API**.

---

## 📌 Latar Belakang & Fitur Utama

Sistem ini dibangun untuk mendigitalisasi informasi agenda kegiatan keagamaan, transparansi dokumentasi program masjid, dan publikasi informasi bagi jamaah di wilayah Kedungkandang, Kota Malang.

### 🌟 Fitur Unggulan
1. **Frontend Modular (Controller-Service Pattern):**
   - **`ActivityService.js`:** Menangani komunikasi asynchronous ke endpoint backend (`fetch` API & `async/await`).
   - **`UIController.js`:** Mengatur manipulasi DOM dinamis, rendering card kegiatan, dan modal preview galeri.
   - **`AdminController.js`:** Mengelola autentikasi admin, form modal input, dan validasi submisi berkas gambar.

2. **Backend RESTful JSON API (PHP PDO):**
   - Respon murni format JSON (`application/json`) dengan status code HTTP yang terstandarisasi.
   - Operasi CRUD lengkap untuk data agenda kegiatan (`kegiatan`) dan dokumentasi galeri (`galeri`).
   - Penanganan upload gambar dinamis (*multipart/form-data*) dengan sanitasi nama berkas dan path penyimpanan terisolasi.

3. **Keamanan & Standar Keandalan:**
   - **BCRYPT Hashing:** Kata sandi akun administrator dienkripsi menggunakan algoritma `password_hash()` standar industri dan diverifikasi via `password_verify()`.
   - **Anti-SQL Injection:** Seluruh interaksi database menggunakan *Prepared Statements* via **PHP Data Objects (PDO)**.
   - **Session Protection:** Proteksi endpoint administratif berbasis sesi server.

4. **Desain Antarmuka Responsif & Modern:**
   - Dibangun dengan **Tailwind CSS** untuk tata letak yang bersih di perangkat mobile maupun desktop.
   - Dilengkapi efek animasi interaktif menggunakan **AOS (Animate On Scroll)**.

---

## 🏗️ Diagram Arsitektur Aplikasi

```mermaid
graph TD
    subgraph Frontend["Client-Side (Modular ES6 JavaScript)"]
        UI["UIController.js<br/>(DOM & Rendering)"]
        Admin["AdminController.js<br/>(State & Form Modal)"]
        Service["ActivityService.js<br/>(Async Fetch API)"]
        UI <--> Admin
        Admin --> Service
    end

    subgraph Backend["Server-Side (PHP PDO REST API)"]
        Router["Endpoints: api/*.php<br/>(get, add, update, delete)"]
        Auth["api/login.php<br/>(BCRYPT & Session)"]
        DB[(MySQL Database: db_masjid_nashruddin)]
        
        Service -->|JSON / Multipart Request| Router
        Router -->|Prepared Statement PDO| DB
        Auth -->|Verify Hash & Set Session| DB
    end
```

---

## ⚙️ Panduan Menjalankan Proyek Secara Lokal

### Prasyarat
- Web Server Apache (XAMPP / Laragon)
- PHP >= 7.4 atau PHP 8.x
- MySQL Server

### Langkah Instalasi
1. **Pindahkan Direktori ke Web Server:**
   - Salin folder `website_masjid` ke dalam folder `htdocs/` (XAMPP) atau `www/` (Laragon).
2. **Setup Basis Data:**
   - Buka `phpMyAdmin` (`http://localhost/phpmyadmin`).
   - Buat database baru bernama `db_masjid_nashruddin`.
   - Jalankan struktur tabel untuk `users`, `kegiatan`, dan `galeri`.
3. **Konfigurasi Database:**
   - Periksa berkas `config/db.php` dan sesuaikan kredensial server lokal Anda:
     ```php
     $host = 'localhost';
     $dbname = 'db_masjid_nashruddin';
     $username = 'root';
     $password = ''; // sesuaikan jika menggunakan password
     ```
4. **Jalankan Aplikasi:**
   - Akses melalui browser: `http://localhost/website_masjid/`

---

## 👨‍💻 Pengembang
- **Nama:** Rafly Al-A'Raaf ([@Rafly222](https://github.com/Rafly222))
- **Lokasi Proyek:** Kedungkandang, Kota Malang

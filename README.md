# Sistem Informasi Manajemen — Kade Pie Susu Lembang

Aplikasi berbasis web yang dikembangkan sebagai implementasi dari program magang di **Kade Pie Susu Lembang**, serta dianalisis dan dikembangkan lebih lanjut untuk memenuhi tugas penelitian akademik tingkat akhir tahun ajaran 2025–2026.

## 📋 Tentang Proyek
Proyek ini bertujuan untuk mendigitalisasi dan mengoptimalkan pengelolaan operasional serta pencatatan data pada **Kade Pie Susu Lembang** (UMKM kuliner). Pengembangan sistem mencakup perancangan arsitektur basis data terstruktur, pemodelan proses bisnis, hingga antarmuka pengguna berbasis web.

## 🛠️ Teknologi yang Digunakan
* **Backend:** PHP (dengan manajemen dependensi `composer.phar`)
* **Database:** MySQL / MariaDB (`kadepiesusulembang.sql`)
* **Frontend:** HTML, CSS, JavaScript

## 📂 Struktur Repositori
Kade-Pie-Susu-Lembang/
├── perpus/                  # Direktori utama kode sumber dan modul aplikasi
├── composer.phar            # File manajemen dependensi PHP
├── kadepiesusulembang.sql   # File dump struktur dan data basis data (SQL)
└── README.md                # Dokumentasi proyek

## 🚀 Cara Instalasi & Menjalankan Lokal
1. **Clone repositori ini** ke dalam direktori web server lokal Anda (misalnya `htdocs` pada XAMPP atau `www` pada Laragon):
   git clone [https://github.com/aurachmwty/Kade-Pie-Susu-Lembang.git](https://github.com/aurachmwty/Kade-Pie-Susu-Lembang.git)
2. **Konfigurasi Database:**
   * Buka **phpMyAdmin** atau klien database SQL pilihan Anda.
   * Buat database baru dengan nama `kadepiesusulembang`.
   * Import file `kadepiesusulembang.sql` yang tersedia di dalam repositori ke dalam database tersebut.
3. **Sesuaikan Koneksi Database:**
   * Periksa file konfigurasi koneksi di dalam folder `perpus/` dan pastikan *host*, *username*, *password*, serta nama database sudah sesuai dengan pengaturan lokal Anda.
4. **Jalankan Aplikasi:**
   * Aktifkan layanan Apache dan MySQL.
   * Buka browser dan akses aplikasi melalui `http://localhost/Kade-Pie-Susu-Lembang/perpus`.

## 👩‍💻 Pengembang
* **Aura Rachmawaty** — [@aurachmwty](https://github.com/aurachmwty)# Kade-Pie-Susu-Lembang

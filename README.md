# Sistem Informasi Manajemen — Kade Pie Susu Lembang

Aplikasi berbasis web yang dikembangkan sebagai implementasi dari program magang di **Kade Pie Susu Lembang**, serta dianalisis dan dikembangkan lebih lanjut untuk memenuhi tugas penelitian akademik tingkat akhir tahun ajaran 2025–2026.

## 📋 Tentang Proyek
Proyek ini bertujuan untuk mendigitalisasi dan mengoptimalkan pengelolaan operasional serta pencatatan data pada **Kade Pie Susu Lembang** (UMKM kuliner). Pengembangan sistem mencakup perancangan arsitektur basis data terstruktur, pemodelan proses bisnis, hingga antarmuka pengguna berbasis web.

## 🛠️ Teknologi yang Digunakan
* **Backend:** PHP & Laravel (manajemen dependensi dengan Composer)
* **Database:** MySQL / MariaDB (`kadepiesusulembang.sql`)
* **Frontend:** HTML, CSS, JavaScript

## 🚀 Cara Instalasi & Menjalankan di Localhost (VS Code)

### Prasyarat
* [PHP](https://www.php.net/downloads) 8.x (atau yang sesuai versi Laravel proyek) dan terdaftar di PATH
* [Composer](https://getcomposer.org/) (atau gunakan `composer.phar` yang ada di repositori)
* MySQL / MariaDB (bisa lewat XAMPP atau Laragon, cukup aktifkan **MySQL**)
* [Visual Studio Code](https://code.visualstudio.com/)

### Langkah-langkah
1. **Clone repositori**
   ```bash
   git clone https://github.com/aurachmwty/Kade-Pie-Susu-Lembang.git
   cd Kade-Pie-Susu-Lembang
   code .
   ```

2. **Buka terminal di VS Code** (`Ctrl + ~`), lalu masuk ke folder aplikasi.
   > ⚠️ Perintah `artisan` hanya bisa dijalankan dari dalam folder `perpus`.
   ```bash
   cd perpus
   ```

3. **Install dependensi**
   ```bash
   composer install
   ```
   Jika Composer belum terpasang global, gunakan:
   ```bash
   php ../composer.phar install
   ```

4. **Siapkan file environment**
   ```bash
   copy .env.example .env      # Windows (PowerShell/CMD)
   # cp .env.example .env      # macOS / Linux
   php artisan key:generate
   ```

5. **Siapkan database**
   * Aktifkan layanan **MySQL** (XAMPP/Laragon).
   * Buka phpMyAdmin, buat database baru bernama `kadepiesusulembang`.
   * Import file `kadepiesusulembang.sql` dari root repositori ke database tersebut.

6. **Atur koneksi database di `perpus/.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kadepiesusulembang
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Jalankan server**
   ```bash
   php artisan serve
   ```

8. **Buka aplikasi di browser:** [http://127.0.0.1:8000](http://127.0.0.1:8000)
   Hentikan server dengan `Ctrl + C`.

### 🔧 Troubleshooting
| Masalah | Solusi |
|---|---|
| `Could not open input file: artisan` | Pastikan terminal berada di folder `perpus` (`cd perpus`) |
| `SQLSTATE[HY000] [2002]` / koneksi database gagal | Pastikan MySQL aktif dan isi `.env` sudah benar |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate` |
| Gambar/aset tidak muncul | Jalankan `php artisan storage:link` |
| Port 8000 sudah dipakai | Gunakan `php artisan serve --port=8080` |

## 👩‍💻 Pengembang
* **Aura Rachmawaty** — [@aurachmwty](https://github.com/aurachmwty)# Kade-Pie-Susu-Lembang

# Sistem Operasional Laundry

Aplikasi manajemen operasional laundry berbasis Laravel 11.

## Prasyarat Sistem
- **PHP** >= 8.2
- **Composer**
- **MySQL / MariaDB**
  - **macOS:** Disarankan menggunakan **MAMP**
  - **Windows:** Disarankan menggunakan **Laragon** atau **XAMPP**
  - **Linux (distro apa pun):** Silakan menyesuaikan konfigurasi web server dan database masing-masing (tim pengembang belum memiliki pengalaman pengujian di Linux sehingga panduan spesifik tidak dicantumkan di sini)
- **Git**

---

## Cara Instalasi & Menjalankan Project

### 1. Clone Repository & Pindah ke Branch Kerja
```bash
git clone <URL_REPOSITORY_GITHUB>
cd 49-01_Tim_9_OperasionalLaundry
```

Setelah masuk ke folder project, pindah ke *branch* kerja sesuai tugas/modul kamu (atau buat *branch* baru dari *branch* utama):
```bash
# Pindah ke branch yang sudah ada
git switch <nama-branch>

# Atau buat & pindah ke branch baru
git switch -c <nama-branch-baru>
```
> Alternatif klasik menggunakan `git checkout`:
> ```bash
> git checkout <nama-branch>
> # atau: git checkout -b <nama-branch-baru>
> ```

### 2. Install Dependency PHP
```bash
composer install
```
> **Verifikasi:** Pastikan folder `vendor/` muncul di direktori root project.

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:

- **macOS (Terminal):**
  ```bash
  cp .env.example .env
  ```
- **Windows (CMD / PowerShell):**
  ```cmd
  copy .env.example .env
  ```

Buka file `.env` dan sesuaikan pengaturan database lokal kamu (contoh konfigurasi default MAMP / Laragon / XAMPP):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306        # Gunakan 8889 jika memakai default port MySQL MAMP di macOS
DB_DATABASE=db_laundry
DB_USERNAME=root
DB_PASSWORD=        # Isi "root" jika memakai default MAMP di macOS
```
*(Pastikan database `db_laundry` sudah dibuat terlebih dahulu di phpMyAdmin / MySQL).*

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Migrasi Database & Seeder
Jalankan perintah berikut untuk membuat seluruh struktur tabel beserta akun default secara otomatis (tanpa perlu import file `.sql` manual):
```bash
php artisan migrate --seed
```
> Jika sebelumnya sudah pernah menjalankan migrasi dan ingin mereset ulang struktur tabel dari awal:
> ```bash
> php artisan migrate:fresh --seed
> ```

### 6. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser dan akses `http://127.0.0.1:8000`.
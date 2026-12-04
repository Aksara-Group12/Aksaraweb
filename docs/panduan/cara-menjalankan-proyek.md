# Cara Menjalankan Proyek Aksara

Panduan ini menjelaskan cara menyiapkan dan menjalankan Aksara secara lokal di Windows menggunakan PowerShell. Aksara adalah aplikasi Laravel yang halaman aktifnya menggunakan Blade Template Engine, CSS native, dan aset ringan berbasis CDN — sehingga **tidak bergantung pada Vite dev server untuk penggunaan sehari-hari**.

## Prasyarat

Pastikan perangkat sudah memiliki:

- PHP **8.3 atau lebih baru**, dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, dan `fileinfo` aktif.
- Composer.
- Node.js **20.19+** atau **22.12+**, beserta NPM.
- Git, jika repositori belum tersedia di komputer.

Periksa instalasi melalui PowerShell:

```powershell
php -v
composer --version
node --version
npm --version
```

Jika PHP tidak menemukan ekstensi SQLite, aktifkan `pdo_sqlite` dan `sqlite3` pada `php.ini` yang digunakan oleh PHP CLI, lalu buka kembali PowerShell.

## Menyiapkan proyek

Jika belum memiliki salinan proyek, clone repositori lalu masuk ke foldernya:

```powershell
git clone https://github.com/Aksara-Group12/Aksaraweb.git
Set-Location Aksaraweb
```

Jika proyek sudah ada di komputer, buka PowerShell pada folder utama proyek.

### 1. Pasang dependensi

```powershell
composer install
```

> **Apakah perlu `npm install` / `npm run dev`?**  
> **Tidak wajib.** Seluruh halaman aktif Aksara (Landing Page, Auth, Dashboard Superadmin, Dashboard Owner/Kasir, POS, Laporan, dan Data Master) menggunakan Blade, CSS native, serta CDN sehingga langsung berjalan tanpa proses Vite. Dependensi Node/NPM (`npm ci`) hanya diperlukan jika Anda ingin memodifikasi aset Vite bawaan Laravel (`resources/css/app.css` / `resources/js/app.js` pada `welcome.blade.php`).

### 2. Buat konfigurasi lokal

Salin template environment jika file `.env` belum ada:

```powershell
Copy-Item .env.example .env
```

Buat kunci aplikasi:

```powershell
php artisan key:generate
```

Konfigurasi bawaan `.env.example` menggunakan SQLite. Siapkan file database lokal:

```powershell
if (-not (Test-Path .\database\database.sqlite)) {
    New-Item -ItemType File -Path .\database\database.sqlite | Out-Null
}
```

Nilai `DB_CONNECTION` bawaan adalah `sqlite`; database digunakan dari `database/database.sqlite`. Jika ingin menggunakan MySQL atau MariaDB, ubah pengaturan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu siapkan database tersebut terlebih dahulu.

### 3. Siapkan tabel database

```powershell
php artisan migrate
```

Jika aplikasi perlu menampilkan file yang diunggah ke storage publik, buat symbolic link:

```powershell
php artisan storage:link
```

Jalankan seeder hanya jika membutuhkan data uji yang disediakan proyek:

```powershell
php artisan db:seed
```

Seeder membuat satu pengguna uji. Hindari memakai data uji untuk penggunaan produksi.

### 4. Jalankan aplikasi

Buka satu jendela PowerShell pada folder proyek, lalu jalankan server Laravel:

```powershell
php artisan serve
```

> **Catatan tentang `npm run dev`:** Anda **tidak perlu** menjalankan `npm run dev` di jendela terminal terpisah. Aplikasi sudah langsung berjalan penuh cukup dengan `php artisan serve`.

Buka alamat **`http://127.0.0.1:8000`** di browser (disarankan memakai `127.0.0.1`, bukan `localhost`, agar tidak terkena *delay* resolusi IPv6 Windows ~1 detik). Biarkan proses tetap berjalan selama menggunakan aplikasi; hentikan dengan `Ctrl+C`.

## Perintah tambahan

Jika sewaktu-waktu Anda membutuhkan build statis Vite (`resources/css/app.css` / `resources/js/app.js`):

```powershell
npm run build
```

Jalankan pengujian aplikasi:

```powershell
php artisan test
```

## Pemecahan masalah

- **`could not find driver`**: aktifkan `pdo_sqlite` untuk konfigurasi PHP CLI, atau pastikan ekstensi driver database yang dipilih aktif.
- **Database SQLite tidak ditemukan**: pastikan file `database/database.sqlite` sudah dibuat dan `.env` menggunakan `DB_CONNECTION=sqlite`.
- **Perubahan `.env` tidak terbaca**: bersihkan cache konfigurasi dengan `php artisan config:clear`.
- **Port 8000 sedang digunakan**: jalankan server dengan port lain, misalnya `php artisan serve --port=8001`, lalu buka alamat yang ditampilkan.
- **Aset tidak termuat**: pastikan `npm install` atau `npm ci` selesai dan proses `npm run dev` masih berjalan; untuk build statis, jalankan `npm run build`.

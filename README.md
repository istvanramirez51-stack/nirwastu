# Narwastu MIS

Narwastu MIS adalah aplikasi manajemen internal **Yayasan Minyak Narwastu** untuk mengelola data jemaat, kegiatan, keuangan, arsip, pengguna, dan laporan dalam satu sistem berbasis web.

## Fitur Utama

- **Dashboard** - Ringkasan data jemaat dan aktivitas terbaru.
- **Manajemen Jemaat** - Kelola biodata, kontak, status, foto, pencarian, dan data terhapus.
- **Manajemen Kegiatan** - Kelola jadwal, kategori, status, petugas, visibilitas, serta dokumentasi kegiatan.
- **Manajemen Keuangan** - Kelola transaksi, bukti pembayaran, status pengajuan, persetujuan, penolakan, dan pembatalan.
- **Manajemen Arsip** - Kelola dokumen, kategori, tingkat akses, berkas digital, dan arsip terhapus.
- **Laporan** - Tampilkan dan ekspor laporan jemaat, kegiatan, keuangan, dan arsip ke PDF atau Excel.
- **Manajemen Pengguna** - Kelola akun pengguna, role, hak akses, dan tautan reset password.
- **Hak Akses** - Pembatasan fitur menggunakan role dan permission.
- **Audit Aktivitas** - Pencatatan aktivitas penting pengguna pada sistem.

## Teknologi

- PHP 8.3+
- Laravel 13
- SQLite, MySQL, atau PostgreSQL
- Blade
- Tailwind CSS 4
- Alpine.js
- Vite
- FullCalendar
- Chart.js
- Spatie Laravel Permission
- DomPDF dan Maatwebsite Excel

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- Salah satu database yang didukung Laravel

## Instalasi

1. Masuk ke direktori proyek:

```bash
cd narwastu
```

2. Pasang dependency PHP:

```bash
composer install
```

3. Salin konfigurasi lingkungan:

```bash
cp .env.example .env
```

Pada Windows Command Prompt atau PowerShell, gunakan:

```powershell
Copy-Item .env.example .env
```

4. Sesuaikan konfigurasi aplikasi pada file `.env`, paling sedikit:

```env
APP_NAME="NARWASTU"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```

Untuk penggunaan SQLite, buat file database:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Untuk MySQL atau PostgreSQL, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai konfigurasi database.

5. Buat application key dan jalankan migration beserta seeder:

```bash
php artisan key:generate
php artisan migrate --seed
```

Perintah seeding membuat role, permission, kategori default, pengaturan awal, dan akun administrator.

Konfigurasi administrator dapat ditentukan melalui `.env`:

```env
ADMIN_EMAIL=admin@narwastu.test
ADMIN_PASSWORD=password-administrator
```

Jika `ADMIN_PASSWORD` tidak diisi, sistem akan membuat password sementara acak dan menampilkannya pada terminal saat proses seeding.

6. Pasang dependency frontend dan build asset:

```bash
npm install
npm run build
```

## Menjalankan Aplikasi

Untuk mode pengembangan, jalankan server Laravel dan Vite:

```bash
php artisan serve
```

Pada terminal lain:

```bash
npm run dev
```

Buka aplikasi melalui alamat yang ditampilkan oleh `php artisan serve`, umumnya `http://127.0.0.1:8000`.

Sebagai alternatif, setelah dependency terpasang, gunakan:

```bash
composer run dev
```

## Pengujian

Jalankan seluruh pengujian aplikasi dengan:

```bash
php artisan test
```

## Struktur Modul

- `app/Http/Controllers` - Logika route dan modul aplikasi
- `app/Models` - Model data dan relasi
- `app/Policies` - Aturan otorisasi
- `app/Exports` - Ekspor data ke Excel
- `database/migrations` - Struktur database
- `database/seeders` - Data awal dan akun administrator
- `resources/views` - Tampilan Blade
- `routes/web.php` - Route aplikasi

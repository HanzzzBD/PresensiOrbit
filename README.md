# Presensi Orbit

Aplikasi presensi internal organisasi berbasis web untuk anggota/siswa dan admin. Sistem memvalidasi lokasi presensi (radius), menyimpan riwayat, serta menyediakan panel admin untuk kontrol presensi, rekap, ekspor Excel, dan audit aktivitas.

**Gambaran Besar**
- Siswa login, melakukan presensi harian berbasis lokasi, melihat dashboard dan riwayat, serta mengelola profil.
- Admin membuka/menutup presensi, mengatur lokasi & radius, melihat daftar presensi per tanggal, menandai hadir/tidak hadir, mengekspor Excel, melihat rekap, dan mengelola data siswa.
- Aktivitas admin (perubahan lokasi, CRUD siswa, reset data) tercatat ke `activity_logs`.

**Fitur Utama**
- Multi-guard auth untuk `siswa` dan `admin`.
- Presensi berbasis lokasi dengan perhitungan jarak (Haversine).
- Status presensi buka/tutup + auto tandai tidak hadir saat penutupan.
- Riwayat presensi siswa dengan filter tanggal.
- Panel admin: daftar presensi, rekap per siswa, manajemen siswa, pengaturan lokasi, ekspor Excel, reset data.
- Log aktivitas admin untuk audit.

**Teknologi**
- Backend: Laravel 12, PHP ^8.2
- Frontend: Blade, Tailwind CSS, Vite
- Database: MySQL (default di `.env.example`)
- Export: Maatwebsite Excel
- Dev tooling: Laravel Pail, PHPUnit

**Struktur Direktori**
- `app/Http/Controllers`: logic aplikasi (auth, presensi, admin).
- `app/Models`: model data (`siswa`, `Admin`, `Presensi`, `Location`, `PresensiStatus`, `ActivityLog`).
- `routes/web.php`: rute web (siswa + admin).
- `database/migrations`: skema database.
- `database/seeders`: data awal / contoh.
- `resources/views`: Blade templates.
- `public/`: entrypoint web.

**Skema Data Inti**
- `siswa`: akun anggota/siswa (email sebagai primary key).
- `admins`: akun admin.
- `presensi_new`: data presensi harian + koordinat + status.
- `locations`: lokasi presensi + radius.
- `presensi_status`: flag buka/tutup presensi.
- `activity_logs`: audit aktivitas admin.

**Instalasi Lokal**
Prasyarat: PHP 8.2+, Composer, Node.js, MySQL.

1. `composer install`
2. `npm install`
3. `copy .env.example .env` lalu sesuaikan `DB_*`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan storage:link`

**Menjalankan Aplikasi**
1. Mode terpisah: jalankan `php artisan serve` dan di terminal lain `npm run dev`.
2. Mode terpadu: jalankan `composer run dev` (server, queue, pail, dan Vite).

**Scripts**
- `composer run dev` untuk menjalankan semua service dev sekaligus.
- `composer run test` untuk menjalankan test.
- `npm run dev` untuk Vite dev server.
- `npm run build` untuk build asset.

**Akun Contoh (Seeder)**
Seeder menambahkan akun admin dan siswa contoh. Silakan buka `database/seeders` lalu ganti kredensial sebelum dipakai di lingkungan nyata.

**Docker (Opsional)**
1. `docker-compose up -d --build`
2. `docker-compose exec app composer install`
3. `docker-compose exec app php artisan key:generate`
4. `docker-compose exec app php artisan migrate --seed`
5. `docker-compose exec app php artisan storage:link`

Aplikasi tersedia di `http://localhost:8008` sesuai `docker-compose.yml`.

**Konfigurasi Presensi**
1. Login admin → menu pengaturan lokasi untuk set lokasi dan radius.
2. Buka/tutup presensi dari dashboard admin.

**Catatan**
- File `siswa.sql` berisi dump data contoh; simpan di tempat aman bila digunakan untuk development.
- Jika ingin mengganti nama proyek, ubah `APP_NAME` di `.env`.

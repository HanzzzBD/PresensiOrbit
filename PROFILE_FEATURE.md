# Fitur Edit Profil

## Deskripsi
Fitur ini memungkinkan pengguna (siswa) untuk mengubah informasi profil mereka, termasuk:
- Nama Lengkap (`nama_lengkap`)
- Kelas (`kelas`) 
- Nomor HP (`no_hp`)

## File yang Dibuat/Dimodifikasi

### 1. Controller
- **File**: `app/Http/Controllers/ProfileController.php`
- **Fungsi**: 
  - `index()` - Menampilkan halaman edit profil
  - `update()` - Memproses update data profil

### 2. View
- **File**: `resources/views/profile/index.blade.php`
- **Fitur**:
  - Form edit profil dengan validasi
  - Tampilan error dan success message
  - Email ditampilkan sebagai readonly (tidak bisa diubah)

### 3. Routes
- **File**: `routes/web.php`
- **Routes yang ditambahkan**:
  - `GET /profile` - Halaman edit profil
  - `PUT /profile` - Update data profil

### 4. Navigation
- **File**: `resources/views/layouts/sidebar.blade.php`
- **Perubahan**: Menambahkan menu "Edit Profil" di sidebar

- **File**: `resources/views/layouts/user.blade.php`
- **Perubahan**: Menambahkan link "Edit Profil" di dropdown user menu

## Cara Penggunaan

1. **Akses Halaman Profil**:
   - Klik menu "Edit Profil" di sidebar, atau
   - Klik nama user di topbar → "Edit Profil"

2. **Edit Data**:
   - Isi form dengan data yang ingin diubah
   - Klik "Simpan Perubahan"

3. **Validasi**:
   - Nama lengkap wajib diisi (max 255 karakter)
   - Kelas wajib diisi (max 50 karakter)
   - Nomor HP wajib diisi (max 15 karakter)

## Keamanan
- Hanya user yang sudah login yang bisa mengakses
- Email tidak bisa diubah (readonly)
- Validasi input untuk mencegah data yang tidak valid
- Menggunakan middleware `auth.siswa`

## Teknologi yang Digunakan
- Laravel 10
- Bootstrap 4
- FontAwesome untuk icons
- SB Admin 2 template 
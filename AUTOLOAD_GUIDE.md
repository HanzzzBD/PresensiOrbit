# Panduan Autoload Laravel

## Apa itu Autoload?

Autoload adalah fitur PHP yang memungkinkan class-class untuk dimuat secara otomatis tanpa perlu menggunakan `require` atau `include` secara manual. Laravel menggunakan Composer untuk mengelola autoload.

## Cara Menjalankan Autoload

### 1. Menggunakan Script Otomatis (Direkomendasikan)

#### Windows Batch File:
```bash
autoload.bat
```

#### PowerShell Script:
```powershell
.\autoload.ps1
```

### 2. Manual Commands

Jika Anda ingin menjalankan secara manual, gunakan perintah berikut:

```bash
# Generate optimized autoload files
composer install --optimize-autoloader --ignore-platform-req=ext-zip

# Clear Laravel caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Kapan Harus Menjalankan Autoload?

Jalankan autoload ketika:

1. **Setelah menambah class baru** - Ketika Anda membuat model, controller, atau class baru
2. **Setelah mengubah namespace** - Jika Anda memindahkan file ke folder yang berbeda
3. **Setelah install package baru** - Setelah menjalankan `composer install` atau `composer update`
4. **Setelah deploy aplikasi** - Untuk memastikan semua class ter-load dengan benar
5. **Ketika ada error "Class not found"** - Untuk memperbaiki masalah autoload

## Troubleshooting

### Error "ext-zip missing"
Jika muncul error tentang extension ZIP yang hilang, gunakan flag `--ignore-platform-req=ext-zip`:

```bash
composer install --optimize-autoloader --ignore-platform-req=ext-zip
```

### Error "Class not found"
1. Jalankan autoload: `composer dump-autoload`
2. Clear cache: `php artisan config:clear`
3. Periksa namespace di file class Anda

### Performance Optimization
Untuk production, gunakan:
```bash
composer install --optimize-autoloader --no-dev
```

## File-file Penting

- `composer.json` - Konfigurasi autoload
- `vendor/autoload.php` - File autoload utama
- `vendor/composer/autoload_*.php` - File autoload yang di-generate

## Tips

1. **Selalu jalankan autoload setelah perubahan struktur class**
2. **Gunakan script otomatis untuk kemudahan**
3. **Clear cache setelah autoload untuk hasil terbaik**
4. **Periksa namespace jika ada error "Class not found"** 
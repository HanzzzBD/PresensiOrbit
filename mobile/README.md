# Presensi Orbit Mobile

Ionic Angular client untuk backend Laravel `PresensiOrbit`.

## Yang Sudah Disiapkan

- login siswa dan admin dengan Bearer token
- dashboard siswa untuk cek status presensi, cek lokasi, dan kirim presensi
- dashboard admin untuk buka/tutup presensi dan membuat akun siswa
- interceptor auth untuk otomatis kirim header `Authorization: Bearer ...`

## Jalankan Saat Development

1. Pastikan backend Laravel aktif dan route API bisa diakses.
2. Atur `apiBaseUrl` di `src/environments/environment.ts`.
3. Jalankan:

```bash
npm install
npm start
```

## Base URL yang Umum Dipakai

- Browser di laptop yang sama dengan Laragon: `http://localhost/api`
- Android emulator: `http://10.0.2.2/api`
- Device fisik satu jaringan Wi-Fi: `http://IP-LAPTOP-KAMU/api`

Kalau backend kamu tidak langsung hidup di root domain, sesuaikan misalnya menjadi `http://localhost/PresensiOrbit/public/api`.

## Build Ke Android

```bash
npm run build
npx cap add android
npx cap sync android
npx cap open android
```

## Catatan Penting

- siswa tidak bisa register sendiri, akun dibuat oleh admin
- fitur presensi butuh izin lokasi di device
- untuk APK development yang masih pakai backend `http://`, config Capacitor sudah di-set `cleartext: true`

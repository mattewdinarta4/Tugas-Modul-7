# Klinik Sehat — Sistem Manajemen Klinik (Modul 8)

Aplikasi web manajemen klinik berbasis **Laravel** dengan antarmuka **HTML, CSS (`clinic.css`), dan JavaScript (`clinic-ux.js`)** yang mencakup 4 peran utama dengan sidebar dinamis serta penerapan *UX states* **Modul 8**.

## Akun Demo (Password: `Sehat2026`)

* **Resepsionis:** `resepsionis@kliniksihat.id`
* **Dokter:** `dokter@kliniksihat.id`
* **Perawat:** `perawat@kliniksihat.id`
* **Apoteker:** `apoteker@kliniksihat.id`

## Peran & Halaman Utama

* **Autentikasi:** `/login`, `/register`, `/lupa-password`
* **Resepsionis:** `/dashboard`, `/antrean`, `/pasien`, `/pasien/baru`, `/kunjungan/baru`, `/laporan-harian`, `/profil-pengaturan`
* **Perawat:** `/dashboard`, `/antrean`, `/pasien`, `/ttv`, `/pemeriksaan` (Anamnesis Awal), `/riwayat`, `/profil-pengaturan`
* **Dokter:** `/dashboard`, `/antrean`, `/pasien`, `/pemeriksaan`, `/riwayat`, `/resep` (lihat status), `/profil-pengaturan`
* **Apoteker:** `/dashboard`, `/resep`, `/stok`, `/laporan-harian` (farmasi), `/profil-pengaturan`

## UX States (Modul 8)

* **Toast Notification:** Umpan balik visual untuk aksi pengguna dan pesan *flash* sesi.
* **Loading Skeleton & Loading Button:** Animasi *skeleton* saat memuat/filter data serta status tombol *loading* saat pengiriman form.
* **Empty State & Error State:** Tampilan kosong informatif dengan tombol reset filter serta banner deteksi koneksi terputus.
* **Validasi Form Inline & Sanitasi:** Validasi per kolom langsung pada input dan sanitasi spasi berlebih (`.trim()`).

## Menjalankan Proyek Secara Lokal

1. Pastikan XAMPP (MySQL) dan PHP/Composer berjalan, lalu *import* file `klinik_sehat.sql` ke phpMyAdmin.
2. Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan konfigurasi database `klinik_sehat`.
3. Jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`.
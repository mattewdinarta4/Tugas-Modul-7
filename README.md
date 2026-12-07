# Klinik Sehat — Sistem Manajemen Klinik (Modul 8)

Aplikasi web manajemen klinik berbasis **Laravel** dengan antarmuka **HTML, CSS (`clinic.css`), dan JavaScript (`clinic-ux.js`)** yang mencakup empat peran utama serta penerapan *UX states* sesuai kebutuhan **Modul 8**.

## Peran & Halaman Utama

* **Autentikasi:** `/login`, `/register`, `/lupa-password`
* **Resepsionis:** `/dashboard`, `/antrean`, `/pasien`, `/pasien/baru`, `/kunjungan/baru`, `/laporan-harian`, `/profil-pengaturan`
* **Perawat:** `/perawat` (antrean tanda vital, peringatan alergi, dan form input TTV & anamnesis)
* **Dokter:** `/dokter` (antrean pemeriksaan, riwayat medis & alergi obat, diagnosis ICD, dan pengiriman e-resep)
* **Apoteker:** `/apoteker` (daftar e-resep masuk, penyerahan obat & pengurangan stok otomatis, serta tambah stok obat)

## UX States (Modul 8)

* **Toast Notification:** Umpan balik visual untuk aksi pengguna dan pesan *flash* sesi.
* **Loading Skeleton:** Animasi *skeleton* pada tabel saat pencarian, filter, atau penyegaran data, serta status *loading* pada tombol saat pengiriman form.
* **Empty State & Error State:** Tampilan kosong informatif dengan tombol reset filter/pencarian, serta banner/status penanganan gangguan koneksi.
* **Validasi Form Inline & Sanitasi:** Validasi per kolom langsung pada input, sanitasi spasi berlebih (`.trim()`) tanpa mengubah kata sandi, dan penonaktifan tombol ganda saat proses kirim berlangsung.

## Menjalankan Proyek Secara Lokal

1. Pastikan server web/database (seperti XAMPP/MySQL) dan PHP/Composer sudah berjalan.
2. Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan konfigurasi database, lalu jalankan migrasi/seed bila diperlukan.
3. Jalankan server pengembangan Laravel:

```bash
php artisan serve
# Klinik Sehat — Sistem Informasi Rekam Medis Elektronik (Modul 8)

Aplikasi web manajemen klinik berbasis **Laravel**, **MySQL**, **CSS (`clinic.css`)**, dan **JavaScript (`clinic-ux.js`)** yang dirancang untuk mempercepat pendaftaran pasien, pengelolaan antrean, pemeriksaan klinis, serta layanan farmasi. Aplikasi mencakup **4 peran pengguna** dengan navigasi dinamis serta penerapan *UX states* **Modul 8**.

## Identitas Tim & Tautan Proyek

- **Program:** Vinix Batch 5 — Divisi Web & UI/UX Developer Beginner
- **Kelompok:** Kelompok 6
- **Anggota:**
  - Muhammad Rafli Rinaldy
  - Stanislaus Mattew Nathaniel Dinarta
  - Rifky Andrean
  - Octany Krystyn Br Damanik
- **Repositori GitHub:** https://github.com/mattewdinarta4/Tugas-Modul-7
- **Link Live Web (Produksi):** `https://[isi-link-deploy-setelah-online]`
- **Desain Figma (Modul 5):** https://www.figma.com/design/qlz0LK5quzFae4y6pBnpdz/wireframe?node-id=170-228

---

## Penjelasan Sumber Data & Layanan Form

Aplikasi menggunakan arsitektur **two-way (Read & Write)** yang memadukan database relasional dan *state* interaktif di sisi klien:

1. **Database MySQL (`klinik_sehat`) via Laravel Eloquent ORM**
   - **Autentikasi & Manajemen Akun:** Tabel `users` (Login, Register staf baru, dan pemulihan kata sandi di `password_reset_tokens`).
   - **Data Pasien, Kunjungan & Antrean:** Tabel `patients`, `departments`, `doctors`, `visits`, dan `clinic_notifications` mendukung operasi tambah data, pencarian (*search*), filter status/poli, *check-in*, dan pembaruan status antrean secara langsung ke database.
2. **Data Dinamis & State Interaktif (JavaScript — `clinic-ux.js` & Blade Views)**
   - Modul lanjutan lintas peran (`/ttv`, `/pemeriksaan`, `/riwayat`, `/resep`, `/stok`, serta Laporan Harian Apoteker) merender data secara dinamis dengan fitur pencarian, filter, dan perubahan status secara *real-time* di layar, sehingga siap disambungkan penuh ke *controller* backend lanjutan.
3. **Keamanan Konfigurasi**
   - Seluruh kredensial database dan *app key* disimpan secara lokal pada file `.env` yang dikecualikan melalui `.gitignore` sehingga tidak ikut terunggah ke repositori publik.

---

## Akun Demo (Password Semua Peran: `Sehat2026`)

| Peran | Email | Fokus Fitur |
| :--- | :--- | :--- |
| **Resepsionis** | `resepsionis@kliniksihat.id` | Dashboard kunjungan, registrasi pasien baru, pendaftaran kunjungan, antrean & *check-in*, laporan harian |
| **Perawat** | `perawat@kliniksihat.id` | Dashboard TTV, input tanda vital (`/ttv`), anamnesis awal (`/pemeriksaan`), antrean & riwayat medis |
| **Dokter** | `dokter@kliniksihat.id` | Dashboard pasien berikutnya & peringatan alergi, pemeriksaan & diagnosis (`/pemeriksaan`), riwayat medis, pantau status E-Resep |
| **Apoteker** | `apoteker@kliniksihat.id` | Dashboard resep masuk & stok menipis, proses E-Resep (`/resep`), kelola stok obat (`/stok`), laporan harian farmasi |

---

## Panduan Singkat Uji Coba untuk Mentor

Mentor dapat mencoba alur fungsional aplikasi secara langsung melalui langkah berikut:

1. **Uji Autentikasi & Validasi Form (`/login` & `/register`)**
   - Coba klik tombol **Masuk** dalam keadaan kosong atau format email salah untuk melihat **validasi inline** di bawah kolom dan sanitasi spasi (`.trim()`).
   - Login menggunakan salah satu akun demo di atas (misalnya `resepsionis@kliniksihat.id` / `Sehat2026`, pilih peran **Resepsionis**) untuk melihat status tombol *loading* (`Memproses masuk...`) dan **Toast Notification**.
2. **Uji Form Tambah Data & Database (`/pasien/baru` & `/kunjungan/baru`)**
   - Pada peran **Resepsionis**, buka menu **Data Pasien → + Pasien Baru**, isi identitas pasien, lalu simpan. Data baru akan tersimpan ke MySQL dan langsung muncul di tabel `/pasien`.
   - Buka **Daftarkan Kunjungan** untuk menambahkan pasien ke antrean hari ini di `/antrean`.
3. **Uji Search, Filter, Loading Skeleton & Empty State (`/pasien` & `/antrean`)**
   - Gunakan kolom pencarian nama/NIK/No. RM atau filter status. Saat mengetik kata kunci yang tidak cocok (misalnya `zzzzz`), sistem menampilkan **Empty State** informatif beserta tombol **Reset**.
4. **Uji Alur Multi-Peran (Perawat, Dokter, Apoteker)**
   - *Logout* lalu login sebagai **Perawat** untuk menguji form **Input Tanda Vital (`/ttv`)**.
   - Login sebagai **Dokter** untuk melihat kartu peringatan alergi pasien dan halaman **Pemeriksaan (`/pemeriksaan`)** serta **Riwayat Medis (`/riwayat`)**.
   - Login sebagai **Apoteker** untuk memproses status obat pada **E-Resep (`/resep`)**, memperbarui stok pada **Stok Obat (`/stok`)**, serta menyalin/mencetak ringkasan di **Laporan Harian (`/laporan-harian`)**.

---

## Peran & Halaman Utama

- **Autentikasi:** `/login`, `/register`, `/lupa-password`
- **Resepsionis:** `/dashboard`, `/antrean`, `/pasien`, `/pasien/baru`, `/kunjungan/baru`, `/laporan-harian`, `/profil-pengaturan`
- **Perawat:** `/dashboard`, `/antrean`, `/pasien`, `/ttv`, `/pemeriksaan` (Anamnesis Awal), `/riwayat`, `/profil-pengaturan`
- **Dokter:** `/dashboard`, `/antrean`, `/pasien`, `/pemeriksaan`, `/riwayat`, `/resep` (lihat status), `/profil-pengaturan`
- **Apoteker:** `/dashboard`, `/resep`, `/stok`, `/laporan-harian` (farmasi), `/profil-pengaturan`

---

## UX States (Modul 8)

- **Toast Notification:** Umpan balik visual halus di pojok kanan bawah untuk setiap aksi pengguna dan pesan *flash* sesi (menggantikan `alert()` bawaan browser).
- **Loading Skeleton & Loading Button:** Animasi *skeleton* saat memuat/menyaring data serta penguncian tombol otomatis dengan *spinner* saat form dikirim agar tidak terjadi *double submit*.
- **Empty State:** Tampilan kosong yang ramah pengguna lengkap dengan tombol **Reset** ketika hasil pencarian atau filter tidak ditemukan.
- **Error & Offline State:** Banner notifikasi otomatis saat koneksi ke server terputus beserta tombol **Coba Lagi**, serta pesan error yang jelas saat validasi gagal.
- **Validasi Form Inline & Sanitasi:** Pemeriksaan kolom wajib, format email, nomor HP, kecocokan kata sandi, dan pembersihan spasi berlebih (`.trim()`).

---

## Log Prompt AI & Catatan Perbaikan Manual

Selama pengembangan Modul 8, AI digunakan sebagai asisten pengkodean bertahap dengan tetap mengunci konsistensi visual dari Modul 7:

| Tahap | Ringkasan Prompt AI | Catatan Verifikasi & Perbaikan Manual |
| :--- | :--- | :--- |
| **1. UX States Global** | *"Pertahankan seluruh class styling `clinic.css` yang sudah ada. Tambahkan script `clinic-ux.js` untuk Loading Skeleton, tombol loading saat submit, Empty State dengan tombol reset, offline error banner, Toast Notification, serta validasi inline & `.trim()`."* | Diuji langsung di browser pada form Login, Register, Pasien Baru, dan Antrean; disesuaikan posisi toast agar tidak menumpuk dengan tombol *logout* di layar kecil (*mobile*). |
| **2. Sidebar & Dashboard Dinamis 4 Peran** | *"Ubah layout sidebar dan dashboard agar otomatis menyesuaikan `session('user_role')` untuk Resepsionis, Perawat, Dokter, dan Apoteker tanpa merusak tampilan Resepsionis yang sudah berjalan."* | Memisahkan rute klinis & farmasi ke view Blade masing-masing (`/ttv`, `/pemeriksaan`, `/riwayat`, `/resep`, `/stok`) serta menambahkan kondisi tampilan khusus Apoteker pada `/laporan-harian`. |
| **3. Penyelarasan Database SQL** | *"Perbarui `klinik_sehat.sql` agar menyertakan 4 akun demo (resepsionis, dokter, perawat, apoteker) dengan password seragam dan struktur kolom aman saat di-import."* | Ditemukan kolom `nohp` bertipe `int(10)` yang memotong angka nol di depan nomor HP; diperbaiki manual menjadi `varchar(20)` dan nilai `AUTO_INCREMENT` tabel `users` dinaikkan ke `5`. |
| **4. Integrasi Logo & Perbaikan Halaman Auth** | *"Pasang logo `public/images/logo-klinik.png` dan favicon di layout utama serta halaman autentikasi."* | Ditemukan *bug* pada file `forget-password.blade.php` yang sempat tertimpa kode dashboard, typo selector CSS `- {` menjadi `* {`, serta tag penutup `</html>` ganda di `register.blade.php`; seluruhnya diperbaiki dan diuji ulang di browser. |

---

## Alur Git & Kolaborasi

- Pengembangan dikerjakan pada branch terpisah **`feat/dynamic-data`** tanpa mengubah branch `main` secara langsung.
- Perubahan digabungkan ke branch `main` melalui mekanisme **Pull Request (PR #3)** setelah pengecekan konflik dan pengujian lokal selesai.

---

## Menjalankan Proyek Secara Lokal

1. Pastikan XAMPP (MySQL) dan PHP/Composer berjalan, lalu *import* file `klinik_sehat.sql` ke phpMyAdmin.
2. Salin `.env.example` menjadi `.env` (jika belum ada), sesuaikan konfigurasi database `klinik_sehat`, lalu jalankan `php artisan key:generate`.
3. Jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`.
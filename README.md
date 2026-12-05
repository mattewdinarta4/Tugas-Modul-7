# Klinik Sehat - Laravel + XAMPP MySQL

Project Laravel untuk sistem rekam medis klinik dengan alur resepsionis sesuai wireframe.

## Cara menjalankan dengan XAMPP + phpMyAdmin

### 1. Jalankan XAMPP

Start:
- Apache
- MySQL

### 2. Buat database di phpMyAdmin

Buka:
`http://localhost/phpmyadmin`

Buat database baru dengan nama:
`klinik_sehat`

### 3. Import database SQL

Masuk ke database `klinik_sehat`, klik **Import**, lalu pilih file:

`klinik_sehat.sql`

File SQL sudah berisi:
- struktur tabel
- relasi tabel
- akun resepsionis
- data poli
- data dokter
- data pasien contoh
- data antrean contoh
- data notifikasi contoh

**Tidak perlu menjalankan `php artisan db:seed`.**

### 4. Atur `.env`

Project ini sudah diarahkan ke MySQL XAMPP:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=klinik_sehat
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL XAMPP kamu menggunakan password root, isi `DB_PASSWORD` sesuai password tersebut.

### 5. Install dependency Laravel

Di terminal VS Code:

```bash
composer install
```

### 6. Buat application key

```bash
php artisan key:generate
```

### 7. Bersihkan cache

```bash
php artisan optimize:clear
```

### 8. Jalankan Laravel

```bash
php artisan serve
```

Buka:
`http://127.0.0.1:8000`

## Login demo

Email:
`resepsionis@kliniksihat.id`

Password:
`Sehat2026`

## Alternatif: setup otomatis

Jika XAMPP berada di `C:\xampp`, kamu dapat menjalankan:

`setup-xampp.bat`

Script tersebut akan:
1. menjalankan `composer install` jika dependency belum ada,
2. membuat database `klinik_sehat`,
3. mengimport `klinik_sehat.sql`,
4. membuat APP_KEY,
5. membersihkan cache,
6. menjalankan `php artisan serve`.

## Catatan

Folder `database/migrations` tetap disediakan sebagai struktur Laravel dan dokumentasi database, tetapi untuk versi XAMPP ini **database awal dimasukkan melalui `klinik_sehat.sql`**.

Jangan menjalankan `php artisan migrate:fresh --seed` setelah import SQL jika ingin mempertahankan data contoh hasil import.
# Dokumentasi Proyek Modul 7

## 1. Deskripsi Proyek

**Pengembangan Sistem Informasi Rekam Medis Elektronik Klinik untuk Meningkatkan Efisiensi Pelayanan Pasien** merupakan proyek pengembangan aplikasi berbasis web yang diberi nama **Klinik Sehat**.

Aplikasi ini dirancang untuk membantu proses pengelolaan data pasien dan rekam medis secara digital. Sistem menyediakan alur pelayanan mulai dari pengelolaan antrean, pencatatan anamnesis, pemeriksaan dan diagnosis, pengelolaan resep obat, hingga penyimpanan rekam medis pasien.

Pengembangan aplikasi ini merupakan implementasi dari rancangan UI/UX Modul 5 menjadi prototipe web interaktif pada Modul 7.

## 2. Tujuan Pengembangan

1. Mendukung digitalisasi pengelolaan rekam medis pasien.
2. Mempermudah pencarian dan pengelolaan informasi pasien.
3. Membantu pencatatan hasil pemeriksaan dan diagnosis.
4. Mendukung pengelolaan resep obat secara terstruktur.
5. Meningkatkan efisiensi alur pelayanan pasien di klinik.
6. Menghasilkan aplikasi web yang responsif dan mudah digunakan.

## 3. Fitur Utama Aplikasi

### 3.1 Dashboard
Menampilkan ringkasan aktivitas pelayanan klinik, meliputi:
- Informasi antrean pasien.
- Jumlah pasien menunggu dan sedang diperiksa.
- Jumlah pasien yang telah dilayani.
- Pencarian pasien berdasarkan nama atau nomor identitas.
- Filter berdasarkan tanggal, poli, dokter, dan status.
- Akses menuju detail pasien.

### 3.2 Detail Pasien
Menampilkan informasi pasien, meliputi:
- Identitas pasien.
- Informasi alergi obat.
- Tanda-tanda vital.
- Diagnosis aktif.
- Riwayat kunjungan terakhir.

### 3.3 Riwayat Pasien
Menyediakan informasi riwayat kunjungan pasien, diagnosis, pemeriksaan, dan resep obat sebelumnya.

### 3.4 Form Anamnesis
Digunakan untuk mencatat:
- Tekanan darah.
- Nadi.
- Suhu tubuh.
- Berat dan tinggi badan.
- Keluhan utama.
- Riwayat penyakit sekarang.
- Riwayat penyakit dahulu.

### 3.5 Form Diagnosis
Digunakan untuk mencatat hasil pemeriksaan, pemeriksaan penunjang, diagnosis utama, kode diagnosis, dan diagnosis sekunder.

### 3.6 Form Resep Obat
Digunakan untuk mengelola informasi resep, meliputi:
- Nama obat.
- Dosis.
- Frekuensi penggunaan.
- Durasi penggunaan.
- Stok obat.
- Instruksi tambahan untuk apoteker.

### 3.7 Tinjau dan Simpan
Menampilkan ringkasan anamnesis, diagnosis, dan resep sebelum rekam medis disimpan.

### 3.8 Konfirmasi Penyimpanan
Menampilkan pemberitahuan bahwa proses penyimpanan rekam medis berhasil dilakukan.

## 4. Alur Penggunaan Aplikasi

Alur utama pelayanan pasien pada aplikasi Klinik Sehat adalah:

1. Membuka Dashboard.
2. Memilih pasien dari daftar antrean.
3. Melihat Detail Pasien.
4. Mengisi Form Anamnesis.
5. Melakukan pemeriksaan dan mengisi Form Diagnosis.
6. Menginput resep obat.
7. Memeriksa kembali data melalui halaman Tinjau dan Simpan.
8. Menyimpan rekam medis dan melihat konfirmasi keberhasilan.

## 5. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Framework | Laravel |
| Bahasa Pemrograman | PHP |
| Template Engine | Blade |
| Database | SQLite (konfigurasi default) / MySQL (opsi konfigurasi XAMPP) |
| Web Server Lokal | XAMPP |
| Database Management | phpMyAdmin |
| Version Control | Git |
| Repository | GitHub |
| UI/UX Design | Figma |

## 6. Desain UI/UX Modul 5

Desain antarmuka aplikasi dibuat menggunakan Figma dan menjadi acuan dalam pengembangan prototipe web pada Modul 7.

**Link Prototype Figma:**

https://www.figma.com/proto/qlz0LK5quzFae4y6pBnpdz/wireframe?node-id=195-1208&t=bz0WgPuVeBjljnJ3-1&scaling=min-zoom&content-scaling=fixed&page-id=170%3A228&starting-point-node-id=281%3A2691

## 7. Log Penggunaan AI (AI Prompt Log)

AI digunakan sebagai alat bantu dalam proses pengembangan aplikasi, terutama dalam implementasi desain, pembuatan komponen, pengembangan fitur interaktif, dan perbaikan kode.

| No. | Prompt | Hasil dan Evaluasi |
|---|---|---|
| 1 | Implementasikan desain dashboard Klinik Sehat berdasarkan rancangan Figma. | Diisi berdasarkan hasil implementasi. |
| 2 | Buat komponen form anamnesis, diagnosis, dan resep obat. | Diisi berdasarkan hasil implementasi. |
| 3 | Tambahkan fungsi interaktif pada navigasi dan formulir aplikasi. | Diisi berdasarkan hasil implementasi. |
| 4 | Perbaiki tampilan aplikasi agar responsif pada perangkat desktop dan mobile. | Diisi berdasarkan hasil implementasi. |

*Prompt dan hasil evaluasi diperbarui berdasarkan penggunaan AI yang benar-benar dilakukan oleh kelompok.*

## 8. Catatan Perbaikan Manual

Perbaikan manual dilakukan untuk memastikan hasil implementasi sesuai dengan desain Figma dan kebutuhan aplikasi.

Aspek yang diperhatikan meliputi:

1. Penyesuaian tata letak dan proporsi komponen.
2. Penyesuaian warna, tipografi, dan elemen visual.
3. Pemeriksaan fungsi navigasi dan komponen interaktif.
4. Pengujian fungsi pencarian dan formulir input.
5. Pengujian responsivitas pada berbagai ukuran layar.
6. Perbaikan kesalahan kode berdasarkan hasil pengujian.

Catatan perbaikan aktual akan diperbarui selama proses pengembangan dan pengujian aplikasi.

## 9. Repository GitHub

Source code dan dokumentasi proyek dapat diakses melalui repository berikut:

https://github.com/mattewdinarta4/Tugas-Modul-7

---

**VINIX Batch 5 – Modul 7**  
**Kelompok 6 – Web Development & UI/UX**

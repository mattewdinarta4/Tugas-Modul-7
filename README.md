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

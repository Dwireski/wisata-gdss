# GDSS Wisata

Sistem pendukung keputusan (Decision Support System) untuk pemilihan destinasi wisata terbaik menggunakan metode GDSS (Group Decision Support System) berbasis TOPSIS dan konsensus Borda.

## Tentang Proyek

Aplikasi ini dibuat dengan Laravel untuk membantu beberapa decision maker dalam menilai alternatif destinasi wisata berdasarkan kriteria yang telah ditentukan. Hasil penilaian dari masing-masing user kemudian dihitung menggunakan metode TOPSIS, lalu disatukan dengan konsensus Borda agar menghasilkan keputusan akhir yang lebih objektif dan terukur.

## Fitur Utama

- Manajemen pengguna dan role
- Data alternatif destinasi wisata
- Input kriteria dan bobot
- Penilaian per user berdasarkan kriteria
- Perhitungan TOPSIS per decision maker
- Konsensus hasil akhir menggunakan Borda Count
- Dashboard hasil evaluasi dan ranking
- Proteksi akses berdasarkan peran (Ketua / Bendahara / Koordinator)

## Role Pengguna

- Ketua Panitia
- Bendahara
- Koordinator Acara

## Teknologi

- PHP 8.3
- Laravel 13
- MySQL / database Laravel default
- Bootstrap / Blade Views
- Composer
- Vite

## Persyaratan

Pastikan perangkat Anda sudah memiliki:

- PHP 8.3+
- Composer
- Node.js dan npm
- Database MySQL atau SQLite untuk lokal development

## Instalasi

1. Clone repository

```bash
git clone <url-repository>
cd wisata-gdss
```

2. Install dependency PHP

```bash
composer install
```

3. Install dependency frontend

```bash
npm install
```

4. Copy file environment

```bash
cp .env.example .env
```

5. Generate application key

```bash
php artisan key:generate
```

6. Konfigurasi database di file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wisata_gdss
DB_USERNAME=root
DB_PASSWORD=
```

7. Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

8. Build assets frontend

```bash
npm run build
```

9. Jalankan aplikasi

```bash
php artisan serve
```

Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

## Akun Default Seeder

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia:

- Ketua Panitia
    - Email: `ketua@gdss.test`
    - Password: `password`

- Bendahara
    - Email: `bendahara@gdss.test`
    - Password: `password`

- Koordinator Acara
    - Email: `koordinator@gdss.test`
    - Password: `password`

Catatan: sebelum dipakai untuk demo/production, sebaiknya ganti password dan email default.

## Struktur Proyek

```text
app/
  Http/Controllers/
  Models/
  Services/
  Support/
config/
database/
public/
resources/
routes/
tests/
```

## Alur Kerja Aplikasi

1. Ketua atau admin mengelola destinasi wisata.
2. Setiap user melakukan penilaian terhadap alternatif berdasarkan kriteria.
3. Sistem menghitung hasil TOPSIS per user.
4. Ketua menjalankan konsensus untuk menghasilkan keputusan akhir.
5. Hasil akhir ditampilkan dalam ranking terbaik.

## Catatan Penting

- Kriteria biaya dan waktu tempuh otomatis dikonversi menjadi skor sebelum dihitung.
- Hanya Ketua yang dapat menjalankan proses konsensus.
- Setelah konsensus dijalankan, perubahan data penilaian perlu di-reset terlebih dahulu agar dapat diubah.

## Lisensi

Proyek ini menggunakan lisensi MIT.

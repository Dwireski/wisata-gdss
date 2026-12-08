# GDSS Wisata

Sistem pendukung keputusan kelompok (**Group Decision Support System**) untuk pemilihan destinasi wisata terbaik menggunakan metode **TOPSIS** per decision maker dan konsensus **Borda Count**.

## Tentang Proyek

Aplikasi ini dibangun dengan Laravel untuk membantu beberapa decision maker menilai alternatif destinasi wisata berdasarkan kriteria yang telah ditentukan. Hasil penilaian setiap decision maker dihitung menggunakan metode TOPSIS, lalu digabungkan dengan konsensus Borda Count untuk menghasilkan peringkat keputusan kelompok yang terukur.

## Fitur Utama

- Halaman publik hasil keputusan kelompok dan ringkasan destinasi
- Ekspor laporan hasil evaluasi ke PDF (halaman publik & internal)
- Manajemen alternatif destinasi wisata beserta foto destinasi (khusus Ketua)
- Penilaian per decision maker berdasarkan kriteria
- Perhitungan dan visualisasi ranking TOPSIS per decision maker
- Konsensus hasil akhir menggunakan Borda Count (jalankan & reset oleh Ketua)
- Manajemen profil pengguna, foto profil, dan ubah password
- Proteksi akses berdasarkan peran (`ketua`, `bendahara`, `koordinator`)

## Role Pengguna

- **Ketua Panitia** (`ketua`)
- **Bendahara** (`bendahara`)
- **Koordinator Acara** (`koordinator`)

## Teknologi

- PHP 8.3+
- Laravel 13
- `barryvdh/laravel-dompdf` (ekspor PDF)
- Blade Views dengan CSS & JavaScript internal (langsung jalan tanpa perlu build aset frontend)
- SQLite (default `.env.example`) atau MySQL
- Composer & PHPUnit 12

## Persyaratan

Pastikan perangkat Anda sudah memiliki:

- PHP 8.3+
- Composer
- SQLite (atau MySQL)

## Instalasi

1. Clone repository

```bash
git clone https://github.com/Dwireski/wisata-gdss.git
cd wisata-gdss
```

2. Install dependency PHP

```bash
composer install
```

3. Salin file environment

```bash
cp .env.example .env
```

4. Generate application key

```bash
php artisan key:generate
```

5. Siapkan database (`DB_CONNECTION=sqlite` adalah bawaan di `.env.example`; ubah konfigurasi `DB_*` di `.env` jika ingin menggunakan MySQL), lalu jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

6. Jalankan aplikasi

```bash
php artisan serve
```

Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

## Pengujian

Jalankan suite pengujian PHPUnit:

```bash
php artisan test
```

## Akun Default Seeder

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia:

- **Ketua Panitia**
  - Email: `ketua@gdss.test`
  - Password: `password`

- **Bendahara**
  - Email: `bendahara@gdss.test`
  - Password: `password`

- **Koordinator Acara**
  - Email: `koordinator@gdss.test`
  - Password: `password`

Catatan: sebelum dipakai untuk demo atau hosting, segera ganti password bawaan melalui menu **Ubah password**.

## Struktur Proyek

```text
app/
  Http/Controllers/
  Models/
  Providers/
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

1. Ketua mengelola daftar alternatif destinasi wisata.
2. Setiap decision maker melakukan penilaian terhadap alternatif pada kriteria DM (`C3`–`C5`).
3. Sistem menghitung skor TOPSIS per decision maker.
4. Ketua menjalankan konsensus Borda Count untuk menghasilkan peringkat akhir kelompok.
5. Hasil akhir dapat dilihat di halaman publik/internal maupun diunduh dalam format PDF.

## Catatan Penting

- Kriteria `C1` (Biaya, bobot `0.30`) dan `C2` (Jarak tempuh, bobot `0.20`) otomatis dikonversi menjadi skor 1–5 oleh sistem berdasarkan skala pada `config/gdss.php`.
- Kriteria `C3` (Daya tarik wisata, bobot `0.25`), `C4` (Fasilitas, bobot `0.15`), dan `C5` (Keamanan dan kenyamanan, bobot `0.10`) diisi oleh masing-masing decision maker.
- Hanya Ketua yang dapat mengelola destinasi serta menjalankan atau me-reset konsensus.
- Setelah konsensus dijalankan, perubahan data destinasi atau penilaian memerlukan reset konsensus terlebih dahulu.

## Lisensi

Proyek ini menggunakan lisensi MIT.

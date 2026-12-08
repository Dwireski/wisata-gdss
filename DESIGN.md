# Design Direction — GDSS Wisata

## Identity & Purpose
Aplikasi pendukung keputusan kelompok (**Group Decision Support System**) untuk menentukan destinasi wisata komunitas dari Malang menggunakan metode **TOPSIS** (penilaian pribadi tiap decision maker) dan **Borda Count** (konsensus kelompok).

## Dials
`Dial: ENERGY 2 / RHYTHM 2 / MOTION 2`

- **ENERGY 2 (Balanced):** Hangat, ramah komunitas, namun tetap tegas dan terpercaya untuk menampilkan perhitungan keputusan kelompok.
- **RHYTHM 2 (Structured Variety):** Halaman publik memadukan hero asimetris, baris kartu horizontal destinasi, sorotan tiga kolom, dan panel tabel perbandingan; dashboard internal memadukan ringkasan statistik dengan tabel aksi.
- **MOTION 2 (Purposeful Transitions):** Transisi terarah pada interaksi nyata (FLIP tab sorting, hover/focus tooltip grafik, animasi masuk seksi via `IntersectionObserver`, dan count-up saat metrik tampil), tanpa animasi loop tanpa henti, dan berhenti sepenuhnya pada `prefers-reduced-motion: reduce`.

## Color Palette (Max 2 Core + 1 Accent)
- **Neutral Ground:** Krem hangat `#fbf8ef` / `#fdf9ee` dan putih `#ffffff`, garis batas `#ece6d3` (`--line`).
- **Core Dark (Primary):** Arang `#3b3e43` / `#2b2d31` untuk teks utama (`#0f172a`), tombol utama, dan panel kontras.
- **Core Muted:** Abu-abu sabak gelap `#475569` (`--muted`) dan `#52555c` untuk teks pendukung dengan rasio kontras WCAG AA (>= 4,5:1).
- **Deliberate Accent:** Kuning hangat `#ffd60a` (`--kuning`) dan `#f2b705` (`--kuning-tua`), dipakai selektif pada penanda juara, fokus interaktif, dan tombol aksi kunci.
- **Semantic Status Only:** Hijau `#059669` (`ok`), amber `#b45309` (`warn`), dan merah `#b91c1c` (`bad`) khusus untuk status penilaian dan validasi.

## Typography
- **Font:** `Plus Jakarta Sans` (dengan fallback `system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif`) dipilih karena proporsi geometrisnya jelas untuk tabel angka skor/biaya sekaligus hangat untuk judul editorial halaman publik.

## Shape & Elevation Scale
- `--r-sm: 8px` — tombol, input formulir, label kode, thumbnail kecil.
- `--r-md: 14px` — kartu kerja, panel tabel, kotak notifikasi, ringkasan statistik.
- `--r-lg: 22px` — wadah visual hero, kolase, dialog konfirmasi, dan banner CTA.
- `999px` — khusus badge status, batang progres, dan tombol pil publik; `50%` untuk avatar dan indikator peringkat.
- **Elevation:** Permukaan standar duduk rata dengan garis batas `1px solid var(--line)`. `--shadow` dibatasi untuk elemen fokus (banner pemenang, kartu login, panel grafik utama, dialog, dan popover menu).
- **Glassmorphism:** Dibatasi maksimal pada sticky navbar (`.nav` / `.pb-nav`) dan backdrop dialog konfirmasi.

## Identity Motif
- Penanda kuning `#ffd60a` + arang `#2b2d31` pada keputusan terpilih serta ilustrasi siluet destinasi lokal (`partials/scene.blade.php`) sebagai pengganti foto bila belum tersedia.

# BattleArena

**Platform manajemen turnamen esports Mobile Legends: Bang Bang (MLBB) berbasis web.**

BattleArena menyatukan pendaftaran tim, verifikasi roster, bracket, jadwal, hasil
pertandingan, klasemen, pengumuman, dan laporan dalam satu aplikasi. Antarmuka
memakai Bahasa Indonesia dengan tema gelap “Neon Arena”.

| Aspek            | Nilai                                                      |
| ---------------- | ---------------------------------------------------------- |
| Versi aplikasi   | 1.0                                                        |
| Alamat lokal     | `http://battlearena.test/`                                 |
| Status deployment | **Belum dideploy** — kredensial hosting belum tersedia     |
| Bahasa           | Indonesia                                                  |
| Zona waktu       | `Asia/Jakarta`                                             |
| Branch           | `master`                                                   |

## Fitur Utama

- **Publik:** beranda, katalog turnamen dengan filter kata kunci/status/format,
  detail turnamen, bracket, klasemen, pengumuman, dan halaman 403/404/500.
- **Peserta:** dasbor, pembuatan dan pengelolaan tim, roster lima anggota,
  pendaftaran dan pembatalan turnamen, jadwal, riwayat, notifikasi, serta
  pengaturan profil dan keamanan akun.
- **Administrator:** dasbor dengan grafik, kelola turnamen, verifikasi
  pendaftaran, pembuatan bracket, jadwal dan skor, penetapan juara, kelola
  pengguna dan peran, pengumuman, serta ekspor laporan CSV.
- **Akun:** registrasi, masuk, keluar, lupa kata sandi, verifikasi email,
  konfirmasi kata sandi, autentikasi dua faktor, dan kunci akses.
- **Tampilan:** responsif pada 375 px, 768 px, dan 1280 px; pilihan Terang,
  Gelap, atau Sistem.

## Teknologi

| Lapisan       | Teknologi                                                     |
| ------------- | ------------------------------------------------------------- |
| Backend       | PHP 8.4, Laravel 13, Laravel Fortify                          |
| Frontend      | Inertia.js 3, Vue 3, TypeScript, Tailwind CSS 4, Chart.js     |
| Basis data    | SQLite (lokal dan uji); migrasi kompatibel dengan MySQL        |
| Pengujian     | Pest 5, PHPUnit 13                                            |
| Build         | Vite, Laravel Wayfinder, Laravel Pint                         |
| Lingkungan    | Laravel Herd pada `http://battlearena.test/`                  |

> **Catatan penyimpangan:** spesifikasi awal menyebut Firebase. Aplikasi memakai
> Eloquent dan basis data relasional karena kebutuhan mencakup migrasi,
> foreign key, dan transaksi.

## Instalasi Lokal

Prasyarat: PHP 8.4 dengan ekstensi SQLite, Composer, Node.js/npm, dan Laravel
Herd yang memetakan direktori proyek ke `battlearena.test`.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur nilai minimum berikut di `.env`:

```dotenv
APP_NAME=BattleArena
APP_URL=http://battlearena.test/
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=sqlite
```

Lalu siapkan basis data dan aset:

```bash
if [ ! -f database/database.sqlite ]; then touch database/database.sqlite; fi
php artisan migrate:fresh --seed --no-interaction
php artisan storage:link
php artisan wayfinder:generate --with-form --no-interaction
npm run build
```

Buka `http://battlearena.test/`. Untuk menjalankan server pengembangan
(opsional bila Herd sudah melayani situs):

```bash
composer run dev
```

Jika muncul galat *Unable to locate file in Vite manifest*, jalankan
`npm run build` atau biarkan `composer run dev` menjalankan Vite.

## Akun Demo

Data seed lokal hanya untuk demonstrasi. Kata sandi harus diganti sebelum
aplikasi dipakai publik.

| Peran         | Email                      | Kata sandi |
| ------------- | -------------------------- | ---------- |
| Administrator | `admin@battlearena.test`   | `password` |
| Kapten        | `kapten@battlearena.test`  | `password` |
| Anggota       | `anggota@battlearena.test` | `password` |

Seeder menghasilkan 10 pengguna, 8 tim, 5 turnamen, 21 pendaftaran,
10 pertandingan, dan 3 pengumuman.

## Perintah Harian

```bash
php artisan test --compact                 # seluruh test
vendor/bin/pint --dirty --format agent     # format PHP yang berubah
npm run types:check                        # cek TypeScript
npm run build                              # build aset produksi
npm run build:ssr                          # build klien + SSR untuk produksi
php artisan route:list                     # daftar rute
php artisan wayfinder:generate --with-form # setelah rute/controller berubah
```

Hasil verifikasi terakhir: **119 test lulus, 407 assertion**, Pint lulus,
`npm run types:check` tanpa error, serta `npm run build` dan `npm run build:ssr`
berhasil.

## Struktur Proyek

```text
app/                     # model, enum, controller, request, policy, service
database/                # migrasi, factory, seeder SQLite
resources/js/pages/      # halaman Inertia: public, peserta, admin, settings
resources/js/components/ # komponen bersama dan komponen arena
resources/css/app.css    # token tema Neon Arena
routes/                  # web.php dan settings.php
tests/Feature/           # test perilaku aplikasi
docs/                    # dokumentasi tahap 01–07
DESIGN.md                # sistem desain
```

## Dokumentasi

| Dokumen | Isi |
| --- | --- |
| [Indeks dokumentasi](docs/README.md) | Status dan tautan seluruh tahap |
| [Analisis kebutuhan](docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md) | F-01–F-30, NF-01–NF-10, BR-01–BR-15 |
| [Rancangan sistem](docs/02_Rancangan_Sistem/rancangan-sistem.md) | Arsitektur, RBAC, ERD, rute, keterlacakan |
| [Diagram](docs/02_Rancangan_Sistem/diagram-mermaid.md) | DFD, ERD, use case, class, activity |
| [Desain UI/UX](docs/03_Desain_UI_UX/README.md) | Design system, wireframe, 25 screenshot |
| [Pengembangan](docs/04_Pengembangan_Aplikasi/README.md) | Modul dan struktur implementasi |
| [Pengujian](docs/05_Pengujian_Sistem/laporan-pengujian.md) | 119 test, 40 black-box, 14 UAT, cacat |
| [Aplikasi final](docs/06_Aplikasi_Final/README.md) | Verifikasi lokal dan panduan deployment |
| [Panduan penggunaan](docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) | Alur lengkap per peran, status, troubleshooting |

## Batasan

- Belum ada URL publik atau verifikasi produksi karena kredensial hosting belum
  diberikan. Panduan Laravel Cloud tersedia di dokumen 06.
- Format Gugur Ganda dan Fase Grup saat ini memakai bracket gugur dasar.
- Notifikasi berupa daftar aktivitas aplikasi, bukan email atau pesan push.
- Akun demo dan data contoh harus dibersihkan sebelum rilis publik.

Tidak ada commit, push, atau perubahan branch yang dibuat sebagai bagian dari
pengembangan ini.

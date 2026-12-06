# BattleArena

**Platform manajemen turnamen esports Mobile Legends: Bang Bang (MLBB) berbasis web.**

BattleArena menyatukan pendaftaran tim, verifikasi roster, bracket, jadwal, hasil
pertandingan, klasemen, pengumuman, dan laporan dalam satu aplikasi. Antarmuka
memakai Bahasa Indonesia dengan tema gelap “Neon Arena”.

| Aspek             | Nilai                                            |
| ----------------- | ------------------------------------------------ |
| Versi aplikasi    | 1.0                                              |
| Alamat lokal      | `http://battlearena.test/`                       |
| Alamat publik     | <http://event-battle-arena.infinityfreeapp.com/> |
| Status deployment | **Dideploy** — InfinityFree (HTTP)               |
| Bahasa            | Indonesia                                        |
| Zona waktu        | `Asia/Jakarta`                                   |
| Branch            | `master`                                         |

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
  konfirmasi kata sandi, dan autentikasi dua faktor. Kunci akses (passkeys)
  sengaja dinonaktifkan.
- **Tampilan:** responsif pada 375 px, 768 px, dan 1280 px; pilihan Terang,
  Gelap, atau Sistem. Logo BattleArena bermotif jaring dan tanda seru; logo serta
  tautan Laravel starter kit sudah dihapus.

## Teknologi

| Lapisan      | Teknologi                                                 |
| ------------ | --------------------------------------------------------- |
| Backend      | PHP 8.4, Laravel 13, Laravel Fortify                      |
| Frontend     | Inertia.js 3, Vue 3, TypeScript, Tailwind CSS 4, Chart.js |
| Basis data   | Firebase Firestore — satu-satunya penyimpanan data domain |
| Firebase SDK | `kreait/laravel-firebase` 7.3.0 (Admin SDK, server-side)  |
| Pengujian    | Pest 5, PHPUnit 13; repositori `InMemoryRepository`       |
| Build        | Vite, Laravel Wayfinder, Laravel Pint                     |
| Lingkungan   | Laravel Herd pada `http://battlearena.test/`              |

> **Catatan basis data:** Firestore adalah satu-satunya basis data aplikasi untuk
> data domain; peramban tidak pernah mengakses Firebase langsung. Autentikasi
> tetap memakai Laravel/Fortify, dengan token reset kata sandi pada _cache_
> Laravel. Model tetap turun dari Eloquent melalui `App\Models\FirestoreModel`
> agar factory, cast, relasi, _route binding_, dan test tetap berfungsi; akses
> data melewati abstraksi `DataRepository` (`FirestoreRepository` /
> `InMemoryRepository`) dan `FirestoreQueryBuilder`. Migrasi SQL tersisa hanya
> sebagai artefak desain historis. Kunci akses dinonaktifkan karena
> `PasskeyUser` Fortify mensyaratkan relasi Eloquent `HasMany`; 2FA, verifikasi
> email, dan reset kata sandi tetap aktif. Upload logo memakai disk `public`
> Laravel, bukan Firebase Storage. Field `id` numerik dipertahankan pada dokumen
> Firestore agar Vue/TypeScript tidak berubah.

## Instalasi Lokal

Prasyarat: PHP 8.4, Composer, Node.js/npm, Laravel Herd yang memetakan direktori
proyek ke `battlearena.test`, serta kredensial Firebase Admin SDK (akun layanan)
untuk project Firestore yang digunakan.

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
FIREBASE_PROJECT=proyek-firestore-anda
FIREBASE_CREDENTIALS=storage/app/private/firebase/firebase-service-account.json
```

`DB_CONNECTION=sqlite` hanya berfungsi sebagai dummy grammar Eloquent; tidak ada
pembacaan atau penulisan SQL oleh aplikasi. Letakkan berkas kredensial akun
layanan Firebase di jalur yang ditunjuk `FIREBASE_CREDENTIALS` (jalur tersebut
tidak ikut repository). Lalu isi data contoh dan aset:

```bash
php artisan db:seed --no-interaction
php artisan storage:link
php artisan wayfinder:generate --with-form --no-interaction
npm run build
```

Seeder menulis ke Firestore melalui model/repositori; menjalankan migrasi SQL
tidak diperlukan untuk menyiapkan data aplikasi.

Buka `http://battlearena.test/`. Untuk menjalankan server pengembangan
(opsional bila Herd sudah melayani situs):

```bash
composer run dev
```

Jika muncul galat _Unable to locate file in Vite manifest_, jalankan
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

Verifikasi migrasi Firestore (26 Nov 2026): `php artisan test --compact`
**119 test lulus, 407 assertion, 11.066 ms** dan `php artisan test --compact --bail`
**119 test lulus, 407 assertion, 11.610 ms**; `vendor/bin/pint --dirty --format agent`
lulus; `npm run types:check` tanpa error TypeScript; `npm run build` berhasil
(build klien 7,50 s); `npm run build:ssr` berhasil (klien 7,08 s, SSR 4,97 s).
Test memakai `InMemoryRepository`; tidak ada basis data SQL yang disentuh.

## Struktur Proyek

```text
app/                     # model, enum, controller, request, policy, service
database/                # factory, seeder Firestore; migrasi SQL artefak historis
resources/js/pages/      # halaman Inertia: public, peserta, admin, settings
resources/js/components/ # komponen bersama dan komponen arena
resources/css/app.css    # token tema Neon Arena
routes/                  # web.php dan settings.php
tests/Feature/           # test perilaku aplikasi
docs/                    # dokumentasi tahap 01–07
DESIGN.md                # sistem desain
```

## Dokumentasi

| Dokumen                                                                    | Isi                                             |
| -------------------------------------------------------------------------- | ----------------------------------------------- |
| [Indeks dokumentasi](docs/README.md)                                       | Status dan tautan seluruh tahap                 |
| [Analisis kebutuhan](docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md)     | F-01–F-30, NF-01–NF-10, BR-01–BR-15             |
| [Rancangan sistem](docs/02_Rancangan_Sistem/rancangan-sistem.md)           | Arsitektur, RBAC, ERD, rute, keterlacakan       |
| [Diagram](docs/02_Rancangan_Sistem/diagram-mermaid.md)                     | DFD, ERD, use case, class, activity             |
| [Desain UI/UX](docs/03_Desain_UI_UX/README.md)                             | Design system, wireframe, 25 screenshot         |
| [Pengembangan](docs/04_Pengembangan_Aplikasi/README.md)                    | Modul dan struktur implementasi                 |
| [Pengujian](docs/05_Pengujian_Sistem/laporan-pengujian.md)                 | 119 test, 40 black-box, 14 UAT, cacat           |
| [Aplikasi final](docs/06_Aplikasi_Final/README.md)                         | Verifikasi lokal dan panduan deployment         |
| [Panduan penggunaan](docs/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) | Alur lengkap per peran, status, troubleshooting |

## Batasan

- Aplikasi dapat diakses publik di <http://event-battle-arena.infinityfreeapp.com/>
  (HTTP); verifikasi produksi menyeluruh belum dilakukan. Panduan deployment
  tersedia di dokumen 06.
- Kunci akses (passkeys) dinonaktifkan; Firebase Storage tidak dipakai.
- Format Gugur Ganda dan Fase Grup saat ini memakai bracket gugur dasar.
- Notifikasi berupa daftar aktivitas aplikasi, bukan email atau pesan push.
- Akun demo dan data contoh harus dibersihkan sebelum rilis publik.

Tidak ada commit, push, atau perubahan branch yang dibuat sebagai bagian dari
pengembangan ini.

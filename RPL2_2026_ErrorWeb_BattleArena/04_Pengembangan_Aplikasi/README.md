# Pengembangan Aplikasi BattleArena

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang Berbasis Web**

| Atribut        | Keterangan                                                                                                                                                                                                                                                                                           |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Proyek         | BattleArena                                                                                                                                                                                                                                                                                          |
| Kelompok       | ErrorWeb — Kelas 5.2                                                                                                                                                                                                                                                                                 |
| Penyusun       | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                                                                                                                                                                                             |
| Dosen Pengampu | Zikrul Khalid                                                                                                                                                                                                                                                                                        |
| Versi dokumen  | 1.1                                                                                                                                                                                                                                                                                                  |
| Tanggal        | 26 November 2026                                                                                                                                                                                                                                                                                     |
| Status         | Selesai                                                                                                                                                                                                                                                                                              |
| Referensi      | [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md), [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md), [`../03_Desain_UI_UX/README.md`](../03_Desain_UI_UX/README.md), [`../../AGENTS.md`](../../AGENTS.md) |

## Ringkasan

Tahap ini mengubah rancangan kebutuhan dan desain menjadi aplikasi Laravel yang
berjalan di `http://EventBattleArena.test/`. Aplikasi memakai pola MVC dengan lapisan
service untuk aturan bisnis, Inertia.js + Vue 3 untuk antarmuka, dan Tailwind CSS 4
untuk sistem desain “Neon Arena”. Data domain disimpan di Firebase Firestore
melalui Admin SDK di server; peramban tidak mengakses Firebase langsung. Seluruh
teks antarmuka berbahasa Indonesia.

Source code berada di repository proyek (`app/`, `routes/`, `resources/js/`,
`database/`, `tests/`), bukan diduplikasi ke folder dokumen ini.

## Informasi Proyek

| Aspek          | Nilai                                                                                                                       |
| -------------- | --------------------------------------------------------------------------------------------------------------------------- |
| Repositori     | <https://github.com/si-oss08/EventBattleArena> (remote `origin`), <https://github.com/ferdimuhammed777-ux/EventBattleArena> |
| Branch         | `main` (HEAD `bc0a441` saat verifikasi dokumen; working tree dapat berisi perubahan lokal)                                  |
| Framework      | Laravel 13.43.0                                                                                                             |
| PHP            | 8.4.28                                                                                                                      |
| Antarmuka      | Inertia.js 3.7.0, Vue 3, Tailwind CSS 4                                                                                     |
| Autentikasi    | Laravel Fortify 1.43.0                                                                                                      |
| Basis data     | Firebase Firestore (satu-satunya untuk data domain)                                                                         |
| Firebase SDK   | `kreait/laravel-firebase` 7.3.0 (Admin SDK, server-side)                                                                    |
| Basis data uji | `InMemoryRepository` — fake dalam memori, tanpa SQL                                                                         |
| Pengujian      | Pest 5.3.7 + PHPUnit 13.4.7                                                                                                 |
| Grafik         | Chart.js (dependency disetujui)                                                                                             |

## Cara Menjalankan

Langkah instalasi, seed, dan perintah harian ada di [`README.md`](../../README.md)
di akar proyek. Ringkasnya:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# isi FIREBASE_PROJECT dan FIREBASE_CREDENTIALS dengan akun layanan Firebase
php artisan db:seed --no-interaction
npm run build
composer run dev
```

## Struktur Implementasi

| Lapisan                  | Lokasi                                                                                                                     |
| ------------------------ | -------------------------------------------------------------------------------------------------------------------------- |
| Rute                     | `routes/web.php`, `routes/settings.php`                                                                                    |
| Controller               | `app/Http/Controllers/` (`Admin/`, `Peserta/`, `Settings/`)                                                                |
| Form Request             | `app/Http/Requests/`                                                                                                       |
| Service                  | `app/Services/TeamService.php`, `RegistrationService.php`, `BracketService.php`, `MatchService.php`, `StandingService.php` |
| Abstraksi dan repositori | `app/Services/DataRepository.php`, `FirestoreRepository.php`, `InMemoryRepository.php`                                     |
| Model dan enum           | `app/Models/FirestoreModel.php`, `FirestoreQueryBuilder.php`, `FirestoreBelongsToMany.php`, `app/Enums/`                   |
| Policy dan middleware    | `app/Policies/`, `app/Http/Middleware/EnsureUserHasRole.php`                                                               |
| Factory dan seeder       | `database/factories/`, `database/seeders/` (migrasi SQL hanya artefak historis)                                            |
| Halaman Vue              | `resources/js/pages/` (`public/`, `peserta/`, `admin/`, `settings/`, `auth/`, `errors/`)                                   |
| Komponen bersama         | `resources/js/components/arena/`                                                                                           |
| Sistem desain            | `DESIGN.md`, `resources/css/app.css`                                                                                       |
| Splash screen            | `resources/views/app.blade.php` (inline, sumber demo di `public/splash/splash.html`)                                       |
| Test                     | `tests/Feature/`, `tests/Unit/`                                                                                            |

## Modul yang Selesai

1. **Publik** — beranda, daftar turnamen dengan filter, detail turnamen, bracket,
   klasemen, pengumuman, halaman 403/404/500.
2. **Autentikasi** — registrasi, masuk, keluar, lupa kata sandi, verifikasi email,
   konfirmasi kata sandi, dan dua faktor memakai Fortify. Kunci akses
   dinonaktifkan karena `PasskeyUser` Fortify mensyaratkan relasi Eloquent
   `HasMany`; token reset kata sandi memakai _cache_ Laravel.
3. **Peserta** — dasbor, tim saya, buat/ubah tim, kelola roster, pendaftaran
   turnamen, jadwal, riwayat, notifikasi, profil, dan keamanan akun.
4. **Administrator** — dasbor dengan grafik, kelola turnamen, verifikasi
   pendaftaran, bracket, jadwal dan hasil, juara, laporan CSV, pengguna, dan
   pengumuman.
5. **Aturan bisnis** — BR-01 sampai BR-15 ditegakkan di server melalui kombinasi
   validasi repositori Firestore, Form Request, policy, dan service; tidak ada
   transaksi SQL (`DB::transaction`/`lockForUpdate` telah dihapus).
6. **Splash screen** — animasi dari `public/splash/splash.html` kini di-inline di
   `resources/views/app.blade.php` dengan `DURATION=2000`, `FADE=300`, menghapus
   elemen `#splash` dan memicu event `splash:done`; `<main>` demo tidak disertakan.

## Akun Demo

| Peran         | Email                      | Kata sandi |
| ------------- | -------------------------- | ---------- |
| Administrator | `admin@battlearena.test`   | `password` |
| Kapten        | `kapten@battlearena.test`  | `password` |
| Anggota       | `anggota@battlearena.test` | `password` |

Akun ini hanya untuk pengembangan dan demonstrasi. Kata sandi harus diganti
sebelum aplikasi dipakai publik.

## Data Seed

`php artisan db:seed --no-interaction` menghasilkan 10 pengguna, 8 tim,
5 turnamen, 21 pendaftaran, 10 pertandingan, dan 3 pengumuman publik di Firestore.
Seeder juga membuat bracket dan beberapa hasil agar alur dasbor, klasemen, dan
laporan dapat langsung diperiksa. Migrasi SQL tidak diperlukan untuk seed.

## Verifikasi Tahap 04

Perintah berikut dijalankan dan berhasil pada 25 Nov 2026:

```text
php artisan migrate:fresh --seed --no-interaction   -> berhasil
npm run types:check                                 -> tanpa error TypeScript
npm run build                                       -> berhasil dalam 5,98 detik
php artisan route:list                              -> seluruh rute terdaftar
php artisan test --compact                          -> 119 lulus, 0 gagal
```

Pada tahap pengujian berikutnya ditemukan dan diperbaiki tiga cacat nyata:
otorisasi tim memanggil metode yang belum tersedia, perubahan peran hilang karena
field tidak termasuk mass-assignment, dan seeder membuat pendaftaran ganda.
Detail ada di
[`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md).

## Verifikasi Migrasi Firestore

Bagian “Verifikasi Tahap 04” di atas adalah bukti tahap sebelum migrasi dan
sengaja dipertahankan. Setelah Firestore menjadi satu-satunya basis data domain,
verifikasi ulang dilakukan pada 26 Nov 2026:

```text
php artisan test --compact                  -> 119 lulus, 407 assertion, 11.066 ms (11,066 detik)
php artisan test --compact --bail           -> 119 lulus, 407 assertion, 11.610 ms (11,610 detik)
vendor/bin/pint --dirty --format agent      -> lulus
npm run types:check                         -> tanpa error TypeScript
npm run build                               -> berhasil, build klien 7,50 s
npm run build:ssr                           -> berhasil, klien 7,08 s dan SSR 4,97 s
```

Test memakai `InMemoryRepository` melalui `DataRepository`; tidak ada basis data
SQL yang dipakai atau disentuh saat pengujian. Model tetap kompatibel dengan
Eloquent (`FirestoreModel`) sehingga factory, cast, relasi, _route binding_, dan
helper `assertDatabase*` terus berfungsi terhadap fake tersebut.

## Batasan yang Disengaja

- Double elimination dan group stage memakai bracket gugur dasar; belum ada
  losers bracket atau fase grup penuh.
- Kunci akses (passkeys) dinonaktifkan karena batasan `PasskeyUser` Fortify;
  Firebase Storage juga tidak dipakai — logo tetap pada disk `public` Laravel.
- Migrasi SQL adalah artefak historis; aplikasi tidak melakukan baca/tulis SQL.
- Notifikasi dihitung dari data pendaftaran dan pertandingan, bukan push/email.
- Pembayaran, integrasi Moonton, dan aplikasi native tidak termasuk ruang lingkup.

## Bukti Visual

25 screenshot asli tersimpan di
[`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/), termasuk
tampilan 375 px dan 768 px. Laporan konsol browser ada di
[`konsol-browser.txt`](../03_Desain_UI_UX/Screenshot/konsol-browser.txt).

## Tautan Terkait

- [Analisis kebutuhan](../01_Analisis_Kebutuhan/analisis-kebutuhan.md)
- [Rancangan sistem](../02_Rancangan_Sistem/rancangan-sistem.md)
- [Desain UI/UX](../03_Desain_UI_UX/README.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Aplikasi final](../06_Aplikasi_Final/README.md)
- [Panduan penggunaan](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)

# Pengembangan Aplikasi BattleArena

| Atribut       | Keterangan                                                          |
| ------------- | ------------------------------------------------------------------- |
| Proyek        | BattleArena                                                         |
| Versi dokumen | 1.0                                                                 |
| Tanggal       | 25 Nov 2026                                                         |
| Status        | Selesai                                                             |
| Penyusun      | Tim BattleArena                                                     |
| Referensi     | `prompts/04-pengembangan-aplikasi.md`, dokumen 01–03, `AGENTS.md`     |

## Ringkasan

Tahap ini mengubah rancangan kebutuhan dan desain menjadi aplikasi Laravel yang
berjalan di `http://battlearena.test/`. Aplikasi memakai pola MVC dengan lapisan
service untuk aturan bisnis, Inertia.js + Vue 3 untuk antarmuka, dan Tailwind CSS 4
untuk sistem desain “Neon Arena”. Seluruh teks antarmuka berbahasa Indonesia.

Source code berada di repository proyek (`app/`, `routes/`, `resources/js/`,
`database/`, `tests/`), bukan diduplikasi ke folder dokumen ini.

## Informasi Proyek

| Aspek            | Nilai                                                     |
| ---------------- | --------------------------------------------------------- |
| Repositori       | lokal: `C:\Users\Ozra Ferdian\Herd\battlearena`            |
| Branch           | `master` (HEAD `893dcec` saat verifikasi, tanpa commit baru) |
| Framework        | Laravel 13.43.0                                           |
| PHP              | 8.4.28                                                    |
| Antarmuka        | Inertia.js 3.7.0, Vue 3, Tailwind CSS 4                   |
| Autentikasi      | Laravel Fortify 1.43.0                                    |
| Basis data lokal | SQLite (`database/database.sqlite`)                       |
| Basis data uji   | SQLite in-memory                                          |
| Pengujian        | Pest 5.3.7 + PHPUnit 13.4.7                               |
| Grafik           | Chart.js (dependency disetujui)                           |

## Cara Menjalankan

Langkah instalasi, seed, dan perintah harian ada di [`README.md`](../../README.md)
di akar proyek. Ringkasnya:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed --no-interaction
npm run build
composer run dev
```

## Struktur Implementasi

| Lapisan               | Lokasi                                                                 |
| --------------------- | ---------------------------------------------------------------------- |
| Rute                  | `routes/web.php`, `routes/settings.php`                                |
| Controller            | `app/Http/Controllers/` (`Admin/`, `Peserta/`, `Settings/`)             |
| Form Request          | `app/Http/Requests/`                                                   |
| Service               | `app/Services/TeamService.php`, `RegistrationService.php`, `BracketService.php`, `MatchService.php`, `StandingService.php` |
| Model dan enum        | `app/Models/`, `app/Enums/`                                            |
| Policy dan middleware | `app/Policies/`, `app/Http/Middleware/EnsureUserHasRole.php`            |
| Migrasi dan factory   | `database/migrations/`, `database/factories/`, `database/seeders/`      |
| Halaman Vue           | `resources/js/pages/` (`public/`, `peserta/`, `admin/`, `settings/`, `auth/`, `errors/`) |
| Komponen bersama      | `resources/js/components/arena/`                                       |
| Sistem desain         | `DESIGN.md`, `resources/css/app.css`                                   |
| Test                  | `tests/Feature/`, `tests/Unit/`                                        |

## Modul yang Selesai

1. **Publik** — beranda, daftar turnamen dengan filter, detail turnamen, bracket,
   klasemen, pengumuman, halaman 403/404/500.
2. **Autentikasi** — registrasi, masuk, keluar, lupa kata sandi, verifikasi email,
   konfirmasi kata sandi, dan dua faktor memakai Fortify.
3. **Peserta** — dasbor, tim saya, buat/ubah tim, kelola roster, pendaftaran
   turnamen, jadwal, riwayat, notifikasi, profil, dan keamanan akun.
4. **Administrator** — dasbor dengan grafik, kelola turnamen, verifikasi
   pendaftaran, bracket, jadwal dan hasil, juara, laporan CSV, pengguna, dan
   pengumuman.
5. **Aturan bisnis** — BR-01 sampai BR-15 ditegakkan di server melalui kombinasi
   unique index, Form Request, policy, dan service transaksional.

## Akun Demo

| Peran         | Email                      | Kata sandi |
| ------------- | -------------------------- | ---------- |
| Administrator | `admin@battlearena.test`   | `password` |
| Kapten        | `kapten@battlearena.test`  | `password` |
| Anggota       | `anggota@battlearena.test` | `password` |

Akun ini hanya untuk pengembangan dan demonstrasi. Kata sandi harus diganti
sebelum aplikasi dipakai publik.

## Data Seed

`php artisan migrate:fresh --seed --no-interaction` menghasilkan 10 pengguna,
8 tim, 5 turnamen, 21 pendaftaran, 10 pertandingan, dan 3 pengumuman publik.
Seeder juga membuat bracket dan beberapa hasil agar alur dasbor, klasemen, dan
laporan dapat langsung diperiksa.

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

## Batasan yang Disengaja

- Double elimination dan group stage memakai bracket gugur dasar; belum ada
  losers bracket atau fase grup penuh.
- Firebase tidak dipakai karena tidak kompatibel dengan migrasi, foreign key,
  dan transaksi relasional yang dibutuhkan. Produksi memakai MySQL/PostgreSQL.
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

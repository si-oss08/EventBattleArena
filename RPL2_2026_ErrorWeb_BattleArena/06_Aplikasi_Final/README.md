# Aplikasi Final — BattleArena

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang Berbasis Web**

| Atribut          | Keterangan                                                                                                                           |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| Proyek           | BattleArena                                                                                                                          |
| Kelompok         | ErrorWeb — Kelas 5.2                                                                                                                 |
| Penyusun         | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                             |
| Dosen Pengampu   | Zikrul Khalid                                                                                                                        |
| Status           | **Dideploy** — InfinityFree (HTTP)                                                                                                   |
| URL lokal (Herd) | <http://EventBattleArena.test/>                                                                                                      |
| URL hosting      | <https://event-battle-arena.infinityfreeapp.com/>                                                                                     |
| Repositori       | <https://github.com/si-oss08/EventBattleArena> (branch `main`), <https://github.com/ferdimuhammed777-ux/EventBattleArena>            |
| Versi aplikasi   | Laravel 13.43.0, PHP 8.4.28                                                                                                          |
| Versi dokumen    | 1.1                                                                                                                                  |
| Tanggal          | 26 November 2026                                                                                                                     |
| Referensi        | `../02_Rancangan_Sistem/rancangan-sistem.md`, `../04_Pengembangan_Aplikasi/README.md`, `../05_Pengujian_Sistem/laporan-pengujian.md` |

## Metadata

| Aspek              | Nilai                                                   |
| ------------------ | ------------------------------------------------------- |
| Hosting aktual     | InfinityFree (shared hosting PHP, HTTP)                 |
| Basis data         | Firebase Firestore (Admin SDK, server-side)             |
| HEAD               | `bc0a441` (saat verifikasi); HEAD kini `c50bd01`        |
| Tanggal verifikasi | 25 Nov 2026 (tahap 06); 26 Nov 2026 (migrasi Firestore) |

Aplikasi berjalan dan terverifikasi secara lokal, serta dapat diakses publik di
<https://event-battle-arena.infinityfreeapp.com/>. Kode sumber tersedia di
<https://github.com/si-oss08/EventBattleArena> (branch `main`),
<https://github.com/ferdimuhammed777-ux/EventBattleArena> (branch `main`).

## Akun Demo (Lokal)

| Peran         | Email                      | Kata sandi |
| ------------- | -------------------------- | ---------- |
| Administrator | `admin@battlearena.test`   | `password` |
| Kapten        | `kapten@battlearena.test`  | `password` |
| Anggota       | `anggota@battlearena.test` | `password` |

Akun ini hanya untuk demonstrasi. Sebelum dipakai publik, kata sandi harus
diganti dan data demo harus dihapus.

## Verifikasi Lokal

Tabel ini merangkum bukti otomatis yang dijalankan secara lokal, bukan produksi.
Verifikasi peramban nyata pada URL publik belum dicatat; tangkapan layar tahap
sebelumnya tersimpan sebagai artefak historis di dokumen 03 dan 05.

| Pemeriksaan                | Hasil lokal                                                  |
| -------------------------- | ------------------------------------------------------------ |
| Suite test                 | OK — 119 test, 407 assertion (`php artisan test --compact`)  |
| Halaman publik             | OK — test `PublicPagesTest` dan `ExampleTest`                |
| Masuk dan pengalihan peran | OK — test `Auth/AuthenticationTest` dan `DashboardTest`      |
| Alur pendaftaran tim       | OK — 11 test `TeamRegistrationTest`                          |
| Input hasil dan juara      | OK — 9 test `BracketAndResultTest`                           |
| Aset CSS/JS                | OK — `npm run build` dan `npm run build:ssr` berhasil        |
| TypeScript                 | OK — `npm run types:check` tanpa error                       |
| Logo tim                   | OK — diuji dengan disk `public` palsu pada test              |
| Halaman 403/404            | OK — test 403 lintas peran dan 404 pada `PublicPagesTest`    |
| Data domain                | OK — Firestore; test memakai `InMemoryRepository`, tanpa SQL |
| HTTPS                      | Belum tersedia — lokal dan URL publik memakai HTTP           |
| Konsol browser             | Tidak menjadi dasar klaim verifikasi pada pembaruan ini      |

Verifikasi produksi menyeluruh belum dilakukan. URL publik sudah tersedia dan
dapat dibuka, tetapi pengujian peramban pada lingkungan produksi belum dicatat.

## Kesiapan Produksi

| Pemeriksaan                            | Status                                           |
| -------------------------------------- | ------------------------------------------------ |
| `APP_KEY` dibuat di server             | Belum diverifikasi di hosting                    |
| `APP_DEBUG=false`                      | Belum diverifikasi di hosting                    |
| `APP_ENV=production`                   | Belum diverifikasi di hosting                    |
| Kredensial Firebase Admin SDK produksi | Belum diverifikasi di hosting                    |
| Domain dan HTTPS                       | Domain tersedia (HTTP); HTTPS belum diverifikasi |
| Mail/queue/scheduler                   | Tidak dipakai oleh alur inti aplikasi            |
| Tidak ada secret di repository         | Ya — `.env` tidak ikut repository                |
| Kata sandi demo diganti                | Belum diverifikasi di hosting                    |
| Rate limit masuk                       | Aktif dan diuji (`Auth/AuthenticationTest`)      |
| CSRF                                   | Aktif secara struktural; uji manual disarankan   |
| Backup koleksi Firestore               | Perlu disiapkan sebelum rilis produksi           |

## Panduan Deployment Laravel Cloud (Opsional)

Deployment aktual dilakukan melalui InfinityFree di
<https://event-battle-arena.infinityfreeapp.com/>. Panduan Laravel Cloud berikut
dipertahankan sebagai opsi bila aplikasi dipindahkan ke hosting tersebut.

1. Siapkan akun Laravel Cloud dan berikan akses organisasi.
2. Aktifkan skill `deploying-to-cloud` lalu jalankan `cloud login`.
3. Buat application baru dari repository dan pilih branch yang akan dirilis.
4. Buat environment produksi aplikasi PHP yang terhubung ke project Firestore;
   siapkan kredensial akun layanan Firebase di server dan disk `public` Laravel
   untuk logo tim. Firebase Hosting tidak menjalankan aplikasi Laravel.
5. Atur variabel lingkungan:

    ```dotenv
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://domain-yang-ditetapkan
    APP_TIMEZONE=Asia/Jakarta
    APP_LOCALE=id
    DB_CONNECTION=sqlite
    FIREBASE_PROJECT=proyek-firestore-anda
    FIREBASE_CREDENTIALS=storage/app/private/firebase/firebase-service-account.json
    SESSION_DRIVER=file
    CACHE_STORE=file
    QUEUE_CONNECTION=sync
    FILESYSTEM_DISK=public
    ```

    `DB_CONNECTION=sqlite` hanya dummy grammar Eloquent; aplikasi tidak
    melakukan baca/tulis SQL. Token reset kata sandi memakai `CACHE_STORE`.

6. Generate `APP_KEY` di server dan jangan bagikan nilainya.
7. Deploy, lalu jalankan perintah rilis:

    ```bash
    composer install --no-dev --optimize-autoloader
    npm ci
    npm run build:ssr
    php artisan storage:link
    php artisan optimize
    ```

    Migrasi SQL tidak dijalankan karena bukan basis data aplikasi; data demo
    dapat diisi dengan `php artisan db:seed --no-interaction` hanya bila
    disengaja.

    Karena `config/inertia.php` mengaktifkan SSR, jalankan
    `php artisan inertia:start-ssr` sebagai proses latar belakang atau aktifkan
    dukungan Inertia SSR native di Laravel Cloud.

8. **Jangan** menjalankan `db:seed` di produksi kecuali data demo memang
   disengaja. Buat akun administrator pertama secara manual atau dengan command
   khusus.
9. Ganti kata sandi demo dan hapus data contoh sebelum publik.
10. Buka URL yang diberikan Cloud dan ulangi seluruh pemeriksaan pada tabel
    “Verifikasi Lokal” dengan menambahkan pemeriksaan HTTPS dan absennya pesan
    debug.
11. Perbarui dokumen ini dengan URL publik **hanya setelah** URL tersebut benar
    dibuka dan diuji.

## Catatan Basis Data

Sesuai spesifikasi awal, Firebase Firestore adalah satu-satunya basis data untuk
data domain, diakses hanya dari server melalui Admin SDK
`kreait/laravel-firebase` 7.3.0. Peramban tidak pernah mengakses Firebase
langsung. Model tetap turun dari Eloquent melalui `FirestoreModel` dengan
abstraksi `DataRepository` (`FirestoreRepository` / `InMemoryRepository`); field
`id` numerik dipertahankan pada dokumen. Migrasi SQL tersisa hanya sebagai
artefak desain historis, dan Firebase Storage tidak dipakai — logo tetap pada
disk `public` Laravel. Autentikasi Fortify tetap aktif dengan 2FA, verifikasi
email, dan reset kata sandi memakai _cache_; kunci akses dinonaktifkan karena
`PasskeyUser` Fortify mensyaratkan relasi Eloquent `HasMany`.

## Verifikasi Migrasi Firestore

Verifikasi terakhir pada 26 Nov 2026 (lokal, bukan produksi):

```text
php artisan test --compact                  -> 119 lulus, 407 assertion, 11.066 ms (11,066 detik)
php artisan test --compact --bail           -> 119 lulus, 407 assertion, 11.610 ms (11,610 detik)
vendor/bin/pint --dirty --format agent      -> lulus
npm run types:check                         -> tanpa error TypeScript
npm run build                               -> berhasil, build klien 7,50 s
npm run build:ssr                           -> berhasil, klien 7,08 s dan SSR 4,97 s
```

Test memakai `InMemoryRepository`, sehingga tidak ada basis data SQL maupun
proyek Firestore yang disentuh saat pengujian. Splash screen dari
`public/splash/splash.html` kini di-inline di `resources/views/app.blade.php`
(`DURATION=2000`, `FADE=300`, elemen `#splash` dihapus dan event `splash:done`
dipicu). URL publik tersedia di InfinityFree; verifikasi peramban nyata pada
lingkungan produksi belum dicatat pada pembaruan ini.

## Batasan

- URL publik tersedia di <https://event-battle-arena.infinityfreeapp.com/>
  (HTTP); verifikasi produksi menyeluruh belum dilakukan.
- HTTPS belum diverifikasi; URL publik saat ini memakai HTTP.
- Kredensial Firestore produksi belum diverifikasi; data demo perlu dibersihkan
  sebelum rilis publik penuh.
- Tidak ada pekerjaan latar belakang atau scheduler yang perlu diaktifkan.
- Pengunggahan logo memakai disk `public` Laravel, bukan Firebase Storage.
- Kunci akses (passkeys) dinonaktifkan; 2FA, verifikasi email, dan reset kata
  sandi memakai _cache_ tetap tersedia.

## Langkah Manual yang Masih Diperlukan User

1. Opsional: memberikan kredensial Laravel Cloud bila ingin pindah hosting, serta
   kredensial akun layanan Firebase untuk project Firestore produksi di hosting.
2. Domain sudah tersedia; arahkan DNS atau pasang sertifikat HTTPS bila diperlukan.
3. Mengganti kata sandi tiga akun demo.
4. Menjalankan langkah 1–11 pada panduan deployment Laravel Cloud bila memilih opsi tersebut.
5. Memperbarui metadata status dokumen ini setelah verifikasi produksi berhasil.

## Tautan Terkait

- [Aplikasi lokal](http://EventBattleArena.test/)
- [Aplikasi publik](https://event-battle-arena.infinityfreeapp.com/)
- [README proyek](../../README.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Panduan penggunaan](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)
- [Dokumentasi indeks](../README.md)

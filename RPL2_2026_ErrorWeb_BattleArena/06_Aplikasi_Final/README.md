# Aplikasi Final dan Deployment BattleArena

| Atribut       | Keterangan                                                    |
| ------------- | ------------------------------------------------------------- |
| Proyek        | BattleArena                                                   |
| Versi dokumen | 1.0                                                           |
| Tanggal       | 25 Nov 2026; diperbarui 26 Nov 2026                           |
| Status        | **Belum dideploy**                                            |
| Penyusun      | Tim BattleArena                                               |
| Referensi     | `prompts/06-aplikasi-final.md`, dokumen 02, 04, dan 05         |

## Metadata

| Aspek           | Nilai                                                        |
| --------------- | ------------------------------------------------------------ |
| Status          | Belum dideploy                                               |
| URL lokal       | `http://battlearena.test/`                                   |
| URL publik      | Tidak tersedia — kredensial hosting belum diberikan          |
| Target yang disarankan | Laravel Cloud (aplikasi PHP yang terhubung ke Firestore) |
| Basis data      | Firebase Firestore (Admin SDK, server-side)                   |
| Repositori      | lokal: `C:\Users\Ozra Ferdian\Herd\EventBattleArena`               |
| Branch          | `master`                                                     |
| HEAD            | `bc0a441` (ada perubahan lokal belum di-commit pada working tree)           |
| Versi aplikasi  | 1.0                                                          |
| Tanggal verifikasi | 25 Nov 2026 (tahap 06); 26 Nov 2026 (migrasi Firestore)    |

Aplikasi berjalan dan terverifikasi secara lokal. Tidak ada URL publik yang
dibuat atau diklaim, sesuai instruksi tahap 06.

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
Pembaruan ini tidak menambahkan verifikasi peramban nyata maupun URL publik;
tangkapan layar tahap sebelumnya tersimpan sebagai artefak historis di dokumen
03 dan 05.

| Pemeriksaan                    | Hasil lokal                                                    |
| ------------------------------ | -------------------------------------------------------------- |
| Suite test                     | OK — 119 test, 407 assertion (`php artisan test --compact`)     |
| Halaman publik                 | OK — test `PublicPagesTest` dan `ExampleTest`                   |
| Masuk dan pengalihan peran     | OK — test `Auth/AuthenticationTest` dan `DashboardTest`         |
| Alur pendaftaran tim           | OK — 11 test `TeamRegistrationTest`                            |
| Input hasil dan juara          | OK — 9 test `BracketAndResultTest`                             |
| Aset CSS/JS                    | OK — `npm run build` dan `npm run build:ssr` berhasil           |
| TypeScript                     | OK — `npm run types:check` tanpa error                         |
| Logo tim                       | OK — diuji dengan disk `public` palsu pada test                 |
| Halaman 403/404                | OK — test 403 lintas peran dan 404 pada `PublicPagesTest`       |
| Data domain                    | OK — Firestore; test memakai `InMemoryRepository`, tanpa SQL    |
| HTTPS                          | Belum tersedia (lokal memakai HTTP)                            |
| Konsol browser                 | Tidak menjadi dasar klaim verifikasi pada pembaruan ini        |

Verifikasi produksi tidak dapat dilakukan karena belum ada hosting, domain,
atau kredensial.

## Kesiapan Produksi

| Pemeriksaan                              | Status                                              |
| ---------------------------------------- | --------------------------------------------------- |
| `APP_KEY` dibuat di server               | Perlu dilakukan saat deployment                     |
| `APP_DEBUG=false`                        | Perlu diatur di lingkungan produksi                 |
| `APP_ENV=production`                     | Perlu diatur di lingkungan produksi                 |
| Kredensial Firebase Admin SDK produksi   | Belum tersedia                                      |
| Domain dan HTTPS                         | Belum tersedia                                      |
| Mail/queue/scheduler                     | Tidak dipakai oleh alur inti aplikasi               |
| Tidak ada secret di repository           | Ya — `.env` tidak ikut repository                   |
| Kata sandi demo diganti                  | Belum, perlu sebelum publik                         |
| Rate limit masuk                         | Aktif dan diuji (`Auth/AuthenticationTest`)         |
| CSRF                                     | Aktif secara struktural; uji manual disarankan      |
| Backup koleksi Firestore                 | Perlu disiapkan sebelum rilis produksi              |

## Panduan Deployment Laravel Cloud

Panduan ini disiapkan agar dapat dijalankan setelah kredensial tersedia. Belum
ada perintah deployment yang dijalankan dalam proyek ini.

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
email, dan reset kata sandi memakai *cache*; kunci akses dinonaktifkan karena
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
dipicu). Tidak ada deployment, URL publik, atau verifikasi peramban nyata yang
dilakukan pada pembaruan ini.

## Batasan

- Belum ada URL publik dan belum ada verifikasi produksi.
- Belum ada sertifikat HTTPS dan domain karena kredensial hosting tidak ada.
- Kredensial Firestore produksi belum tersedia; data demo masih ada di Firestore
  lokal dan harus dibersihkan sebelum publik.
- Tidak ada pekerjaan latar belakang atau scheduler yang perlu diaktifkan.
- Pengunggahan logo memakai disk `public` Laravel, bukan Firebase Storage.
- Kunci akses (passkeys) dinonaktifkan; 2FA, verifikasi email, dan reset kata
  sandi memakai *cache* tetap tersedia.

## Langkah Manual yang Masih Diperlukan User

1. Memberikan kredensial Laravel Cloud atau memilih target hosting lain, serta
   kredensial akun layanan Firebase untuk project Firestore produksi.
2. Menentukan domain dan mengarahkan DNS.
3. Mengganti kata sandi tiga akun demo.
4. Menjalankan langkah 1–11 pada panduan deployment di atas.
5. Memperbarui metadata status dokumen ini setelah verifikasi produksi berhasil.

## Tautan Terkait

- [Aplikasi lokal](http://battlearena.test/)
- [README proyek](../../README.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Panduan penggunaan](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)
- [Dokumentasi indeks](../README.md)

# Aplikasi Final dan Deployment BattleArena

| Atribut       | Keterangan                                                    |
| ------------- | ------------------------------------------------------------- |
| Proyek        | BattleArena                                                   |
| Versi dokumen | 1.0                                                           |
| Tanggal       | 25 Nov 2026                                                   |
| Status        | **Belum dideploy**                                            |
| Penyusun      | Tim BattleArena                                               |
| Referensi     | `prompts/06-aplikasi-final.md`, dokumen 02, 04, dan 05         |

## Metadata

| Aspek           | Nilai                                                        |
| --------------- | ------------------------------------------------------------ |
| Status          | Belum dideploy                                               |
| URL lokal       | `http://battlearena.test/`                                   |
| URL publik      | Tidak tersedia — kredensial hosting belum diberikan          |
| Target yang disarankan | Laravel Cloud                                         |
| Repositori      | lokal: `C:\Users\Ozra Ferdian\Herd\battlearena`               |
| Branch          | `master`                                                     |
| HEAD            | `893dcec` (seluruh perubahan masih belum di-commit)           |
| Versi aplikasi  | 1.0                                                          |
| Tanggal verifikasi | 25 Nov 2026                                               |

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

Tabel ini mencatat pemeriksaan pada `http://battlearena.test/`, bukan produksi.

| Pemeriksaan                    | Hasil lokal                                                    |
| ------------------------------ | -------------------------------------------------------------- |
| Beranda                        | OK — HTTP 200, screenshot `01-beranda.png`                     |
| Daftar turnamen                | OK — HTTP 200, screenshot `02-daftar-turnamen.png`             |
| Detail turnamen                | OK — HTTP 200, screenshot `03-detail-turnamen.png`             |
| Bracket dan klasemen           | OK — HTTP 200, screenshot `04-bracket.png`, `05-klasemen.png`  |
| Masuk admin                    | OK — screenshot `11-dasbor-admin.png`                          |
| Masuk kapten                   | OK — screenshot `19-dasbor-peserta.png`                        |
| Masuk anggota                  | OK — screenshot `25-jadwal-anggota.png`                        |
| Alur pendaftaran tim           | OK — 11 test `TeamRegistrationTest`                            |
| Input hasil dan juara          | OK — 9 test `BracketAndResultTest`                             |
| Aset CSS/JS                    | OK — `npm run build` berhasil                                  |
| Logo tim                       | OK — diuji dengan disk publik palsu pada test                   |
| Halaman 403/404                | OK — test 403 lintas peran dan screenshot 404                  |
| HTTPS                          | Belum tersedia (lokal memakai HTTP)                            |
| Pesan debug di UI              | Tidak ada pada halaman yang diperiksa                          |
| Konsol browser                 | 3 entri dari injeksi Herd Studio, bukan aplikasi              |

Verifikasi produksi tidak dapat dilakukan karena belum ada hosting, domain,
atau kredensial.

## Kesiapan Produksi

| Pemeriksaan                              | Status                                              |
| ---------------------------------------- | --------------------------------------------------- |
| `APP_KEY` dibuat di server               | Perlu dilakukan saat deployment                     |
| `APP_DEBUG=false`                        | Perlu diatur di lingkungan produksi                 |
| `APP_ENV=production`                     | Perlu diatur di lingkungan produksi                 |
| Kredensial database produksi             | Belum tersedia                                      |
| Domain dan HTTPS                         | Belum tersedia                                      |
| Mail/queue/scheduler                     | Tidak dipakai oleh alur inti aplikasi               |
| Tidak ada secret di repository           | Ya — `.env` tidak ikut repository                   |
| Kata sandi demo diganti                  | Belum, perlu sebelum publik                         |
| Rate limit masuk                         | Aktif dan diuji (`Auth/AuthenticationTest`)         |
| CSRF                                     | Aktif secara struktural; uji manual disarankan      |
| Backup database                          | Perlu disiapkan penyedia hosting                    |

## Panduan Deployment Laravel Cloud

Panduan ini disiapkan agar dapat dijalankan setelah kredensial tersedia. Belum
ada perintah deployment yang dijalankan dalam proyek ini.

1. Siapkan akun Laravel Cloud dan berikan akses organisasi.
2. Aktifkan skill `deploying-to-cloud` lalu jalankan `cloud login`.
3. Buat application baru dari repository dan pilih branch yang akan dirilis.
4. Buat environment produksi dengan database relasional (MySQL) dan storage
   publik untuk logo tim.
5. Atur variabel lingkungan:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-yang-ditetapkan
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id
   DB_CONNECTION=mysql
   DB_HOST=...
   DB_PORT=3306
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   FILESYSTEM_DISK=public
   ```

6. Generate `APP_KEY` di server dan jangan bagikan nilainya.
7. Deploy, lalu jalankan perintah rilis:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build:ssr
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   ```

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

Spesifikasi awal menyebut Firebase, tetapi aplikasi memakai Eloquent, migrasi,
foreign key, dan transaksi. Firebase tidak kompatibel dengan kebutuhan tersebut.
Lokal dan pengujian memakai SQLite; produksi direkomendasikan MySQL. Seluruh
migrasi sudah ditulis agar kompatibel dengan MySQL.

## Batasan

- Belum ada URL publik dan belum ada verifikasi produksi.
- Belum ada sertifikat HTTPS dan domain karena kredensial hosting tidak ada.
- Data demo masih ada di database lokal; harus dibersihkan sebelum publik.
- Tidak ada pekerjaan latar belakang atau scheduler yang perlu diaktifkan.
- Pengunggahan logo memakai disk `public`; jika hosting bersifat sementara,
  pindahkan ke object storage.

## Langkah Manual yang Masih Diperlukan User

1. Memberikan kredensial Laravel Cloud atau memilih target hosting lain.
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

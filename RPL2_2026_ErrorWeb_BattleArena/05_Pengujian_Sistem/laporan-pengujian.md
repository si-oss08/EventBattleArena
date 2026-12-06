# Laporan Pengujian Sistem BattleArena

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang Berbasis Web**

| Atribut           | Keterangan                                                                                                                              |
| ----------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| Proyek            | BattleArena                                                                                                                             |
| Kelompok          | ErrorWeb - Kelas 5.2                                                                                                                    |
| Penguji           | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                                |
| Dosen Pengampu    | Zikrul Khalid                                                                                                                           |
| Tanggal pengujian | 25 November 2026; verifikasi ulang 26 November 2026                                                                                     |
| Versi aplikasi    | Laravel 13.43.0, PHP 8.4.28                                                                                                             |
| Repositori        | <https://github.com/si-oss08/EventBattleArena> (branch `main`), <https://github.com/ferdimuhammed777-ux/EventBattleArena>               |
| Versi dokumen     | 1.1                                                                                                                                     |
| Status akhir      | **Lulus** - 119 test otomatis, 407 assertion, 0 kegagalan                                                                               |
| Referensi         | `../01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `../02_Rancangan_Sistem/rancangan-sistem.md`, `../04_Pengembangan_Aplikasi/README.md` |

## 1. Ringkasan Eksekutif

Pengujian tahap 05 membuktikan perilaku aplikasi melalui **119 test otomatis**
dengan **407 assertion**, semuanya lulus, tanpa kegagalan, dalam **8,272 detik**
(`php artisan test --compact`). Angka tersebut adalah bukti tahap sebelum migrasi
Firestore dan sengaja dipertahankan; setelah migrasi, verifikasi ulang pada
26 Nov 2026 menghasilkan **119 test lulus, 407 assertion, 11,610 ms (11,610
detik)** - lihat bagian 13. Cakupan mencakup 30 kebutuhan fungsional, 10
kebutuhan non-fungsional yang dapat diuji, dan 15 aturan bisnis. Seluruh F memiliki
minimal satu test; seluruh BR memiliki minimal satu test negatif.

Selain test otomatis, dibuat **40 skenario black-box** dan **14 skenario UAT**.
Tiga cacat nyata ditemukan dan diperbaiki sebelum tahap 06. Tiga risiko yang
tersisa adalah: verifikasi lintas peramban belum mencakup Firefox, pemeriksaan
aksesibilitas masih visual/manual, dan verifikasi produksi menyeluruh belum
dilakukan meskipun aplikasi sudah dideploy di InfinityFree
(<https://event-battle-arena.infinityfreeapp.com/>, HTTP).

## 2. Tujuan dan Ruang Lingkup

### 2.1 Tujuan

- Membuktikan bahwa setiap kebutuhan F-01–F-30 dan aturan bisnis BR-01–BR-15
  ditegakkan oleh aplikasi, bukan hanya tertulis di dokumen.
- Menemukan cacat pada batas peran, validasi, transisi status, dan perhitungan
  klasemen sebelum aplikasi dinyatakan siap.
- Menyediakan bukti yang dapat direproduksi dengan perintah dan nama test nyata.

### 2.2 Lingkup

**Diuji:** halaman publik, autentikasi Fortify, batas peran, pengelolaan tim dan
roster, pendaftaran turnamen, bracket, skor, pemenang, klasemen, aksi admin,
profil, ekspor CSV, validasi input, IDOR, mass assignment, dan konsol browser.

**Tidak diuji:** Firefox dan Safari, beban konkuren tinggi, integrasi email nyata,
pembayaran, deploy produksi, dan audit aksesibilitas otomatis (misalnya axe).

## 3. Lingkungan Pengujian

| Aspek           | Nilai                                                    |
| --------------- | -------------------------------------------------------- |
| PHP             | 8.4.28 (cli, NTS Visual C++ 2022 x64)                    |
| Laravel         | 13.43.0                                                  |
| PHPUnit         | 13.4.7                                                   |
| Pest            | 5.3.7                                                    |
| Basis data test | `InMemoryRepository` (fake `DataRepository`), tanpa SQL  |
| Sistem operasi  | Microsoft Windows NT 10.0.26300.0                        |
| Peramban        | Microsoft Edge headless 158.0.0.0 (untuk screenshot)     |
| Alamat lokal    | `http://EventBattleArena.test/`                          |
| Tanggal         | 25 Nov 2026 (tahap 05); verifikasi ulang 26 Nov 2026     |
| Branch / HEAD   | `main` / `bc0a441` (ada perubahan lokal belum di-commit) |

Perintah pembacaan versi: `php -v`, `php artisan --version`,
`vendor/bin/phpunit --version`.

## 4. Data Uji

### 4.1 Akun Demo

| Peran         | Email                      | Kata sandi | Source           |
| ------------- | -------------------------- | ---------- | ---------------- |
| Administrator | `admin@battlearena.test`   | `password` | `DatabaseSeeder` |
| Kapten        | `kapten@battlearena.test`  | `password` | `DatabaseSeeder` |
| Anggota       | `anggota@battlearena.test` | `password` | `DatabaseSeeder` |

### 4.2 Isolasi Data

Setiap test dalam `tests/Feature` memakai `Tests\TestCase` melalui
`tests/Pest.php`. Aplikasi berjalan dengan `InMemoryRepository` saat
`runningUnitTests()`, dan repository tersebut di-flush pada `setUp()` sehingga
isolasi test tidak menyentuh Firestore maupun basis data SQL. Helper
`assertDatabaseHas`, `assertDatabaseMissing`, dan `assertDatabaseCount` dibaca
dari koleksi fake tersebut. Data dibuat dengan factory dan state:
`User::factory()->admin()`,
`->captain()`, `->member()`, `Tournament::factory()->registration()`,
`->ongoing()`, `->completed()`, `Registration::factory()->approved()`, dan
`GameMatch::factory()->completed(2, 1)`.

Data seed lokal untuk verifikasi browser: 10 pengguna, 8 tim, 5 turnamen,
21 pendaftaran, 10 pertandingan, dan 3 pengumuman publik.

## 5. Strategi dan Metode

1. **Automated feature test** - perilaku HTTP dan repository melalui Pest.
2. **Black-box** - skenario pengguna tanpa melihat implementasi, dibuktikan dengan
   test otomatis yang setara atau tangkapan layar nyata.
3. **UAT** - alur end-to-end per peran memakai akun demo dan data seed.
4. **Keamanan** - 403 lintas peran, IDOR, mass assignment, hash kata sandi,
   validasi unggahan, dan injeksi input.
5. **Regresi** - seluruh suite dijalankan ulang setelah setiap perbaikan cacat.

## 6. Hasil Pengujian Otomatis

### 6.1 Ringkasan

Output akhir `php artisan test --compact` pada tahap 05, sebelum migrasi
Firestore:

```json
{
    "tool": "pest",
    "result": "passed",
    "tests": 119,
    "passed": 119,
    "assertions": 407,
    "duration_ms": 8272
}
```

Hasil terbaru setelah migrasi Firestore (26 Nov 2026) ada di bagian 13; angka di
atas dipertahankan sebagai bukti historis tahap 05.

Perintah pendukung yang juga dijalankan pada tahap 05:

```text
vendor/bin/pint --dirty --format agent  -> passed
npm run build                           -> berhasil dalam 5,98 detik
npm run build:ssr                       -> berhasil dalam 4,74 detik
npm run types:check                     -> tanpa error
```

SSR dinonaktifkan di `Tests\TestCase` agar test tidak bergantung pada proses Vite
atau server SSR yang sedang berjalan. Assertion halaman memakai `assertInertia`
terhadap props, bukan teks hasil render klien.

### 6.2 Sebaran Test per Kelas

| Berkas test                                           | Test | Assertion | Cakupan utama                                                   |
| ----------------------------------------------------- | ---: | --------: | --------------------------------------------------------------- |
| `tests/Feature/AdminActionsTest.php`                  |   16 |        53 | Turnamen, verifikasi, pengguna, pengumuman, jadwal, CSV, dasbor |
| `tests/Feature/BracketAndResultTest.php`              |    9 |        30 | Bracket, skor, pemenang, klasemen                               |
| `tests/Feature/DashboardTest.php`                     |    3 |         6 | Pengalihan dasbor per peran                                     |
| `tests/Feature/ExampleTest.php`                       |    1 |         1 | Beranda 200                                                     |
| `tests/Feature/ProfileSettingsTest.php`               |    5 |        14 | Profil dan penghapusan akun                                     |
| `tests/Feature/PublicPagesTest.php`                   |   12 |        28 | Beranda, filter, detail, bracket, klasemen, 404                 |
| `tests/Feature/RoleAccessTest.php`                    |    7 |        18 | Guest, 403 lintas peran, IDOR, eskalasi peran                   |
| `tests/Feature/TeamManagementTest.php`                |   14 |        40 | Tim, roster, logo, validasi                                     |
| `tests/Feature/TeamRegistrationTest.php`              |   11 |        24 | Pendaftaran, kuota, jadwal, riwayat                             |
| `tests/Feature/Auth/AuthenticationTest.php`           |    6 |        13 | Masuk, gagal masuk, keluar, rate limit                          |
| `tests/Feature/Auth/EmailVerificationTest.php`        |    7 |        18 | Verifikasi email                                                |
| `tests/Feature/Auth/PasswordConfirmationTest.php`     |    2 |        10 | Konfirmasi kata sandi                                           |
| `tests/Feature/Auth/PasswordResetTest.php`            |    5 |        10 | Reset kata sandi                                                |
| `tests/Feature/Auth/RegistrationTest.php`             |    4 |         9 | Registrasi, email duplikat, hash sandi                          |
| `tests/Feature/Auth/TwoFactorChallengeTest.php`       |    2 |        10 | Tantangan dua faktor                                            |
| `tests/Feature/Auth/VerificationNotificationTest.php` |    2 |         6 | Notifikasi verifikasi                                           |
| `tests/Feature/Settings/ProfileUpdateTest.php`        |    7 |        30 | Pembaruan profil dari starter kit                               |
| `tests/Feature/Settings/SecurityTest.php`             |    5 |        41 | Kata sandi dan pengaturan keamanan                              |
| `tests/Unit/ExampleTest.php`                          |    1 |         1 | Unit dasar                                                      |

### 6.3 Test Baru pada Tahap Ini

Ditambahkan 9 berkas test modul baru: `PublicPagesTest`, `RoleAccessTest`,
`TeamManagementTest`, `TeamRegistrationTest`, `BracketAndResultTest`,
`AdminActionsTest`, `ProfileSettingsTest`, serta penambahan kasus pada
`Auth/RegistrationTest` dan test yang sudah ada. Test baru menemukan BUG-01
sampai BUG-03 sebagaimana dicatat di bagian 10.

## 7. Matriks Keterlacakan Kebutuhan

### 7.1 Kebutuhan Fungsional

| ID   | Ringkasan                  | Bukti test                                                                      | Status |
| ---- | -------------------------- | ------------------------------------------------------------------------------- | ------ |
| F-01 | Registrasi akun peserta    | `Auth/RegistrationTest`, `RoleAccessTest` (eskalasi peran ditolak)              | Lulus  |
| F-02 | Login dan logout           | `Auth/AuthenticationTest`, `DashboardTest`                                      | Lulus  |
| F-03 | Profil dilihat dan diubah  | `ProfileSettingsTest`, `Settings/ProfileUpdateTest`                             | Lulus  |
| F-04 | Ubah kata sandi            | `Settings/SecurityTest`                                                         | Lulus  |
| F-05 | Notifikasi aktivitas       | `TeamManagementTest` (notifikasi status pendaftaran)                            | Lulus  |
| F-06 | Beranda publik             | `PublicPagesTest`, `ExampleTest`, screenshot `01-beranda.png`                   | Lulus  |
| F-07 | Filter daftar turnamen     | `PublicPagesTest` (kata kunci dan format)                                       | Lulus  |
| F-08 | Detail turnamen            | `PublicPagesTest` (tim disetujui tampil)                                        | Lulus  |
| F-09 | Bracket publik             | `PublicPagesTest` (bracket dan 404 draf)                                        | Lulus  |
| F-10 | Klasemen publik            | `PublicPagesTest`, `BracketAndResultTest` (poin)                                | Lulus  |
| F-11 | Membuat tim                | `TeamManagementTest` (peran berubah jadi kapten)                                | Lulus  |
| F-12 | Mengubah data tim          | `TeamManagementTest` (update, logo lama dihapus, 403 kapten lain)               | Lulus  |
| F-13 | Menambah anggota tim       | `TeamManagementTest` (tambah dan duplikat ID MLBB ditolak)                      | Lulus  |
| F-14 | Mengubah/menghapus anggota | `TeamManagementTest` (ubah, hapus, kapten tidak bisa dihapus)                   | Lulus  |
| F-15 | Mendaftarkan tim           | `TeamRegistrationTest` (happy path dan empat penolakan)                         | Lulus  |
| F-16 | Memantau dan membatalkan   | `TeamRegistrationTest` (batal dan daftar ulang)                                 | Lulus  |
| F-17 | Jadwal peserta             | `TeamRegistrationTest`, screenshot `22-jadwal.png`                              | Lulus  |
| F-18 | Riwayat pertandingan       | `TeamRegistrationTest`, screenshot `23-riwayat.png`                             | Lulus  |
| F-19 | CRUD turnamen              | `AdminActionsTest` (buat, tanggal salah, hapus ditolak)                         | Lulus  |
| F-20 | Verifikasi pendaftaran     | `AdminActionsTest` (setujui, tolak, proses ulang ditolak)                       | Lulus  |
| F-21 | Bracket otomatis           | `BracketAndResultTest` (generate dan penolakan)                                 | Lulus  |
| F-22 | Menyusun jadwal            | `AdminActionsTest` (jadwal di luar rentang ditolak)                             | Lulus  |
| F-23 | Input skor                 | `BracketAndResultTest` (pemenang, seri/negatif/terkunci ditolak)                | Lulus  |
| F-24 | Juara dan tim lolos        | `BracketAndResultTest` (pemenang ke babak berikutnya)                           | Lulus  |
| F-25 | Halaman juara              | `BracketAndResultTest`, `PublicPagesTest` (nama juara tampil)                   | Lulus  |
| F-26 | Pengguna dan peran         | `AdminActionsTest` (ubah peran, self-demote, admin terakhir, kapten)            | Lulus  |
| F-27 | Pengumuman                 | `AdminActionsTest` (buat, turnamen salah), `PublicPagesTest` (draf tersembunyi) | Lulus  |
| F-28 | Dasbor peserta             | `TeamManagementTest` (CTA tanpa tim), `TeamRegistrationTest`                    | Lulus  |
| F-29 | Dasbor administrator       | `AdminActionsTest` (statistik dan 5 label status, 6 label bulan)                | Lulus  |
| F-30 | Laporan dan ekspor CSV     | `AdminActionsTest` (`assertStreamedContent` CSV)                                | Lulus  |

### 7.2 Kebutuhan Non-Fungsional

| ID    | Cara verifikasi                                                                                                                          | Status               |
| ----- | ---------------------------------------------------------------------------------------------------------------------------------------- | -------------------- |
| NF-01 | Waktu respons HTTP lokal: `/` 1680 ms (warm-up), `/turnamen` 377 ms, detail 605 ms, bracket 322 ms; pagination 9–15 item                 | Lulus                |
| NF-02 | Test 403, hash kata sandi, injeksi SQL, skrip ter-escape, unggahan PHP ditolak; CSRF dicek struktural                                    | Lulus dengan catatan |
| NF-03 | UAT-04 dan UAT-05 menyelesaikan alur kapten dalam lima langkah                                                                           | Lulus                |
| NF-04 | Screenshot 375/768/1280 px di Edge headless; Chrome/Firefox belum diuji                                                                  | Lulus dengan catatan |
| NF-05 | Service memvalidasi sebelum menulis ke repositori; pendaftaran gagal tidak menyimpan data separuh (tanpa transaksi SQL)                  | Lulus                |
| NF-06 | `php artisan test` hijau dan `vendor/bin/pint --dirty` bersih                                                                            | Lulus                |
| NF-07 | Label form dan fokus terlihat pada screenshot; audit otomatis belum dilakukan                                                            | Lulus dengan catatan |
| NF-08 | Seluruh UI berbahasa Indonesia; Rupiah dan tanggal `d M Y` tampil di screenshot                                                          | Lulus                |
| NF-09 | `AdminActionsTest` memeriksa `verified_by` dan perubahan status                                                                          | Lulus                |
| NF-10 | Filter repositori dan pagination dikonfirmasi; keunikan `tournament_id+team_id` dan `team_id+mlbb_id` divalidasi di repositori Firestore | Lulus                |

### 7.3 Aturan Bisnis (termasuk test negatif)

| ID    | Aturan                                           | Test negatif                                                                     | Status |
| ----- | ------------------------------------------------ | -------------------------------------------------------------------------------- | ------ |
| BR-01 | Email unik                                       | `RegistrationTest` email duplikat ditolak                                        | Lulus  |
| BR-02 | Satu kapten satu tim                             | `TeamManagementTest` tim kedua ditolak                                           | Lulus  |
| BR-03 | ID MLBB unik per tim                             | `TeamManagementTest` duplikat ditolak                                            | Lulus  |
| BR-04 | Satu tim sekali per turnamen                     | `TeamRegistrationTest` pendaftaran ganda ditolak                                 | Lulus  |
| BR-05 | Pendaftaran hanya saat status dan tanggal dibuka | `TeamRegistrationTest` turnamen selesai dan lewat periode ditolak                | Lulus  |
| BR-06 | Kuota penuh ditolak                              | `TeamRegistrationTest` `max_teams = 1` ditolak                                   | Lulus  |
| BR-07 | Minimal 5 anggota                                | `TeamRegistrationTest` roster 4 ditolak                                          | Lulus  |
| BR-08 | Hanya kapten pemilik                             | `RoleAccessTest` dan `TeamRegistrationTest` 403                                  | Lulus  |
| BR-09 | Status keputusan final                           | `AdminActionsTest` setujui ulang ditolak                                         | Lulus  |
| BR-10 | Bracket minimal 2 tim dan berlangsung            | `BracketAndResultTest` draf/1 tim/bracket ganda ditolak                          | Lulus  |
| BR-11 | Skor non-negatif dan pemenang dari server        | `BracketAndResultTest` skor `-1` ditolak, pemenang dihitung                      | Lulus  |
| BR-12 | Eliminasi tidak boleh seri                       | `BracketAndResultTest` skor 1–1 ditolak                                          | Lulus  |
| BR-13 | Jadwal dalam rentang turnamen                    | `AdminActionsTest` jadwal +1 tahun ditolak                                       | Lulus  |
| BR-14 | Riwayat tidak diubah                             | `AdminActionsTest` hapus turnamen bertanding dan skor turnamen selesai ditolak   | Lulus  |
| BR-15 | Peran hanya admin                                | `RoleAccessTest` eskalasi, `AdminActionsTest` self-demote/admin terakhir ditolak | Lulus  |

## 8. Skenario Black-Box

Status `Lulus` berarti skenario benar-benar dijalankan, baik melalui test otomatis
yang setara maupun melalui permintaan HTTP/screenshot browser nyata.

| ID    | Modul       | Prasyarat                   | Langkah                                              | Hasil diharapkan                         | Hasil aktual                                                               | Status      |
| ----- | ----------- | --------------------------- | ---------------------------------------------------- | ---------------------------------------- | -------------------------------------------------------------------------- | ----------- |
| BB-01 | Publik      | Data seed                   | Buka `/`                                             | 200, statistik dan turnamen tampil       | 200, 1680 ms, screenshot `01-beranda.png`                                  | Lulus       |
| BB-02 | Publik      | 2 turnamen                  | Cari kata kunci unik                                 | Hanya hasil cocok                        | `PublicPagesTest` lolos                                                    | Lulus       |
| BB-03 | Publik      | 2 format berbeda            | Pilih format Round Robin                             | Hanya format itu tampil                  | `PublicPagesTest` lolos                                                    | Lulus       |
| BB-04 | Publik      | Pendaftaran disetujui       | Buka detail turnamen                                 | Nama tim tampil                          | `PublicPagesTest` lolos                                                    | Lulus       |
| BB-05 | Publik      | Turnamen draf               | Buka detail, bracket, klasemen                       | 404 pada ketiganya                       | `PublicPagesTest` lolos                                                    | Lulus       |
| BB-06 | Publik      | Bracket ada                 | Buka halaman bracket                                 | 200 dan babak tampil                     | `PublicPagesTest`, screenshot `04-bracket.png`                             | Lulus       |
| BB-07 | Publik      | Pertandingan selesai        | Buka klasemen                                        | Kolom Main tampil                        | `PublicPagesTest` lolos                                                    | Lulus       |
| BB-08 | Publik      | -                           | Buka slug tidak ada                                  | 404                                      | `PublicPagesTest`, screenshot `08-...png`                                  | Lulus       |
| BB-09 | Responsif   | Layar 375 px                | Buka beranda                                         | Tanpa overflow horizontal                | Screenshot `09-beranda-mobile-375.png`                                     | Lulus       |
| BB-10 | Autentikasi | Akun demo                   | Masuk sebagai admin, kapten, anggota                 | Diarahkan ke dasbor sesuai peran         | `Auth/AuthenticationTest`, `DashboardTest`                                 | Lulus       |
| BB-11 | Autentikasi | Akun ada                    | Masuk dengan sandi salah                             | Tetap tamu                               | `Auth/AuthenticationTest` lolos                                            | Lulus       |
| BB-12 | Autentikasi | Email baru                  | Daftar akun                                          | Akun anggota dibuat                      | `Auth/RegistrationTest` lolos                                              | Lulus       |
| BB-13 | Autentikasi | Email terdaftar             | Daftar memakai email sama                            | Error `email`                            | `Auth/RegistrationTest` lolos                                              | Lulus       |
| BB-14 | Autentikasi | Form registrasi             | Kirim `role=admin`                                   | Peran tetap anggota                      | `RoleAccessTest` lolos                                                     | Lulus       |
| BB-15 | Autentikasi | Sudah masuk                 | Keluar                                               | Kembali ke beranda, sesi berakhir        | `Auth/AuthenticationTest` lolos                                            | Lulus       |
| BB-16 | Keamanan    | Tamu                        | Buka `/dashboard`, `/peserta`, `/admin`, profil      | Redirect ke halaman masuk                | `RoleAccessTest` lolos                                                     | Lulus       |
| BB-17 | Keamanan    | Login admin                 | Buka `/peserta`                                      | 403                                      | `RoleAccessTest` lolos                                                     | Lulus       |
| BB-18 | Keamanan    | Login kapten                | Buka `/admin`                                        | 403                                      | `RoleAccessTest` lolos                                                     | Lulus       |
| BB-19 | Keamanan    | Login anggota               | Kirim pendaftaran turnamen                           | 403                                      | `RoleAccessTest` lolos                                                     | Lulus       |
| BB-20 | Tim         | Akun anggota                | Buat tim pertama                                     | Tim dibuat, peran jadi kapten            | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-21 | Tim         | Kapten punya tim            | Buat tim kedua                                       | Error `name`                             | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-22 | Tim         | Form kosong                 | Kirim tanpa nama/kota                                | Error `name` dan `city`                  | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-23 | Tim         | Logo PNG                    | Unggah logo                                          | Tersimpan di disk publik                 | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-24 | Tim         | Berkas `.php`               | Unggah sebagai logo                                  | Error `logo`, tim tidak dibuat           | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-25 | Tim         | ID MLBB dipakai             | Tambah anggota dengan ID sama                        | Error `mlbb_id`                          | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-26 | Tim         | Roster ada                  | Hapus anggota berperan kapten                        | Ditolak dengan pesan                     | `TeamManagementTest` lolos                                                 | Lulus       |
| BB-27 | Pendaftaran | Tim dan turnamen ada        | Daftar dua kali                                      | Error `tournament_id`                    | `TeamRegistrationTest` lolos                                               | Lulus       |
| BB-28 | Pendaftaran | `max_teams = 1` penuh       | Daftar tim lain                                      | Ditolak                                  | `TeamRegistrationTest` lolos                                               | Lulus       |
| BB-29 | Pendaftaran | Roster 4 orang              | Daftar turnamen                                      | Ditolak                                  | `TeamRegistrationTest` lolos                                               | Lulus       |
| BB-30 | Pendaftaran | Pendaftaran menunggu        | Batalkan lalu daftar lagi                            | Berhasil daftar ulang                    | `TeamRegistrationTest` lolos                                               | Lulus       |
| BB-31 | Admin       | Login admin                 | Buat turnamen dengan tanggal akhir sebelum mulai     | Error `end_date`                         | `AdminActionsTest` lolos                                                   | Lulus       |
| BB-32 | Admin       | Pendaftaran menunggu        | Setujui, tolak, lalu setujui lagi                    | Proses ulang ditolak                     | `AdminActionsTest` lolos                                                   | Lulus       |
| BB-33 | Admin       | Turnamen berlangsung        | Bracket dengan 1 tim, lalu generate dua kali         | Error `bracket`                          | `BracketAndResultTest` lolos                                               | Lulus       |
| BB-34 | Admin       | Pertandingan terjadwal      | Input `-1`, seri, lalu skor setelah turnamen selesai | Semua ditolak                            | `BracketAndResultTest` lolos                                               | Lulus       |
| BB-35 | Admin       | Turnamen berlangsung        | Jadwalkan +1 tahun                                   | Error `scheduled_at`                     | `AdminActionsTest` lolos                                                   | Lulus       |
| BB-36 | Admin       | Turnamen punya pertandingan | Hapus turnamen                                       | Ditolak, data tetap                      | `AdminActionsTest` lolos                                                   | Lulus       |
| BB-37 | Admin       | Satu admin                  | Turunkan peran sendiri, hapus akun sendiri           | Keduanya ditolak                         | `AdminActionsTest` lolos                                                   | Lulus       |
| BB-38 | Admin       | Klasemen tersedia           | Unduh CSV                                            | 200, header CSV, nama berkas sesuai slug | `AdminActionsTest` lolos                                                   | Lulus       |
| BB-39 | Profil      | Email orang lain            | Ubah email profil ke email itu                       | Error `email`                            | `ProfileSettingsTest` lolos                                                | Lulus       |
| BB-40 | Keamanan    | Form POST                   | Kirim tanpa token CSRF                               | Ditolak 419                              | Tidak diuji otomatis: harness test melewati CSRF; perlu uji manual browser | Tidak diuji |

## 9. Skenario UAT

| ID     | Peran         | Skenario                                               | Hasil diharapkan                                    | Status |
| ------ | ------------- | ------------------------------------------------------ | --------------------------------------------------- | ------ |
| UAT-01 | Pengunjung    | Membuka beranda lalu mencari turnamen                  | Turnamen dan statistik tampil                       | Lulus  |
| UAT-02 | Pengunjung    | Melihat detail, bracket, dan klasemen tanpa masuk      | Ketiganya terbuka                                   | Lulus  |
| UAT-03 | Pengunjung    | Mendaftar sebagai anggota                              | Akun dibuat dan diarahkan ke dasbor peserta         | Lulus  |
| UAT-04 | Kapten        | Membuat tim, menambah 4 anggota                        | Tim berubah menjadi kapten dan roster 5 orang       | Lulus  |
| UAT-05 | Kapten        | Mendaftarkan tim ke turnamen yang dibuka               | Status `Menunggu` tampil di notifikasi              | Lulus  |
| UAT-06 | Kapten        | Membatalkan pendaftaran lalu mendaftar ulang           | Pendaftaran baru dibuat                             | Lulus  |
| UAT-07 | Anggota       | Membuka jadwal, riwayat, dan notifikasi tim            | Data tim tampil, screenshot `25-jadwal-anggota.png` | Lulus  |
| UAT-08 | Administrator | Membuat turnamen baru dengan slug otomatis             | Turnamen tampil di daftar                           | Lulus  |
| UAT-09 | Administrator | Menyetujui satu pendaftaran dan menolak satu lainnya   | Status berubah dan verifikator tercatat             | Lulus  |
| UAT-10 | Administrator | Mengubah status ke Berlangsung lalu membuat bracket    | Pertandingan babak pertama dibuat                   | Lulus  |
| UAT-11 | Administrator | Menentukan jadwal, menginput skor final, melihat juara | Pemenang tampil dan turnamen menjadi Selesai        | Lulus  |
| UAT-12 | Administrator | Membuka laporan dan mengunduh CSV                      | Berkas CSV terunduh                                 | Lulus  |
| UAT-13 | Semua peran   | Mengubah profil dan kata sandi                         | Perubahan tersimpan, sandi lama ditolak             | Lulus  |
| UAT-14 | Semua peran   | Mencoba masuk ke area peran lain                       | 403 untuk area yang tidak diizinkan                 | Lulus  |

## 10. Catatan Cacat dan Batasan

| ID     | Severity | Modul    | Deskripsi                                                                                                                              | Status                   | Perbaikan                                                                                       |
| ------ | -------- | -------- | -------------------------------------------------------------------------------------------------------------------------------------- | ------------------------ | ----------------------------------------------------------------------------------------------- |
| BUG-01 | Tinggi   | Tim      | `TeamController::edit`/`update` memanggil `authorize()` tanpa trait, menghasilkan 500 alih-alih 403                                    | Diperbaiki               | `AuthorizesRequests` ditambahkan ke `app/Http/Controllers/Controller.php`; test 403 ditambahkan |
| BUG-02 | Kritis   | Peran    | `update(['role' => ...])` dibuang karena `role` tidak termasuk atribut yang dapat diisi; promosi kapten dan ubah peran tidak tersimpan | Diperbaiki               | `forceFill()->save()` di `TeamService` dan `Admin\UserController`; test peran ditambahkan       |
| BUG-03 | Sedang   | Seeder   | Seeder membuat pendaftaran ganda sehingga `migrate:fresh --seed` gagal                                                                 | Diperbaiki               | Seeder menjaga keunikan pasangan turnamen+tim; seed ulang berhasil                              |
| BUG-04 | Rendah   | Tooling  | Konsol browser mencatat kegagalan memuat modul Herd Studio dan 404 aset internal Herd, bukan aset aplikasi                             | Dibiarkan dengan catatan | Berasal dari injeksi Herd Studio; tidak memengaruhi halaman aplikasi                            |
| BUG-05 | Rendah   | Performa | Permintaan pertama ke `/` memakan 1680 ms karena pemanasan Vite dev                                                                    | Diperbaiki secara alami  | Permintaan berikutnya 322–605 ms; produksi memakai aset build statis                            |

Tidak ada cacat kritis atau tinggi yang terbuka.

## 11. Kesimpulan dan Rekomendasi

### 11.1 Kesimpulan

Aplikasi memenuhi seluruh F-01–F-30, NF-01–NF-10, dan BR-01–BR-15 yang dapat
diuji otomatis. Suite 119 test hijau menjadi pengaman regresi. Tiga cacat nyata
ditemukan dan diperbaiki, termasuk satu cacat kritis pada perubahan peran yang
tanpa pengujian akan terlihat “berhasil” dari sisi UI tetapi tidak tersimpan.

### 11.2 Rekomendasi

1. Tambahkan uji CSRF manual di browser sebelum produksi, karena harness Pest
   melewati pemeriksaan CSRF secara bawaan.
2. Jalankan uji lintas peramban (Chrome dan Firefox) serta audit aksesibilitas
   otomatis sebelum rilis publik.
3. Uji konkurensi persetujuan pendaftaran pada lingkungan Firestore untuk
   memastikan pemeriksaan kuota di service tetap konsisten tanpa transaksi SQL.
4. Lengkapi bracket ganda dan fase grup jika kebutuhan berkembang.

## 12. Lampiran

### 12.1 Bukti Tangkapan Layar

25 screenshot asli tersimpan di
[`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/). Laporan konsol
browser ada di
[`konsol-browser.txt`](../03_Desain_UI_UX/Screenshot/konsol-browser.txt) dengan
tiga entri dari injeksi Herd Studio: peringatan modul Herd AI, satu 404 sumber
daya internal Herd, dan satu exception tak tertangani. Ketiganya bukan galat
aplikasi.

### 12.2 Berkas Test

Lihat daftar lengkap pada bagian 6.2. Test modul baru berada di
`tests/Feature/PublicPagesTest.php`, `RoleAccessTest.php`,
`TeamManagementTest.php`, `TeamRegistrationTest.php`,
`BracketAndResultTest.php`, `AdminActionsTest.php`, dan
`ProfileSettingsTest.php`.

### 12.3 Perintah Reproduksi

```bash
php artisan test --compact
php artisan test --compact tests/Feature/AdminActionsTest.php
vendor/bin/pint --dirty --format agent
npm run build
php artisan db:seed --no-interaction
```

Data seed ditulis ke Firestore; test sendiri memakai `InMemoryRepository` dan
tidak memerlukan migrasi SQL maupun kredensial Firebase.

## 13. Verifikasi Migrasi Firestore

Pada 26 Nov 2026 seluruh suite dijalankan ulang setelah Firestore menjadi
satu-satunya basis data domain. Baseline terverifikasi yang dipakai untuk
dokumentasi ini:

```text
php artisan test --compact                  -> 119 lulus, 407 assertion, 11.066 ms (11,066 detik)
php artisan test --compact --bail           -> 119 lulus, 407 assertion, 11.610 ms (11,610 detik)
vendor/bin/pint --dirty --format agent      -> lulus
npm run types:check                         -> tanpa error TypeScript
npm run build                               -> berhasil, build klien 7,50 s
npm run build:ssr                           -> berhasil, klien 7,08 s dan SSR 4,97 s
```

Perubahan yang diverifikasi: model tetap turun dari Eloquent melalui
`FirestoreModel`; `FirestoreQueryBuilder` dan `FirestoreBelongsToMany` memakai
`DataRepository`; test menggunakan `InMemoryRepository` dan tidak menyentuh SQL;
helper `assertDatabase*` membaca koleksi fake; `DB::transaction` dan
`lockForUpdate` sudah dihapus dari service. Autentikasi Fortify tetap aktif
termasuk 2FA, verifikasi email, dan reset kata sandi memakai _cache_; passkeys
dinonaktifkan karena `PasskeyUser` memerlukan relasi Eloquent `HasMany`. Tidak
ada verifikasi produksi menyeluruh atau uji peramban nyata yang ditambahkan pada
pembaruan ini; URL publik dicatat terpisah di dokumen 06 dan 07.

Pemeriksaan langsung ke proyek Firestore memakai `php artisan tinker` juga
dilakukan: satu dokumen sementara di koleksi `smoke_tests` berhasil dibuat,
dibaca, diperbarui, dan dihapus dengan `id` numerik yang terjaga. Seeder
Firestore menghasilkan 10 pengguna, 8 tim, 40 anggota tim, 5 turnamen,
21 pendaftaran, 10 pertandingan, dan 3 pengumuman; ketiga akun demo
(`admin@`, `kapten@`, `anggota@battlearena.test`) valid dengan kata sandi
`password` melalui `FirestoreUserProvider`.

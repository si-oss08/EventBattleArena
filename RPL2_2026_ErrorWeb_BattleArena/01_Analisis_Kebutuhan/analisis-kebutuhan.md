# Analisis Kebutuhan Sistem BattleArena

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang Berbasis Web**

| Atribut        | Keterangan                                                                                                                               |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| Proyek         | BattleArena                                                                                                                              |
| Kelompok       | ErrorWeb - Kelas 5.2                                                                                                                     |
| Penyusun       | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                                 |
| Dosen Pengampu | Zikrul Khalid                                                                                                                            |
| Versi dokumen  | 1.1                                                                                                                                      |
| Tanggal        | 26 November 2026                                                                                                                         |
| Status         | Final                                                                                                                                    |
| Referensi      | `../02_Rancangan_Sistem/rancangan-sistem.md`, `../02_Rancangan_Sistem/diagram-mermaid.md`, `../05_Pengujian_Sistem/laporan-pengujian.md` |

> **Catatan pembaruan 26 Nov 2026:** dokumen ini mempertahankan ID F-xx, NF-xx,
> dan BR-xx serta isi analisis aslinya. Penyebutan migrasi, _foreign key_,
> _unique index_, dan transaksi di bawah adalah rancangan awal; setelah migrasi
> Firestore, aturan tersebut ditegakkan oleh service dan lapisan repositori,
> bukan oleh skema SQL. Firestore adalah satu-satunya basis data domain.

## 1. Pendahuluan

### 1.1 Latar Belakang

Komunitas Mobile Legends: Bang Bang (MLBB) di Indonesia rutin menggelar
turnamen mulai dari skala sekolah, kampus, komunitas, hingga ekosistem
penyelenggara profesional. Pada praktiknya, panitia masih mengandalkan grup
chat, formulir seadanya, dan spreadsheet untuk menerima pendaftaran tim,
memverifikasi roster, menyusun bracket, dan membagikan hasil pertandingan.
Akibatnya panitia kesulitan menjawab pertanyaan berulang dari peserta,
sementara pemain tidak punya satu tempat tepercaya untuk melihat jadwal,
bracket, dan klasemen.

BattleArena menyatukan seluruh proses tersebut dalam satu aplikasi web:
katalog turnamen publik, pendaftaran tim oleh kapten, pengelolaan roster,
verifikasi panitia, bracket otomatis, jadwal, input skor, klasemen, hingga
laporan. Aplikasi dirancang sebagai monolit Laravel dengan antarmuka Bahasa
Indonesia dan dapat diakses dari peramban desktop maupun ponsel.

### 1.2 Identifikasi Masalah

|  No | Masalah                                                         | Dampak                                                        | Kebutuhan terkait |
| --: | --------------------------------------------------------------- | ------------------------------------------------------------- | ----------------- |
|   1 | Pendaftaran tim tersebar di chat dan spreadsheet                | Data ganda, peserta terlewat, rekap memakan waktu             | F-15, F-16, F-20  |
|   2 | Panitia tidak punya daftar roster yang tervalidasi              | Pemain ganda, ID MLBB salah, sengketa saat pertandingan       | F-13, F-14, BR-03 |
|   3 | Bracket dan jadwal disusun manual di kertas atau gambar         | Salah pasangan, jadwal bentrok, revisi berulang               | F-21, F-22, F-24  |
|   4 | Hasil pertandingan diumumkan lewat pesan yang mudah tenggelam   | Peserta tidak tahu hasil terbaru dan jadwal berikutnya        | F-17, F-18, F-23  |
|   5 | Klasemen dihitung manual dari beberapa sumber                   | Angka tidak konsisten dan memicu protes                       | F-10, F-24, F-29  |
|   6 | Status verifikasi tim tidak transparan                          | Kapten berulang kali bertanya dan panitia kewalahan           | F-16, F-20        |
|   7 | Informasi turnamen tersebar di poster dan unggahan media sosial | Calon peserta sulit membandingkan format, jadwal, dan hadiah  | F-06, F-07, F-08  |
|   8 | Rekap akhir turnamen dibuat ulang setelah acara                 | Laporan lambat, data juara dan statistik tidak terdokumentasi | F-25, F-29        |

### 1.3 Tujuan

1. Menyediakan satu katalog turnamen publik yang dapat difilter berdasarkan
   kata kunci, format, dan status dalam waktu kurang dari satu menit.
2. Memungkinkan kapten membuat tim, mengelola roster, dan mendaftarkan tim
   ke turnamen dalam alur maksimal lima langkah.
3. Memungkinkan administrator memverifikasi pendaftaran dan menghasilkan
   bracket turnamen secara otomatis dari tim yang disetujui.
4. Menyajikan jadwal, hasil, bracket, dan klasemen yang konsisten bagi seluruh
   peran tanpa perhitungan manual.
5. Menyediakan dasbor statistik dan laporan turnamen yang dapat diekspor
   sebagai CSV untuk kebutuhan dokumentasi panitia.

### 1.4 Manfaat

| Aktor         | Manfaat                                                                      |
| ------------- | ---------------------------------------------------------------------------- |
| Pengunjung    | Melihat turnamen, bracket, hasil, dan klasemen tanpa perlu akun              |
| Kapten Tim    | Mengelola tim dan roster serta mendaftar turnamen secara mandiri             |
| Anggota Tim   | Memantau jadwal, hasil, dan status timnya                                    |
| Administrator | Mengelola turnamen, verifikasi, bracket, skor, dan laporan dalam satu tempat |
| Penyelenggara | Data peserta dan hasil turnamen terdokumentasi dan mudah diaudit             |

### 1.5 Ruang Lingkup

| Termasuk                                                               | Tidak termasuk                                              |
| ---------------------------------------------------------------------- | ----------------------------------------------------------- |
| Registrasi, login, logout, profil, ubah kata sandi                     | Login sosial (Google/Discord) dan verifikasi KTP            |
| Katalog turnamen, detail, bracket, klasemen, pengumuman                | Pembayaran biaya pendaftaran dan payment gateway            |
| CRUD tim, roster MLBB, logo tim, pendaftaran turnamen                  | Aplikasi mobile native dan notifikasi push                  |
| Verifikasi pendaftaran, bracket otomatis, jadwal, input skor, pemenang | Streaming pertandingan dan integrasi API Moonton            |
| Dasbor statistik, grafik Chart.js, laporan CSV                         | Email transaksional dan WhatsApp gateway                    |
| Tiga peran terautentikasi + pengunjung publik                          | Mode multi-penyelenggara dengan isolasi data per organisasi |

### 1.6 Gambaran Umum Sistem

BattleArena adalah aplikasi web monolitik berbasis Laravel 13, Inertia.js,
Vue 3, dan Tailwind CSS 4. Halaman publik dirender sebagai SPA Inertia dengan
dukungan server-side routing dan autentikasi sesi Laravel Fortify. Data domain
disimpan di Firebase Firestore yang diakses hanya dari server melalui Admin SDK
`kreait/laravel-firebase`; peramban tidak mengakses Firebase langsung. Grafik
dasbor memakai Chart.js. Seluruh antarmuka berbahasa Indonesia, mata uang
Rupiah, dan zona waktu Asia/Jakarta.

### 1.7 Pernyataan Kebutuhan (SRS)

| Jenis                         | Jumlah | Rentang ID    |
| ----------------------------- | -----: | ------------- |
| Kebutuhan fungsional (F)      |     30 | F-01 - F-30   |
| Kebutuhan non-fungsional (NF) |     10 | NF-01 - NF-10 |
| Aturan bisnis (BR)            |     15 | BR-01 - BR-15 |

## 2. Aktor dan Hak Akses

| Aktor         | Deskripsi                                          | Hak akses utama                                                                                         |
| ------------- | -------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| Pengunjung    | Pengguna belum login yang mengakses halaman publik | Beranda, daftar/detail turnamen, bracket, klasemen, login, registrasi                                   |
| Anggota Tim   | Akun peserta yang tergabung dalam roster tim       | Dasbor peserta, melihat data timnya, jadwal, riwayat, notifikasi, profil                                |
| Kapten Tim    | Akun peserta pemilik tim                           | Semua hak anggota, ditambah CRUD tim, kelola roster, daftar/batalkan pendaftaran                        |
| Administrator | Pengelola platform                                 | Dasbor admin, CRUD turnamen, verifikasi, bracket, jadwal, skor, pemenang, pengguna, pengumuman, laporan |

Pembatasan diterapkan berlapis:

1. Middleware `auth` melindungi seluruh area terautentikasi.
2. Middleware `role` memisahkan area `admin` dan `peserta`.
3. Policy memeriksa kepemilikan tim dan pendaftaran.
4. Form Request memvalidasi seluruh input tulis.
5. Kunci bisnis (email, slug, kapten, ID MLBB, pasangan turnamen+tim) dijaga
   oleh validasi Form Request dan service melalui repositori Firestore.

## 3. Kebutuhan Fungsional

### 3.1 Autentikasi, Profil, dan Notifikasi

| ID   | Kebutuhan                      | Aktor       | Deskripsi                                                            | Kriteria penerimaan                                                      |
| ---- | ------------------------------ | ----------- | -------------------------------------------------------------------- | ------------------------------------------------------------------------ |
| F-01 | Registrasi akun peserta        | Pengunjung  | Membuat akun dengan nama, email, dan kata sandi; peran awal anggota. | Akun dibuat dengan peran `anggota`; peran tidak dapat dipilih dari form. |
| F-02 | Login dan logout               | Semua peran | Masuk dengan email/kata sandi dan keluar dari sesi.                  | Login valid diarahkan ke dasbor sesuai peran; logout mengakhiri sesi.    |
| F-03 | Melihat dan memperbarui profil | Semua peran | Mengubah nama dan email akun.                                        | Perubahan tersimpan; email duplikat ditolak dengan pesan validasi.       |
| F-04 | Mengubah kata sandi            | Semua peran | Mengganti kata sandi lama dengan kata sandi baru.                    | Kata sandi baru ter-hash; kata sandi lama salah ditolak.                 |
| F-05 | Melihat notifikasi aktivitas   | Peserta     | Melihat ringkasan status pendaftaran dan pertandingan terdekat.      | Daftar notifikasi memuat status terbaru dan tautan ke halaman terkait.   |

### 3.2 Katalog Turnamen Publik

| ID   | Kebutuhan                     | Aktor      | Deskripsi                                                                       | Kriteria penerimaan                                                          |
| ---- | ----------------------------- | ---------- | ------------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| F-06 | Beranda publik                | Pengunjung | Menampilkan turnamen terbaru, sedang berlangsung, pengumuman, dan statistik.    | Beranda menampilkan minimal satu bagian untuk tiap jenis data yang tersedia. |
| F-07 | Daftar turnamen dengan filter | Pengunjung | Mencari turnamen berdasarkan kata kunci, format, dan status.                    | Hasil filter sesuai input; pagination mempertahankan query.                  |
| F-08 | Detail turnamen               | Pengunjung | Menampilkan deskripsi, format, tanggal, hadiah, kuota, tim peserta, pengumuman. | Halaman memuat data turnamen dan daftar tim disetujui.                       |
| F-09 | Melihat bracket turnamen      | Pengunjung | Menampilkan bracket per babak beserta skor dan pemenang.                        | Bracket tampil per babak; turnamen tanpa bracket menampilkan empty state.    |
| F-10 | Melihat klasemen turnamen     | Pengunjung | Menampilkan klasemen tim dari pertandingan selesai.                             | Klasemen diurutkan berdasarkan poin, selisih skor, lalu nama tim.            |

### 3.3 Tim, Roster, dan Pendaftaran

| ID   | Kebutuhan                          | Aktor   | Deskripsi                                                                 | Kriteria penerimaan                                                                   |
| ---- | ---------------------------------- | ------- | ------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- |
| F-11 | Membuat tim                        | Kapten  | Membuat satu tim dengan nama, kota, deskripsi, dan logo opsional.         | Tim dibuat; pembuat otomatis menjadi kapten dan perannya berubah menjadi `kapten`.    |
| F-12 | Mengubah data tim                  | Kapten  | Memperbarui nama, kota, deskripsi, dan logo tim miliknya.                 | Kapten lain mendapat 403; logo lama diganti dan file lama dihapus.                    |
| F-13 | Menambah anggota tim               | Kapten  | Menambah pemain utama atau cadangan dengan nama, nickname, dan ID MLBB.   | Anggota tersimpan; ID MLBB duplikat dalam tim ditolak.                                |
| F-14 | Mengubah dan menghapus anggota tim | Kapten  | Memperbarui data anggota atau mengeluarkannya dari roster.                | Perubahan hanya untuk tim miliknya; kapten tidak dapat menghapus dirinya dari roster. |
| F-15 | Mendaftarkan tim ke turnamen       | Kapten  | Memilih turnamen yang membuka pendaftaran dan mengirim pendaftaran.       | Pendaftaran berstatus `Menunggu`; duplikasi, kuota penuh, dan roster kurang ditolak.  |
| F-16 | Memantau status pendaftaran        | Peserta | Melihat status pendaftaran tim dan membatalkan pendaftaran yang menunggu. | Status tampil; pembatalan mengubah data menjadi terhapus dan slot kembali tersedia.   |
| F-17 | Melihat jadwal pertandingan        | Peserta | Melihat jadwal pertandingan timnya yang akan datang.                      | Daftar memuat lawan, babak, waktu, dan status pertandingan.                           |
| F-18 | Melihat riwayat pertandingan       | Peserta | Melihat pertandingan selesai beserta skor dan hasil.                      | Riwayat diurutkan dari pertandingan terbaru; menampilkan menang/kalah.                |

### 3.4 Verifikasi dan Pengelolaan Turnamen

| ID   | Kebutuhan                         | Aktor         | Deskripsi                                                                   | Kriteria penerimaan                                                                      |
| ---- | --------------------------------- | ------------- | --------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| F-19 | CRUD turnamen                     | Administrator | Membuat, mengubah, dan menghapus turnamen dengan format dan status.         | Validasi tanggal dan kuota berjalan; turnamen dengan pertandingan tidak dapat dihapus.   |
| F-20 | Verifikasi pendaftaran tim        | Administrator | Menyetujui atau menolak pendaftaran dengan catatan.                         | Status berubah dari `Menunggu` ke `Disetujui`/`Ditolak`; slot diperiksa saat menyetujui. |
| F-21 | Membuat bracket otomatis          | Administrator | Menghasilkan bracket dari tim disetujui sesuai format turnamen.             | Bracket dibuat minimal dari dua tim; turnamen tanpa cukup tim ditolak.                   |
| F-22 | Menyusun jadwal pertandingan      | Administrator | Menentukan waktu pertandingan dalam rentang tanggal turnamen.               | Jadwal di luar rentang ditolak dengan pesan validasi.                                    |
| F-23 | Menginput skor pertandingan       | Administrator | Mengisi skor kedua tim dan menandai pertandingan selesai.                   | Skor bilangan bulat non-negatif; pemenang dihitung server, bukan input manual.           |
| F-24 | Menentukan pemenang dan tim lolos | Sistem        | Menentukan pemenang dari skor dan memajukan pemenang ke babak berikutnya.   | Pemenang tersimpan; tim kalah tidak muncul di babak berikutnya.                          |
| F-25 | Melihat dan menetapkan juara      | Administrator | Melihat juara turnamen setelah pertandingan final selesai.                  | Juara ditampilkan di halaman turnamen dan laporan setelah final selesai.                 |
| F-26 | Mengelola pengguna dan peran      | Administrator | Melihat daftar pengguna dan mengubah peran yang diizinkan.                  | Peran berubah; admin tidak dapat menghapus akunnya sendiri.                              |
| F-27 | Mengelola pengumuman              | Administrator | Membuat dan mengubah pengumuman yang tampil di beranda dan detail turnamen. | Pengumuman terbit tampil publik; pengumuman draf tidak tampil.                           |

### 3.5 Dasbor dan Laporan

| ID   | Kebutuhan              | Aktor         | Deskripsi                                                                   | Kriteria penerimaan                                                          |
| ---- | ---------------------- | ------------- | --------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| F-28 | Dasbor peserta         | Peserta       | Menampilkan statistik tim, status pendaftaran, dan pertandingan berikutnya. | Dasbor memuat data tim pengguna; pengguna tanpa tim melihat CTA membuat tim. |
| F-29 | Dasbor administrator   | Administrator | Menampilkan statistik global dan grafik perkembangan turnamen.              | Angka sesuai basis data; grafik Chart.js tampil dan memiliki empty state.    |
| F-30 | Laporan dan export CSV | Administrator | Melihat rekap turnamen dan mengunduh CSV peserta/klasemen.                  | CSV dapat diunduh dan berisi data turnamen terpilih.                         |

## 4. Kebutuhan Non-Fungsional

| ID    | Kategori        | Kebutuhan                                                                                                     | Cara verifikasi                                                   |
| ----- | --------------- | ------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| NF-01 | Performa        | Halaman publik merespons di bawah 2 detik pada data demo; daftar memakai pagination.                          | Ukur waktu respons dan periksa jumlah query pada test.            |
| NF-02 | Keamanan        | Kata sandi ter-hash, CSRF aktif, RBAC berlapis, validasi, dan otorisasi kepemilikan.                          | Test 403, inspeksi hash, uji form tanpa token.                    |
| NF-03 | Usability       | Alur inti pendaftaran tim selesai maksimal lima langkah dengan pesan jelas.                                   | UAT kapten dan hitung langkah.                                    |
| NF-04 | Kompatibilitas  | Berjalan di Chrome, Firefox, dan Edge terbaru; responsif 375-1280 px.                                         | Screenshot pada 375/768/1280 dan uji lintas peramban.             |
| NF-05 | Reliabilitas    | Operasi multi-koleksi divalidasi penuh di service sebelum menulis; kegagalan tidak meninggalkan data separuh. | Test penolakan pendaftaran dan verifikasi tanpa data separuh.     |
| NF-06 | Maintainability | Struktur MVC + service, test otomatis, dan Pint bersih.                                                       | `php artisan test`, `vendor/bin/pint --dirty`.                    |
| NF-07 | Aksesibilitas   | Kontras AA, label form, focus ring, navigasi keyboard, target sentuh 44 px.                                   | Audit manual dan screenshot fokus.                                |
| NF-08 | Lokalisasi      | Antarmuka Bahasa Indonesia, Rupiah tanpa desimal, tanggal `d M Y`, zona Asia/Jakarta.                         | Inspeksi halaman dan data seed.                                   |
| NF-09 | Auditabilitas   | Pendaftaran menyimpan verifikator dan waktu verifikasi.                                                       | Periksa kolom `verified_by` dan `verified_at` setelah aksi admin. |
| NF-10 | Skalabilitas    | Query Firestore difilter di repositori dan halaman daftar memakai pagination.                                 | Inspeksi query repositori dan jumlah data per halaman.            |

## 5. Aturan Bisnis

| ID    | Aturan                                                                                                                                | Alasan                                                 | Modul penegak                                  |
| ----- | ------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------ | ---------------------------------------------- |
| BR-01 | Email akun unik.                                                                                                                      | Mencegah akun ganda.                                   | Validasi repositori, Form Request              |
| BR-02 | Satu kapten hanya boleh memiliki satu tim.                                                                                            | Menjaga kepemilikan dan kejelasan data.                | Form Request, validasi repositori `captain_id` |
| BR-03 | ID MLBB unik dalam satu tim.                                                                                                          | Mencegah pemain ganda dalam roster.                    | Validasi repositori `team_id + mlbb_id`        |
| BR-04 | Satu tim hanya boleh memiliki satu pendaftaran pada turnamen yang sama.                                                               | Mencegah pendaftaran ganda.                            | Validasi repositori `tournament_id + team_id`  |
| BR-05 | Pendaftaran hanya dibuka saat status turnamen `Pendaftaran` dan tanggal berada dalam rentang pendaftaran.                             | Menjaga urutan operasional turnamen.                   | Form Request, service pendaftaran              |
| BR-06 | Pendaftaran ditolak jika jumlah tim disetujui sudah mencapai kuota.                                                                   | Menjaga kapasitas turnamen.                            | Service verifikasi (tanpa transaksi SQL)       |
| BR-07 | Tim harus memiliki minimal 5 anggota (termasuk kapten) untuk mendaftar.                                                               | Menjamin komposisi pertandingan MLBB.                  | Form Request, service pendaftaran              |
| BR-08 | Hanya kapten pemilik tim yang boleh mengubah tim, roster, dan pendaftaran.                                                            | Mencegah IDOR dan perubahan oleh pihak lain.           | Policy, middleware peran                       |
| BR-09 | Status pendaftaran hanya berpindah dari `Menunggu` ke `Disetujui` atau `Ditolak`; keputusan bersifat final.                           | Menjaga konsistensi status dan audit.                  | Enum, service, policy                          |
| BR-10 | Bracket hanya dibuat jika minimal dua tim disetujui dan turnamen berstatus `Berlangsung`.                                             | Menjamin bracket bermakna.                             | Controller bracket, validasi                   |
| BR-11 | Skor hanya diinput administrator, bilangan bulat non-negatif; pemenang dihitung dari skor.                                            | Mencegah manipulasi hasil oleh peserta.                | Form Request, service pertandingan             |
| BR-12 | Pertandingan eliminasi tidak boleh berakhir seri.                                                                                     | Format eliminasi membutuhkan pemenang.                 | Form Request skor                              |
| BR-13 | Jadwal pertandingan harus berada dalam rentang tanggal turnamen.                                                                      | Menjaga kalender turnamen.                             | Form Request jadwal                            |
| BR-14 | Turnamen `Selesai` tidak dapat diubah bracket atau skornya; turnamen/tim dengan pertandingan tidak dapat dihapus.                     | Menjaga integritas riwayat.                            | Policy, controller, validasi service           |
| BR-15 | Peran hanya dapat diubah administrator; pengguna tidak dapat menaikkan peran sendiri dan admin tidak dapat menghapus akunnya sendiri. | Mencegah eskalasi hak akses dan kehilangan akun admin. | Form Request, controller pengguna, policy      |

## 6. Entitas Data dan Relasi

| Entitas        | Fungsi                               | Atribut kunci                                                     | Relasi dan kardinalitas                                                        | Kunci unik                    |
| -------------- | ------------------------------------ | ----------------------------------------------------------------- | ------------------------------------------------------------------------------ | ----------------------------- |
| `User`         | Akun dan peran pengguna              | name, email, password, role                                       | 1 User kapten → 0..1 Team; 1 User → 0..1 TeamMember                            | email                         |
| `Team`         | Tim peserta turnamen                 | name, slug, city, description, logo_path, captain_id              | 1 Team → 1 kapten (User); 1 Team → 1..n TeamMember; 1 Team → 0..n Registration | slug, captain_id              |
| `TeamMember`   | Anggota roster MLBB                  | name, nickname, mlbb_id, role                                     | n TeamMember → 1 Team; 0..1 TeamMember → 1 User                                | team_id + mlbb_id             |
| `Tournament`   | Turnamen yang diselenggarakan        | name, slug, format, status, dates, max_teams, prize_pool, rules   | 1 Tournament → 0..n Registration; 1 Tournament → 0..n Match; 0..n Announcement | slug                          |
| `Registration` | Pendaftaran tim pada turnamen        | status, note, verified_by, verified_at                            | n Registration → 1 Tournament; n Registration → 1 Team                         | tournament_id + team_id       |
| `Match`        | Pertandingan pada bracket/jadwal     | round, match_number, scores, status, scheduled_at, winner_team_id | n Match → 1 Tournament; 1 Match → 0..2 Team                                    | tournament_id + round + nomor |
| `Announcement` | Pengumuman umum atau khusus turnamen | title, body, published_at, tournament_id                          | 0..1 Announcement → 1 Tournament                                               | -                             |

Kolom **Kunci unik** di atas adalah kunci bisnis; pada Firestore kunci tersebut
dijaga oleh service dan repositori, bukan oleh constraint skema SQL. Field `id`
numerik tetap disimpan pada dokumen agar komponen Vue/TypeScript tidak berubah.

## 7. Alur Proses Utama

### 7.1 Registrasi, Login, dan Pengalihan Peran

1. Pengunjung membuka **Daftar** dan mengisi nama, email, serta kata sandi.
2. Sistem membuat akun dengan peran `anggota` dan langsung mengautentikasi.
3. Pengguna diarahkan ke dasbor peserta; karena belum punya tim, tampil CTA
   **Buat Tim**.
4. Login berikutnya memakai email dan kata sandi. Sistem memeriksa kredensial
   dan regenerasi sesi.
5. Administrator diarahkan ke dasbor admin; kapten dan anggota ke dasbor peserta.
6. **Gagal:** kredensial salah menampilkan pesan umum tanpa membocorkan apakah
   email terdaftar; email duplikat pada registrasi ditolak dengan pesan validasi.

### 7.2 Kapten Membuat Tim, Roster, dan Mendaftar Turnamen

1. Kapten membuka **Buat Tim**, mengisi nama, kota, deskripsi, dan logo.
2. Sistem membuat tim, menetapkan kapten sebagai pemilik, dan menaikkan peran
   akun menjadi `kapten` dalam satu alur service.
3. Kapten menambah minimal empat anggota lain melalui **Kelola Anggota**.
4. Kapten membuka **Daftar Turnamen**, memilih turnamen berstatus `Pendaftaran`,
   lalu mengirim pendaftaran tim.
5. Sistem memeriksa status turnamen, rentang tanggal, duplikasi, kuota, dan
   jumlah anggota; pendaftaran tersimpan sebagai `Menunggu`.
6. Kapten memantau status pada **Pendaftaran Saya**.
7. **Gagal:** kuota penuh, turnamen ditutup, tim sudah terdaftar, roster kurang,
   atau ID MLBB duplikat menghasilkan pesan validasi tanpa menyimpan data.

### 7.3 Administrator Memverifikasi dan Menjalankan Turnamen

1. Administrator membuka **Verifikasi Pendaftaran** dan memeriksa roster tim.
2. Administrator menyetujui pendaftaran; sistem memeriksa kuota kembali di
   service dan mencatat verifikator serta waktu verifikasi.
3. Setelah pendaftaran ditutup, administrator mengubah status turnamen menjadi
   `Berlangsung` dan menekan **Buat Bracket**.
4. Sistem menyusun bracket dari tim disetujui, membuat pertandingan babak
   pertama, dan menautkan pertandingan ke babak berikutnya.
5. Administrator menyusun jadwal tiap pertandingan dalam rentang turnamen.
6. Setelah pertandingan, administrator menginput skor; sistem menghitung
   pemenang dan memajukan pemenang ke babak berikutnya.
7. Setelah final selesai, sistem menandai juara; administrator melihatnya pada
   **Pemenang** dan mengunduh laporan CSV.
8. **Gagal:** bracket dibuat dengan kurang dari dua tim ditolak; skor seri pada
   format eliminasi ditolak; jadwal di luar rentang ditolak; turnamen selesai
   tidak dapat diubah.

## 8. Matriks Aktor terhadap Fitur

| Modul                              | Pengunjung | Anggota | Kapten | Administrator |
| ---------------------------------- | :--------: | :-----: | :----: | :-----------: |
| Katalog, detail, bracket, klasemen |     ✓      |    ✓    |   ✓    |       ✓       |
| Registrasi dan login               |     ✓      |    -    |   -    |       -       |
| Profil dan kata sandi              |     -      |    ✓    |   ✓    |       ✓       |
| Dasbor peserta                     |     -      |    ✓    |   ✓    |       -       |
| CRUD tim dan roster                |     -      |    -    |   ✓    |       -       |
| Pendaftaran turnamen               |     -      |    -    |   ✓    |       -       |
| Jadwal dan riwayat tim             |     -      |    ✓    |   ✓    |       -       |
| Notifikasi aktivitas               |     -      |    ✓    |   ✓    |       -       |
| CRUD turnamen dan pengumuman       |     -      |    -    |   -    |       ✓       |
| Verifikasi pendaftaran             |     -      |    -    |   -    |       ✓       |
| Bracket, jadwal, skor, pemenang    |     -      |    -    |   -    |       ✓       |
| Pengguna dan laporan               |     -      |    -    |   -    |       ✓       |
| Dasbor admin                       |     -      |    -    |   -    |       ✓       |

## 9. Kesenjangan dan Rekomendasi

| Kesenjangan                                                                | Rekomendasi berikutnya                               |
| -------------------------------------------------------------------------- | ---------------------------------------------------- |
| Belum ada pembayaran biaya pendaftaran                                     | Integrasi payment gateway dan status pembayaran      |
| Notifikasi masih dihitung dari aktivitas, belum push/email                 | Tambahkan queue notification dan email transaksional |
| Format double elimination dan group stage belum menghasilkan bracket penuh | Kembangkan generator losers bracket dan fase grup    |
| Belum ada integrasi API Moonton                                            | Sinkronisasi ID pemain dan verifikasi akun game      |
| Laporan hanya CSV                                                          | Tambahkan ekspor PDF dan template laporan panitia    |
| Satu platform untuk semua penyelenggara                                    | Dukung multi-organisasi dengan isolasi data          |

## 10. Ringkasan Prioritas

| Prioritas  | Kebutuhan                                                                                |
| ---------- | ---------------------------------------------------------------------------------------- |
| Wajib      | F-01, F-02, F-06, F-07, F-08, F-11, F-13, F-15, F-19, F-20, F-21, F-23, F-24, F-28, F-29 |
| Sebaiknya  | F-03, F-04, F-09, F-10, F-12, F-14, F-16, F-17, F-18, F-22, F-25, F-30                   |
| Bisa nanti | F-05, F-26, F-27                                                                         |

## 11. Asumsi dan Pertanyaan Terbuka

### 11.1 Asumsi

1. **Basis data:** Sesuai deskripsi awal, Firebase Firestore adalah satu-satunya
   basis data untuk data domain, diakses dari server melalui Admin SDK
   `kreait/laravel-firebase` 7.3.0; peramban tidak mengakses Firebase langsung.
   Model tetap turun dari Eloquent melalui `App\Models\FirestoreModel` dengan
   abstraksi `DataRepository` (`FirestoreRepository` / `InMemoryRepository`),
   sehingga factory, cast, relasi, _route binding_, dan test tetap berfungsi.
   Migrasi SQL tersisa hanya sebagai artefak desain historis. Token reset kata
   sandi memakai _cache_ Laravel, dan kunci akses dinonaktifkan karena
   `PasskeyUser` Fortify memerlukan relasi Eloquent `HasMany`.
2. **Kerangka antarmuka:** Repositori awal adalah starter kit Laravel + Inertia +
   Vue 3 + Tailwind CSS 4. Proyek mengikuti stack tersebut, bukan Blade, agar
   tidak mencampur dua pendekatan dalam satu aplikasi.
3. **Satu tim per kapten:** Setiap kapten mengelola satu tim. Turnamen berbeda
   tetap dapat diikuti tim yang sama.
4. **Tidak ada transaksi uang:** Biaya pendaftaran dan hadiah hanya berupa
   informasi; pembayaran dilakukan di luar sistem.
5. **Verifikasi email** tidak menjadi syarat akses agar alur demo dan pengujian
   dapat berjalan tanpa layanan email.
6. **Pemenang** ditentukan dari skor; administrator tidak dapat memilih pemenang
   secara bebas.
7. **Bracket otomatis** diimplementasikan penuh untuk single elimination dan
   round robin; double elimination dan group stage memakai bagan gugur dasar
   dan dicatat sebagai batasan.
8. **Pengumuman** dikelola administrator dan dapat dikaitkan ke satu turnamen
   atau bersifat umum.

### 11.2 Pertanyaan Terbuka

Tidak ada pertanyaan yang memblokir. Seluruh keputusan di atas diambil dengan
default paling wajar dan dapat direvisi pada iterasi berikutnya.

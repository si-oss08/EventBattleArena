# Panduan Penggunaan Aplikasi

## BattleArena - Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang

| Atribut        | Keterangan                                                                                                                |
| -------------- | ------------------------------------------------------------------------------------------------------------------------- |
| Aplikasi       | BattleArena                                                                                                               |
| Kelompok       | ErrorWeb - Kelas 5.2                                                                                                      |
| Penyusun       | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                  |
| Dosen Pengampu | Zikrul Khalid                                                                                                             |
| Versi panduan  | 1.1                                                                                                                       |
| Tanggal        | 26 November 2026                                                                                                          |
| Status         | Final                                                                                                                     |
| Repositori     | <https://github.com/si-oss08/EventBattleArena> (branch `main`), <https://github.com/ferdimuhammed777-ux/EventBattleArena> |
| URL lokal      | <http://EventBattleArena.test/>                                                                                           |
| URL hosting    | <http://event-battle-arena.infinityfreeapp.com/>                                                                          |
| Pembaca        | Pengunjung, kapten tim, anggota tim, administrator                                                                        |

---

## Daftar Isi

| Bagian   | Cakupan                                                               |
| -------- | --------------------------------------------------------------------- |
| 1        | Tentang aplikasi, fitur, peran, dan kebutuhan perangkat               |
| 2        | Memulai: akses, akun demo, masuk, registrasi, keluar, lupa kata sandi |
| 3        | Panduan pengunjung publik                                             |
| 4        | Panduan kapten tim                                                    |
| 5        | Panduan anggota tim                                                   |
| 6        | Panduan administrator                                                 |
| 7        | Pengelolaan profil                                                    |
| 8        | Arti status dan istilah                                               |
| 9        | Penanganan masalah umum                                               |
| 10       | Batasan aplikasi dan rekomendasi                                      |
| Lampiran | Daftar screenshot, wireframe, peta menu, tautan, dan bantuan          |

---

## 1. Tentang Aplikasi

BattleArena membantu penyelenggara dan peserta turnamen MLBB mengelola seluruh
proses dalam satu tempat: pendaftaran tim, pemeriksaan roster, bracket, jadwal,
hasil pertandingan, klasemen, pengumuman, dan laporan.

### 1.1 Fitur Utama

- Pengunjung dapat melihat turnamen, bracket, klasemen, dan pengumuman tanpa
  masuk akun.
- Peserta dapat membuat tim, mengelola lima anggota roster, mendaftar turnamen,
  memantau status, jadwal, riwayat, dan notifikasi.
- Administrator dapat mengelola turnamen, menyetujui pendaftaran, membuat
  bracket, mengatur jadwal, menginput skor, menentukan juara, mengelola
  pengguna dan pengumuman, serta mengunduh laporan CSV.
- Tampilan dapat diatur menjadi **Terang**, **Gelap**, atau mengikuti **Sistem**.

### 1.2 Peran Pengguna

| Peran         | Yang dapat dilakukan                                                   |
| ------------- | ---------------------------------------------------------------------- |
| Pengunjung    | Membuka halaman publik dan membuat akun baru                           |
| Anggota       | Melihat dasbor, tim, jadwal, riwayat, notifikasi, dan mengatur profil  |
| Kapten        | Semua yang dapat dilakukan anggota, plus mengelola tim dan pendaftaran |
| Administrator | Mengelola seluruh data turnamen dan pengguna                           |

Akun baru otomatis berperan sebagai **Anggota**. Setelah membuat tim pertama,
peran berubah menjadi **Kapten**. Hanya administrator yang dapat mengubah peran
pengguna melalui halaman **Pengguna**.

### 1.3 Kebutuhan untuk Menggunakan Aplikasi

| Komponen          | Kebutuhan                                                                                  |
| ----------------- | ------------------------------------------------------------------------------------------ |
| Perangkat         | Komputer, laptop, tablet, atau ponsel                                                      |
| Peramban          | Microsoft Edge atau Chrome versi terbaru; Firefox dan Safari belum diuji                   |
| Layar             | Minimum 375 piksel; tata letak menyesuaikan tablet dan komputer                            |
| Koneksi           | Diperlukan untuk membuka aplikasi; versi lokal berjalan di `http://EventBattleArena.test/` |
| Aplikasi tambahan | Tidak diperlukan untuk seluruh alur utama                                                  |

---

## 2. Memulai

### 2.1 Membuka Aplikasi

| Lingkungan           | Alamat                                           |
| -------------------- | ------------------------------------------------ |
| Lokal (Laravel Herd) | <http://EventBattleArena.test/>                  |
| Publik               | <http://event-battle-arena.infinityfreeapp.com/> |

1. Buka peramban.
2. Ketik `http://EventBattleArena.test/` (lokal) atau
   `http://event-battle-arena.infinityfreeapp.com/` (publik) pada bilah alamat.
3. Tekan **Enter**. Halaman **Beranda** tampil dengan statistik dan turnamen
   terbaru.

### 2.2 Akun demo

Akun berikut tersedia pada data contoh lokal.

| Peran         | Email                      | Kata sandi |
| ------------- | -------------------------- | ---------- |
| Administrator | `admin@battlearena.test`   | `password` |
| Kapten        | `kapten@battlearena.test`  | `password` |
| Anggota       | `anggota@battlearena.test` | `password` |

> **Peringatan:** kata sandi di atas hanya untuk demonstrasi. Ganti sebelum
> aplikasi dipakai publik.

### 2.3 Masuk

1. Klik **Masuk** pada bilah atas halaman publik.
2. Isi **Alamat email** dan **Kata sandi**.
3. Centang **Ingat saya** jika ingin tetap masuk pada peramban ini.
4. Klik **Masuk**.
5. Administrator diarahkan ke **Dasbor Administrator**; kapten dan anggota ke
   **Dasbor Peserta**.

Jika kata sandi salah, pesan kesalahan tampil dan halaman tetap di formulir
masuk.

### 2.4 Membuat akun baru

1. Klik **Daftar** pada bilah atas.
2. Isi **Nama lengkap**, **Alamat email**, **Kata sandi**, dan **Konfirmasi kata
   sandi**.
3. Klik **Buat Akun**.
4. Akun baru dibuat dengan peran **Anggota** dan halaman **Dasbor Peserta**
   tampil.

### 2.5 Keluar

1. Klik nama akun di bagian bawah bilah samping.
2. Pilih **Keluar** pada menu yang terbuka.
3. Halaman **Beranda** publik tampil dan sesi berakhir.

### 2.6 Memulihkan kata sandi

1. Pada halaman masuk, klik **Lupa kata sandi?**
2. Masukkan alamat email, lalu klik **Kirim Tautan Pengaturan Ulang**.
3. Buka tautan pada email, isi **Kata sandi baru** dan **Konfirmasi kata sandi**.
4. Klik **Simpan Kata Sandi Baru**, lalu masuk dengan kata sandi baru.

---

## 3. Panduan Pengunjung Publik

### 3.1 Beranda

1. Buka `http://EventBattleArena.test/`.
2. Ringkasan jumlah turnamen, tim, dan pertandingan tampil di bagian atas.
3. Klik **Lihat Turnamen** untuk membuka katalog, atau **Daftar Akun** untuk
   membuat akun.
4. Pada bagian **Arena Langsung**, klik **Lihat bracket** untuk membuka bracket
   turnamen yang sedang berlangsung.
5. Gulir ke bawah untuk melihat **Turnamen terbaru**, **Pengumuman terbaru**, dan
   ajakan **Daftar Sekarang**.

### 3.2 Mencari turnamen

1. Klik **Turnamen** pada bilah atas.
2. Isi **Kata kunci** dengan nama turnamen atau kota.
3. Pilih **Status**: **Draf**, **Pendaftaran**, **Berlangsung**, **Selesai**, atau
   **Dibatalkan**.
4. Pilih **Format**: **Gugur Tunggal**, **Gugur Ganda**, **Round Robin**, atau
   **Fase Grup**.
5. Klik **Terapkan**. Teks "Menampilkan X dari Y turnamen" berubah sesuai hasil.
6. Klik **Reset** untuk menghapus semua filter.
7. Klik kartu turnamen untuk membuka detailnya.

Turnamen berstatus **Draf** tidak tampil di halaman publik.

### 3.3 Alur end-to-end pengunjung

1. Dari **Beranda**, klik **Lihat Turnamen**.
2. Ketik `Liga` pada **Kata kunci**, lalu klik **Terapkan**.
3. Klik kartu **Liga Kampus MLBB**.
4. Periksa **Jadwal turnamen**, **Total hadiah**, **Peserta terverifikasi**, dan
   **Periode pendaftaran**.
5. Klik **Lihat Bracket** untuk melihat babak, lalu **Lihat Klasemen** untuk
   melihat poin dan hasil terbaru.
6. Klik **Kembali ke detail turnamen** atau **Turnamen** untuk kembali.

---

## 4. Panduan Kapten Tim

### 4.1 Beranda peserta

1. Masuk dengan akun `kapten@battlearena.test`.
2. Halaman **Dasbor Peserta** menampilkan jumlah anggota roster, pendaftaran
   disetujui, pertandingan selesai, dan kemenangan.
3. Klik **Kelola Tim** untuk membuka **Tim Saya**, atau **Lihat semua jadwal**
   untuk membuka **Jadwal Pertandingan**.
4. Jika belum memiliki tim, klik **Buat Tim Sekarang**.

### 4.2 Alur end-to-end: membuat tim dan mendaftar turnamen

1. Pada **Tim Saya**, klik **Buat Tim**.
2. Isi **Nama tim**, **Kota**, **Deskripsi**, dan unggah **Logo** PNG/JPG jika
   tersedia.
3. Klik **Simpan Tim**. Nama akun otomatis menjadi **Kapten**.
4. Klik **Kelola Tim**, lalu **Tambah Anggota**.
5. Isi **Nama**, **Nama panggilan MLBB**, **ID MLBB**, dan **Peran** (**Pemain
   Utama** atau **Cadangan**).
6. Klik **Simpan Anggota**. Ulangi hingga roster berisi minimal lima orang.
7. Buka **Pendaftaran** pada bilah samping.
8. Pada bagian **Turnamen yang Membuka Pendaftaran**, klik **Daftar** pada
   turnamen yang diinginkan.
9. Status berubah menjadi **Menunggu** dan tampil pada halaman **Notifikasi**.

> **Peringatan:** **Batalkan** menghapus pendaftaran yang menunggu. Tim dapat
> mendaftar lagi, tetapi persetujuan sebelumnya tidak dapat dipulihkan.

### 4.3 Mengubah tim dan roster

1. Buka **Tim Saya**, lalu klik **Kelola Tim**.
2. Ubah **Nama**, **Kota**, **Deskripsi**, atau **Logo**, lalu klik **Simpan
   Perubahan**.
3. Untuk mengubah anggota, klik **Ubah** pada baris yang sesuai, perbarui data,
   lalu klik **Simpan Anggota**.
4. Untuk menghapus anggota, klik tombol hapus pada baris tersebut dan konfirmasi.
   Anggota dengan peran **Kapten** tidak dapat dihapus.

### 4.4 Memantau pendaftaran dan jadwal

1. Buka **Pendaftaran** untuk melihat tabel **Riwayat Pendaftaran**.
2. Periksa kolom **TURNAMEN**, **DIKIRIM**, **STATUS**, **CATATAN**, dan **AKSI**.
3. Jika ditolak, baca **Catatan** dari administrator, perbaiki roster, lalu
   daftar kembali saat periode masih terbuka.
4. Buka **Jadwal** untuk melihat pertandingan mendatang, lawan, format **Best of
   3**, dan waktu pertandingan.
5. Buka **Riwayat** untuk melihat skor akhir dan hasil **Menang** atau **Kalah**.

---

## 5. Panduan Anggota Tim

Anggota melihat area yang sama dengan kapten, tetapi tidak mengubah data tim atau
mengirim pendaftaran.

### 5.1 Alur end-to-end anggota

1. Masuk dengan akun `anggota@battlearena.test`.
2. Pada **Dasbor Peserta**, periksa bagian **TIM SAYA** untuk melihat roster dan
   peran setiap pemain.
3. Periksa **PERTANDINGAN BERIKUTNYA**, lalu klik **Lihat semua jadwal**.
4. Pada halaman **Jadwal Pertandingan**, lihat turnamen, lawan, dan status waktu.
5. Buka **Riwayat** untuk melihat arsip pertandingan beserta skor dan hasil.
6. Buka **Notifikasi** untuk membaca perubahan status pendaftaran dan hasil
   pertandingan tim.

### 5.2 Notifikasi

1. Klik **Notifikasi** pada bilah samping.
2. Pesan bertanda **Pendaftaran** menjelaskan perubahan status, misalnya "Status
   pendaftaran: Disetujui."
3. Pesan bertanda **Pertandingan** menampilkan kemenangan atau kekalahan beserta
   skor.
4. Notifikasi dihitung otomatis dari data pendaftaran dan pertandingan; tidak ada
   pengiriman email atau pesan push.

---

## 6. Panduan Administrator

### 6.1 Dasbor administrator

1. Masuk dengan akun `admin@battlearena.test`.
2. Halaman **Dasbor Administrator** menampilkan **TOTAL TURNAMEN**, **TIM
   TERDAFTAR**, **MENUNGGU VERIFIKASI**, dan **PERTANDINGAN SELESAI**.
3. Grafik **Turnamen per Status** dan **Pendaftaran Enam Bulan Terakhir** tampil
   pada bagian **Statistik** dan **Tren**.
4. Gunakan **Kelola Turnamen**, **Buka verifikasi**, atau **Buka Laporan** untuk
   masuk ke modul terkait.

### 6.2 Alur end-to-end: turnamen hingga juara

1. Buka **Turnamen**, lalu klik **Buat Turnamen**.
2. Isi **Nama turnamen**, **Deskripsi**, **Format**, **Status**, **Pendaftaran
   dibuka**, **Pendaftaran ditutup**, **Mulai turnamen**, **Selesai turnamen**,
   **Kuota tim**, **Hadiah**, dan **Peraturan turnamen**.
3. Klik **Simpan Turnamen**.
4. Buka **Verifikasi**, filter **Status** = **Menunggu**, lalu klik **Terapkan
   Filter**.
5. Periksa roster, lalu klik **Setujui**. Jika roster bermasalah, klik **Tolak**,
   tulis catatan, lalu klik **Kirim Penolakan**.
6. Kembali ke **Turnamen**, klik **Ubah**, lalu ubah **Status** menjadi
   **Berlangsung** dan klik **Simpan Turnamen**.
7. Klik **Bracket** pada baris turnamen, lalu klik **Buat Bracket**. Minimal dua
   tim harus disetujui.
8. Klik **Jadwal**, tentukan **Jadwal pertandingan**, isi **Skor akhir**, lalu
   klik **Simpan** untuk setiap pertandingan.
9. Setelah final selesai, klik **Juara** pada daftar turnamen untuk melihat nama
   pemenang.
10. Buka **Laporan**, pilih turnamen, periksa klasemen dan hasil, lalu klik
    **Unduh CSV**.

> **Peringatan:** tombol **Hapus** pada turnamen, akun, atau pengumuman bersifat
> permanen. Konfirmasi muncul sebelum penghapusan.

### 6.3 Mengelola pengguna

1. Buka **Pengguna** pada bilah samping.
2. Gunakan kolom peran dan tombol **Terapkan** untuk memfilter.
3. Pilih peran **Administrator**, **Kapten**, atau **Anggota** pada baris akun.
4. Sistem menolak penurunan peran administrator terakhir dan penghapusan akun
   sendiri.

### 6.4 Mengelola pengumuman

1. Buka **Pengumuman**, lalu klik **Buat Pengumuman**.
2. Isi **Judul pengumuman**, pilih **Pengumuman umum** atau nama turnamen, atur
   **Waktu publikasi**, lalu isi **Isi pengumuman**.
3. Klik **Simpan Pengumuman**.
4. Pengumuman yang sudah dipublikasikan tampil pada **Beranda** dan halaman
   detail turnamen terkait.

### 6.5 Laporan

1. Buka **Laporan**.
2. Pilih turnamen pada daftar yang tersedia.
3. Periksa kartu **TIM DISETUJUI**, **TOTAL PERTANDINGAN**,
   **PERTANDINGAN SELESAI**, dan **JUARA**.
4. Klik **Muat ulang data** jika hasil belum tampil setelah input skor.
5. Klik **Unduh CSV** untuk menyimpan rekap. Nama berkas mengikuti slug
   turnamen.

---

## 7. Pengelolaan Profil

1. Klik nama akun di bilah samping, lalu pilih **Pengaturan**.
2. Halaman **Pengaturan** menampilkan tiga menu: **Profil**, **Keamanan**, dan
   **Tampilan**.
3. Pada **Profil**, ubah **Nama lengkap** atau **Alamat email**, lalu klik
   **Simpan**.
4. Pada **Keamanan**, isi **Kata sandi saat ini**, **Kata sandi baru**, dan
   **Konfirmasi kata sandi**, lalu klik **Simpan**.
5. Jika tersedia, gunakan **Aktifkan 2FA** untuk autentikasi dua faktor, lalu
   ikuti petunjuk **Verifikasi kode autentikasi** dan klik **Konfirmasi**.
6. Kode pemulihan dapat dilihat melalui **Lihat kode pemulihan** dan dibuat ulang
   dengan **Buat ulang kode**.
7. Pada **Tampilan**, pilih **Terang**, **Gelap**, atau **Sistem**.
8. Untuk menghapus akun, buka bagian **Hapus akun**, klik **Hapus akun**, lalu
   ketik kata sandi dan klik **Hapus akun** pada kotak konfirmasi.

> **Peringatan:** penghapusan akun menghapus seluruh data terkait dan tidak dapat
> dibatalkan.

---

## 8. Arti Status dan Istilah

### 8.1 Status turnamen

| Status      | Arti                                           | Kapan terjadi                                   |
| ----------- | ---------------------------------------------- | ----------------------------------------------- |
| Draf        | Belum tampil di halaman publik                 | Saat turnamen dibuat atau sengaja disembunyikan |
| Pendaftaran | Tim kapten dapat mengirim pendaftaran          | Saat periode pendaftaran dibuka                 |
| Berlangsung | Pertandingan berjalan dan bracket dapat dibuat | Setelah administrator mengubah status           |
| Selesai     | Turnamen diarsipkan dan juara dapat ditetapkan | Setelah pertandingan final selesai              |
| Dibatalkan  | Turnamen tidak dilanjutkan                     | Saat administrator membatalkan                  |

### 8.2 Status pendaftaran

| Status    | Arti                                              | Kapan terjadi                             |
| --------- | ------------------------------------------------- | ----------------------------------------- |
| Menunggu  | Pendaftaran masuk dan belum diperiksa             | Setelah kapten menekan **Daftar**         |
| Disetujui | Tim menjadi peserta dan tampil di detail turnamen | Setelah administrator menekan **Setujui** |
| Ditolak   | Tim tidak lolos; catatan perbaikan dapat dibaca   | Setelah administrator menekan **Tolak**   |

### 8.3 Status pertandingan

| Status      | Arti                                         | Kapan terjadi                                  |
| ----------- | -------------------------------------------- | ---------------------------------------------- |
| Dijadwalkan | Belum ada skor akhir                         | Saat bracket dibuat atau jadwal disusun        |
| Berlangsung | Pertandingan sedang berjalan                 | Saat administrator menandai sedang berlangsung |
| Selesai     | Skor akhir tersimpan dan klasemen diperbarui | Setelah skor disimpan                          |

### 8.4 Istilah

| Istilah   | Arti singkat                                                    |
| --------- | --------------------------------------------------------------- |
| Bracket   | Peta babak pertandingan dari babak pertama hingga final         |
| Roster    | Daftar pemain yang mendaftar untuk satu tim                     |
| Kapten    | Pemilik tim yang mengelola roster dan pendaftaran               |
| Kuota tim | Jumlah maksimum tim yang diterima turnamen                      |
| Best of 3 | Format pertandingan dengan maksimal tiga game                   |
| Poin      | Nilai klasemen: menang 3 poin, seri sesuai aturan turnamen      |
| Selisih   | Selisih game menang dikurangi game kalah                        |
| Catatan   | Pesan administrator yang menjelaskan persetujuan atau penolakan |
| TBD       | Tim belum ditentukan karena babak sebelumnya belum selesai      |
| Slug      | Alamat teks unik untuk halaman turnamen                         |

---

## 9. Penanganan Masalah Umum

| Gejala                                              | Penyebab mungkin                                                | Solusi                                                                   |
| --------------------------------------------------- | --------------------------------------------------------------- | ------------------------------------------------------------------------ |
| Tidak bisa masuk                                    | Email atau kata sandi salah                                     | Periksa tulisan email; gunakan **Lupa kata sandi?** untuk mengganti      |
| Email sudah terdaftar                               | Akun dengan email itu sudah ada                                 | Gunakan email lain atau masuk dengan akun yang sudah ada                 |
| Email verifikasi tidak muncul                       | Pesan masuk ke folder spam                                      | Periksa spam, lalu minta **Kirim Ulang Tautan Verifikasi**               |
| Tombol **Daftar** tidak tampil pada detail turnamen | Periode tutup, kuota penuh, atau roster kurang dari lima        | Cek **Kelola roster tim (X anggota)** dan periode pada halaman detail    |
| Pendaftaran tetap **Menunggu**                      | Administrator belum memeriksa                                   | Tunggu hingga status berubah; baca **Notifikasi**                        |
| Pendaftaran **Ditolak**                             | Roster atau data tim tidak memenuhi syarat                      | Baca **Catatan**, perbaiki tim, lalu daftar lagi                         |
| Bracket belum tersedia                              | Turnamen masih **Draf** atau tim disetujui kurang dari dua      | Ubah status menjadi **Berlangsung** dan setujui minimal dua tim          |
| Skor tidak tersimpan                                | Skor negatif, seri pada format eliminasi, atau turnamen selesai | Isi skor bilangan bulat bukan negatif dan lakukan sebelum status selesai |
| Muncul halaman **Akses ditolak**                    | Akun membuka area peran lain                                    | Kembali ke **Beranda** atau gunakan menu sesuai peran                    |
| Muncul halaman **Halaman tidak ditemukan**          | Alamat salah, turnamen draf, atau data dihapus                  | Periksa alamat, lalu klik **Kembali ke Beranda**                         |
| Logo tim tidak tersimpan                            | Berkas bukan PNG/JPG atau ukuran terlalu besar                  | Pilih gambar PNG/JPG dengan ukuran kecil, lalu ulangi                    |
| Grafik atau klasemen kosong                         | Belum ada pertandingan selesai                                  | Input skor pada halaman **Jadwal & Hasil**, lalu **Muat ulang data**     |
| Warna tampilan tidak sesuai                         | Pengaturan peramban bertentangan dengan pilihan **Sistem**      | Buka **Pengaturan** → **Tampilan**, lalu pilih **Terang** atau **Gelap** |

Jika masalah tidak terselesaikan, hubungi administrator turnamen melalui kanal
komunikasi tim Anda. Aplikasi tidak menyediakan formulir bantuan khusus.

---

## 10. Batasan dan Rekomendasi

### 10.1 Batasan

- Aplikasi tersedia lokal di `http://EventBattleArena.test/` dan publik di
  <http://event-battle-arena.infinityfreeapp.com/>. URL publik memakai HTTP;
  verifikasi produksi menyeluruh belum dilakukan.
- Format **Gugur Ganda** dan **Fase Grup** saat ini memakai bracket gugur dasar.
  Belum ada losers bracket atau pertandingan fase grup penuh.
- Notifikasi hanya berupa daftar aktivitas di halaman **Notifikasi**. Tidak ada
  email otomatis atau pesan push.
- Pengunggahan logo memakai penyimpanan publik aplikasi.
- Pengujian peramban dilakukan pada Microsoft Edge; Chrome belum diuji otomatis
  dan Firefox/Safari belum diuji.
- Akun demo masih aktif pada database lokal dan harus dihapus sebelum rilis
  publik.

### 10.2 Rekomendasi

1. Gunakan kata sandi yang panjang dan unik untuk setiap akun.
2. Periksa roster sebelum menekan **Setujui**, karena keputusan administrasi
   menjadi catatan permanen.
3. Simpan berkas CSV laporan sebagai arsip penyelenggaraan.
4. Aktifkan autentikasi dua faktor untuk akun administrator jika fitur tersedia.
5. Untuk produksi, siapkan HTTPS, kredensial Firestore, dan cadangan data
   Firestore sesuai panduan di dokumen **Aplikasi Final**.

---

## Lampiran

### Lampiran A - Daftar Screenshot

Seluruh berkas merupakan tangkapan layar asli aplikasi pada 25 Nov 2026,
tersimpan di [`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot/).

| No  | Berkas                           | Caption                                                |
| --- | -------------------------------- | ------------------------------------------------------ |
| 1   | `01-beranda.png`                 | Beranda publik dengan statistik dan turnamen terbaru   |
| 2   | `02-daftar-turnamen.png`         | Halaman **Daftar Turnamen** beserta filter             |
| 3   | `03-detail-turnamen.png`         | Detail turnamen dengan jadwal, hadiah, dan tim peserta |
| 4   | `04-bracket.png`                 | Bracket publik dengan babak dan status pertandingan    |
| 5   | `05-klasemen.png`                | Klasemen publik dengan poin dan hasil terbaru          |
| 6   | `06-login.png`                   | Formulir **Masuk**                                     |
| 7   | `07-register.png`                | Formulir **Buat akun BattleArena**                     |
| 8   | `08-halaman-tidak-ditemukan.png` | Halaman **404**                                        |
| 9   | `09-beranda-mobile-375.png`      | Beranda pada layar 375 piksel                          |
| 10  | `10-turnamen-tablet-768.png`     | Daftar turnamen pada layar 768 piksel                  |
| 11  | `11-dasbor-admin.png`            | **Dasbor Administrator** dengan grafik dan ringkasan   |
| 12  | `12-kelola-turnamen.png`         | Halaman **Kelola Turnamen**                            |
| 13  | `13-verifikasi-pendaftaran.png`  | Halaman **Verifikasi Pendaftaran**                     |
| 14  | `14-bracket-admin.png`           | Halaman bracket administrator                          |
| 15  | `15-input-hasil.png`             | Halaman **Jadwal & Hasil** untuk menginput skor        |
| 16  | `16-laporan.png`                 | Halaman **Laporan Turnamen**                           |
| 17  | `17-pengguna.png`                | Halaman **Kelola Pengguna**                            |
| 18  | `18-pengumuman.png`              | Halaman **Kelola Pengumuman**                          |
| 19  | `19-dasbor-peserta.png`          | **Dasbor Peserta** sebagai kapten                      |
| 20  | `20-tim-saya.png`                | Halaman **Tim Saya** dengan roster                     |
| 21  | `21-pendaftaran-saya.png`        | Halaman **Pendaftaran Saya**                           |
| 22  | `22-jadwal.png`                  | Halaman **Jadwal Pertandingan** kapten                 |
| 23  | `23-riwayat.png`                 | Halaman **Riwayat Pertandingan** kapten                |
| 24  | `24-notifikasi.png`              | Halaman **Notifikasi** kapten                          |
| 25  | `25-jadwal-anggota.png`          | Halaman **Jadwal Pertandingan** sebagai anggota        |

Laporan konsol browser ada di
[`konsol-browser.txt`](../03_Desain_UI_UX/Screenshot/konsol-browser.txt).

### Lampiran B - Daftar Wireframe

18 wireframe SVG grayscale tersimpan di
[`../03_Desain_UI_UX/Wireframe/`](../03_Desain_UI_UX/Wireframe/). Indeksnya ada
di [`index.md`](../03_Desain_UI_UX/Wireframe/index.md).

### Lampiran C - Peta Menu

| Role          | Menu utama                                                                                            |
| ------------- | ----------------------------------------------------------------------------------------------------- |
| Pengunjung    | Beranda · Turnamen · Masuk · Daftar                                                                   |
| Kapten        | Dasbor · Tim Saya · Pendaftaran · Jadwal · Riwayat · Notifikasi · Situs Publik · Pengaturan · Keluar  |
| Anggota       | Dasbor · Tim Saya · Pendaftaran · Jadwal · Riwayat · Notifikasi · Situs Publik · Pengaturan · Keluar  |
| Administrator | Dasbor · Turnamen · Verifikasi · Pengguna · Pengumuman · Laporan · Situs Publik · Pengaturan · Keluar |

Halaman **Tim Saya**, **Pendaftaran**, dan aksi pengelolaan tim tetap terlihat
oleh anggota, tetapi perubahan ditolak. Administrator tidak memiliki menu
**Peserta**.

### Lampiran D - Tautan Terkait

- [Aplikasi publik](http://event-battle-arena.infinityfreeapp.com/)
- [README proyek](../../README.md)
- [Indeks dokumentasi](../README.md)
- [Analisis kebutuhan](../01_Analisis_Kebutuhan/analisis-kebutuhan.md)
- [Rancangan sistem](../02_Rancangan_Sistem/rancangan-sistem.md)
- [Desain UI/UX](../03_Desain_UI_UX/README.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Status aplikasi final](../06_Aplikasi_Final/README.md)

### Lampiran E - Bantuan

Untuk pertanyaan penggunaan, hubungi administrator atau penyelenggara turnamen
melalui kanal komunikasi yang telah disepakati tim. Dokumen ini menjadi acuan
langkah dan label tombol yang tampil pada aplikasi versi 1.1.

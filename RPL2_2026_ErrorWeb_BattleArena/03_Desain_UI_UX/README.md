# Desain UI/UX BattleArena

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang Berbasis Web**

| Atribut        | Keterangan                                                                                                                       |
| -------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| Proyek         | BattleArena                                                                                                                      |
| Kelompok       | ErrorWeb — Kelas 5.2                                                                                                             |
| Penyusun       | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                         |
| Dosen Pengampu | Zikrul Khalid                                                                                                                    |
| Versi dokumen  | 1.1                                                                                                                              |
| Tanggal        | 26 November 2026                                                                                                                 |
| Status         | Final                                                                                                                            |
| Alamat lokal   | <http://EventBattleArena.test/>                                                                                                  |
| Alamat publik  | <http://event-battle-arena.infinityfreeapp.com/>                                                                                 |
| Deployment     | Dideploy di InfinityFree (HTTP)                                                                                                  |
| Referensi      | [`../../DESIGN.md`](../../DESIGN.md), [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md) |

## Ringkasan Arah Desain

- Tema: **Neon Arena** — kompetitif, gelap, energik.
- Palet utama: kanvas `#060A10`, permukaan `#0B111B`, garis `#1E2A3A`, teks
  `#F1F6FF`, aksen `#2EE59B`, bahaya `#FF4D6D`.
- Tipografi: **Rajdhani** untuk display dan **Inter** untuk body.
- Prinsip: satu aksen per layar, border tipis, tanpa glassmorphism, fokus pada
  keterbacaan bracket, tabel, dan status.
- Bahasa antarmuka: Indonesia, termasuk label tombol, status, dan pesan error.

Detail token, komponen, responsif, aksesibilitas, dan aturan "jangan" ada di
[`../../DESIGN.md`](../../DESIGN.md). Token diterapkan di
`resources/css/app.css`.

## Wireframe

- Folder: [`Wireframe/`](Wireframe/)
- Indeks: [`Wireframe/index.md`](Wireframe/index.md)
- Jumlah: 18 berkas SVG grayscale 1440×900.

## Screenshot

Screenshot asli diambil dari aplikasi yang berjalan di
`http://EventBattleArena.test/` pada 25 Nov 2026. Seluruh berkas tersimpan di
[`Screenshot/`](Screenshot/); penjelasan alur dan caption juga ada di
[`../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md).

| No  | Berkas                                                                        | Caption                                              |
| --- | ----------------------------------------------------------------------------- | ---------------------------------------------------- |
| 1   | [`01-beranda.png`](Screenshot/01-beranda.png)                                 | Beranda publik dengan statistik dan turnamen terbaru |
| 2   | [`02-daftar-turnamen.png`](Screenshot/02-daftar-turnamen.png)                 | Daftar Turnamen beserta filter                       |
| 3   | [`03-detail-turnamen.png`](Screenshot/03-detail-turnamen.png)                 | Detail turnamen, hadiah, jadwal, dan tim peserta     |
| 4   | [`04-bracket.png`](Screenshot/04-bracket.png)                                 | Bracket publik dengan babak dan status               |
| 5   | [`05-klasemen.png`](Screenshot/05-klasemen.png)                               | Klasemen publik dengan poin dan hasil terbaru        |
| 6   | [`06-login.png`](Screenshot/06-login.png)                                     | Formulir Masuk                                       |
| 7   | [`07-register.png`](Screenshot/07-register.png)                               | Formulir Buat akun BattleArena                       |
| 8   | [`08-halaman-tidak-ditemukan.png`](Screenshot/08-halaman-tidak-ditemukan.png) | Halaman 404                                          |
| 9   | [`09-beranda-mobile-375.png`](Screenshot/09-beranda-mobile-375.png)           | Beranda pada layar 375 px                            |
| 10  | [`10-turnamen-tablet-768.png`](Screenshot/10-turnamen-tablet-768.png)         | Daftar turnamen pada layar 768 px                    |
| 11  | [`11-dasbor-admin.png`](Screenshot/11-dasbor-admin.png)                       | Dasbor Administrator dengan grafik                   |
| 12  | [`12-kelola-turnamen.png`](Screenshot/12-kelola-turnamen.png)                 | Kelola Turnamen                                      |
| 13  | [`13-verifikasi-pendaftaran.png`](Screenshot/13-verifikasi-pendaftaran.png)   | Verifikasi Pendaftaran                               |
| 14  | [`14-bracket-admin.png`](Screenshot/14-bracket-admin.png)                     | Bracket administrator                                |
| 15  | [`15-input-hasil.png`](Screenshot/15-input-hasil.png)                         | Jadwal & Hasil untuk menginput skor                  |
| 16  | [`16-laporan.png`](Screenshot/16-laporan.png)                                 | Laporan Turnamen                                     |
| 17  | [`17-pengguna.png`](Screenshot/17-pengguna.png)                               | Kelola Pengguna                                      |
| 18  | [`18-pengumuman.png`](Screenshot/18-pengumuman.png)                           | Kelola Pengumuman                                    |
| 19  | [`19-dasbor-peserta.png`](Screenshot/19-dasbor-peserta.png)                   | Dasbor Peserta sebagai kapten                        |
| 20  | [`20-tim-saya.png`](Screenshot/20-tim-saya.png)                               | Tim Saya dengan roster                               |
| 21  | [`21-pendaftaran-saya.png`](Screenshot/21-pendaftaran-saya.png)               | Pendaftaran Saya                                     |
| 22  | [`22-jadwal.png`](Screenshot/22-jadwal.png)                                   | Jadwal Pertandingan kapten                           |
| 23  | [`23-riwayat.png`](Screenshot/23-riwayat.png)                                 | Riwayat Pertandingan kapten                          |
| 24  | [`24-notifikasi.png`](Screenshot/24-notifikasi.png)                           | Notifikasi kapten                                    |
| 25  | [`25-jadwal-anggota.png`](Screenshot/25-jadwal-anggota.png)                   | Jadwal Pertandingan sebagai anggota                  |

Laporan konsol browser tersimpan di
[`konsol-browser.txt`](Screenshot/konsol-browser.txt). Berkas itu mencatat tiga
entri dari injeksi Herd Studio: peringatan gagal memuat modul Herd AI, satu 404
sumber daya internal Herd, dan satu exception tak tertangani. Ketiganya bukan
galat aplikasi.

## Keputusan Desain Berisiko

1. **Tema gelap penuh** — sesuai atmosfer arena, tetapi membutuhkan disiplin
   kontras. Seluruh teks body memakai `#F1F6FF` atau `#9AA7B8` di atas kanvas.
2. **Bracket lebar** — diselesaikan dengan scroll horizontal per babak, bukan
   mengecilkan font.
3. **Satu aksen neon** — ungu hanya untuk grafik dan dekorasi, sehingga hierarki
   aksi tetap jelas.

# Wireframe BattleArena

Wireframe low-fidelity grayscale untuk halaman utama. Setiap berkas berukuran
1440×900 (desktop) dan memuat judul, peran, rute, serta blok konten utama.
Versi mobile mengikuti aturan responsif pada `DESIGN.md` bagian 6.

| File                        | Halaman                    | Peran               | Rute                                          | Catatan                                              |
| --------------------------- | -------------------------- | ------------------- | --------------------------------------------- | ---------------------------------------------------- |
| `01-beranda.svg`            | Beranda publik             | Pengunjung          | `home`                                        | Hero, statistik, turnamen, pengumuman                |
| `02-daftar-turnamen.svg`    | Daftar turnamen            | Pengunjung          | `tournaments.index`                           | Filter, hasil, pagination                            |
| `03-detail-turnamen.svg`    | Detail turnamen            | Pengunjung          | `tournaments.show`                            | Info, persyaratan, tim peserta, pengumuman           |
| `04-bracket.svg`            | Bracket                    | Pengunjung          | `tournaments.bracket`                         | Bracket per babak, scroll horizontal                 |
| `05-klasemen.svg`           | Klasemen                   | Pengunjung          | `tournaments.standings`                       | Tabel klasemen dan catatan poin                      |
| `06-login.svg`              | Masuk                      | Pengunjung          | `login`                                       | Form login dan tautan registrasi                     |
| `07-register.svg`           | Daftar akun                | Pengunjung          | `register`                                    | Form registrasi, catatan peran awal                  |
| `08-dasbor-peserta.svg`     | Dasbor peserta             | Kapten/Anggota      | `peserta.dashboard`                           | Statistik, status, jadwal                            |
| `09-tim-saya.svg`           | Tim saya                   | Kapten/Anggota      | `peserta.teams.index`                         | Kartu tim dan roster                                 |
| `10-form-tim.svg`           | Buat/edit tim              | Kapten              | `peserta.teams.create`, `peserta.teams.edit`  | Form tim, logo, anggota                              |
| `11-pendaftaran.svg`        | Pendaftaran saya           | Kapten              | `peserta.registrations.index`                 | Status dan pembatalan                                |
| `12-jadwal-riwayat.svg`     | Jadwal dan riwayat         | Kapten/Anggota      | `peserta.schedule.index`, `peserta.history.index` | Pertandingan mendatang dan hasil                  |
| `13-dasbor-admin.svg`       | Dasbor admin               | Administrator       | `admin.dashboard`                             | Statistik, grafik Chart.js, aksi cepat               |
| `14-kelola-turnamen.svg`    | Kelola turnamen            | Administrator       | `admin.tournaments.index`                     | Tabel CRUD turnamen                                  |
| `15-verifikasi.svg`         | Verifikasi pendaftaran     | Administrator       | `admin.registrations.index`                   | Setujui/tolak pendaftaran                            |
| `16-input-hasil.svg`        | Jadwal dan input hasil     | Administrator       | `admin.matches.index`                         | Jadwal, skor, status                                 |
| `17-laporan.svg`            | Laporan turnamen           | Administrator       | `admin.reports.index`                         | Rekap, klasemen, export CSV                          |
| `18-error.svg`              | Error 403/404/500          | Semua               | `errors/*`                                    | Pesan dan CTA kembali                                |

Catatan:

- Halaman pengguna, pengumuman, dan pemenang memakai pola tabel/form yang sama
  dengan `14-kelola-turnamen.svg` dan `17-laporan.svg`.
- State kosong, validasi, sukses, 403, dan 404 dijelaskan di `DESIGN.md` dan
  diimplementasikan pada tahap 04.
- Screenshot asli tersimpan di `../Screenshot/`.

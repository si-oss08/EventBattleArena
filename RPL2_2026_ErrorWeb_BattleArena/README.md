# RPL2 2026 — Kelompok ErrorWeb

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang (BattleArena)**

| Atribut         | Keterangan                                                                                                                |
| --------------- | ------------------------------------------------------------------------------------------------------------------------- |
| Proyek          | BattleArena                                                                                                               |
| Kelompok        | ErrorWeb — Kelas 5.2                                                                                                      |
| Anggota         | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                                                                  |
| Dosen Pengampu  | Zikrul Khalid                                                                                                             |
| Teknologi       | Laravel 13, PHP 8.4, Inertia.js 3 + Vue 3 + TypeScript, Tailwind CSS 4, Firebase Firestore                                |
| Aplikasi lokal  | <http://EventBattleArena.test/>                                                                                           |
| Aplikasi publik | <http://event-battle-arena.infinityfreeapp.com/>                                                                          |
| Repositori      | <https://github.com/si-oss08/EventBattleArena> (branch `main`), <https://github.com/ferdimuhammed777-ux/EventBattleArena> |
| Versi dokumen   | 1.1                                                                                                                       |
| Tanggal         | 26 November 2026                                                                                                          |
| Status          | Final                                                                                                                     |

BattleArena adalah platform manajemen turnamen MLBB berbasis web. Aplikasi
menyatukan katalog turnamen publik, pendaftaran tim oleh kapten, pengelolaan
roster, verifikasi panitia, bracket otomatis, jadwal, input skor, klasemen,
pengumuman, dan laporan dalam satu alur. Antarmuka memakai Bahasa Indonesia
dengan tema gelap **Neon Arena**.

## Struktur Folder

| Folder                     | Isi                                                                            | Status                             |
| -------------------------- | ------------------------------------------------------------------------------ | ---------------------------------- |
| `01_Analisis_Kebutuhan`    | Latar belakang, aktor, kebutuhan fungsional/non-fungsional, aturan bisnis, SRS | Selesai (MD & PDF)                 |
| `02_Rancangan_Sistem`      | Arsitektur, RBAC, rute, rancangan data, proses, keamanan, deployment           | Selesai (MD & PDF)                 |
| `03_Desain_UI_UX`          | Design system Neon Arena, 18 wireframe SVG, 25 screenshot, konsol browser      | Selesai                            |
| `04_Pengembangan_Aplikasi` | Ringkasan implementasi, struktur kode, verifikasi build dan test               | Selesai                            |
| `05_Pengujian_Sistem`      | Laporan pengujian otomatis, black-box, UAT, keamanan, catatan cacat            | Selesai (MD & PDF)                 |
| `06_Aplikasi_Final`        | Status deployment, verifikasi lokal, kesiapan produksi, panduan Cloud          | Selesai — dideploy di InfinityFree |
| `07_Laporan_Akhir`         | Panduan penggunaan aplikasi untuk pengunjung, peserta, dan administrator       | Selesai (MD & PDF)                 |

Folder `Diagram/` di dalam `02_Rancangan_Sistem` berisi delapan SVG hasil render
dari `diagram-mermaid.md`.

## Dokumen Utama

| Tahap                 | Dokumen                                                                                                                                                                                      |
| --------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Analisis kebutuhan    | [analisis-kebutuhan.md](01_Analisis_Kebutuhan/analisis-kebutuhan.md) · [PDF](01_Analisis_Kebutuhan/analisis-kebutuhan.pdf)                                                                   |
| Rancangan sistem      | [rancangan-sistem.md](02_Rancangan_Sistem/rancangan-sistem.md) · [PDF](02_Rancangan_Sistem/rancangan-sistem.pdf)                                                                             |
| Diagram sistem        | [diagram-mermaid.md](02_Rancangan_Sistem/diagram-mermaid.md) · [SVG](02_Rancangan_Sistem/Diagram)                                                                                            |
| Desain UI/UX          | [README desain](03_Desain_UI_UX/README.md) · [Wireframe](03_Desain_UI_UX/Wireframe) · [Screenshot](03_Desain_UI_UX/Screenshot)                                                               |
| Pengembangan aplikasi | [README pengembangan](04_Pengembangan_Aplikasi/README.md) · [GitHub](https://github.com/si-oss08/EventBattleArena) · [GitHub Pages](https://github.com/ferdimuhammed777-ux/EventBattleArena) |
| Pengujian sistem      | [laporan-pengujian.md](05_Pengujian_Sistem/laporan-pengujian.md) · [PDF](05_Pengujian_Sistem/laporan-pengujian.pdf)                                                                          |
| Aplikasi final        | [README aplikasi final](06_Aplikasi_Final/README.md)                                                                                                                                         |
| Panduan penggunaan    | [panduan-penggunaan-aplikasi.md](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) · [PDF](07_Laporan_Akhir/panduan-penggunaan-aplikasi.pdf)                                                  |
| Panduan aset          | [panduan-favicon-splash.md](panduan-favicon-splash.md)                                                                                                                                       |

## Dokumen Pendukung

| Dokumen                        | Isi                                                                 |
| ------------------------------ | ------------------------------------------------------------------- |
| [`../DESIGN.md`](../DESIGN.md) | Design system Neon Arena: token, komponen, responsif, aksesibilitas |
| [`../README.md`](../README.md) | Instalasi lokal, akun demo, perintah harian, ringkasan fitur        |
| [`../AGENTS.md`](../AGENTS.md) | Konvensi kerja agent dan konteks proyek                             |

## Catatan Status

- Seluruh tahap 01–07 telah dijalankan dan didokumentasikan.
- Verifikasi terakhir: **119 test lulus, 407 assertion** pada 26 November 2026;
  test memakai `InMemoryRepository` tanpa basis data SQL.
- Aplikasi berjalan lokal di `http://EventBattleArena.test/` dan publik di
  <http://event-battle-arena.infinityfreeapp.com/>. Panduan deployment ada di
  [`06_Aplikasi_Final/README.md`](06_Aplikasi_Final/README.md).
- Firestore adalah satu-satunya basis data domain; migrasi SQL dipertahankan
  sebagai artefak desain historis.
- Screenshot asli tersimpan di [`03_Desain_UI_UX/Screenshot/`](03_Desain_UI_UX/Screenshot/)
  dan laporan konsol browser di `konsol-browser.txt`.

# Dokumentasi BattleArena

Indeks dokumen proyek **BattleArena** — platform manajemen turnamen esports
Mobile Legends: Bang Bang (MLBB) berbasis web.

| Atribut       | Keterangan                          |
| ------------- | ----------------------------------- |
| Proyek        | BattleArena                         |
| Versi dokumen | 1.0                                 |
| Tanggal       | 25 Nov 2026                         |
| Status        | Final                               |
| Penyusun      | Tim BattleArena                     |
| Referensi     | `prompts/`, `DESIGN.md`, `README.md` |

## Indeks Tahap

| Tahap | Folder                     | Isi                                                              | Status  | Tautan                                                                                       |
| ----- | -------------------------- | ---------------------------------------------------------------- | ------- | -------------------------------------------------------------------------------------------- |
| 00    | —                          | Fondasi Laravel, konfigurasi, struktur dokumentasi               | Selesai | [README proyek](../README.md)                                                                |
| 01    | `01_Analisis_Kebutuhan`    | Aktor, kebutuhan fungsional/non-fungsional, aturan bisnis, alur   | Selesai | [analisis-kebutuhan.md](01_Analisis_Kebutuhan/analisis-kebutuhan.md)                          |
| 02    | `02_Rancangan_Sistem`      | Arsitektur, RBAC, ERD, rute, halaman, keterlacakan                 | Selesai | [rancangan-sistem.md](02_Rancangan_Sistem/rancangan-sistem.md)                                |
| 02    | `02_Rancangan_Sistem`      | DFD, ERD, use case, class, activity diagram                       | Selesai | [diagram-mermaid.md](02_Rancangan_Sistem/diagram-mermaid.md)                                  |
| 03    | `03_Desain_UI_UX`          | Design system, wireframe, screenshot                              | Selesai | [README desain](03_Desain_UI_UX/README.md)                                                    |
| 04    | `04_Pengembangan_Aplikasi` | Ringkasan implementasi dan tautan source code                     | Selesai | [README pengembangan](04_Pengembangan_Aplikasi/README.md)                                     |
| 05    | `05_Pengujian_Sistem`      | Laporan test otomatis, black-box, UAT, keamanan                   | Selesai | [laporan-pengujian.md](05_Pengujian_Sistem/laporan-pengujian.md)                              |
| 06    | `06_Aplikasi_Final`        | Status deployment, verifikasi, checklist produksi                 | Selesai | [README aplikasi final](06_Aplikasi_Final/README.md)                                          |
| 07    | `07_Laporan_Akhir`         | Panduan penggunaan aplikasi                                       | Selesai | [panduan-penggunaan-aplikasi.md](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)             |

## Dokumen Pendukung

| Dokumen        | Isi                                              |
| -------------- | ------------------------------------------------ |
| `DESIGN.md`    | Design system Neon Arena, token, komponen, aturan |
| `README.md`    | Instalasi, akun demo, ringkasan fitur             |
| `AGENTS.md`    | Konvensi kerja agent dan konteks proyek           |
| `panduan-favicon-splash.md` | Cara pakai aset favicon & splash di tiga proyek |

## Catatan Status

- Semua tahap 00–07 telah dijalankan.
- Deployment ke Laravel Cloud belum dilakukan karena kredensial hosting tidak
  tersedia; panduan lengkap tersedia di dokumen 06.
- Screenshot asli tersimpan di `03_Desain_UI_UX/Screenshot/`.

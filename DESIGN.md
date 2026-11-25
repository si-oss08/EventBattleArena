# DESIGN.md — Neon Arena

| Atribut       | Keterangan                                                  |
| ------------- | ----------------------------------------------------------- |
| Proyek        | BattleArena                                                 |
| Versi dokumen | 1.0                                                         |
| Tanggal       | 24 Nov 2026                                                 |
| Status        | Final                                                       |
| Penyusun      | Tim BattleArena                                             |
| Referensi     | `docs/02_Rancangan_Sistem/rancangan-sistem.md` bagian 6      |

## 1. Warna

Tema **Neon Arena** mengambil atmosfer arena esports malam: kanvas gelap,
panel arang, garis tipis, dan satu aksen neon hijau. Ungu hanya dipakai sebagai
aksen sekunder pada grafik dan ilustrasi, bukan pada tombol utama.

### 1.1 Permukaan

| Token          | Hex       | Pemakaian                                       |
| -------------- | --------- | ----------------------------------------------- |
| `canvas`       | `#060A10` | Latar halaman dan area kosong                   |
| `surface`      | `#0B111B` | Kartu, panel, sidebar, navbar                   |
| `surface-2`    | `#121A27` | Header tabel, input, hover panel                |
| `raised`       | `#162233` | Elemen terangkat, state aktif menu              |
| `line`         | `#1E2A3A` | Border 1 px seluruh komponen                    |
| `line-strong`  | `#2C3E55` | Border fokus, pemisah tabel, scrollbar          |

### 1.2 Teks

| Token   | Hex       | Pemakaian                                      |
| ------- | --------- | ---------------------------------------------- |
| `ink`   | `#F1F6FF` | Judul, angka utama, teks penting               |
| `muted` | `#9AA7B8` | Deskripsi, label sekunder, metadata            |
| `faint` | `#5E6B7E` | Placeholder, teks nonaktif, keterangan kecil   |

### 1.3 Aksen dan Semantik

| Token          | Hex       | Pemakaian                                             |
| -------------- | --------- | ----------------------------------------------------- |
| `accent`       | `#2EE59B` | Tombol utama, tautan aktif, garis fokus, status aktif |
| `accent-hover` | `#5CF7B4` | Hover tombol utama                                    |
| `accent-soft`  | `#123528` | Latar badge sukses dan highlight ringan               |
| `danger`       | `#FF4D6D` | Hapus, tolak, error, kekalahan                        |
| `warning`      | `#F5B83D` | Peringatan, status menunggu                           |
| `info`         | `#6EA8FF` | Informasi netral, status dijadwalkan                  |
| `violet`       | `#8B7BFF` | Grafik sekunder, aksen dekoratif                      |

Aturan:

- Hanya satu aksen utama per layar: `accent`. Warna semantik hanya untuk makna
  status, bukan dekorasi.
- `danger` dilarang untuk tombol non-destruktif.
- Status selalu disertai teks, tidak hanya warna.
- Teks utama di atas `canvas`/`surface` memiliki kontras minimal 4.5:1.

### 1.4 Warna Terlarang

Jangan memakai `blue-500`, `purple-500`, `emerald-500`, `rose-500`, atau warna
Tailwind default lain di luar token. Jangan memakai gradient neon penuh layar,
glassmorphism, atau bayangan berwarna besar.

## 2. Tipografi

| Peran   | Font       | Berat       | Pemakaian                                  |
| ------- | ---------- | ----------- | ------------------------------------------ |
| Display | `Rajdhani` | 600–700     | Judul halaman, angka statistik, nama tim    |
| Body    | `Inter`    | 400–600     | Paragraf, label, tombol, tabel              |

Skala:

| Kelas          | Ukuran / line-height | Pemakaian                        |
| -------------- | -------------------- | -------------------------------- |
| `text-4xl`     | 36 / 40              | Hero judul                       |
| `text-2xl`     | 24 / 32              | Judul halaman                    |
| `text-xl`      | 20 / 28              | Judul kartu                      |
| `text-sm`      | 14 / 20              | Body standar, tabel              |
| `text-xs`      | 12 / 16              | Eyebrow, metadata, badge         |

Aturan:

- Eyebrow: huruf kapital, tracking lebar, warna `accent`.
- Judul memakai `font-display`; jangan memakai Rajdhani untuk paragraf panjang.
- Angka statistik memakai Rajdhani dengan tabular numbers bila tersedia.
- Maksimal dua keluarga font.

## 3. Bentuk dan Elevation

| Token         | Nilai                        | Pemakaian                          |
| ------------- | ---------------------------- | ---------------------------------- |
| Radius kecil  | `4px` (`rounded-sm`)         | Badge, input kecil                 |
| Radius sedang | `8px` (`rounded-lg`)         | Kartu, tombol, panel               |
| Radius besar  | `12px` (`rounded-xl`)        | Modal, hero panel                  |
| Border        | `1px solid #1E2A3A`          | Semua permukaan                    |
| Shadow        | `0 1px 0 rgba(0,0,0,.4)`     | Hanya kartu terangkat, sangat tipis |
| Neon line     | `1px` aksen, opacity 20–35%  | Pemisah hero dan aksen dekoratif   |

Jangan memakai shadow besar, glow menyeluruh, atau radius > 16 px.

## 4. Komponen

### 4.1 Tombol

| Varian    | Latar            | Teks              | Border             | Pemakaian              |
| --------- | ---------------- | ----------------- | ------------------ | ---------------------- |
| Primary   | `#2EE59B`        | `#04140D`         | transparan         | Aksi utama             |
| Secondary | `#121A27`        | `#F1F6FF`         | `#1E2A3A`          | Aksi sekunder          |
| Ghost     | transparan       | `#9AA7B8`         | transparan         | Aksi tersier, ikon      |
| Danger    | `#FF4D6D`        | `#1A0208`         | transparan         | Hapus, tolak           |

- Tinggi minimum 40 px desktop, 44 px mobile.
- Fokus: ring 2 px `accent` dengan offset 2 px.
- Tombol nonaktif memakai opacity 50% dan kursor default.

### 4.2 Form

- Label selalu tampil di atas input, terhubung dengan `for`/`id`.
- Input memakai latar `surface-2`, border `line`, radius 8 px, tinggi 40 px.
- Placeholder `faint`; teks input `ink`.
- Pesan error di bawah input, warna `danger`, dengan ikon/teks.
- Form satu kolom pada 375 px; dua kolom pada ≥768 px bila field saling terkait.

### 4.3 Kartu

- Latar `surface`, border `line`, radius 8 px, padding 20–24 px.
- Judul kartu memakai `font-display` 18–20 px.
- Hover hanya mengubah border menjadi `line-strong`, bukan mengangkat kartu.

### 4.4 Tabel

- Header `surface-2`, teks kapital kecil `muted`.
- Baris dipisahkan border `line`.
- Tabel lebar memakai wrapper `overflow-x-auto`; pada mobile boleh berubah
  menjadi daftar kartu dengan label.
- Angka rata kanan; nama tim rata kiri.

### 4.5 Badge Status

| Status                 | Gaya                                       |
| ---------------------- | ------------------------------------------ |
| Draf                   | Abu `surface-2`, teks `muted`              |
| Pendaftaran            | Biru `info` 15% latar, teks `info`         |
| Berlangsung            | Hijau `accent` 15% latar, teks `accent`    |
| Selesai                | Ungu `violet` 15% latar, teks `violet`     |
| Dibatalkan/Ditolak     | Merah `danger` 15% latar, teks `danger`    |
| Menunggu               | Kuning `warning` 15% latar, teks `warning` |
| Disetujui              | Hijau `accent` 15% latar, teks `accent`    |
| Dijadwalkan            | Biru `info` 15% latar, teks `info`         |

Badge selalu memuat teks; titik warna hanya pendukung.

### 4.6 Sidebar

- Latar `surface`, border kanan `line`.
- Item aktif memakai latar `sidebar-accent` dan garis kiri aksen 2 px.
- Di mobile menjadi sheet/drawer dengan tombol menu 44 px.
- Menu dikelompokkan per peran: peserta dan admin.

### 4.7 Empty State

- Ikon garis 32 px `faint`, judul `ink`, deskripsi `muted`.
- Selalu menyertakan CTA yang relevan (misalnya **Buat Tim** atau **Buat Turnamen**).

### 4.8 Pagination

- Tombol persegi 36×36 px dengan border `line`.
- Halaman aktif memakai latar `accent` dan teks gelap.
- Mempertahankan query filter.

### 4.9 Modal Konfirmasi

- Overlay hitam 70%, panel `surface` radius 12 px.
- Judul tegas, deskripsi dampak, tombol batal (secondary) dan konfirmasi (danger).
- Fokus awal pada tombol batal; Escape menutup.

### 4.10 Bracket

- Kolom per babak, kartu pertandingan 240 px.
- Nama tim, skor, dan status; pemenang ditandai border aksen dan teks tebal.
- Mobile: scroll horizontal dengan indikator babak; tidak mengecilkan font < 12 px.

## 5. Layout dan Spacing

- Container maksimum 1280 px dengan padding 16/24/32 px.
- Grid 12 kolom; jarak antar kartu 16 px (mobile) dan 24 px (desktop).
- Section vertikal 48–80 px.
- Padding kartu 20–24 px; header halaman 24–32 px.
- Navbar publik tinggi 64 px; header dashboard 56 px.

## 6. Responsif

| Lebar   | Perilaku                                                                  |
| ------- | ------------------------------------------------------------------------- |
| 375 px  | Satu kolom, sidebar drawer, tabel scroll/kartu, bracket scroll horizontal |
| 768 px  | Dua kolom statistik/form, navigasi tetap ringkas                           |
| 1280 px | Sidebar tetap, tiga kolom statistik, tabel penuh                           |

Tidak boleh ada overflow horizontal pada body. Tabel dan bracket yang lebar
memakai kontainer scroll sendiri.

## 7. Aksesibilitas

- Kontras teks minimal AA (4.5:1 untuk body, 3:1 untuk teks besar).
- Focus ring terlihat pada semua elemen interaktif.
- Semua input memiliki label; ikon dekoratif `aria-hidden`.
- Target sentuh minimal 44×44 px.
- Urutan heading logis; satu `h1` per halaman.
- Status tidak hanya dibedakan warna.
- Tombol destruktif selalu meminta konfirmasi.

## 8. Checklist Implementasi

- [x] Token warna diterapkan di `resources/css/app.css`.
- [x] Font Inter dan Rajdhani dimuat melalui build Vite.
- [x] Layout publik, auth, dan dashboard memakai token.
- [x] Tombol, input, kartu, badge, tabel, empty state, pagination, modal.
- [x] Halaman beranda, katalog, detail, bracket, klasemen.
- [x] Dasbor peserta dan admin.
- [x] Halaman error 403, 404, dan 500.
- [x] Bracket responsif dengan scroll horizontal.
- [x] Grafik Chart.js memakai palet grafik proyek.

## 9. Aturan "Jangan"

- Jangan menambah warna di luar token.
- Jangan memakai lebih dari satu aksen utama per layar.
- Jangan memakai Rajdhani untuk paragraf panjang.
- Jangan memakai glassmorphism, gradient neon penuh, atau shadow besar.
- Jangan menyembunyikan label form demi estetika.
- Jangan mengecilkan teks bracket di bawah 12 px.
- Jangan memakai warna saja untuk menyampaikan status.
- Jangan memakai lorem ipsum atau teks Inggris pada antarmuka.

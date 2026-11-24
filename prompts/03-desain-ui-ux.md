# 03 — Desain UI/UX

**Judul proyek:** `BattleArena`

> Cara pakai: kirim seluruh isi file ini ke agent. Tahap ini menghasilkan design
> system dan wireframe. Implementasi halaman penuh dilakukan pada tahap 04.

---

Kamu adalah product designer dan UI engineer. Tugasmu membuat arah visual yang
khas, konsisten, dan bisa langsung diterapkan di Blade + Tailwind CSS 4.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md` bagian 4 dan 5
3. `docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`
4. `docs/02_Rancangan_Sistem/rancangan-sistem.md` bagian 6
5. `docs/02_Rancangan_Sistem/diagram-mermaid.md` (use case dan activity)

## Output

1. `DESIGN.md` di root proyek.
2. Token desain di `resources/css/app.css`.
3. `docs/03_Desain_UI_UX/Wireframe/*.svg` (minimal 12–18 file).
4. `docs/03_Desain_UI_UX/Wireframe/index.md`.
5. `docs/03_Desain_UI_UX/README.md` — ringkasan arah desain dan tautan.

Screenshot asli **belum** dibuat di tahap ini. Screenshot diambil pada tahap 04
setelah UI jadi, lalu disimpan di `03_Desain_UI_UX/Screenshot/`.

## Langkah

### 1. Pilih arah desain

Tentukan dari domain, bukan dari selera acak:

| Aspek     | Isi                                                               |
| --------- | ----------------------------------------------------------------- |
| Nama tema | Neon Arena                                                        |
| Mood      | kompetitif, gelap, energik                                        |
| Mode      | Gelap                                                             |
| Inspirasi | Arena esports malam: lampu sorot ungu, layar besar, garis neon hijau; booth tim; dashboard bracket gelap |
| Alasan    | Meniru atmosfer turnamen MLBB dan membuat bracket, skor, serta klasemen mudah dipindai |

Referensi visual dari user:

1. Mockup dashboard bracket gelap dengan garis neon hijau–ungu dan panel kaca tipis.
2. Foto arena esports malam dengan layar raksasa dan pencahayaan ungu.
3. Foto booth tim MLBB bernuansa merah–kuning dengan pemain dan headset.

Contoh arah:

- Turnamen esports: gelap, aksen neon hijau–kebiruan, kontras tinggi, tipografi
  tegas dan teknis.
- Klinik/kesehatan: terang, bersih, biru-teal lembut, banyak ruang putih.
- Perpustakaan/edukasi: hangat, krem, cokelat, tipografi editorial.
- Marketplace premium: gelap, aksen emas, kontras tinggi.
- Komunitas/kreatif: warna berani, bentuk organik, tipografi besar.

Jangan memakai tema gelap hanya karena contoh. Untuk BattleArena tema gelap
beralasan karena atmosfer arena, tetapi teks tetap harus lolos kontras AA.

### 2. Tulis `DESIGN.md`

Ikuti kerangka di `prompts/referensi/format-dokumen.md` bagian 4. Wajib memuat:

- Token warna permukaan, teks, aksen, dan semantik (sukses/peringatan/danger).
- Setiap token punya hex dan pemakaian.
- Tipografi: font display/body, ukuran, berat, aturan judul/eyebrow/paragraf.
- Radius, border, shadow, elevation.
- Komponen: tombol (primary/secondary/ghost/danger), form, kartu, tabel, badge,
  sidebar, empty state, pagination, modal/konfirmasi.
- Layout dan spacing.
- Responsif dan aksesibilitas.
- Aturan "jangan" yang eksplisit.
- Checklist implementasi.

Aturan:

- Maksimal 2 font keluarga.
- Maksimal 1 warna aksen utama.
- Warna danger hanya untuk destruktif/peringatan.
- Kontras teks minimal WCAG AA.
- Jangan memakai glassmorphism atau shadow besar. Neon hanya dipakai sebagai garis
  dan aksen tipis, dengan aturan jelas di `DESIGN.md`; hindari glow besar di seluruh
  layar.

### 3. Terapkan token di Tailwind

Edit `resources/css/app.css`:

```css
@import 'tailwindcss';

@theme {
    --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
    --font-display: 'Rajdhani', 'Inter', sans-serif;

    --color-canvas: #060A10;
    --color-surface: #0B111B;
    --color-surface-2: #121A27;
    --color-line: #1E2A3A;
    --color-ink: #F1F6FF;
    --color-muted: #9AA7B8;
    --color-faint: #5E6B7E;
    --color-accent: #2EE59B;
    --color-accent-hover: #5CF7B4;
    --color-danger: #FF4D6D;
}
```

Palet di atas adalah titik awal bertema gelap neon; finalkan hex dan aturan
pemakaiannya di `DESIGN.md` sebelum membuat wireframe.

Tambahkan base style: background, color, font display untuk heading, focus ring,
selection. Jangan menghapus token/pagination source yang sudah ada.

Buat kelas komponen di `@layer components` hanya jika dipakai berulang:
`.btn-primary`, `.btn-secondary`, `.btn-ghost`, `.btn-danger`, `.input`, `.select`,
`.card`, `.badge`, `.table`.

Jika font eksternal dipakai, muat secara lokal atau lewat build, bukan CDN.

### 4. Buat wireframe

Buat wireframe low-fidelity untuk setiap halaman di inventaris tahap 02.

Aturan file:

- Format SVG, grayscale, tanpa warna final.
- Nama: `01-beranda.svg`, `02-daftar-turnamen.svg`, `03-detail-turnamen.svg`,
  `04-bracket.svg`, `05-klasemen.svg`, dst.
- Setiap SVG memuat: judul halaman, peran, rute, viewport (desktop/mobile),
  blok konten, tombol utama, dan state penting.
- Halaman CRUD yang polanya sama boleh memakai satu wireframe dengan catatan variasi
  di `index.md`.
- Minimal 12–18 file; utamakan halaman publik, auth, dasbor tiap peran, transaksi
  inti, dan satu contoh CRUD per peran.
- Gunakan ukuran konsisten, misalnya 1440×900 untuk desktop dan 390×844 untuk mobile.
- Jangan memakai gambar stok; gunakan placeholder abu-abu berlabel.

Buat `index.md`:

| File | Halaman | Peran | Rute | Catatan |
| ---- | ------- | ----- | ---- | ------- |

### 5. Rancang state dan komponen

Untuk setiap halaman penting, tentukan:

- State normal.
- State kosong (belum ada data) dengan CTA.
- State error validasi.
- State sukses (flash message).
- State 403 dan 404.
- State loading jika memakai interaksi async.

Buat inventaris komponen Blade yang akan dibuat di tahap 04:

| Komponen          | Dipakai di                        | Varian                 |
| ----------------- | --------------------------------- | ---------------------- |
| `x-navbar`        | halaman publik                    | publik, auth           |
| `x-card`          | turnamen, tim, dasbor             | default, hover         |
| `x-badge-status`  | turnamen, pendaftaran, pertandingan | draf, aktif, selesai |
| `x-bracket-match` | bracket publik dan admin          | normal, selesai, live  |
| `x-stat-card`     | dasbor admin dan peserta          | default, tren          |
| ...               | ...                               | ...                    |

### 6. Responsif dan aksesibilitas

- Tentukan perilaku di 375, 768, dan 1280 px.
- Sidebar dashboard: drawer di mobile, tetap di desktop.
- Tabel lebar: scroll horizontal atau berubah menjadi kartu.
- Bracket: scroll horizontal dengan indikator babak, atau daftar kartu per babak
  di mobile; jangan mengecilkan teks sampai tidak terbaca.
- Form: satu kolom di mobile, dua kolom di desktop jika relevan.
- Target sentuh minimal 44×44 px.
- Focus ring terlihat di semua elemen interaktif.
- Label form selalu terhubung ke input.
- Jangan mengandalkan warna saja untuk menyampaikan status.

### 7. Periksa ulang

- [ ] `DESIGN.md` lengkap dan setiap token punya hex.
- [ ] Token diterapkan di `resources/css/app.css`.
- [ ] Tidak ada warna di luar palet di wireframe/token.
- [ ] Minimal 12–18 wireframe, semua halaman utama tercakup.
- [ ] Setiap wireframe punya peran, rute, dan state.
- [ ] `index.md` mencantumkan semua file.
- [ ] Kontras AA dan target sentuh 44 px.
- [ ] Ada aturan untuk 375/768/1280.
- [ ] Tidak ada lorem ipsum atau gambar stok.
- [ ] Arah desain beralasan, bukan menyalin EventSphere.

## Laporkan

Tulis ringkasan:

- Nama tema dan 3 kata mood.
- Palet utama (3–5 hex).
- Font display dan body.
- Jumlah wireframe dan halaman yang tercakup.
- Keputusan desain yang paling berisiko (misalnya tema gelap, tabel lebar).
- Path `DESIGN.md`, `app.css`, dan folder wireframe.

Jangan lanjut ke tahap 04 sebelum design system dan wireframe disetujui secara
visual. Tampilkan screenshot wireframe utama jika preview tersedia.

# 01 — Analisis Kebutuhan

**Judul proyek:** `BattleArena`
**Deskripsi singkat:** `Platform manajemen turnamen esports Mobile Legends: Bang Bang (MLBB) berbasis web.`
**Kelompok / penyusun (opsional):** `—`

> Cara pakai: kirim seluruh isi file ini ke agent. Konteks domain di bawah sudah
> ditetapkan; tahap ini hanya menghasilkan dokumen kebutuhan, belum ada kode
> aplikasi.

Konteks yang sudah ditetapkan:

- **Masalah:** pendaftaran tim masih lewat chat/spreadsheet, bracket dan jadwal
  disusun manual, hasil pertandingan tersebar, dan klasemen tidak transparan.
- **Peran:** pengunjung publik; Administrator; Kapten Tim; Anggota Tim.
- **Publik:** beranda (turnamen terbaru, sedang berlangsung, pengumuman,
  statistik), daftar turnamen, detail turnamen (persyaratan, format, jadwal,
  hadiah), bracket, hasil dan klasemen.
- **Peserta:** registrasi/login, profil, membuat tim dan logo, mengelola anggota
  (kapten, pemain utama, cadangan, ID dan nickname MLBB), mendaftarkan tim,
  memantau status pendaftaran, jadwal, riwayat pertandingan, notifikasi.
- **Administrator:** dasbor statistik dan grafik, CRUD turnamen (kategori,
  tanggal, slot, hadiah, status), verifikasi tim, bracket otomatis, jadwal,
  input skor, penentuan pemenang, laporan dan export PDF/Excel.
- **Format:** Single Elimination, Double Elimination, Round Robin, Group Stage.
- **Prioritas:** (1) autentikasi, dasbor, manajemen turnamen, pendaftaran tim dan
  pemain, verifikasi; (2) bracket, jadwal, input skor, pemenang, klasemen;
  (3) notifikasi, riwayat pertandingan, laporan, export, audit log.

---

Kamu adalah business analyst dan system analyst. Tugasmu mengubah satu judul proyek
menjadi dokumen analisis kebutuhan yang lengkap, terukur, dan bisa langsung
diturunkan menjadi rancangan serta pengujian.

## Baca dulu

1. `prompts/referensi/standar-proyek.md`
2. `prompts/referensi/format-dokumen.md` bagian 1
3. `prompts/referensi/contoh-eventsphere.md`
4. `README.md`, `AGENTS.md`, dan `docs/README.md` jika sudah ada

## Output

`docs/01_Analisis_Kebutuhan/analisis-kebutuhan.md`

Gunakan kerangka wajib di `prompts/referensi/format-dokumen.md`. Jangan membuat file lain
kecuali user meminta ringkasan terpisah.

## Langkah

### 1. Tetapkan domain dan asumsi

Tulis di bagian awal:

- Nama proyek dan tagline.
- Satu paragraf: masalah nyata apa yang diselesaikan, siapa yang terdampak, dan
  mengapa solusi web relevan.
- Asumsi yang diturunkan dari judul: jenis organisasi, skala pengguna, model
  operasional, apakah ada transaksi uang, apakah ada unggah berkas.
- Pertanyaan terbuka hanya jika benar-benar memblokir. Selain itu, pilih default
  paling wajar dan lanjut.

Jangan menyalin domain EventSphere. Untuk BattleArena, domainnya turnamen esports
MLBB; fitur dan entitasnya harus mengikuti domain itu.

### 2. Identifikasi masalah

Buat 6–8 masalah dengan tabel:

|  No | Masalah | Dampak | Kebutuhan terkait |
| --: | ------- | ------ | ----------------- |

Masalah harus spesifik dan berasal dari proses manual yang realistis. Hindari
masalah generik seperti "belum ada sistem" tanpa menjelaskan dampaknya.

### 3. Tujuan dan manfaat

- 4–5 tujuan yang terukur. Contoh: "memungkinkan pencarian data berdasarkan tiga
  kriteria dalam satu halaman".
- Tabel manfaat per aktor: pengunjung, tiga peran terautentikasi, dan organisasi.

### 4. Ruang lingkup

Tabel dua kolom:

| Termasuk | Tidak termasuk |
| -------- | -------------- |
| ...      | ...            |

Wajib mengecualikan hal yang tidak akan dikerjakan, misalnya payment gateway,
email transaksional, aplikasi mobile, verifikasi KTP, atau ekspor PDF — kecuali
user memintanya. Ruang lingkup yang jelas mencegah fitur melebar.

### 5. Aktor dan hak akses

Tentukan:

- **Pengunjung publik** (belum login).
- **Tiga peran terautentikasi** yang relevan dengan domain.

Contoh pemetaan:

| Domain          | Peran 1       | Peran 2    | Peran 3     |
| --------------- | ------------- | ---------- | ----------- |
| Turnamen esports | Administrator | Kapten Tim | Anggota Tim |
| Marketplace     | Admin         | Penjual    | Pembeli     |
| Perpustakaan    | Admin         | Pustakawan | Anggota     |
| Klinik          | Admin         | Dokter     | Pasien      |
| Kursus          | Admin         | Instruktur | Siswa       |
| Kos             | Admin         | Pemilik    | Pencari     |

Untuk BattleArena, kapten mengelola tim dan pendaftaran; anggota hanya melihat
data timnya. Administrator mengelola seluruh turnamen, verifikasi, bracket, jadwal,
skor, pemenang, dan laporan.

Buat tabel aktor: nama, deskripsi, hak akses utama. Jelaskan bahwa pembatasan
diterapkan berlapis (middleware peran, policy kepemilikan, validasi).

### 6. Kebutuhan fungsional

Target standar: **24–32 kebutuhan**, dikelompokkan per modul. Setiap baris wajib
memuat:

| ID  | Kebutuhan | Aktor | Deskripsi | Kriteria penerimaan |
| --- | --------- | ----- | --------- | ------------------- |

Aturan:

- ID berurutan `F-01` sampai `F-32`; jangan melompati nomor.
- Setiap kebutuhan punya aktor yang jelas.
- Kriteria penerimaan harus bisa diuji: hasil yang terlihat, status, atau pesan.
- Satu kebutuhan = satu kemampuan; jangan menggabungkan CRUD menjadi satu baris
  jika pengujiannya berbeda.
- Sertakan kebutuhan negatif penting: penolakan duplikasi, kuota penuh, akses
  ditolak, data tidak ditemukan.

Kelompok modul yang disarankan:

1. Autentikasi, profil, dan notifikasi (4–6 F).
2. Katalog turnamen publik, bracket, dan klasemen (4–6 F).
3. Tim, anggota tim, dan pendaftaran turnamen (5–7 F).
4. Verifikasi peserta dan pengelolaan turnamen (5–7 F).
5. Bracket, jadwal, input hasil, dan pemenang (5–7 F).
6. Dasbor, statistik, dan laporan (2–4 F).

### 7. Kebutuhan non-fungsional

Target: **8–12 NF**. Kelompok:

- Performa: halaman utama < 2 detik pada data demo; query daftar memakai pagination.
- Keamanan: password hash, CSRF, RBAC, validasi, otorisasi kepemilikan.
- Usability: alur inti maksimal 5 langkah; pesan error jelas.
- Kompatibilitas: Chrome/Firefox/Edge versi terbaru; responsif 375–1280 px;
  bracket lebar tetap terbaca lewat scroll horizontal atau tampilan kartu.
- Reliabilitas: data konsisten saat operasi gagal; transaksi database.
- Maintainability: struktur MVC, test otomatis, formatter.
- Aksesibilitas: kontras AA, label form, navigasi keyboard.
- Lokalisasi: Bahasa Indonesia, Rupiah, tanggal Indonesia.

Setiap NF harus punya cara verifikasi.

### 8. Aturan bisnis

Target: **10–15 BR**. Setiap aturan wajib:

| ID  | Aturan | Alasan | Modul penegak |
| --- | ------ | ------ | ------------- |

Contoh pola yang perlu ada (sesuaikan domain):

- Satu tim hanya boleh mendaftar satu kali pada turnamen yang sama.
- Pendaftaran ditolak jika slot penuh, pendaftaran ditutup, atau komposisi tim
  belum memenuhi syarat minimal.
- Kapten hanya bisa mengelola tim, anggota, dan pendaftaran miliknya sendiri.
- Anggota tim tidak bisa mengubah data tim atau mendaftarkan tim.
- Status pendaftaran hanya berpindah dari Menunggu ke Disetujui atau Ditolak.
- Bracket hanya bisa dibuat jika sudah ada minimal dua tim disetujui.
- Skor hanya bisa diinput administrator; pemenang ditentukan dari skor, bukan
  input bebas.
- Tim yang kalah pada single elimination tidak boleh muncul di babak berikutnya.
- Jadwal pertandingan harus berada di dalam rentang tanggal turnamen.
- Turnamen yang sudah selesai tidak bisa diubah bracket atau skornya tanpa
  tindakan khusus administrator.
- Turnamen yang sudah memiliki pertandingan tidak boleh dihapus sembarangan.
- ID MLBB tidak boleh duplikat dalam satu tim.
- Logo tim wajib berupa gambar dengan ukuran dan tipe yang divalidasi.
- Peran tidak boleh dinaikkan sendiri lewat form registrasi atau profil.
- Admin tidak bisa menghapus akunnya sendiri.

### 9. Entitas data dan relasi

Target: **4–7 entitas**. Untuk setiap entitas:

- Nama dan fungsi.
- Atribut kunci (bukan SQL lengkap).
- Relasi dan kardinalitas.
- Kunci bisnis yang unik.

Contoh: `User`, `Team`, `TeamMember`, `Tournament`, `Registration`, `Match`.

Jangan membuat entitas yang tidak dipakai oleh satu pun F.

### 10. Alur proses utama

Tulis minimal tiga alur bernomor:

1. Registrasi dan login pengguna, termasuk pengalihan ke dasbor sesuai peran.
2. Alur peserta: kapten membuat tim, menambah anggota, mendaftarkan tim ke
   turnamen, lalu memantau status verifikasi.
3. Alur administrator: memverifikasi tim, membuat bracket dan jadwal, menginput
   skor, memproses tim yang lolos, lalu menetapkan pemenang.

Setiap langkah menyebut aktor, aksi, dan hasil. Sertakan alur gagal (slot penuh,
duplikasi pendaftaran, akses ditolak, skor tidak valid, data tidak ditemukan).

### 11. Matriks aktor terhadap fitur

Tabel aktor × modul dengan tanda `✓` atau `—`. Pastikan tidak ada fitur tanpa aktor.

### 12. Prioritas dan rekomendasi

- Kelompokkan F ke `Wajib`, `Sebaiknya`, `Bisa nanti` (MoSCoW). Selaraskan dengan
  prioritas tiga tahap di konteks proyek.
- Tulis 3–5 rekomendasi pengembangan berikutnya yang tidak masuk ruang lingkup.
- Tulis kesenjangan antara kondisi ideal dan cakupan proyek.

### 13. Periksa ulang

Sebelum selesai:

- [ ] Jumlah F/NF/BR memenuhi target skala.
- [ ] Setiap F punya aktor dan kriteria penerimaan.
- [ ] Setiap BR merujuk minimal satu F.
- [ ] Setiap entitas dipakai minimal satu F.
- [ ] Tiga alur utama lengkap, termasuk kegagalan.
- [ ] Ruang lingkup "tidak termasuk" jelas.
- [ ] Tidak ada fitur pembayaran/email/mobile yang tidak diminta.
- [ ] Tidak ada nama atau cerita yang disalin dari EventSphere.
- [ ] Semua istilah konsisten dengan judul proyek.
- [ ] Bagian asumsi menjelaskan keputusan yang diturunkan dari judul.

## Laporkan

Tulis ringkasan 5–8 baris:

- Domain dan tiga peran yang dipilih.
- Jumlah F/NF/BR.
- Tiga fitur paling penting.
- Tiga hal yang sengaja dikecualikan.
- Asumsi paling berisiko.
- Path dokumen yang dibuat.

Jangan lanjut ke tahap 02 sebelum dokumen ini selesai dan lolos checklist.

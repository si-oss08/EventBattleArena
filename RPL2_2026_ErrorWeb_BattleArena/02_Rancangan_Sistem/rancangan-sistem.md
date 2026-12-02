# Dokumen Rancangan Sistem BattleArena

**Platform Manajemen Turnamen Esports Mobile Legends: Bang Bang Berbasis Web**

| Atribut        | Keterangan                                                          |
| -------------- | ------------------------------------------------------------------- |
| Proyek         | BattleArena                                                         |
| Kelompok       | ErrorWeb — Kelas 5.2                                                |
| Penyusun       | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)            |
| Dosen Pengampu | Zikrul Khalid                                                       |
| Versi dokumen  | 1.1                                                                 |
| Tanggal        | 26 November 2026                                                    |
| Status         | Final                                                               |
| Referensi      | `../01_Analisis_Kebutuhan/analisis-kebutuhan.md`, `diagram-mermaid.md`, `Diagram/` |

> **Catatan pembaruan 26 Nov 2026:** Firestore adalah satu-satunya basis data
> untuk data domain. Bagian yang masih menyebut tabel, *foreign key*, *unique
> index*, transaksi SQL, atau MySQL adalah rancangan SQL awal yang kini menjadi
> artefak historis; implementasinya memakai `FirestoreModel`, `DataRepository`,
> dan repositori `InMemoryRepository` pada test. Detail verifikasi ada di dokumen
> 04, 05, dan 06.

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen ini menerjemahkan kebutuhan pada dokumen 01 menjadi rancangan teknis
yang dapat langsung diimplementasikan: arsitektur, modul, hak akses, rute,
skema basis data, proses bisnis, antarmuka, keamanan, dan deployment.

### 1.2 Ruang Lingkup

| Aspek       | Cakupan                                                                                          |
| ----------- | ------------------------------------------------------------------------------------------------ |
| Arsitektur  | Monolitik modular Laravel, Inertia.js, Vue 3, server-driven routing                              |
| Modul       | Autentikasi, katalog turnamen, tim dan roster, pendaftaran, verifikasi, bracket, jadwal, hasil, klasemen, laporan |
| Basis data  | 7 koleksi Firestore: users, teams, team_members, tournaments, registrations, matches, announcements (migrasi SQL historis) |
| Antarmuka   | 24 halaman publik, peserta, dan admin; responsif 375–1280 px                                     |
| Keamanan    | Sesi, RBAC middleware, policy, Form Request, CSRF, validasi repositori                            |
| Deployment  | Laravel Herd lokal + InfinityFree (publik, HTTP)                                                 |

Tidak dirancang: API publik terpisah, aplikasi mobile, payment gateway, login
sosial, notifikasi push, dan multi-organisasi.

### 1.3 Dokumen Terkait

- [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md)
- [`diagram-mermaid.md`](diagram-mermaid.md) dan [`Diagram/`](Diagram/)
- [`../03_Desain_UI_UX/README.md`](../03_Desain_UI_UX/README.md)
- [`../../DESIGN.md`](../../DESIGN.md)
- [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md)

## 2. Arsitektur Sistem

### 2.1 Gaya Arsitektur

BattleArena memakai **monolitik modular** dengan **server-driven Inertia SPA**.
Laravel menangani routing, autentikasi, otorisasi, validasi, dan query; Inertia
mengirim nama komponen Vue beserta props JSON ke klien. Vue merender halaman
tanpa API terpisah. Alasan:

1. Satu basis kode dan satu deployment untuk seluruh peran.
2. Otorisasi dan aturan bisnis tetap di server sehingga tidak dapat dilewati.
3. Navigasi terasa cepat tanpa membangun REST API dan token management.
4. Lebih mudah diuji dengan feature test HTTP memakai repositori dalam memori.

### 2.2 Diagram Arsitektur

```mermaid
flowchart LR
    B[Browser / Inertia Client] --> R[Router web.php]
    R --> M[Middleware auth + role]
    M --> C[Controller]
    C --> F[Form Request + Policy]
    F --> S[Service Domain]
    S --> E[FirestoreModel / FirestoreQueryBuilder]
    E --> R[DataRepository: FirestoreRepository]
    R --> D[(Firestore Admin SDK)]
    C --> P[Inertia Props]
    P --> V[Vue Page + Layout]
    V --> B
```

### 2.3 Komponen Utama

| Komponen                | Lokasi                                   | Tanggung jawab                                        |
| ----------------------- | ---------------------------------------- | ----------------------------------------------------- |
| Routing                 | `routes/web.php`, `routes/settings.php`  | Nama rute, prefix peran, pengelompokan middleware      |
| Middleware peran        | `app/Http/Middleware/EnsureUserHasRole`  | Menolak akses 403 jika peran tidak sesuai              |
| Controller publik       | `app/Http/Controllers`                   | Beranda, katalog, detail, bracket, klasemen            |
| Controller peserta      | `app/Http/Controllers/Peserta`           | Tim, roster, pendaftaran, jadwal, riwayat, notifikasi   |
| Controller admin        | `app/Http/Controllers/Admin`             | Turnamen, verifikasi, bracket, pertandingan, laporan   |
| Form Request            | `app/Http/Requests`                      | Validasi seluruh aksi tulis dengan pesan Indonesia     |
| Service domain          | `app/Services`                           | Pendaftaran, bracket, skor, klasemen, laporan          |
| Abstraksi data          | `app/Services/DataRepository.php`        | Kontrak repositori untuk Firestore dan test            |
| Repositori              | `app/Services/FirestoreRepository.php`, `InMemoryRepository.php` | Tulis/baca dokumen Firestore; fake test dalam memori |
| Policy                  | `app/Policies`                           | Kepemilikan tim dan pendaftaran                        |
| Model + enum            | `app/Models`, `app/Enums`                | `FirestoreModel` (turunan Eloquent), relasi, cast, scope, label status |
| Halaman Inertia         | `resources/js/pages`                     | Tampilan per peran                                     |
| Layout dan komponen     | `resources/js/layouts`, `components`     | Public layout, app sidebar, kartu, badge, bracket      |
| Token desain            | `resources/css/app.css`, `DESIGN.md`     | Warna, tipografi, komponen Neon Arena                  |

### 2.4 Alur Request

Contoh membuka `GET /turnamen/{slug}/bracket`:

1. `routes/web.php` mencocokkan rute `tournaments.bracket`.
2. Middleware `web` menjalankan sesi, CSRF, dan `HandleInertiaRequests`.
3. `TournamentController@bracket` memuat turnamen via route model binding slug.
4. Controller memuat pertandingan dan tim melalui repositori (`FirestoreQueryBuilder`).
5. `Inertia::render('public/Tournaments/Bracket', [...])` mengirim props.
6. `resources/js/app.ts` memilih layout publik dan memuat komponen Vue.
7. Vue merender bracket; respons pertama menyertakan data di atribut `data-page`.

### 2.5 Lingkungan Runtime

| Komponen     | Versi / Nilai                              |
| ------------ | ------------------------------------------ |
| PHP          | 8.4                                        |
| Laravel      | 13.x                                       |
| Inertia      | 3.x (inertia-laravel, @inertiajs/vue3)     |
| Vue          | 3.5                                        |
| Tailwind CSS | 4.x                                        |
| Chart.js     | 4.x                                        |
| Basis data   | Firebase Firestore (Admin SDK 7.3.0), server-side saja |
| Node         | 20+                                        |
| Lokal        | Laravel Herd `http://EventBattleArena.test`     |

## 3. Rancangan Modul

### 3.1 Peta Modul

| Modul                    | Fitur                                                             | F terkait                       |
| ------------------------ | ----------------------------------------------------------------- | ------------------------------- |
| Autentikasi dan profil   | Registrasi, login, logout, profil, kata sandi, notifikasi         | F-01 – F-05                     |
| Katalog publik           | Beranda, daftar, detail, bracket, klasemen                        | F-06 – F-10                     |
| Tim dan roster           | CRUD tim, logo, anggota                                           | F-11 – F-14                     |
| Pendaftaran              | Daftar turnamen, status, pembatalan                               | F-15, F-16                      |
| Jadwal peserta           | Jadwal dan riwayat tim                                            | F-17, F-18                      |
| Pengelolaan turnamen     | CRUD turnamen, pengumuman                                         | F-19, F-27                      |
| Verifikasi               | Setujui/tolak pendaftaran                                         | F-20                            |
| Kompetisi                | Bracket, jadwal, skor, pemenang                                   | F-21 – F-25                     |
| Administrasi             | Pengguna dan peran                                                | F-26                            |
| Dasbor dan laporan       | Dasbor peserta/admin, laporan CSV                                 | F-28 – F-30                     |

### 3.2 Matriks Hak Akses

| Aksi                              | Pengunjung | Anggota | Kapten | Admin |
| --------------------------------- | :--------: | :-----: | :----: | :---: |
| Lihat katalog/detail/bracket      |     ✓      |    ✓    |   ✓    |   ✓   |
| Daftar akun                       |     ✓      |    —    |   —    |   —   |
| Lihat dasbor peserta              |     —      |    ✓    |   ✓    |   —   |
| Buat/ubah tim                     |     —      |    —    |   ✓    |   —   |
| Kelola roster                     |     —      |    —    |   ✓    |   —   |
| Daftar/batalkan pendaftaran       |     —      |    —    |   ✓    |   —   |
| Lihat jadwal/riwayat tim          |     —      |    ✓    |   ✓    |   —   |
| Kelola turnamen/pengumuman        |     —      |    —    |   —    |   ✓   |
| Verifikasi pendaftaran            |     —      |    —    |   —    |   ✓   |
| Buat bracket, atur jadwal, skor   |     —      |    —    |   —    |   ✓   |
| Kelola pengguna dan laporan       |     —      |    —    |   —    |   ✓   |

### 3.3 Rancangan Rute dan Middleware

| Method | URI                                          | Nama rute                     | Controller                              | Middleware            |
| ------ | -------------------------------------------- | ----------------------------- | --------------------------------------- | --------------------- |
| GET    | `/`                                          | `home`                        | `HomeController@index`                  | web                   |
| GET    | `/turnamen`                                  | `tournaments.index`           | `TournamentController@index`            | web                   |
| GET    | `/turnamen/{tournament:slug}`                | `tournaments.show`            | `TournamentController@show`             | web                   |
| GET    | `/turnamen/{tournament:slug}/bracket`        | `tournaments.bracket`         | `TournamentController@bracket`          | web                   |
| GET    | `/turnamen/{tournament:slug}/klasemen`       | `tournaments.standings`       | `TournamentController@standings`        | web                   |
| GET    | `/dashboard`                                 | `dashboard`                   | `DashboardController@index`             | auth                  |
| GET    | `/peserta`                                   | `peserta.dashboard`           | `Peserta\DashboardController@index`     | auth, role            |
| GET    | `/peserta/tim`                               | `peserta.teams.index`         | `Peserta\TeamController@index`          | auth, role            |
| GET    | `/peserta/tim/buat`                          | `peserta.teams.create`        | `Peserta\TeamController@create`         | auth, role            |
| POST   | `/peserta/tim`                               | `peserta.teams.store`         | `Peserta\TeamController@store`          | auth, role            |
| GET    | `/peserta/tim/{team}/edit`                   | `peserta.teams.edit`          | `Peserta\TeamController@edit`           | auth, role, policy    |
| PUT    | `/peserta/tim/{team}`                        | `peserta.teams.update`        | `Peserta\TeamController@update`         | auth, role, policy    |
| POST   | `/peserta/tim/{team}/anggota`                | `peserta.members.store`       | `Peserta\TeamMemberController@store`    | auth, role, policy    |
| PUT    | `/peserta/tim/{team}/anggota/{member}`       | `peserta.members.update`      | `Peserta\TeamMemberController@update`   | auth, role, policy    |
| DELETE | `/peserta/tim/{team}/anggota/{member}`       | `peserta.members.destroy`     | `Peserta\TeamMemberController@destroy`  | auth, role, policy    |
| GET    | `/peserta/pendaftaran`                       | `peserta.registrations.index` | `Peserta\RegistrationController@index`  | auth, role            |
| POST   | `/peserta/pendaftaran`                       | `peserta.registrations.store` | `Peserta\RegistrationController@store`  | auth, role, policy    |
| DELETE | `/peserta/pendaftaran/{registration}`        | `peserta.registrations.destroy` | `Peserta\RegistrationController@destroy` | auth, role, policy |
| GET    | `/peserta/jadwal`                            | `peserta.schedule.index`      | `Peserta\ScheduleController@index`      | auth, role            |
| GET    | `/peserta/riwayat`                           | `peserta.history.index`       | `Peserta\ScheduleController@history`    | auth, role            |
| GET    | `/peserta/notifikasi`                        | `peserta.notifications.index` | `Peserta\NotificationController@index`  | auth, role            |
| GET    | `/admin`                                     | `admin.dashboard`             | `Admin\DashboardController@index`       | auth, role            |
| GET    | `/admin/turnamen`                            | `admin.tournaments.index`     | `Admin\TournamentController@index`      | auth, role            |
| GET    | `/admin/turnamen/buat`                       | `admin.tournaments.create`    | `Admin\TournamentController@create`     | auth, role            |
| POST   | `/admin/turnamen`                            | `admin.tournaments.store`     | `Admin\TournamentController@store`      | auth, role            |
| GET    | `/admin/turnamen/{tournament}/edit`          | `admin.tournaments.edit`      | `Admin\TournamentController@edit`       | auth, role            |
| PUT    | `/admin/turnamen/{tournament}`               | `admin.tournaments.update`    | `Admin\TournamentController@update`     | auth, role            |
| DELETE | `/admin/turnamen/{tournament}`               | `admin.tournaments.destroy`   | `Admin\TournamentController@destroy`    | auth, role            |
| GET    | `/admin/verifikasi`                          | `admin.registrations.index`   | `Admin\RegistrationController@index`    | auth, role            |
| PATCH  | `/admin/verifikasi/{registration}/setujui`   | `admin.registrations.approve` | `Admin\RegistrationController@approve`  | auth, role            |
| PATCH  | `/admin/verifikasi/{registration}/tolak`     | `admin.registrations.reject`  | `Admin\RegistrationController@reject`   | auth, role            |
| GET    | `/admin/turnamen/{tournament}/bracket`       | `admin.brackets.show`         | `Admin\BracketController@show`          | auth, role            |
| POST   | `/admin/turnamen/{tournament}/bracket`       | `admin.brackets.generate`     | `Admin\BracketController@generate`      | auth, role            |
| GET    | `/admin/turnamen/{tournament}/jadwal`        | `admin.matches.index`         | `Admin\MatchController@index`           | auth, role            |
| PATCH  | `/admin/pertandingan/{match}/jadwal`         | `admin.matches.schedule`      | `Admin\MatchController@schedule`        | auth, role            |
| PATCH  | `/admin/pertandingan/{match}/skor`           | `admin.matches.score`         | `Admin\MatchController@score`           | auth, role            |
| GET    | `/admin/turnamen/{tournament}/pemenang`      | `admin.tournaments.winner`    | `Admin\TournamentController@winner`     | auth, role            |
| GET    | `/admin/laporan`                             | `admin.reports.index`         | `Admin\ReportController@index`          | auth, role            |
| GET    | `/admin/laporan/{tournament}/csv`            | `admin.reports.export`        | `Admin\ReportController@export`         | auth, role            |
| GET    | `/admin/pengguna`                            | `admin.users.index`           | `Admin\UserController@index`            | auth, role            |
| PATCH  | `/admin/pengguna/{user}/peran`               | `admin.users.role`            | `Admin\UserController@updateRole`       | auth, role            |
| DELETE | `/admin/pengguna/{user}`                     | `admin.users.destroy`         | `Admin\UserController@destroy`          | auth, role            |
| GET    | `/admin/pengumuman`                          | `admin.announcements.index`   | `Admin\AnnouncementController@index`    | auth, role            |
| GET    | `/admin/pengumuman/buat`                     | `admin.announcements.create`  | `Admin\AnnouncementController@create`   | auth, role            |
| POST   | `/admin/pengumuman`                          | `admin.announcements.store`   | `Admin\AnnouncementController@store`    | auth, role            |
| GET    | `/admin/pengumuman/{announcement}/edit`      | `admin.announcements.edit`    | `Admin\AnnouncementController@edit`     | auth, role            |
| PUT    | `/admin/pengumuman/{announcement}`           | `admin.announcements.update`  | `Admin\AnnouncementController@update`   | auth, role            |
| DELETE | `/admin/pengumuman/{announcement}`           | `admin.announcements.destroy` | `Admin\AnnouncementController@destroy`  | auth, role            |

Rute autentikasi (`login`, `register`, `logout`, reset kata sandi) disediakan
Fortify. Rute profil dan keamanan disediakan starter kit pada `routes/settings.php`.

### 3.4 Navigasi per Peran

| Peran     | Menu                                                                                                  |
| --------- | ----------------------------------------------------------------------------------------------------- |
| Publik    | Beranda, Turnamen, Bracket (dari detail), Klasemen (dari detail), Masuk, Daftar                        |
| Anggota   | Dasbor, Tim Saya, Jadwal, Riwayat, Notifikasi, Profil                                                   |
| Kapten    | Dasbor, Tim Saya, Pendaftaran, Jadwal, Riwayat, Notifikasi, Profil                                      |
| Admin     | Dasbor, Turnamen, Verifikasi, Pengguna, Pengumuman, Laporan, Profil                                     |
| Admin per turnamen | Bracket, Jadwal & Hasil, Pemenang, Export CSV                                                  |

## 4. Rancangan Data

Struktur di bagian 4.2–4.5 berasal dari rancangan SQL awal dan dipertahankan
sebagai artefak historis. Implementasi sekarang memakai tujuh koleksi Firestore
dengan nama dan field yang sama; `id` numerik tetap disimpan pada dokumen untuk
kompatibilitas Vue/TypeScript.

### 4.1 Prinsip Perancangan

1. Nama koleksi plural snake_case dan field relasi `{singular}_id`.
2. Setiap dokumen memiliki `id` numerik, `created_at`, dan `updated_at`.
3. Relasi antar dokumen dikelola melalui `FirestoreModel` dan
   `FirestoreBelongsToMany`; tidak ada *foreign key* fisik Firestore.
4. Kunci bisnis (email, slug, `captain_id`, `team_id + mlbb_id`,
   `tournament_id + team_id`) divalidasi di service dan repositori.
5. Status memakai enum string, bukan angka magis.
6. Filter status, format, tanggal, dan jadwal dilakukan di repositori.

### 4.2 Relasi Antar Entitas

```mermaid
erDiagram
    USERS ||--o| TEAMS : "menjadi kapten"
    USERS ||--o{ TEAM_MEMBERS : "terhubung akun"
    TEAMS ||--|{ TEAM_MEMBERS : "memiliki roster"
    TEAMS ||--o{ REGISTRATIONS : "mendaftar"
    TOURNAMENTS ||--o{ REGISTRATIONS : "menerima"
    TOURNAMENTS ||--o{ MATCHES : "menyelenggarakan"
    TEAMS ||--o{ MATCHES : "bertanding"
    TOURNAMENTS ||--o{ ANNOUNCEMENTS : "memiliki pengumuman"
    MATCHES ||--o| MATCHES : "melanjutkan ke"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }
    TEAMS {
        bigint id PK
        bigint captain_id FK
        string name
        string slug UK
        string city
        string logo_path
    }
    TEAM_MEMBERS {
        bigint id PK
        bigint team_id FK
        bigint user_id FK
        string name
        string nickname
        string mlbb_id
        string role
    }
    TOURNAMENTS {
        bigint id PK
        string name
        string slug UK
        string format
        string status
        date registration_start
        date registration_end
        date start_date
        date end_date
        int max_teams
        decimal prize_pool
    }
    REGISTRATIONS {
        bigint id PK
        bigint tournament_id FK
        bigint team_id FK
        string status
        bigint verified_by FK
        timestamp verified_at
    }
    MATCHES {
        bigint id PK
        bigint tournament_id FK
        int round
        int match_number
        bigint team1_id FK
        bigint team2_id FK
        bigint winner_team_id FK
        int team1_score
        int team2_score
        string status
        datetime scheduled_at
        bigint next_match_id FK
    }
    ANNOUNCEMENTS {
        bigint id PK
        bigint tournament_id FK
        string title
        text body
        timestamp published_at
    }
```

### 4.3 Spesifikasi Field Koleksi (mengikuti rancangan tabel historis)

#### `users`

| Kolom             | Tipe          | Null | Default   | Constraint                     |
| ----------------- | ------------- | ---- | --------- | ------------------------------ |
| id                | bigIncrements | no   | —         | PK                             |
| name              | string(255)   | no   | —         |                                |
| email             | string(255)   | no   | —         | unique                         |
| email_verified_at | timestamp     | yes  | null      |                                |
| password          | string        | no   | —         | hash                           |
| role              | string(20)    | no   | `anggota` | index                          |
| remember_token    | string(100)   | yes  | null      |                                |
| timestamps        | timestamp     | no   | —         |                                |

#### `teams`

| Kolom       | Tipe          | Null | Default | Constraint                          |
| ----------- | ------------- | ---- | ------- | ----------------------------------- |
| id          | bigIncrements | no   | —       | PK                                  |
| captain_id  | foreignId     | no   | —       | FK users, unique, restrictOnDelete  |
| name        | string(100)   | no   | —       |                                     |
| slug        | string(120)   | no   | —       | unique                              |
| city        | string(80)    | no   | —       |                                     |
| description | text          | yes  | null    |                                     |
| logo_path   | string        | yes  | null    |                                     |
| timestamps  | timestamp     | no   | —       |                                     |

#### `team_members`

| Kolom     | Tipe          | Null | Default | Constraint                              |
| --------- | ------------- | ---- | ------- | --------------------------------------- |
| id        | bigIncrements | no   | —       | PK                                      |
| team_id   | foreignId     | no   | —       | FK teams cascadeOnDelete                |
| user_id   | foreignId     | yes  | null    | FK users nullOnDelete                   |
| name      | string(100)   | no   | —       |                                         |
| nickname  | string(60)    | no   | —       |                                         |
| mlbb_id   | string(30)    | no   | —       | unique(team_id, mlbb_id)                |
| role      | string(20)    | no   | `utama` | index                                   |
| timestamps| timestamp     | no   | —       |                                         |

#### `tournaments`

| Kolom              | Tipe           | Null | Default  | Constraint        |
| ------------------ | -------------- | ---- | -------- | ----------------- |
| id                 | bigIncrements  | no   | —        | PK                |
| name               | string(120)    | no   | —        |                   |
| slug               | string(140)    | no   | —        | unique            |
| description        | text           | no   | —        |                   |
| format             | string(30)     | no   | —        | index             |
| status             | string(20)     | no   | `draft`  | index             |
| registration_start | date           | no   | —        |                   |
| registration_end   | date           | no   | —        |                   |
| start_date         | date           | no   | —        | index             |
| end_date           | date           | no   | —        |                   |
| max_teams          | unsignedInteger| no   | `8`      |                   |
| prize_pool         | decimal(12,2)  | no   | `0`      |                   |
| rules              | text           | yes  | null     |                   |
| timestamps         | timestamp      | no   | —        |                   |

#### `registrations`

| Kolom         | Tipe           | Null | Default   | Constraint                                |
| ------------- | -------------- | ---- | --------- | ----------------------------------------- |
| id            | bigIncrements  | no   | —         | PK                                        |
| tournament_id | foreignId      | no   | —         | FK tournaments cascadeOnDelete            |
| team_id       | foreignId      | no   | —         | FK teams cascadeOnDelete                  |
| status        | string(20)     | no   | `pending` | index                                     |
| note          | text           | yes  | null      |                                           |
| verified_by   | foreignId      | yes  | null      | FK users nullOnDelete                     |
| verified_at   | timestamp      | yes  | null      |                                           |
| timestamps    | timestamp      | no   | —         |                                           |
| —             | —              | —    | —         | unique(tournament_id, team_id)            |

#### `matches`

| Kolom          | Tipe            | Null | Default    | Constraint                          |
| -------------- | --------------- | ---- | ---------- | ----------------------------------- |
| id             | bigIncrements   | no   | —          | PK                                  |
| tournament_id  | foreignId       | no   | —          | FK tournaments cascadeOnDelete      |
| round          | unsignedInteger | no   | —          | index                               |
| match_number   | unsignedInteger | no   | —          | unique(tournament_id, round, nomor) |
| bracket_position | unsignedInteger | yes | null      |                                     |
| team1_id       | foreignId       | yes  | null       | FK teams nullOnDelete               |
| team2_id       | foreignId       | yes  | null       | FK teams nullOnDelete               |
| winner_team_id | foreignId       | yes  | null       | FK teams nullOnDelete               |
| team1_score    | unsignedInteger | yes  | null       |                                     |
| team2_score    | unsignedInteger | yes  | null       |                                     |
| status         | string(20)      | no   | `scheduled`| index                               |
| scheduled_at   | dateTime        | yes  | null       | index                               |
| best_of        | unsignedTinyInt | no   | `3`        |                                     |
| next_match_id  | foreignId       | yes  | null       | FK matches nullOnDelete             |
| notes          | text            | yes  | null       |                                     |
| timestamps     | timestamp       | no   | —          |                                     |

#### `announcements`

| Kolom         | Tipe          | Null | Default | Constraint                     |
| ------------- | ------------- | ---- | ------- | ------------------------------ |
| id            | bigIncrements | no   | —       | PK                             |
| tournament_id | foreignId     | yes  | null    | FK tournaments nullOnDelete    |
| title         | string(150)   | no   | —       |                                |
| body          | text          | no   | —       |                                |
| published_at  | timestamp     | yes  | null    | index                          |
| timestamps    | timestamp     | no   | —       |                                |

### 4.4 Kardinalitas Relasi

| Relasi                         | Kardinalitas | Alasan                                                            |
| ------------------------------ | ------------ | ----------------------------------------------------------------- |
| User (kapten) – Team           | 1 – 0..1     | Satu akun hanya memiliki satu tim (BR-02)                         |
| Team – TeamMember              | 1 – 1..n     | Tim harus memiliki roster; anggota hanya milik satu tim           |
| User – TeamMember              | 1 – 0..1     | Anggota roster boleh terhubung ke akun, boleh dikelola kapten saja |
| Tournament – Registration      | 1 – 0..n     | Satu turnamen menerima banyak tim                                 |
| Team – Registration            | 1 – 0..n     | Tim dapat mengikuti beberapa turnamen                             |
| Tournament – Match             | 1 – 0..n     | Turnamen memiliki banyak pertandingan                             |
| Team – Match                   | 1 – 0..n     | Tim dapat tampil di banyak pertandingan                           |
| Match – Match (next_match)     | 1 – 0..1     | Pemenang maju ke satu pertandingan berikutnya                     |
| Tournament – Announcement      | 1 – 0..n     | Pengumuman dapat bersifat umum (null) atau khusus turnamen        |

### 4.5 Enum dan Nilai Status

| Enum               | Nilai                                                                 | Label Indonesia                                      |
| ------------------ | --------------------------------------------------------------------- | ---------------------------------------------------- |
| `UserRole`         | `admin`, `kapten`, `anggota`                                          | Administrator, Kapten Tim, Anggota Tim               |
| `TournamentFormat` | `single_elimination`, `double_elimination`, `round_robin`, `group_stage` | Gugur Tunggal, Gugur Ganda, Round Robin, Fase Grup |
| `TournamentStatus` | `draft`, `registration`, `ongoing`, `completed`, `cancelled`          | Draf, Pendaftaran, Berlangsung, Selesai, Dibatalkan   |
| `RegistrationStatus` | `pending`, `approved`, `rejected`                                   | Menunggu, Disetujui, Ditolak                         |
| `MatchStatus`      | `scheduled`, `ongoing`, `completed`                                   | Dijadwalkan, Berlangsung, Selesai                    |
| `TeamMemberRole`   | `kapten`, `utama`, `cadangan`                                         | Kapten, Pemain Utama, Cadangan                       |

Transisi status:

| Status awal (turnamen) | Aksi                  | Status akhir | Aktor | Syarat                          |
| ---------------------- | --------------------- | ------------ | ----- | ------------------------------- |
| Draf                   | Buka pendaftaran      | Pendaftaran  | Admin | Tanggal valid                   |
| Pendaftaran            | Mulai turnamen        | Berlangsung  | Admin | Minimal 2 tim disetujui         |
| Berlangsung            | Selesaikan turnamen   | Selesai      | Admin | Final selesai                   |
| Draf/Pendaftaran       | Batalkan              | Dibatalkan   | Admin | Belum ada pertandingan selesai  |

| Status awal (pendaftaran) | Aksi     | Status akhir | Aktor | Syarat                |
| ------------------------- | -------- | ------------ | ----- | --------------------- |
| Menunggu                  | Setujui  | Disetujui    | Admin | Kuota tersedia        |
| Menunggu                  | Tolak    | Ditolak      | Admin | Catatan disarankan    |

| Status awal (pertandingan) | Aksi          | Status akhir | Aktor | Syarat                    |
| -------------------------- | ------------- | ------------ | ----- | ------------------------- |
| Dijadwalkan                | Mulai         | Berlangsung  | Admin | Kedua tim tersedia        |
| Berlangsung/Dijadwalkan    | Simpan skor   | Selesai      | Admin | Skor valid, tidak seri (eliminasi) |

## 5. Rancangan Proses

### 5.1 Autentikasi dan Pengalihan

`POST /login` (Fortify) → validasi kredensial → regenerasi sesi → `DashboardController`
membaca `role` → redirect `admin.dashboard` atau `peserta.dashboard`. Pengunjung
yang mengakses area terproteksi diarahkan ke `login`. Peran salah mendapat 403.

### 5.2 Pendaftaran Tim

`TeamService::createForCaptain()` membuat tim dan mengubah peran akun menjadi
`kapten` dalam satu alur service. `RegistrationService::register()` memeriksa:
status turnamen, tanggal, duplikasi, kuota, dan jumlah anggota minimal 5. Jika
gagal, melempar `ValidationException`; jika berhasil, menyimpan status `pending`.

### 5.3 Verifikasi Pendaftaran

`RegistrationService::approve()` memeriksa status pendaftaran, menghitung ulang
jumlah `approved` melalui repositori, menolak jika kuota penuh, lalu menyimpan
`approved`, `verified_by`, dan `verified_at`. `reject()` menyimpan `rejected`
dan catatan. Tidak ada `DB::transaction` maupun `lockForUpdate`.

### 5.4 Bracket dan Jadwal

`BracketService::generate()` mengambil tim disetujui, menyusun bagan gugur
dengan jumlah slot pangkat dua terdekat, membuat pertandingan babak pertama,
lalu menautkan `next_match_id` untuk babak berikutnya. Format round robin
membuat semua pasangan satu kali. Jadwal disimpan per pertandingan dan
divalidasi berada dalam rentang turnamen.

### 5.5 Input Skor dan Pemenang

`MatchService::recordScore()` menyimpan skor, menentukan pemenang berdasarkan
skor, memperbarui status menjadi `completed`, dan memajukan pemenang ke
`next_match_id` (mengisi slot tim kosong). Jika final selesai, turnamen dapat
ditandai `completed` dan juara ditampilkan.

### 5.6 Penegakan Aturan Bisnis

| BR    | Aturan ringkas                              | Ditegakkan di                                   | Konsekuensi                          |
| ----- | ------------------------------------------- | ----------------------------------------------- | ------------------------------------ |
| BR-01 | Email unik                                  | Repositori, `ProfileValidationRules`            | Pesan validasi email                |
| BR-02 | Satu tim per kapten                         | Repositori `captain_id`, `StoreTeamRequest`     | Validasi "sudah memiliki tim"       |
| BR-03 | ID MLBB unik per tim                        | Repositori, Form Request anggota                | Validasi ID MLBB                    |
| BR-04 | Satu pendaftaran per tim/turnamen           | Repositori, `RegistrationService`               | Validasi duplikasi                  |
| BR-05 | Pendaftaran hanya saat dibuka               | `RegistrationService`, Form Request             | Validasi status/tanggal             |
| BR-06 | Kuota dihormati                             | `RegistrationService` (tanpa transaksi SQL)     | Validasi kuota penuh                |
| BR-07 | Minimal 5 anggota                           | `RegistrationService`                           | Validasi komposisi                  |
| BR-08 | Hanya kapten pemilik                       | `TeamPolicy`, `RegistrationPolicy`              | 403                                 |
| BR-09 | Transisi status pendaftaran                 | Enum + service                                  | 422/403                             |
| BR-10 | Bracket minimal 2 tim, status berlangsung   | `BracketService`, controller                    | Redirect dengan error               |
| BR-11 | Skor admin, non-negatif, pemenang dari skor | `UpdateMatchScoreRequest`, `MatchService`       | Validasi                            |
| BR-12 | Tidak boleh seri pada eliminasi             | `UpdateMatchScoreRequest`                       | Validasi                            |
| BR-13 | Jadwal dalam rentang turnamen               | `UpdateMatchScheduleRequest`                    | Validasi                            |
| BR-14 | Turnamen selesai terkunci                   | Policy/controller, validasi service             | 403/validasi                        |
| BR-15 | Peran hanya diubah admin, admin tidak self-delete | `Admin\UserController`, Form Request       | 403/validasi                        |

## 6. Rancangan Antarmuka

### 6.1 Arah Design System

- Nama tema: **Neon Arena**.
- Mood: kompetitif, gelap, energik.
- Palet: kanvas `#060A10`, permukaan `#0B111B`, garis `#1E2A3A`, teks `#F1F6FF`,
  aksen neon `#2EE59B`, danger `#FF4D6D`.
- Tipografi: **Rajdhani** untuk display dan **Inter** untuk body, dimuat lokal
  melalui `laravel-vite-plugin/fonts`.
- Detail lengkap ada di `DESIGN.md`.

### 6.2 Layout dan Komponen

| Layout           | Dipakai di                                  | Isi                                                       |
| ---------------- | ------------------------------------------- | --------------------------------------------------------- |
| PublicLayout     | Beranda, katalog, detail, bracket, klasemen | Navbar publik, footer, container lebar                    |
| AuthLayout       | Login, registrasi, reset kata sandi         | Kartu terpusat, logo, tautan kembali                      |
| AppSidebarLayout | Peserta dan admin                           | Sidebar role-aware, header, breadcrumb, flash toast        |

Komponen Vue yang dibuat: `PublicLayout`, `StatCard`, `StatusBadge`, `EmptyState`,
`PageHeader`, `BracketMatch`, `TeamLogo`, `DataTable` (markup tabel responsif),
`FormField`, `ConfirmDialog` (menggunakan dialog Reka UI), `FlashMessage`.

### 6.3 Inventaris Halaman

|  No | Halaman                      | Rute                              | Peran       | Komponen kunci                                    |
| --: | ---------------------------- | --------------------------------- | ----------- | ------------------------------------------------- |
|   1 | Beranda                      | `home`                            | Publik      | Hero, statistik, turnamen unggulan, pengumuman    |
|   2 | Daftar turnamen              | `tournaments.index`               | Publik      | Filter, kartu turnamen, pagination                |
|   3 | Detail turnamen              | `tournaments.show`                | Publik      | Info turnamen, tim peserta, pengumuman, CTA       |
|   4 | Bracket                      | `tournaments.bracket`             | Publik      | Bracket per babak, skor, scroll horizontal        |
|   5 | Klasemen                     | `tournaments.standings`           | Publik      | Tabel klasemen, statistik tim                     |
|   6 | Login                        | `login`                           | Publik      | Form login, tautan registrasi                     |
|   7 | Registrasi                   | `register`                        | Publik      | Form registrasi                                   |
|   8 | Dasbor peserta               | `peserta.dashboard`               | Peserta     | Stat card, status pendaftaran, jadwal terdekat     |
|   9 | Tim saya                     | `peserta.teams.index`             | Peserta     | Kartu tim, roster ringkas, CTA                    |
|  10 | Buat tim                     | `peserta.teams.create`            | Kapten      | Form tim, upload logo                             |
|  11 | Edit tim dan roster          | `peserta.teams.edit`              | Kapten      | Form tim, tabel roster, form tambah anggota       |
|  12 | Pendaftaran saya             | `peserta.registrations.index`     | Kapten      | Daftar status, tombol batalkan, daftar turnamen   |
|  13 | Jadwal                       | `peserta.schedule.index`          | Peserta     | Kartu pertandingan mendatang                      |
|  14 | Riwayat                      | `peserta.history.index`           | Peserta     | Tabel hasil pertandingan                          |
|  15 | Notifikasi                   | `peserta.notifications.index`     | Peserta     | Daftar aktivitas, badge status                    |
|  16 | Profil                       | `settings/profile`                | Semua       | Form profil                                       |
|  17 | Dasbor admin                 | `admin.dashboard`                 | Admin       | Stat card, grafik Chart.js, aksi cepat            |
|  18 | Kelola turnamen              | `admin.tournaments.index`         | Admin       | Tabel turnamen, filter, aksi                      |
|  19 | Form turnamen                | `admin.tournaments.create/edit`   | Admin       | Form lengkap, validasi                            |
|  20 | Verifikasi pendaftaran       | `admin.registrations.index`       | Admin       | Tabel pendaftaran, aksi setujui/tolak             |
|  21 | Bracket builder              | `admin.brackets.show`             | Admin       | Bracket, tombol generate, status                  |
|  22 | Jadwal dan input hasil       | `admin.matches.index`             | Admin       | Tabel pertandingan, form jadwal/skor              |
|  23 | Pemenang                     | `admin.tournaments.winner`        | Admin       | Podium juara, statistik final                     |
|  24 | Laporan                      | `admin.reports.index`             | Admin       | Rekap, klasemen, export CSV                       |
|  25 | Pengguna                     | `admin.users.index`               | Admin       | Tabel pengguna, ubah peran, hapus                 |
|  26 | Pengumuman                   | `admin.announcements.index`       | Admin       | Daftar pengumuman, form                            |
|  27 | Error 403/404/500            | `errors/*`                        | Semua       | Halaman error dengan layout konsisten             |

### 6.4 Responsif dan Aksesibilitas

- 375 px: sidebar menjadi drawer, tabel berubah menjadi kartu atau scroll
  horizontal, form satu kolom, bracket scroll horizontal dengan label babak.
- 768 px: grid dua kolom untuk kartu statistik dan form.
- 1280 px: sidebar tetap, grid tiga kolom, tabel penuh.
- Fokus terlihat pada semua elemen interaktif; label form eksplisit; status
  memakai teks selain warna; target sentuh minimal 44 px.

## 7. Rancangan Keamanan

| Lapisan         | Implementasi                                   | Yang dilindungi             |
| --------------- | ---------------------------------------------- | --------------------------- |
| Autentikasi     | Sesi Laravel Fortify, regenerasi sesi; passkeys dinonaktifkan | Akun dan sesi               |
| Otorisasi peran | Middleware `role:admin` / `role:kapten,anggota` | Area per peran              |
| Kepemilikan     | `TeamPolicy`, `RegistrationPolicy`             | Data tim dan pendaftaran    |
| Validasi        | Form Request dengan pesan Indonesia            | Input pengguna              |
| CSRF            | Middleware web                                 | Form dan aksi tulis         |
| Upload          | Validasi mime/ukuran, nama acak, disk `public` Laravel (bukan Firebase Storage) | Logo tim |
| Mass assignment | `#[Fillable]` eksplisit                        | Model                       |
| Rate limit      | Fortify limiter login 5/menit                  | Brute force                 |

Risiko dan mitigasi:

- **IDOR:** route model binding + policy kepemilikan; kapten lain mendapat 403.
- **XSS:** Vue meng-escape interpolasi; tidak ada `v-html` untuk input pengguna.
- **Akses data langsung:** peramban tidak memegang kredensial Firebase; semua
  operasi Firestore melewati Admin SDK di server. Token reset kata sandi
  disimpan pada *cache* Laravel, bukan tabel SQL.
- **Eskalasi peran:** peran tidak pernah diambil dari input registrasi/profil;
  hanya admin yang dapat mengubah peran.
- **Upload berbahaya:** validasi gambar, ukuran maksimum 2 MB, nama acak.
- **Kebocoran login:** pesan kredensial salah bersifat umum.

## 8. Rancangan Deployment

### 8.1 Topologi Lokal

Laravel Herd menyajikan `http://EventBattleArena.test` dari folder proyek. Vite
menangani aset saat pengembangan (`npm run dev`) atau build produksi
(`npm run build`). Data domain berada di proyek Firestore yang diakses lewat
kredensial Admin SDK; `DB_CONNECTION=sqlite` hanya dummy grammar Eloquent.

### 8.2 Topologi Produksi

Aplikasi dideploy pada shared hosting InfinityFree dengan document root `public/`
dan dapat diakses di <http://event-battle-arena.infinityfreeapp.com/>. Laravel
Cloud, VPS, atau shared hosting lain tetap menjadi opsi. Firebase Hosting hanya
dapat melayani aset statis dan tidak menjalankan aplikasi Laravel.

### 8.3 Kebutuhan Deployment

| Kebutuhan    | Nilai / tindakan                                                   |
| ------------ | ------------------------------------------------------------------ |
| Environment  | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=http://event-battle-arena.infinityfreeapp.com` |
| Firestore    | `FIREBASE_PROJECT`, `FIREBASE_CREDENTIALS` (berkas akun layanan di server) |
| Basis data   | Kredensial Firestore Admin SDK; migrasi SQL tidak dijalankan, seeder hanya untuk demo |
| Aset         | `npm ci && npm run build`                                          |
| Storage      | `php artisan storage:link` untuk disk `public` Laravel             |
| Cache        | `php artisan optimize` (config, route, view)                       |
| Queue/cron   | Belum wajib; aktifkan jika notifikasi asinkron ditambahkan         |
| Backup       | Backup harian koleksi Firestore dan storage                        |
| Keamanan     | HTTPS, `APP_KEY` baru, ganti kata sandi demo                       |

## 9. Keterlacakan ke Analisis Kebutuhan

| F    | Modul               | Rute                                            | Koleksi Firestore            | Test yang direncanakan              |
| ---- | ------------------- | ----------------------------------------------- | ---------------------------- | ----------------------------------- |
| F-01 | Autentikasi         | `register`                                      | users                        | AuthenticationTest                  |
| F-02 | Autentikasi         | `login`, `logout`, `dashboard`                  | users                        | AuthenticationTest                  |
| F-03 | Profil              | `settings/profile`                              | users                        | ProfileTest                         |
| F-04 | Profil              | `settings/security`                             | users                        | ProfileTest                         |
| F-05 | Notifikasi          | `peserta.notifications.index`                   | registrations, matches       | TeamManagementTest                  |
| F-06 | Katalog             | `home`                                          | tournaments, announcements   | PublicPagesTest                     |
| F-07 | Katalog             | `tournaments.index`                             | tournaments                  | PublicPagesTest                     |
| F-08 | Katalog             | `tournaments.show`                              | tournaments, registrations   | PublicPagesTest                     |
| F-09 | Katalog             | `tournaments.bracket`                           | matches                      | PublicPagesTest                     |
| F-10 | Katalog             | `tournaments.standings`                         | matches                      | PublicPagesTest                     |
| F-11 | Tim                 | `peserta.teams.store`                           | teams                        | TeamManagementTest                  |
| F-12 | Tim                 | `peserta.teams.update`                          | teams                        | TeamManagementTest                  |
| F-13 | Tim                 | `peserta.members.store`                         | team_members                 | TeamManagementTest                  |
| F-14 | Tim                 | `peserta.members.update/destroy`                | team_members                 | TeamManagementTest                  |
| F-15 | Pendaftaran         | `peserta.registrations.store`                   | registrations                | TeamRegistrationTest                |
| F-16 | Pendaftaran         | `peserta.registrations.index/destroy`           | registrations                | TeamRegistrationTest                |
| F-17 | Jadwal              | `peserta.schedule.index`                        | matches                      | TeamRegistrationTest                |
| F-18 | Riwayat             | `peserta.history.index`                         | matches                      | TeamRegistrationTest                |
| F-19 | Admin turnamen      | `admin.tournaments.*`                           | tournaments                  | AdminManagementTest                 |
| F-20 | Verifikasi          | `admin.registrations.*`                         | registrations                | AdminManagementTest                 |
| F-21 | Bracket             | `admin.brackets.*`                              | matches                      | BracketAndResultTest                |
| F-22 | Jadwal              | `admin.matches.schedule`                        | matches                      | BracketAndResultTest                |
| F-23 | Hasil               | `admin.matches.score`                           | matches                      | BracketAndResultTest                |
| F-24 | Pemenang lolos      | `admin.matches.score`                           | matches                      | BracketAndResultTest                |
| F-25 | Juara               | `admin.tournaments.winner`                      | matches, tournaments         | BracketAndResultTest                |
| F-26 | Pengguna            | `admin.users.*`                                 | users                        | AdminManagementTest                 |
| F-27 | Pengumuman          | `admin.announcements.*`                         | announcements                | AdminManagementTest                 |
| F-28 | Dasbor peserta      | `peserta.dashboard`                             | teams, registrations, matches| TeamRegistrationTest                |
| F-29 | Dasbor admin        | `admin.dashboard`                               | tournaments, teams, matches  | AdminManagementTest                 |
| F-30 | Laporan             | `admin.reports.*`                               | registrations, matches       | AdminManagementTest                 |

## 10. Penutup

Rancangan ini menjadi acuan tunggal implementasi tahap 04. Setiap perubahan
skema, rute, atau aturan bisnis harus memperbarui dokumen ini dan dokumen 01
agar keterlacakan tetap utuh.

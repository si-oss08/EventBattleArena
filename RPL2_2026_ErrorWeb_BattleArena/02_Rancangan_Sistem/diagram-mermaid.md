# Diagram Sistem BattleArena

| Atribut        | Keterangan                                                              |
| -------------- | ----------------------------------------------------------------------- |
| Proyek         | BattleArena                                                             |
| Kelompok       | ErrorWeb - Kelas 5.2                                                    |
| Penyusun       | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058)                |
| Dosen Pengampu | Zikrul Khalid                                                           |
| Versi dokumen  | 1.1                                                                     |
| Tanggal        | 26 November 2026                                                        |
| Status         | Final                                                                   |
| Referensi      | `rancangan-sistem.md`, `../01_Analisis_Kebutuhan/analisis-kebutuhan.md` |

Seluruh diagram memakai Mermaid dan disimpan sebagai sumber utama. Salinan SVG
hasil render disimpan di [`Diagram/`](Diagram/) agar mudah dibuka tanpa peramban
yang mendukung Mermaid. Mermaid tetap dapat dirender langsung oleh GitHub,
GitLab, VS Code, atau Mermaid Live.

|  No | Bagian                       | Berkas SVG                                                                           |
| --: | ---------------------------- | ------------------------------------------------------------------------------------ |
|   1 | DFD Diagram Konteks          | [`Diagram/01-dfd-konteks.svg`](Diagram/01-dfd-konteks.svg)                           |
|   2 | DFD Level 0                  | [`Diagram/02-dfd-level-0.svg`](Diagram/02-dfd-level-0.svg)                           |
|   3 | ERD                          | [`Diagram/03-erd.svg`](Diagram/03-erd.svg)                                           |
|   4 | UML Use Case                 | [`Diagram/04-uml-use-case.svg`](Diagram/04-uml-use-case.svg)                         |
|   5 | UML Class                    | [`Diagram/05-uml-class.svg`](Diagram/05-uml-class.svg)                               |
|   6 | Activity Pendaftaran Tim     | [`Diagram/06-activity-pendaftaran.svg`](Diagram/06-activity-pendaftaran.svg)         |
|   7 | Activity Kelola Turnamen     | [`Diagram/07-activity-kelola-turnamen.svg`](Diagram/07-activity-kelola-turnamen.svg) |
|   8 | Activity Verifikasi dan Skor | [`Diagram/08-activity-verifikasi.svg`](Diagram/08-activity-verifikasi.svg)           |

## 1. DFD Diagram Konteks

Diagram konteks memperlihatkan BattleArena sebagai satu proses dengan empat
entitas eksternal: pengunjung, peserta, administrator, dan penyelenggara.

```mermaid
flowchart LR
    P[Pengunjung] -->|Lihat turnamen, bracket, klasemen| A((BattleArena))
    A -->|Informasi turnamen dan hasil| P
    T[Peserta: Kapten dan Anggota] -->|Data tim, roster, pendaftaran| A
    A -->|Status, jadwal, riwayat| T
    AD[Administrator] -->|Turnamen, verifikasi, skor| A
    A -->|Statistik dan laporan| AD
    A -->|Laporan turnamen| O[Penyelenggara]
```

## 2. DFD Level 0

Level 0 memecah sistem menjadi tujuh proses utama dan tiga penyimpanan data.

```mermaid
flowchart TB
    P[Pengunjung] --> P1[1. Kelola Akun dan Profil]
    T[Peserta] --> P1
    T --> P2[2. Kelola Tim dan Roster]
    T --> P3[3. Kelola Pendaftaran]
    AD[Administrator] --> P4[4. Kelola Turnamen]
    AD --> P5[5. Verifikasi Pendaftaran]
    AD --> P6[6. Kelola Bracket, Jadwal, dan Skor]
    P --> P7[7. Tampilkan Katalog dan Laporan]

    P1 <--> D1[(Users)]
    P2 <--> D2[(Teams dan TeamMembers)]
    P3 <--> D3[(Registrations)]
    P4 <--> D4[(Tournaments dan Announcements)]
    P5 <--> D3
    P6 <--> D5[(Matches)]
    P6 <--> D2
    P7 --> D4
    P7 --> D5
    P7 --> D3
```

## 3. ERD

ERD lengkap dengan kardinalitas. Tabel `users` menjadi pusat kepemilikan tim,
sedangkan `tournaments` menjadi pusat kompetisi.

```mermaid
erDiagram
    USERS ||--o| TEAMS : "kapten"
    USERS ||--o{ TEAM_MEMBERS : "akun anggota"
    TEAMS ||--|{ TEAM_MEMBERS : "roster"
    TEAMS ||--o{ REGISTRATIONS : "mendaftar"
    TOURNAMENTS ||--o{ REGISTRATIONS : "menerima"
    TOURNAMENTS ||--o{ MATCHES : "pertandingan"
    TEAMS ||--o{ MATCHES : "tim bertanding"
    TOURNAMENTS ||--o{ ANNOUNCEMENTS : "pengumuman"
    MATCHES ||--o| MATCHES : "next_match"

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

## 4. UML Use Case Diagram

Aktor: Pengunjung, Anggota Tim, Kapten Tim, dan Administrator. Kapten mewarisi
use case anggota; administrator memiliki use case pengelolaan.

```mermaid
flowchart LR
    Vis[Pengunjung]
    Mem[Anggota Tim]
    Cap[Kapten Tim]
    Adm[Administrator]

    subgraph BA[BattleArena]
        UC1([Lihat beranda dan katalog])
        UC2([Lihat detail dan bracket])
        UC3([Lihat klasemen])
        UC4([Registrasi dan login])
        UC5([Kelola profil])
        UC6([Lihat jadwal dan riwayat])
        UC7([Lihat notifikasi])
        UC8([Kelola tim dan logo])
        UC9([Kelola roster])
        UC10([Daftar turnamen])
        UC11([Kelola turnamen])
        UC12([Verifikasi pendaftaran])
        UC13([Kelola bracket dan jadwal])
        UC14([Input skor dan pemenang])
        UC15([Kelola pengguna])
        UC16([Lihat laporan dan export])
    end

    Vis --> UC1
    Vis --> UC2
    Vis --> UC3
    Vis --> UC4
    Mem --> UC4
    Mem --> UC5
    Mem --> UC6
    Mem --> UC7
    Cap --> UC6
    Cap --> UC7
    Cap --> UC8
    Cap --> UC9
    Cap --> UC10
    Adm --> UC11
    Adm --> UC12
    Adm --> UC13
    Adm --> UC14
    Adm --> UC15
    Adm --> UC16
    Cap --> UC1
    Cap --> UC2
    Cap --> UC3
    Adm --> UC1
    Adm --> UC2
    Adm --> UC3
```

## 5. UML Class Diagram

Class diagram memetakan model, enum, dan service utama. Model tetap turun dari
`Illuminate\Database\Eloquent\Model` melalui `App\Models\FirestoreModel`, tetapi
pembacaan dan penulisan data dijalankan oleh `DataRepository` /
`FirestoreRepository` ke Firestore, bukan ke basis data relasional. Relasi
`HasMany` dan `BelongsToMany` di diagram memakai implementasi yang kompatibel
dengan repositori (`FirestoreBelongsToMany`).

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +UserRole role
        +team() HasOne
        +teamMembers() HasMany
        +isAdmin() bool
        +isCaptain() bool
    }
    class Team {
        +int id
        +int captain_id
        +string name
        +string slug
        +string city
        +string logo_path
        +captain() BelongsTo
        +members() HasMany
        +registrations() HasMany
        +matches() HasMany
    }
    class TeamMember {
        +int id
        +int team_id
        +int user_id
        +string name
        +string nickname
        +string mlbb_id
        +TeamMemberRole role
        +team() BelongsTo
    }
    class Tournament {
        +int id
        +string name
        +string slug
        +TournamentFormat format
        +TournamentStatus status
        +int max_teams
        +decimal prize_pool
        +registrations() HasMany
        +matches() HasMany
        +announcements() HasMany
        +approvedTeams() BelongsToMany
    }
    class Registration {
        +int id
        +int tournament_id
        +int team_id
        +RegistrationStatus status
        +tournament() BelongsTo
        +team() BelongsTo
        +verifier() BelongsTo
    }
    class Match {
        +int id
        +int tournament_id
        +int round
        +int match_number
        +int team1_score
        +int team2_score
        +MatchStatus status
        +tournament() BelongsTo
        +team1() BelongsTo
        +team2() BelongsTo
        +winner() BelongsTo
        +nextMatch() BelongsTo
    }
    class Announcement {
        +int id
        +int tournament_id
        +string title
        +text body
        +datetime published_at
    }
    class RegistrationService {
        +register(Team, Tournament) Registration
        +approve(Registration, User) void
        +reject(Registration, User, string) void
    }
    class BracketService {
        +generate(Tournament) void
    }
    class MatchService {
        +recordScore(Match, int, int) void
    }
    class StandingService {
        +forTournament(Tournament) array
    }

    User "1" --> "0..1" Team : kapten
    User "1" --> "0..*" TeamMember : akun
    Team "1" --> "1..*" TeamMember
    Team "1" --> "0..*" Registration
    Tournament "1" --> "0..*" Registration
    Tournament "1" --> "0..*" Match
    Team "1" --> "0..*" Match
    Tournament "1" --> "0..*" Announcement
    RegistrationService ..> Registration
    RegistrationService ..> Tournament
    BracketService ..> Match
    MatchService ..> Match
    StandingService ..> Match
```

## 6. Activity Diagram - Pendaftaran Tim

```mermaid
flowchart TD
    A([Kapten membuka daftar turnamen]) --> B{Turnamen membuka pendaftaran?}
    B -- Tidak --> C[Tampilkan pesan pendaftaran ditutup]
    B -- Ya --> D{Tim sudah terdaftar?}
    D -- Ya --> E[Tolak duplikasi]
    D -- Tidak --> F{Jumlah anggota minimal 5?}
    F -- Tidak --> G[Tampilkan validasi roster kurang]
    F -- Ya --> H{Kuota masih tersedia?}
    H -- Tidak --> I[Tampilkan pesan kuota penuh]
    H -- Ya --> J[Simpan pendaftaran status Menunggu]
    J --> K[Tampilkan status di halaman pendaftaran]
    K --> L([Selesai])
```

## 7. Activity Diagram - Pengelolaan Turnamen dan Bracket

```mermaid
flowchart TD
    A([Admin membuat turnamen]) --> B[Isi data dan simpan status Draf]
    B --> C[Ubah status menjadi Pendaftaran]
    C --> D[Peserta mengirim pendaftaran]
    D --> E[Admin membuka verifikasi]
    E --> F{Pendaftaran valid dan kuota tersedia?}
    F -- Tidak --> G[Tolak dengan catatan]
    F -- Ya --> H[Setujui pendaftaran]
    H --> I{Minimal 2 tim disetujui?}
    I -- Tidak --> J[Tampilkan pesan bracket belum bisa dibuat]
    I -- Ya --> K[Ubah status turnamen menjadi Berlangsung]
    K --> L[Generate bracket otomatis]
    L --> M[Atur jadwal pertandingan]
    M --> N([Turnamen siap dimainkan])
```

## 8. Activity Diagram - Verifikasi, Input Skor, dan Penentuan Pemenang

```mermaid
flowchart TD
    A([Admin membuka pendaftaran]) --> B[Periksa roster dan data tim]
    B --> C{Keputusan verifikasi}
    C -- Tolak --> D[Simpan status Ditolak dan catatan]
    C -- Setujui --> E{Kuota tersisa?}
    E -- Tidak --> D
    E -- Ya --> F[Simpan status Disetujui, verifikator, waktu]
    F --> G[Pertandingan berjalan]
    G --> H[Admin membuka jadwal dan hasil]
    H --> I[Input skor kedua tim]
    I --> J{Skor valid dan tidak seri pada eliminasi?}
    J -- Tidak --> K[Tampilkan error validasi]
    J -- Ya --> L[Simpan skor dan status Selesai]
    L --> M[Tentukan pemenang dari skor]
    M --> N{Ada pertandingan berikutnya?}
    N -- Ya --> O[Majukan pemenang ke next_match]
    N -- Tidak --> P[Final selesai, juara ditetapkan]
    O --> Q([Selesai])
    P --> Q
```

## Catatan Validasi

- Seluruh aktor dan entitas konsisten dengan dokumen 01 dan 02; nama entitas
  pada ERD dan class diagram tetap dipakai sebagai nama koleksi Firestore.
- Diagram tidak memuat node yatim.
- Format Mermaid divalidasi secara manual terhadap sintaks `flowchart`, `erDiagram`,
  dan `classDiagram`.
- Salinan SVG di `Diagram/` dirender dari blok Mermaid pada dokumen ini pada
  26 November 2026; sumber Markdown tetap menjadi acuan. Jika diagram diubah,
  render ulang SVG agar tidak berbeda dari sumbernya.

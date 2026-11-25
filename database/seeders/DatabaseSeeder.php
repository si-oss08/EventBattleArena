<?php

namespace Database\Seeders;

use App\Enums\RegistrationStatus;
use App\Enums\TeamMemberRole;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\Announcement;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use App\Services\BracketService;
use App\Services\MatchService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(BracketService $bracketService, MatchService $matchService): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin BattleArena',
            'email' => 'admin@battlearena.test',
        ]);

        $captain = User::factory()->captain()->create([
            'name' => 'Raka Pratama',
            'email' => 'kapten@battlearena.test',
        ]);

        $member = User::factory()->member()->create([
            'name' => 'Bima Saputra',
            'email' => 'anggota@battlearena.test',
        ]);

        $mainTeam = Team::create([
            'captain_id' => $captain->id,
            'name' => 'Garuda Syndicate',
            'slug' => 'garuda-syndicate',
            'city' => 'Jakarta',
            'description' => 'Tim mahasiswa yang berfokus pada strategi draft dan rotasi cepat.',
        ]);

        $this->seedRoster($mainTeam, [
            ['name' => 'Raka Pratama', 'nickname' => 'RakaGod', 'mlbb_id' => '10000001', 'role' => TeamMemberRole::Captain, 'user_id' => $captain->id],
            ['name' => 'Bima Saputra', 'nickname' => 'BimaX', 'mlbb_id' => '10000002', 'role' => TeamMemberRole::Main, 'user_id' => $member->id],
            ['name' => 'Andi Wijaya', 'nickname' => 'AndiOne', 'mlbb_id' => '10000003', 'role' => TeamMemberRole::Main],
            ['name' => 'Fajar Nugroho', 'nickname' => 'FajarZ', 'mlbb_id' => '10000004', 'role' => TeamMemberRole::Main],
            ['name' => 'Gilang Ramadhan', 'nickname' => 'GilangGG', 'mlbb_id' => '10000005', 'role' => TeamMemberRole::Substitute],
        ]);

        $otherTeams = collect([
            ['name' => 'Nusantara Wolves', 'city' => 'Bandung'],
            ['name' => 'Surabaya Phoenix', 'city' => 'Surabaya'],
            ['name' => 'Bali Vipers', 'city' => 'Denpasar'],
            ['name' => 'Medan Tigers', 'city' => 'Medan'],
            ['name' => 'Makassar Falcons', 'city' => 'Makassar'],
            ['name' => 'Semarang Dragons', 'city' => 'Semarang'],
            ['name' => 'Yogyakarta Knights', 'city' => 'Yogyakarta'],
        ])->map(function (array $data): Team {
            $owner = User::factory()->captain()->create([
                'name' => 'Kapten '.$data['name'],
            ]);

            $team = Team::create([
                'captain_id' => $owner->id,
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'city' => $data['city'],
                'description' => 'Tim peserta turnamen MLBB yang dikelola melalui BattleArena.',
            ]);

            $this->seedRoster($team, $this->generateRoster($data['name']));

            return $team;
        });

        $allTeams = $otherTeams->prepend($mainTeam)->values();

        $national = Tournament::create([
            'name' => 'MLBB National Championship 2026',
            'slug' => 'mlbb-national-championship-2026',
            'description' => 'Turnamen nasional bergengsi yang mempertemukan delapan tim terbaik dari berbagai kota. Seluruh pertandingan menggunakan format Best of 3 dengan bracket gugur tunggal.',
            'format' => TournamentFormat::SingleElimination->value,
            'status' => TournamentStatus::Ongoing->value,
            'registration_start' => now()->subMonth(),
            'registration_end' => now()->subDays(14),
            'start_date' => now()->subDays(7),
            'end_date' => now()->addDays(7),
            'max_teams' => 8,
            'prize_pool' => 50000000,
            'rules' => 'Wajib hadir 15 menit sebelum pertandingan. Format Best of 3. Pelanggaran draft akan diberikan peringatan pertama.',
        ]);

        foreach ($allTeams as $team) {
            Registration::create([
                'tournament_id' => $national->id,
                'team_id' => $team->id,
                'status' => RegistrationStatus::Approved->value,
                'verified_by' => $admin->id,
                'verified_at' => now()->subDays(20),
            ]);
        }

        $bracketService->generate($national);

        $quarterfinals = $national->matches()->where('round', 1)->get();

        foreach ($quarterfinals->take(2) as $index => $match) {
            $match->update(['scheduled_at' => now()->subDays(3)->addHours($index * 2)]);
            $matchService->recordScore($match, 2, 1);
        }

        foreach ($quarterfinals->slice(2) as $index => $match) {
            $match->update(['scheduled_at' => now()->addDays($index + 1)]);
        }

        $community = Tournament::create([
            'name' => 'BattleArena Community Cup',
            'slug' => 'battlearena-community-cup',
            'description' => 'Turnamen komunitas terbuka untuk seluruh tim MLBB. Cocok bagi tim baru yang ingin mencoba pengalaman turnamen resmi dengan biaya pendaftaran gratis.',
            'format' => TournamentFormat::SingleElimination->value,
            'status' => TournamentStatus::Registration->value,
            'registration_start' => now()->subDays(3),
            'registration_end' => now()->addDays(10),
            'start_date' => now()->addDays(14),
            'end_date' => now()->addDays(20),
            'max_teams' => 16,
            'prize_pool' => 10000000,
            'rules' => 'Minimal lima anggota roster. Peserta wajib melakukan check-in satu jam sebelum pertandingan.',
        ]);

        foreach ($allTeams->take(3) as $team) {
            Registration::create([
                'tournament_id' => $community->id,
                'team_id' => $team->id,
                'status' => RegistrationStatus::Approved->value,
                'verified_by' => $admin->id,
                'verified_at' => now()->subDay(),
            ]);
        }

        foreach ($allTeams->slice(3, 2) as $team) {
            Registration::create([
                'tournament_id' => $community->id,
                'team_id' => $team->id,
                'status' => RegistrationStatus::Pending->value,
            ]);
        }

        $league = Tournament::create([
            'name' => 'Liga Kampus MLBB',
            'slug' => 'liga-kampus-mlbb',
            'description' => 'Liga antar kampus dengan sistem round robin. Setiap tim bertemu satu kali dan poin dikumpulkan untuk menentukan juara liga.',
            'format' => TournamentFormat::RoundRobin->value,
            'status' => TournamentStatus::Registration->value,
            'registration_start' => now()->subDays(2),
            'registration_end' => now()->addDays(12),
            'start_date' => now()->addDays(21),
            'end_date' => now()->addDays(35),
            'max_teams' => 8,
            'prize_pool' => 7500000,
            'rules' => 'Sistem round robin satu putaran. Kemenangan bernilai tiga poin, seri satu poin.',
        ]);

        foreach ($allTeams->slice(3, 4) as $team) {
            Registration::create([
                'tournament_id' => $league->id,
                'team_id' => $team->id,
                'status' => RegistrationStatus::Pending->value,
            ]);
        }

        $invitational = Tournament::create([
            'name' => 'BattleArena Invitational Season 1',
            'slug' => 'battlearena-invitational-season-1',
            'description' => 'Turnamen undangan empat tim terbaik yang telah selesai dilaksanakan. Seluruh hasil pertandingan tersedia sebagai arsip dan bahan evaluasi.',
            'format' => TournamentFormat::SingleElimination->value,
            'status' => TournamentStatus::Ongoing->value,
            'registration_start' => now()->subMonths(3),
            'registration_end' => now()->subMonths(2),
            'start_date' => now()->subMonths(2),
            'end_date' => now()->subMonths(2)->addDays(5),
            'max_teams' => 4,
            'prize_pool' => 25000000,
            'rules' => 'Turnamen undangan. Format Best of 3 hingga final Best of 5.',
        ]);

        $invitationalTeams = $allTeams->slice(0, 4);

        foreach ($invitationalTeams as $team) {
            Registration::create([
                'tournament_id' => $invitational->id,
                'team_id' => $team->id,
                'status' => RegistrationStatus::Approved->value,
                'verified_by' => $admin->id,
                'verified_at' => now()->subMonths(2)->subDays(2),
            ]);
        }

        $bracketService->generate($invitational);

        foreach ($invitational->matches()->orderBy('round')->orderBy('match_number')->get() as $index => $match) {
            $match->update(['scheduled_at' => now()->subMonths(2)->addDays($index)]);
            $matchService->recordScore($match, $match->best_of === 5 ? 3 : 2, 1);
        }

        Tournament::create([
            'name' => 'Draf Turnamen Uji Coba',
            'slug' => 'draf-turnamen-uji-coba',
            'description' => 'Turnamen contoh yang masih berstatus draf dan belum ditampilkan pada halaman publik.',
            'format' => TournamentFormat::DoubleElimination->value,
            'status' => TournamentStatus::Draft->value,
            'registration_start' => now()->addDays(5),
            'registration_end' => now()->addDays(15),
            'start_date' => now()->addDays(20),
            'end_date' => now()->addDays(27),
            'max_teams' => 8,
            'prize_pool' => 5000000,
            'rules' => 'Draf internal, belum dipublikasikan.',
        ]);

        Announcement::create([
            'title' => 'Jadwal Nasional Championship Diperbarui',
            'body' => 'Babak perempat final MLBB National Championship 2026 dilanjutkan pekan ini. Tim yang bertanding diharapkan melakukan check-in 30 menit sebelum jadwal.',
            'published_at' => now()->subHours(6),
        ]);

        Announcement::create([
            'tournament_id' => $community->id,
            'title' => 'Pendaftaran Community Cup Dibuka',
            'body' => 'Pendaftaran BattleArena Community Cup resmi dibuka hingga sepuluh hari ke depan. Pastikan roster minimal lima anggota sebelum mengirim pendaftaran.',
            'published_at' => now()->subDay(),
        ]);

        Announcement::create([
            'title' => 'Panduan Verifikasi Pendaftaran Tim',
            'body' => 'Administrator memverifikasi pendaftaran maksimal 1x24 jam setelah dikirim. Pendaftaran yang ditolak akan disertai catatan perbaikan roster.',
            'published_at' => now()->subDays(3),
        ]);
    }

    /**
     * @param  array<int, array{name: string, nickname: string, mlbb_id: string, role: TeamMemberRole, user_id?: int}>  $members
     */
    private function seedRoster(Team $team, array $members): void
    {
        foreach ($members as $member) {
            TeamMember::create([
                'team_id' => $team->id,
                'user_id' => $member['user_id'] ?? null,
                'name' => $member['name'],
                'nickname' => $member['nickname'],
                'mlbb_id' => $member['mlbb_id'],
                'role' => $member['role']->value,
            ]);
        }
    }

    /**
     * @return array<int, array{name: string, nickname: string, mlbb_id: string, role: TeamMemberRole}>
     */
    private function generateRoster(string $teamName): array
    {
        $roles = [
            TeamMemberRole::Captain,
            TeamMemberRole::Main,
            TeamMemberRole::Main,
            TeamMemberRole::Main,
            TeamMemberRole::Substitute,
        ];

        return collect($roles)
            ->map(fn (TeamMemberRole $role, int $index): array => [
                'name' => fake()->name(),
                'nickname' => fake()->unique()->userName(),
                'mlbb_id' => (string) fake()->unique()->numberBetween(20000000, 99999999),
                'role' => $role,
            ])
            ->all();
    }
}

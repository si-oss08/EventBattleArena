<?php

use App\Models\Announcement;
use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function validTournamentPayload(string $name): array
{
    return [
        'name' => $name,
        'description' => 'Deskripsi turnamen uji coba.',
        'format' => 'single_elimination',
        'status' => 'registration',
        'registration_start' => now()->subDay()->toDateString(),
        'registration_end' => now()->addDay()->toDateString(),
        'start_date' => now()->addDays(7)->toDateString(),
        'end_date' => now()->addDays(14)->toDateString(),
        'max_teams' => 8,
        'prize_pool' => 5000000,
    ];
}

test('dasbor administrator menampilkan statistik dan data grafik', function () {
    $admin = User::factory()->admin()->create();
    Tournament::factory()->registration()->create();

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Dashboard')
            ->where('stats.tournaments', 1)
            ->has('statusChart.labels', 5)
            ->has('registrationChart.labels', 6),
        );
});

test('administrator dapat membuat turnamen baru', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.tournaments.store'), validTournamentPayload('Turnamen Baru Admin'))
        ->assertRedirect(route('admin.tournaments.index'));

    $this->assertDatabaseHas('tournaments', [
        'name' => 'Turnamen Baru Admin',
        'slug' => 'turnamen-baru-admin',
        'status' => 'registration',
    ]);
});

test('slug turnamen kosong diisi otomatis dari nama', function () {
    $admin = User::factory()->admin()->create();
    $payload = validTournamentPayload('Kejuaraan Otomatis 2026');
    $payload['slug'] = '';

    $this->actingAs($admin)->post(route('admin.tournaments.store'), $payload)
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('tournaments', ['slug' => 'kejuaraan-otomatis-2026']);
});

test('tanggal turnamen tidak valid ditolak', function () {
    $admin = User::factory()->admin()->create();
    $payload = validTournamentPayload('Turnamen Tanggal Salah');
    $payload['end_date'] = now()->subYear()->toDateString();

    $this->actingAs($admin)->post(route('admin.tournaments.store'), $payload)
        ->assertSessionHasErrors('end_date');

    expect(Tournament::query()->where('name', 'Turnamen Tanggal Salah')->exists())->toBeFalse();
});

test('turnamen yang sudah memiliki pertandingan tidak dapat dihapus', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create();
    GameMatch::factory()->create(['tournament_id' => $tournament->id]);

    $this->actingAs($admin)->delete(route('admin.tournaments.destroy', $tournament))
        ->assertSessionHas('error');

    expect($tournament->fresh())->not->toBeNull();
});

test('administrator dapat menyetujui pendaftaran dan mencatat verifikator', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registration()->create();
    $registration = Registration::factory()->create(['tournament_id' => $tournament->id]);

    $this->actingAs($admin)->patch(route('admin.registrations.approve', $registration))
        ->assertSessionHas('success');

    expect($registration->fresh()->status->value)->toBe('approved')
        ->and($registration->fresh()->verified_by)->toBe($admin->id);
});

test('pendaftaran yang sudah diproses tidak dapat disetujui lagi', function () {
    $admin = User::factory()->admin()->create();
    $registration = Registration::factory()->approved()->create();

    $this->actingAs($admin)->patch(route('admin.registrations.approve', $registration))
        ->assertSessionHasErrors('registration');
});

test('administrator dapat menolak pendaftaran disertai catatan', function () {
    $admin = User::factory()->admin()->create();
    $registration = Registration::factory()->create();

    $this->actingAs($admin)->patch(route('admin.registrations.reject', $registration), [
        'note' => 'Roster belum lengkap.',
    ])->assertSessionHas('success');

    expect($registration->fresh()->status->value)->toBe('rejected')
        ->and($registration->fresh()->note)->toBe('Roster belum lengkap.');
});

test('administrator dapat mengubah peran pengguna', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->member()->create();

    $this->actingAs($admin)->patch(route('admin.users.role', $member), ['role' => 'kapten'])
        ->assertSessionHas('success');

    expect($member->fresh()->role->value)->toBe('kapten');
});

test('administrator tidak dapat menurunkan peran akunnya sendiri', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->admin()->create();

    $this->actingAs($admin)->patch(route('admin.users.role', $admin), ['role' => 'anggota'])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role->value)->toBe('admin');
});

test('administrator terakhir tidak dapat dihapus', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
        ->assertSessionHas('error');

    expect(User::query()->where('role', 'admin')->count())->toBe(1);
});

test('kapten yang masih memiliki tim tidak dapat dihapus', function () {
    $admin = User::factory()->admin()->create();
    $captain = User::factory()->captain()->create();
    Team::factory()->create(['captain_id' => $captain->id]);

    $this->actingAs($admin)->delete(route('admin.users.destroy', $captain))
        ->assertSessionHas('error');

    expect($captain->fresh())->not->toBeNull();
});

test('administrator dapat membuat pengumuman', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registration()->create();

    $this->actingAs($admin)->post(route('admin.announcements.store'), [
        'tournament_id' => $tournament->id,
        'title' => 'Pengumuman Uji Coba',
        'body' => 'Isi pengumuman untuk peserta.',
        'published_at' => now()->toDateTimeString(),
    ])->assertRedirect(route('admin.announcements.index'));

    $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Uji Coba']);
});

test('pengumuman dengan turnamen tidak ditemukan ditolak', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.announcements.store'), [
        'tournament_id' => 999999,
        'title' => 'Pengumuman Salah',
        'body' => 'Isi pengumuman.',
    ])->assertSessionHasErrors('tournament_id');

    expect(Announcement::query()->where('title', 'Pengumuman Salah')->exists())->toBeFalse();
});

test('jadwal di luar rentang turnamen ditolak', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create();
    $match = GameMatch::factory()->create(['tournament_id' => $tournament->id]);

    $this->actingAs($admin)->patch(route('admin.matches.schedule', $match), [
        'scheduled_at' => now()->addYear()->toDateTimeString(),
    ])->assertSessionHasErrors('scheduled_at');
});

test('ekspor laporan menghasilkan berkas CSV dengan header klasemen', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registration()->create();
    $team = Team::factory()->create(['name' => 'Tim Laporan', 'city' => 'Bandung']);
    Registration::factory()->approved()->create([
        'tournament_id' => $tournament->id,
        'team_id' => $team->id,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.reports.export', $tournament));

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
        ->assertStreamedContent("Peringkat,Tim,Kota,Main,Menang,Kalah,Poin,\"Skor Masuk\",\"Skor Kemasukan\",Selisih\n1,\"Tim Laporan\",Bandung,0,0,0,0,0,0,0\n");
});

<?php

use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;

test('kapten dapat mendaftarkan tim yang roster lengkap ke turnamen yang dibuka', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(5)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->registration()->create(['max_teams' => 16]);

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHas('success');

    $this->assertDatabaseHas('registrations', [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
        'status' => 'pending',
    ]);
});

test('pendaftaran ganda pada turnamen yang sama ditolak', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(5)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->registration()->create();
    Registration::factory()->create(['team_id' => $team->id, 'tournament_id' => $tournament->id]);

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHasErrors('tournament_id');

    expect(Registration::query()->where('team_id', $team->id)->where('tournament_id', $tournament->id)->count())->toBe(1);
});

test('pendaftaran ditolak ketika status turnamen bukan pendaftaran', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(5)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->completed()->create();

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHasErrors('tournament_id');
});

test('pendaftaran ditolak di luar rentang tanggal pendaftaran', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(5)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->registration()->create([
        'registration_start' => now()->subMonth()->toDateString(),
        'registration_end' => now()->subWeek()->toDateString(),
    ]);

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHasErrors('tournament_id');
});

test('pendaftaran ditolak ketika kuota tim disetujui sudah penuh', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(5)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->registration()->create(['max_teams' => 1]);
    Registration::factory()->approved()->create([
        'team_id' => Team::factory()->create()->id,
        'tournament_id' => $tournament->id,
    ]);

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHasErrors('tournament_id');
});

test('pendaftaran ditolak ketika roster kurang dari lima anggota', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(4)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->registration()->create();

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHasErrors('tournament_id');
});

test('kapten dapat membatalkan pendaftaran yang masih menunggu', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    $registration = Registration::factory()->create(['team_id' => $team->id, 'status' => 'pending']);

    $this->actingAs($captain)->delete(route('peserta.registrations.destroy', $registration))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
});

test('tim dapat mendaftar ulang setelah pendaftaran dibatalkan', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->count(5)->create(['team_id' => $team->id]);
    $tournament = Tournament::factory()->registration()->create(['max_teams' => 2]);
    Registration::factory()->approved()->create([
        'team_id' => Team::factory()->create()->id,
        'tournament_id' => $tournament->id,
    ]);
    $registration = Registration::factory()->create([
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ]);

    $this->actingAs($captain)->delete(route('peserta.registrations.destroy', $registration))
        ->assertSessionHas('success');

    $this->actingAs($captain)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertSessionHasNoErrors();

    expect(Registration::query()->where('team_id', $team->id)->where('tournament_id', $tournament->id)->count())->toBe(1);
});

test('kapten tidak dapat membatalkan pendaftaran tim lain', function () {
    $captain = User::factory()->captain()->create();
    $registration = Registration::factory()->create(['status' => 'pending']);

    $this->actingAs($captain)->delete(route('peserta.registrations.destroy', $registration))
        ->assertForbidden();

    expect($registration->fresh())->not->toBeNull();
});

test('jadwal peserta menampilkan pertandingan tim yang akan datang', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    $tournament = Tournament::factory()->ongoing()->create(['name' => 'Turnamen Jadwal Peserta']);
    GameMatch::factory()->create([
        'tournament_id' => $tournament->id,
        'team1_id' => $team->id,
        'status' => 'scheduled',
    ]);

    $this->actingAs($captain)->get(route('peserta.schedule.index'))
        ->assertOk()
        ->assertSee('Turnamen Jadwal Peserta');
});

test('riwayat peserta menampilkan pertandingan yang sudah selesai', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    $tournament = Tournament::factory()->ongoing()->create(['name' => 'Turnamen Riwayat Peserta']);
    GameMatch::factory()->completed(2, 1)->create([
        'tournament_id' => $tournament->id,
        'team1_id' => $team->id,
    ]);

    $this->actingAs($captain)->get(route('peserta.history.index'))
        ->assertOk()
        ->assertSee('Turnamen Riwayat Peserta');
});

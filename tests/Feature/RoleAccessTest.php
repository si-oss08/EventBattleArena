<?php

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;

test('pengunjung yang belum masuk diarahkan ke halaman masuk', function () {
    foreach (['/dashboard', '/peserta', '/admin', '/settings/profile'] as $path) {
        $this->get($path)->assertRedirect(route('login'));
    }
});

test('administrator tidak dapat mengakses area peserta', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('peserta.dashboard'))->assertForbidden();
});

test('kapten tidak dapat mengakses area administrator', function () {
    $captain = User::factory()->captain()->create();

    $this->actingAs($captain)->get(route('admin.dashboard'))->assertForbidden();
});

test('anggota tidak dapat mengakses area administrator', function () {
    $member = User::factory()->member()->create();

    $this->actingAs($member)->get(route('admin.dashboard'))->assertForbidden();
});

test('anggota tidak dapat mengirim pendaftaran turnamen', function () {
    $member = User::factory()->member()->create();
    $team = Team::factory()->create();
    TeamMember::factory()->create(['team_id' => $team->id, 'user_id' => $member->id]);
    $tournament = Tournament::factory()->registration()->create();

    $this->actingAs($member)->post(route('peserta.registrations.store'), [
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
    ])->assertForbidden();
});

test('kapten tidak dapat mengubah tim milik kapten lain', function () {
    $captain = User::factory()->captain()->create();
    $otherTeam = Team::factory()->create();

    $this->actingAs($captain)
        ->get(route('peserta.teams.edit', $otherTeam))
        ->assertForbidden();

    $this->actingAs($captain)
        ->put(route('peserta.teams.update', $otherTeam), [
            'name' => 'Tim Ambil Alih',
            'city' => 'Jakarta',
        ])->assertForbidden();

    expect($otherTeam->fresh()->name)->not->toBe('Tim Ambil Alih');
});

test('form pendaftaran tidak dapat menaikkan peran pengguna', function () {
    $response = $this->post('/register', [
        'name' => 'Pendaftar Baru',
        'email' => 'pendaftar-baru@example.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('dashboard'));
    expect(User::query()->where('email', 'pendaftar-baru@example.test')->firstOrFail()->role->value)->toBe('anggota');
});

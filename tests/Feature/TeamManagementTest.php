<?php

use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('kapten dapat membuat tim dan perannya berubah otomatis', function () {
    Storage::fake('public');
    $captain = User::factory()->member()->create();

    $this->actingAs($captain)->post(route('peserta.teams.store'), [
        'name' => 'Tim Baru Berdiri',
        'city' => 'Bandung',
        'description' => 'Tim uji coba.',
    ])->assertRedirectContains('/peserta/tim/');

    $team = Team::query()->where('name', 'Tim Baru Berdiri')->firstOrFail();

    expect($captain->fresh()->role->value)->toBe('kapten')
        ->and($team->captain_id)->toBe($captain->id);

    $this->assertDatabaseHas('team_members', [
        'team_id' => $team->id,
        'user_id' => $captain->id,
        'role' => 'kapten',
    ]);
});

test('peserta tanpa tim melihat ajakan membuat tim di dasbor', function () {
    $member = User::factory()->member()->create();

    $this->actingAs($member)->get(route('peserta.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('peserta/Dashboard')
            ->where('team', null)
            ->where('stats.members', 0)
        );
});

test('satu kapten hanya dapat memiliki satu tim', function () {
    $captain = User::factory()->captain()->create();
    Team::factory()->create(['captain_id' => $captain->id]);

    $this->actingAs($captain)->post(route('peserta.teams.store'), [
        'name' => 'Tim Kedua',
        'city' => 'Surabaya',
    ])->assertSessionHasErrors('name');

    expect(Team::query()->where('captain_id', $captain->id)->count())->toBe(1);
});

test('form tim menolak nama dan kota kosong', function () {
    $captain = User::factory()->captain()->create();

    $this->actingAs($captain)->post(route('peserta.teams.store'), [])
        ->assertSessionHasErrors(['name', 'city']);
});

test('unggahan file bukan gambar ditolak', function () {
    Storage::fake('public');
    $captain = User::factory()->captain()->create();

    $this->actingAs($captain)->post(route('peserta.teams.store'), [
        'name' => 'Tim Upload Berbahaya',
        'city' => 'Malang',
        'logo' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
    ])->assertSessionHasErrors('logo');

    expect(Team::query()->where('name', 'Tim Upload Berbahaya')->exists())->toBeFalse();
});

test('logo tim valid tersimpan di disk publik', function () {
    Storage::fake('public');
    $captain = User::factory()->captain()->create();

    $this->actingAs($captain)->post(route('peserta.teams.store'), [
        'name' => 'Tim Berlogo',
        'city' => 'Medan',
        'logo' => UploadedFile::fake()->image('logo.png', 120, 120),
    ])->assertSessionHasNoErrors();

    $team = Team::query()->where('name', 'Tim Berlogo')->firstOrFail();

    expect($team->logo_path)->toStartWith('logos/');
    Storage::disk('public')->assertExists($team->logo_path);
});

test('kapten dapat memperbarui data timnya', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id, 'name' => 'Nama Lama']);

    $this->actingAs($captain)->put(route('peserta.teams.update', $team), [
        'name' => 'Nama Baru Tim',
        'city' => 'Yogyakarta',
    ])->assertSessionHas('success');

    expect($team->fresh()->name)->toBe('Nama Baru Tim')
        ->and($team->fresh()->slug)->toStartWith('nama-baru-tim');
});

test('anggota tidak dapat menambah anggota roster', function () {
    $member = User::factory()->member()->create();
    $team = Team::factory()->create();
    TeamMember::factory()->create(['team_id' => $team->id, 'user_id' => $member->id]);

    $this->actingAs($member)->post(route('peserta.members.store', $team), [
        'name' => 'Pemain Baru',
        'nickname' => 'Baru',
        'mlbb_id' => 'MLBB-BARU-1',
        'role' => 'utama',
    ])->assertForbidden();
});

test('ID MLBB duplikat dalam satu tim ditolak', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    TeamMember::factory()->create(['team_id' => $team->id, 'mlbb_id' => 'MLBB-DUPLICATE']);

    $this->actingAs($captain)->post(route('peserta.members.store', $team), [
        'name' => 'Pemain Duplikat',
        'nickname' => 'Duplikat',
        'mlbb_id' => 'MLBB-DUPLICATE',
        'role' => 'utama',
    ])->assertSessionHasErrors('mlbb_id');
});

test('kapten dapat menambah anggota roster', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);

    $this->actingAs($captain)->post(route('peserta.members.store', $team), [
        'name' => 'Pemain Utama',
        'nickname' => 'Utama',
        'mlbb_id' => 'MLBB-UTAMA-1',
        'role' => 'utama',
    ])->assertSessionHas('success');

    $this->assertDatabaseHas('team_members', [
        'team_id' => $team->id,
        'mlbb_id' => 'MLBB-UTAMA-1',
    ]);
});

test('logo lama dihapus saat kapten mengganti logo tim', function () {
    Storage::fake('public');
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    $oldLogo = UploadedFile::fake()->image('logo-lama.png', 120, 120)->store('logos', 'public');
    $team->forceFill(['logo_path' => $oldLogo])->save();

    $this->actingAs($captain)->put(route('peserta.teams.update', $team), [
        'name' => $team->name,
        'city' => $team->city,
        'logo' => UploadedFile::fake()->image('logo-baru.png', 120, 120),
    ])->assertSessionHasNoErrors();

    Storage::disk('public')->assertMissing($oldLogo);
    Storage::disk('public')->assertExists($team->fresh()->logo_path);
});

test('kapten dapat mengubah dan menghapus anggota roster', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    $member = TeamMember::factory()->create(['team_id' => $team->id]);

    $this->actingAs($captain)->put(route('peserta.members.update', [$team, $member]), [
        'name' => 'Pemain Diubah',
        'nickname' => 'Ubah',
        'mlbb_id' => 'MLBB-UBAH-1',
        'role' => 'cadangan',
    ])->assertSessionHas('success');

    expect($member->fresh()->name)->toBe('Pemain Diubah')
        ->and($member->fresh()->role->value)->toBe('cadangan');

    $this->actingAs($captain)->delete(route('peserta.members.destroy', [$team, $member]))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('team_members', ['id' => $member->id]);
});

test('anggota berperan kapten tidak dapat dihapus dari roster', function () {
    $captain = User::factory()->member()->create();

    $this->actingAs($captain)->post(route('peserta.teams.store'), [
        'name' => 'Tim Roster Kapten',
        'city' => 'Malang',
    ])->assertSessionHasNoErrors();

    $team = Team::query()->where('name', 'Tim Roster Kapten')->firstOrFail();
    $captainMember = $team->members()->where('role', 'kapten')->firstOrFail();

    $this->actingAs($captain)->delete(route('peserta.members.destroy', [$team, $captainMember]))
        ->assertSessionHas('error');

    expect($team->members()->whereKey($captainMember->id)->exists())->toBeTrue();
});

test('halaman notifikasi menampilkan status pendaftaran tim', function () {
    $captain = User::factory()->captain()->create();
    $team = Team::factory()->create(['captain_id' => $captain->id]);
    $tournament = Tournament::factory()->registration()->create();
    Registration::factory()->create([
        'team_id' => $team->id,
        'tournament_id' => $tournament->id,
        'status' => 'pending',
    ]);

    $this->actingAs($captain)->get(route('peserta.notifications.index'))
        ->assertOk()
        ->assertSee('Menunggu');
});

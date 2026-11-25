<?php

use App\Models\Announcement;
use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use Inertia\Testing\AssertableInertia as Assert;

test('beranda publik menampilkan turnamen dan pengumuman yang diterbitkan', function () {
    Tournament::factory()->registration()->create(['name' => 'Turnamen Publik Alpha']);
    Announcement::factory()->create(['title' => 'Info Penting Alpha']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Turnamen Publik Alpha')
        ->assertSee('Info Penting Alpha');
});

test('daftar turnamen dapat difilter berdasarkan kata kunci', function () {
    Tournament::factory()->registration()->create(['name' => 'MLBB Filter Unik']);
    Tournament::factory()->registration()->create(['name' => 'MLBB Lain']);

    $this->get('/turnamen?q=Filter%20Unik')
        ->assertOk()
        ->assertSee('MLBB Filter Unik')
        ->assertDontSee('MLBB Lain');
});

test('daftar turnamen dapat difilter berdasarkan format', function () {
    Tournament::factory()->registration()->create([
        'name' => 'Turnamen Gugur Unik',
        'format' => 'single_elimination',
    ]);
    Tournament::factory()->registration()->create([
        'name' => 'Turnamen Liganya Unik',
        'format' => 'round_robin',
    ]);

    $this->get('/turnamen?format=round_robin')
        ->assertOk()
        ->assertSee('Turnamen Liganya Unik')
        ->assertDontSee('Turnamen Gugur Unik');
});

test('detail turnamen menampilkan tim yang disetujui', function () {
    $tournament = Tournament::factory()->registration()->create(['name' => 'Turnamen Detail']);
    $team = Team::factory()->create(['name' => 'Tim Terverifikasi']);
    Registration::factory()->approved()->create([
        'tournament_id' => $tournament->id,
        'team_id' => $team->id,
    ]);

    $this->get(route('tournaments.show', $tournament))
        ->assertOk()
        ->assertSee('Tim Terverifikasi');
});

test('turnamen berstatus draf tidak dapat diakses publik', function () {
    $tournament = Tournament::factory()->create(['name' => 'Turnamen Rahasia']);

    $this->get(route('tournaments.show', $tournament))->assertNotFound();
    $this->get(route('tournaments.bracket', $tournament))->assertNotFound();
    $this->get(route('tournaments.standings', $tournament))->assertNotFound();
});

test('pengumuman draf tidak tampil di beranda publik', function () {
    Announcement::factory()->create(['title' => 'Pengumuman Terbit']);
    Announcement::factory()->draft()->create(['title' => 'Pengumuman Draf Rahasia']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Pengumuman Terbit')
        ->assertDontSee('Pengumuman Draf Rahasia');
});

test('halaman bracket publik menampilkan pertandingan yang tersedia', function () {
    $tournament = Tournament::factory()->ongoing()->create(['name' => 'Turnamen Bracket']);
    GameMatch::factory()->create([
        'tournament_id' => $tournament->id,
        'round' => 1,
        'match_number' => 1,
    ]);

    $this->get(route('tournaments.bracket', $tournament))->assertOk();
});

test('klasemen publik menampilkan tim dari pertandingan selesai', function () {
    $tournament = Tournament::factory()->ongoing()->create();
    $winner = Team::factory()->create(['name' => 'Tim Klasemen Unggul']);
    $loser = Team::factory()->create(['name' => 'Tim Klasemen Kalah']);

    GameMatch::factory()->completed(2, 0)->create([
        'tournament_id' => $tournament->id,
        'round' => 1,
        'match_number' => 1,
        'team1_id' => $winner->id,
        'team2_id' => $loser->id,
    ]);

    $this->get(route('tournaments.standings', $tournament))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Tournaments/Standings')
            ->has('standings', 2)
            ->where('standings.0.team.name', 'Tim Klasemen Unggul')
            ->where('standings.0.played', 1)
            ->where('standings.0.wins', 1)
            ->where('standings.0.points', 3)
            ->where('standings.1.team.name', 'Tim Klasemen Kalah')
            ->where('standings.1.played', 1)
            ->where('standings.1.losses', 1)
            ->where('standings.1.points', 0)
        );
});

test('bracket publik menampilkan juara setelah final selesai', function () {
    $tournament = Tournament::factory()->completed()->create(['name' => 'Turnamen Juara']);
    $teamA = Team::factory()->create(['name' => 'Tim Finalis A']);
    $teamB = Team::factory()->create(['name' => 'Tim Finalis B']);
    $champion = Team::factory()->create(['name' => 'Tim Juara Nasional']);

    GameMatch::factory()->completed(2, 0)->create([
        'tournament_id' => $tournament->id,
        'round' => 1,
        'match_number' => 1,
        'team1_id' => $teamA->id,
        'team2_id' => $teamB->id,
        'winner_team_id' => $champion->id,
        'notes' => null,
    ]);

    $this->get(route('tournaments.bracket', $tournament))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Tournaments/Bracket')
            ->where('champion.name', 'Tim Juara Nasional')
            ->has('rounds', 1)
            ->where('rounds.0.matches.0.status', 'completed')
        );
});

test('input pencarian berisi karakter SQL tidak merusak halaman', function () {
    Tournament::factory()->registration()->create(['name' => 'Turnamen Aman']);

    $this->get('/turnamen?q='.urlencode("' OR 1=1 --"))
        ->assertOk()
        ->assertDontSee('Turnamen Aman');
});

test('nama turnamen dengan skrip ditampilkan dalam bentuk ter-escape', function () {
    $name = '<script>alert(1)</script>';
    Tournament::factory()->registration()->create(['name' => $name]);

    $response = $this->get('/turnamen');

    $response->assertOk()->assertDontSee('<script>alert(1)</script>', false);
});

test('turnamen yang tidak ditemukan menghasilkan halaman 404', function () {
    $this->get('/turnamen/slug-yang-tidak-ada')->assertNotFound();
});

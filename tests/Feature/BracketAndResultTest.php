<?php

use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Services\StandingService;

function tournamentWithApprovedTeams(Tournament $tournament, int $count): array
{
    $teams = [];

    for ($index = 0; $index < $count; $index += 1) {
        $team = Team::factory()->create();
        $teams[] = $team;
        Registration::factory()->approved()->create([
            'tournament_id' => $tournament->id,
            'team_id' => $team->id,
        ]);
    }

    return $teams;
}

test('administrator dapat membuat bracket single elimination dari tim yang disetujui', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create(['format' => 'single_elimination']);
    tournamentWithApprovedTeams($tournament, 4);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament))
        ->assertSessionHas('success');

    expect($tournament->matches()->count())->toBe(3)
        ->and($tournament->matches()->where('round', 1)->count())->toBe(2);
});

test('bracket ditolak ketika turnamen belum berlangsung', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create(['status' => 'draft']);
    tournamentWithApprovedTeams($tournament, 2);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament))
        ->assertSessionHasErrors('bracket');

    expect($tournament->matches()->exists())->toBeFalse();
});

test('bracket ditolak ketika kurang dari dua tim disetujui', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create();
    tournamentWithApprovedTeams($tournament, 1);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament))
        ->assertSessionHasErrors('bracket');
});

test('bracket tidak dapat dibuat dua kali', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create();
    tournamentWithApprovedTeams($tournament, 4);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament))->assertSessionHas('success');
    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament))
        ->assertSessionHasErrors('bracket');

    expect($tournament->matches()->count())->toBe(3);
});

test('skor pertandingan menentukan pemenang dan memajukannya ke babak berikutnya', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create(['format' => 'single_elimination']);
    tournamentWithApprovedTeams($tournament, 4);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament));

    $match = $tournament->matches()->where('round', 1)->where('match_number', 1)->firstOrFail();
    $winnerId = $match->team1_id;

    $this->actingAs($admin)->patch(route('admin.matches.score', $match), [
        'team1_score' => 2,
        'team2_score' => 1,
    ])->assertSessionHas('success');

    expect($match->fresh()->winner_team_id)->toBe($winnerId)
        ->and($match->fresh()->status->value)->toBe('completed');

    $nextMatch = GameMatch::query()->findOrFail($match->next_match_id);
    expect([$nextMatch->team1_id, $nextMatch->team2_id])->toContain($winnerId);
});

test('skor negatif ditolak oleh validasi', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create();
    $match = GameMatch::factory()->create(['tournament_id' => $tournament->id]);

    $this->actingAs($admin)->patch(route('admin.matches.score', $match), [
        'team1_score' => -1,
        'team2_score' => 2,
    ])->assertSessionHasErrors('team1_score');

    expect($match->fresh()->status->value)->toBe('scheduled');
});

test('skor seri ditolak pada format eliminasi', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create(['format' => 'single_elimination']);
    tournamentWithApprovedTeams($tournament, 4);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament));

    $match = $tournament->matches()->where('round', 1)->where('match_number', 1)->firstOrFail();

    $this->actingAs($admin)->patch(route('admin.matches.score', $match), [
        'team1_score' => 1,
        'team2_score' => 1,
    ])->assertSessionHasErrors('score');

    expect($match->fresh()->status->value)->toBe('scheduled');
});

test('final yang selesai menandai turnamen selesai dan mengunci skor', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->ongoing()->create(['format' => 'single_elimination']);
    $teams = tournamentWithApprovedTeams($tournament, 2);

    $this->actingAs($admin)->post(route('admin.brackets.generate', $tournament));

    $final = $tournament->matches()->firstOrFail();

    $this->actingAs($admin)->patch(route('admin.matches.score', $final), [
        'team1_score' => 2,
        'team2_score' => 0,
    ])->assertSessionHas('success');

    expect($tournament->fresh()->status->value)->toBe('completed')
        ->and($tournament->champion()->id)->toBe($teams[0]->id);

    $this->actingAs($admin)->patch(route('admin.matches.score', $final), [
        'team1_score' => 1,
        'team2_score' => 0,
    ])->assertSessionHasErrors('score');
});

test('klasemen menghitung poin dari pertandingan selesai', function () {
    $tournament = Tournament::factory()->ongoing()->create(['format' => 'round_robin']);
    [$teamA, $teamB] = tournamentWithApprovedTeams($tournament, 2);

    GameMatch::factory()->completed(2, 1)->create([
        'tournament_id' => $tournament->id,
        'team1_id' => $teamA->id,
        'team2_id' => $teamB->id,
        'notes' => null,
    ]);

    $standings = app(StandingService::class)->forTournament($tournament);
    $leader = $standings->firstWhere('team.id', $teamA->id);

    expect($leader['points'])->toBe(3)
        ->and($leader['difference'])->toBe(1)
        ->and($standings->firstWhere('team.id', $teamB->id)['points'])->toBe(0);
});

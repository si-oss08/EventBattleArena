<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('round');
            $table->unsignedInteger('match_number');
            $table->unsignedInteger('bracket_position')->nullable();
            $table->foreignId('team1_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('team2_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->unsignedInteger('team1_score')->nullable();
            $table->unsignedInteger('team2_score')->nullable();
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->string('status', 20)->default('scheduled')->index();
            $table->dateTime('scheduled_at')->nullable()->index();
            $table->unsignedTinyInteger('best_of')->default(3);
            $table->foreignId('next_match_id')->nullable()->constrained('matches')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['tournament_id', 'round', 'match_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};

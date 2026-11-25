<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description');
            $table->string('format', 30)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->date('registration_start');
            $table->date('registration_end');
            $table->date('start_date')->index();
            $table->date('end_date');
            $table->unsignedInteger('max_teams')->default(8);
            $table->decimal('prize_pool', 12, 2)->default(0);
            $table->text('rules')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};

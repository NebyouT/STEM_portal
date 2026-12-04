<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Students of the Code Arena log in with a name + simple password.
        Schema::create('arena_players', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('username', 60)->unique();
            $table->string('password');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('start_tier')->default(1);
            $table->boolean('placement_done')->default(false);
            $table->unsignedInteger('xp')->default(0);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        // One row per player per level: best result so far.
        Schema::create('arena_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('arena_players')->cascadeOnDelete();
            $table->unsignedSmallInteger('level_id');
            $table->string('status', 16)->default('started');
            $table->unsignedTinyInteger('stars')->default(0);
            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedInteger('failed_attempts')->default(0);
            $table->unsignedTinyInteger('hints_used')->default(0);
            $table->unsignedInteger('xp_earned')->default(0);
            $table->unsignedInteger('best_time_ms')->nullable();
            $table->text('last_code')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['player_id', 'level_id']);
        });

        // Telemetry: every check / run a student makes.
        Schema::create('arena_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('arena_players')->cascadeOnDelete();
            $table->unsignedSmallInteger('level_id')->default(0);
            $table->string('action', 12);
            $table->string('result', 24);
            $table->string('error_key', 40)->nullable();
            $table->unsignedInteger('elapsed_ms')->nullable();
            $table->json('meta')->nullable();
            $table->text('code')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['player_id', 'level_id']);
            $table->index('level_id');
        });

        Schema::create('arena_settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arena_attempts');
        Schema::dropIfExists('arena_progress');
        Schema::dropIfExists('arena_settings');
        Schema::dropIfExists('arena_players');
    }
};

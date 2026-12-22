<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('subject', 20);
            $table->string('topic', 60);
            $table->string('band', 10);
            $table->text('text');
            $table->json('options');
            $table->unsignedTinyInteger('answer');
            $table->string('explanation', 500)->nullable();
            // The bank's own questions have a key, so a new version of the bank updates them instead of copying them.
            $table->string('key', 64)->nullable()->unique();
            $table->timestamps();
            $table->index(['subject', 'band', 'topic']);
        });

        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code', 8)->unique();
            $table->string('subject', 20);
            $table->string('topic', 60)->nullable();
            $table->string('band', 10);
            $table->string('mode', 10);
            $table->json('questions');
            $table->json('answers')->nullable();
            $table->unsignedSmallInteger('correct')->default(0);
            $table->unsignedSmallInteger('answered')->default(0);
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('duration_ms')->default(0);
            $table->boolean('ranked')->default(false);
            $table->string('week', 8)->nullable()->index();
            $table->foreignId('duel_of')->nullable()->constrained('attempts')->nullOnDelete();
            $table->timestamp('last_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->index(['week', 'subject', 'band', 'mode']);
        });

        Schema::create('follows', function (Blueprint $table) {
            $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('followed_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['follower_id', 'followed_id']);
        });

        Schema::create('live_games', function (Blueprint $table) {
            $table->id();
            $table->string('pin', 6)->unique();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject', 20);
            $table->string('topic', 60)->nullable();
            $table->string('band', 10);
            $table->json('questions');
            $table->unsignedTinyInteger('seconds')->default(20);
            $table->string('status', 10)->default('lobby');
            $table->unsignedTinyInteger('current')->default(0);
            $table->timestamp('question_at', 3)->nullable();
            $table->timestamps();
        });

        Schema::create('live_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('live_game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nickname', 30);
            $table->string('token', 40)->unique();
            $table->unsignedInteger('score')->default(0);
            $table->timestamps();
        });

        Schema::create('live_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('live_player_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('question');
            $table->unsignedTinyInteger('choice')->nullable();
            $table->boolean('correct');
            $table->unsignedSmallInteger('points');
            $table->timestamps();
            $table->unique(['live_player_id', 'question']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_answers');
        Schema::dropIfExists('live_players');
        Schema::dropIfExists('live_games');
        Schema::dropIfExists('follows');
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('questions');
    }
};

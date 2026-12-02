<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->text('description');
            $table->string('cover_image')->nullable();
            $table->string('itch_url')->nullable();
            $table->string('github_url')->nullable();
            $table->enum('status', ['rilis', 'segera'])->default('segera');
            $table->date('release_date')->nullable();
            $table->timestamps();
        });

        Schema::create('link_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('platform', ['itch', 'github']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('link_clicks');
        Schema::dropIfExists('games');
        Schema::dropIfExists('categories');
    }
};
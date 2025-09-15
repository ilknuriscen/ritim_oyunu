<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('artistName');
            $table->string('albumArt');
            $table->string('ytVideoId');
            $table->smallInteger('lengthSeconds');
            $table->smallInteger('difficulty');

            $table->foreignId("creator_id")->constrained('users');
            $table->enum("state", ["PENDING", "APPROVED", "BANNED"]);

            $table->longText('gameData');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};

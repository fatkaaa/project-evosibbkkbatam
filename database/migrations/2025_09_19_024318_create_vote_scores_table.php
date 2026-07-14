<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vote_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vote_id')
                ->constrained('votes')
                ->cascadeOnDelete();
            $table->foreignId('criteria_id')
                ->constrained('criteria')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('score'); // skala 1-5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_scores');
    }
};

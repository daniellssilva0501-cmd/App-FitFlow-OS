<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registos de água ingerida.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('logged_at');                  // quando bebeu
            $table->unsignedSmallInteger('amount_ml');      // quantidade em mililitros
            $table->timestamps();

            $table->index(['user_id', 'logged_at']);        // histórico por utilizador e data
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_logs');
    }
};
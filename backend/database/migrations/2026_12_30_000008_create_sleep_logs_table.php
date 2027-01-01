<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registos de sono: hora a que adormeceu e hora a que acordou.
 * A duração é calculada no modelo (SleepLog::hours()).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sleep_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('slept_at');
            $table->dateTime('woke_at');
            $table->timestamps();

            $table->index(['user_id', 'woke_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sleep_logs');
    }
};
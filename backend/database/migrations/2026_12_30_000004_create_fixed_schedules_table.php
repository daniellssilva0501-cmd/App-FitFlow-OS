<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Horários fixos do utilizador (estudo, trabalho, sono ou outro).
 * Um registo por dia da semana. Se end_time for menor que start_time,
 * o horário passa da meia-noite (por exemplo, um turno das 22h00 às 06h00).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fixed_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 80);              // por exemplo, "Aulas" ou "Turno da noite"
            $table->string('type', 20);               // study, work, sleep ou other

            // Dia da semana no formato ISO-8601: 1 = segunda-feira ... 7 = domingo.
            $table->unsignedTinyInteger('day_of_week');

            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();

            // Índice para obter rapidamente os horários de um utilizador num dia.
            $table->index(['user_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_schedules');
    }
};
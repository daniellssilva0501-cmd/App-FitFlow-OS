<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Blocos de um plano diário: refeições, lanches, água, exercício e sono.
 * starts_at e ends_at são datas completas em UTC, para suportar blocos
 * que passam da meia-noite.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_plan_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);                     // meal, snack, water, exercise ou sleep
            $table->string('label', 80);                    // texto mostrado, por exemplo "Almoço"
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->boolean('is_manual')->default(false);   // true se o utilizador mudou a hora
            $table->timestamp('reminder_sent_at')->nullable(); // evita enviar o lembrete duas vezes
            $table->timestamps();

            // Usado pela tarefa agendada que procura os lembretes a enviar.
            $table->index('starts_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_blocks');
    }
};
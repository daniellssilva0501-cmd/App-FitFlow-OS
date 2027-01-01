<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Plano de um dia de um utilizador, gerado pelo serviço PlanGenerator.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');                                 // dia a que o plano se refere
            $table->string('status', 20)->default('generated');   // generated ou adjusted
            $table->timestamp('generated_at');                    // quando o algoritmo correu
            $table->timestamps();

            // Só pode existir um plano por utilizador e por dia.
            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_plans');
    }
};

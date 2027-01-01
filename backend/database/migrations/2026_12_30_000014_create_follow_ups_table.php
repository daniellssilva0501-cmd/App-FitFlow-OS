<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Acompanhamentos entre um nutricionista e um paciente.
 * Começa como convite pendente (só com o email) e passa a aceite
 * quando o paciente abre a ligação e aceita.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nutritionist_id')->constrained('users')->cascadeOnDelete();

            // Vazio enquanto o convite está pendente; preenchido quando o paciente aceita.
            $table->foreignId('patient_id')->nullable()->constrained('users')->cascadeOnDelete();

            $table->string('invited_email');
            $table->string('token', 64)->unique();             // valor aleatório usado na ligação do convite
            $table->string('status', 20)->default('pending');  // pending, accepted, declined ou ended
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->index(['nutritionist_id', 'status']);
            $table->index(['patient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
    }
};
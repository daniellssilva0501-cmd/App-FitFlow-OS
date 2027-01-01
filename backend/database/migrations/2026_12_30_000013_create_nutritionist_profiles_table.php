<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dados profissionais de um utilizador com o perfil de nutricionista.
 * A conta só fica ativa depois de o administrador verificar a cédula profissional.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutritionist_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('license_number', 30)->unique(); // cédula da Ordem dos Nutricionistas
            $table->string('workplace')->nullable();         // consultório ou clínica

            // Administrador que aprovou; se essa conta for apagada, o campo fica vazio.
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('rejection_reason', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutritionist_profiles');
    }
};
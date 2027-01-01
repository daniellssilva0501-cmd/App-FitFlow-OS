<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Perfil de saúde do utilizador (um por utilizador).
 * Contém dados de saúde: só é criado depois do consentimento (users.consent_at).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_profiles', function (Blueprint $table) {
            $table->id();

            // unique(): cada utilizador tem no máximo um perfil de saúde.
            // cascadeOnDelete(): ao apagar a conta, o perfil é apagado (RGPD).
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->date('birth_date');                         // a idade é calculada a partir daqui
            $table->unsignedSmallInteger('height_cm');          // altura em centímetros
            $table->decimal('weight_kg', 5, 2);                 // peso atual; o histórico fica em weight_logs

            // Objetivo: more_energy, balanced_eating, better_sleep ou more_activity.
            $table->string('goal', 30);

            // Nível de atividade: low, moderate ou high.
            $table->string('activity_level', 20)->default('moderate');

            // Restrições que não estão na lista (texto livre, opcional).
            $table->string('restriction_notes', 500)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_profiles');
    }
};
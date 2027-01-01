<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogo de restrições alimentares (vegetariano, sem glúten, alergia ao amendoim...).
 * É preenchido por um seeder e escolhido pelo utilizador no perfil de saúde.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dietary_restrictions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();   // nome mostrado na interface
            $table->string('type', 20);             // diet, intolerance, allergy ou religious
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dietary_restrictions');
    }
};
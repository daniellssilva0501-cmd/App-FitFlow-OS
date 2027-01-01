<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela intermédia da relação muitos-para-muitos
 * entre perfis de saúde e restrições alimentares.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_profile_restriction', function (Blueprint $table) {
            $table->foreignId('health_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dietary_restriction_id')->constrained()->cascadeOnDelete();

            // A chave primária composta impede escolher a mesma restrição duas vezes.
            $table->primary(['health_profile_id', 'dietary_restriction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_profile_restriction');
    }
};
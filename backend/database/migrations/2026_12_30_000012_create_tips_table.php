<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dicas de alimentação, exercício, hidratação e sono.
 * Cada dica indica a fonte oficial (DGS, OMS, EFSA). As dicas ficam
 * em rascunho (draft) até serem revistas e só depois são publicadas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tips', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20);                 // nutrition, exercise, hydration ou sleep
            $table->string('title', 120);
            $table->text('body');
            $table->string('source_name', 120);             // por exemplo "Direção-Geral da Saúde"
            $table->string('source_url')->nullable();
            $table->string('status', 20)->default('draft'); // draft ou published
            $table->timestamps();

            $table->index(['status', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tips');
    }
};
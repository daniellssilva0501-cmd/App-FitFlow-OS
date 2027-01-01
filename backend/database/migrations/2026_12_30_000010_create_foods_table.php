<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Alimentos: cache dos produtos obtidos da API Open Food Facts
 * e alimentos introduzidos manualmente pelos utilizadores.
 * Os valores nutricionais são por 100 g e podem não existir.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();

            // Código do produto na Open Food Facts (código de barras); vazio nos manuais.
            $table->string('off_code', 32)->nullable()->unique();

            $table->string('name');
            $table->string('brand')->nullable();
            $table->decimal('energy_kcal_100g', 7, 2)->nullable();
            $table->decimal('proteins_100g', 6, 2)->nullable();
            $table->decimal('carbs_100g', 6, 2)->nullable();
            $table->decimal('fat_100g', 6, 2)->nullable();
            $table->string('source', 20)->default('open_food_facts'); // open_food_facts ou manual
            $table->timestamps();

            $table->index('name');                           // pesquisa por nome na cache
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};
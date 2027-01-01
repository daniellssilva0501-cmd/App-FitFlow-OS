<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registos de refeições.
 * food_name guarda uma cópia do nome, para o registo continuar legível
 * mesmo que o alimento seja removido da cache.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('meal_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // nullOnDelete(): se o alimento sair da cache, o registo mantém-se.
            $table->foreignId('food_id')->nullable()->constrained('foods')->nullOnDelete();
            $table->string('meal_type', 20);              // breakfast, lunch, snack, dinner ou other
            $table->string('food_name');
            $table->decimal('quantity_g', 7, 2);          // quantidade em gramas
            $table->dateTime('eaten_at');
            $table->timestamps();

            $table->index(['user_id', 'eaten_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_logs');
    }
};
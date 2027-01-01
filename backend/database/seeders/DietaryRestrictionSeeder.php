<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Preenche o catálogo de restrições alimentares que o utilizador
 * pode escolher no perfil de saúde.
 * Tipos: diet (dieta), intolerance (intolerância), allergy (alergia), religious (religiosa).
 */
class DietaryRestrictionSeeder extends Seeder
{
    public function run(): void
    {
        $restrictions = [
            ['name' => 'Vegetariano', 'type' => 'diet'],
            ['name' => 'Vegano', 'type' => 'diet'],
            ['name' => 'Sem glúten', 'type' => 'intolerance'],
            ['name' => 'Sem lactose', 'type' => 'intolerance'],
            ['name' => 'Alergia ao amendoim', 'type' => 'allergy'],
            ['name' => 'Alergia a frutos de casca rija', 'type' => 'allergy'],
            ['name' => 'Alergia ao marisco', 'type' => 'allergy'],
            ['name' => 'Alergia ao ovo', 'type' => 'allergy'],
            ['name' => 'Halal', 'type' => 'religious'],
            ['name' => 'Kosher', 'type' => 'religious'],
        ];

        foreach ($restrictions as $restriction) {
            // updateOrInsert permite correr o seeder várias vezes sem criar duplicados.
            DB::table('dietary_restrictions')->updateOrInsert(
                ['name' => $restriction['name']],
                $restriction + ['created_at' => now(), 'updated_at' => now()],
            );
        }
    }
}
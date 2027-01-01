<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder principal: corre com "php artisan db:seed"
 * ou com "php artisan migrate:fresh --seed".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DietaryRestrictionSeeder::class,
        ]);
    }
}
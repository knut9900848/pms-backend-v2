<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            ClientSeeder::class,
            ProjectSeeder::class,
            SubProjectSeeder::class,
            DisciplineSeeder::class,
            PositionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            PunchSeeder::class,
            JsaSeeder::class,
            ImageSeeder::class,
        ]);
    }
}

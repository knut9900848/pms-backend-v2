<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['name' => 'Trion FPU', 'code' => 'TRI'],
            ['name' => 'Cedar FLNG', 'code' => 'CDR'],
            ['name' => 'ZLNG', 'code' => 'ZL'],
            ['name' => 'Coral Norte FLNG', 'code' => 'COR'],
        ];

        foreach ($projects as $item) {
            Project::firstOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name'], 'is_active' => true],
            );
        }
    }
}

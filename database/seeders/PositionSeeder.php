<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'Project Director',
            'Site Director',
            'Discipline Manager',
            'Package Manager',
            'Project Manager',
            'Lead Engineer',
            'Superintendent',
            'Supervisor',
            'Engineer',
            'Inspector',
            'Senior Technician',
            'Foreman',
            'Craftsman',
            'Technician',
            'Assistant',
            'Helper',
        ];

        foreach ($positions as $name) {
            Position::firstOrCreate(
                ['name' => $name],
                ['is_active' => true],
            );
        }
    }
}

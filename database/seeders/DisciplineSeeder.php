<?php

namespace Database\Seeders;

use App\Models\Discipline;
use Illuminate\Database\Seeder;

class DisciplineSeeder extends Seeder
{
    public function run(): void
    {
        $disciplines = [
            ['name' => 'Mechanical Commissioning', 'code' => 'MC-COM'],
            ['name' => 'Electrical Commissioning', 'code' => 'EL-COM'],
            ['name' => 'I&C Commissioning', 'code' => 'IC-COM'],
            ['name' => 'Safety Systems Commissioning', 'code' => 'SS-COM'],
            ['name' => 'Automation / DCS', 'code' => 'AUTO'],
            ['name' => 'Structural / Hull', 'code' => 'STRL'],
            ['name' => 'Piping', 'code' => 'PIPE'],
            ['name' => 'Mechanical', 'code' => 'MECH'],
            ['name' => 'Electrical', 'code' => 'ELEC'],
            ['name' => 'Instrumentation & Control', 'code' => 'INST'],
            ['name' => 'HVAC', 'code' => 'HVAC'],
            ['name' => 'Painting / Coating', 'code' => 'PAINT'],
            ['name' => 'Insulation', 'code' => 'INSUL'],
            ['name' => 'Scaffolding', 'code' => 'SCAF'],
            ['name' => 'Civil', 'code' => 'CIVIL'],
            ['name' => 'Rigging / Lifting', 'code' => 'RIG'],
            ['name' => 'Welding', 'code' => 'WELD'],
            ['name' => 'Project Management', 'code' => 'PM'],
            ['name' => 'Planning & Scheduling', 'code' => 'PLAN'],
            ['name' => 'Procurement', 'code' => 'PROC'],
            ['name' => 'Engineering', 'code' => 'ENG'],
            ['name' => 'QA/QC', 'code' => 'QAQC'],
            ['name' => 'HSE', 'code' => 'HSE'],
            ['name' => 'Document Control', 'code' => 'DOC'],
            ['name' => 'Administration', 'code' => 'ADMIN'],
        ];

        foreach ($disciplines as $item) {
            Discipline::firstOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name'], 'is_active' => true],
            );
        }
    }
}

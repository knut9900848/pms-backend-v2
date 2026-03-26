<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\SubProject;
use Illuminate\Database\Seeder;

class SubProjectSeeder extends Seeder
{
    public function run(): void
    {
        $subProjects = [
            ['name' => 'Punch', 'code' => 'PP', 'client_code' => 'BH', 'project_code' => 'TRI'],
            ['name' => 'Cedar Punch', 'code' => 'SP-001', 'client_code' => 'SHI', 'project_code' => 'CDR'],
            ['name' => 'HHI', 'code' => 'SH-001', 'client_code' => 'HHI', 'project_code' => 'TRI'],
            ['name' => 'Cedar FLNG Top side Punch', 'code' => 'SL-001', 'client_code' => 'BV', 'project_code' => 'CDR'],
            ['name' => 'Coral Top side Punch', 'code' => 'XS-001', 'client_code' => 'TJJV', 'project_code' => 'COR'],
            ['name' => 'Firscomp Punch', 'code' => 'FIRP', 'client_code' => 'FIR', 'project_code' => 'CDR'],
        ];

        foreach ($subProjects as $item) {
            $client = Client::where('code', $item['client_code'])->first();
            $project = Project::where('code', $item['project_code'])->first();

            if ($client && $project) {
                SubProject::firstOrCreate(
                    ['code' => $item['code']],
                    [
                        'name' => $item['name'],
                        'client_id' => $client->id,
                        'project_id' => $project->id,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Baker Hughes', 'code' => 'BH', 'description' => null],
            ['name' => 'SHI', 'code' => 'SHI', 'description' => 'Samsung Heavy Industry'],
            ['name' => 'HO', 'code' => 'HO', 'description' => 'Hanwha Ocean'],
            ['name' => 'HHI', 'code' => 'HHI', 'description' => 'Hyundai Heavy Industry'],
            ['name' => 'Saipem', 'code' => 'SAP', 'description' => 'Saipem S.A'],
            ['name' => 'Black & Veatch', 'code' => 'BV', 'description' => null],
            ['name' => 'TJJV', 'code' => 'TJJV', 'description' => null],
            ['name' => 'Firscomp', 'code' => 'FIR', 'description' => null],
        ];

        foreach ($clients as $item) {
            Client::firstOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name'], 'is_active' => true, 'description' => $item['description']],
            );
        }
    }
}

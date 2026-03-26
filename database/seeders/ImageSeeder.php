<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Punch;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            // Punch ME023-R-0016 (Before)
            ['punch_number' => 'ME023-R-0016', 'name' => '72c74e30-5ee0-4758-9912-cdd38adb4440.png', 'origin_name' => '002.png', 'category' => 'Before'],
            // Punch ME023-R-0016 (After)
            ['punch_number' => 'ME023-R-0016', 'name' => '6303c506-c69c-45df-bf33-1ce844a36d59.png', 'origin_name' => '002.png', 'category' => 'After'],
            ['punch_number' => 'ME023-R-0016', 'name' => 'ed32f365-40ae-4fb7-bb3e-222a83282d2c.png', 'origin_name' => '003.png', 'category' => 'After'],
            // Punch ME023-R-0037 (Before)
            ['punch_number' => 'ME023-R-0037', 'name' => 'eb18a762-93d9-4949-8c62-ccab62b93d40.png', 'origin_name' => '004.png', 'category' => 'Before'],
            ['punch_number' => 'ME023-R-0037', 'name' => 'ffdbc82f-85d4-4ac0-bacf-7dd1e5af7660.png', 'origin_name' => '005.png', 'category' => 'Before'],
            // Punch ME023-R-0037 (After)
            ['punch_number' => 'ME023-R-0037', 'name' => '0768c480-f8d0-4175-8f90-97c6b788fb80.png', 'origin_name' => '006.png', 'category' => 'After'],
            ['punch_number' => 'ME023-R-0037', 'name' => '061d3863-3941-4153-93f7-3b434a147b50.png', 'origin_name' => '007.png', 'category' => 'After'],
            // Punch ME023-R-0017 (Before)
            ['punch_number' => 'ME023-R-0017', 'name' => '3ba1fa99-a5eb-49a0-a4f9-da1c316ddbab.png', 'origin_name' => '008.png', 'category' => 'Before'],
            // Punch ME023-R-0017 (After)
            ['punch_number' => 'ME023-R-0017', 'name' => 'e15e0a2d-01ab-4e6d-b4e0-7274c37a8ca4.png', 'origin_name' => '009.png', 'category' => 'After'],
        ];

        foreach ($images as $item) {
            $punch = Punch::where('number', $item['punch_number'])->first();
            if (! $punch) {
                continue;
            }

            // Only create if the image file exists on disk
            $filePath = storage_path('app/public/images/' . $item['name']);
            if (! file_exists($filePath)) {
                continue;
            }

            Image::firstOrCreate(
                ['name' => $item['name']],
                [
                    'origin_name' => $item['origin_name'],
                    'extension' => 'png',
                    'mime_type' => 'image/jpeg',
                    'imageable_type' => 'App\\Models\\Punch',
                    'imageable_id' => $punch->id,
                    'category' => $item['category'],
                    'description' => null,
                ],
            );
        }
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageController extends Controller
{
    public function index(Request $request, Punch $punch): JsonResponse
    {
        $query = $punch->images()->orderBy('category')->orderBy('created_at');

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $images = $query->get();

        // Group by category
        $grouped = $images->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'images' => $items->values(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => $images,
            'grouped' => $grouped,
            'categories' => $images->pluck('category')->unique()->values(),
        ]);
    }

    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|max:10240',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $uploaded = [];

        foreach ($request->file('images') as $file) {
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Resize to 4:3 aspect ratio (1200x900)
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file);
            $image->cover(1200, 900);
            Storage::disk('public')->put('images/' . $name, $image->toJpeg(85)->toString());

            // Generate thumbnail
            $thumbName = 'thumb_' . $name;
            $thumb = $manager->read($file);
            $thumb->cover(300, 225);
            Storage::disk('public')->put('images/thumbs/' . $thumbName, $thumb->toJpeg(80)->toString());

            $uploaded[] = $punch->images()->create([
                'name' => $name,
                'origin_name' => $file->getClientOriginalName(),
                'extension' => $file->getClientOriginalExtension(),
                'mime_type' => 'image/jpeg',
                'category' => $request->category ?? 'default',
                'description' => $request->description,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $uploaded,
            'message' => count($uploaded) . ' image(s) uploaded.',
        ], 201);
    }

    public function update(Request $request, Image $image): JsonResponse
    {
        $request->validate([
            'description' => 'nullable|string',
            'category' => 'nullable|string',
        ]);

        $image->update($request->only(['description', 'category']));

        return response()->json([
            'success' => true,
            'data' => $image,
            'message' => 'Image updated.',
        ]);
    }

    public function destroy(Image $image): JsonResponse
    {
        Storage::disk('public')->delete('images/' . $image->name);
        Storage::disk('public')->delete('images/thumbs/thumb_' . $image->name);

        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted.',
        ]);
    }
}

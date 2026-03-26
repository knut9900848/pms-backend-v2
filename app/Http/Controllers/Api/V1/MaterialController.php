<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Punch $punch): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $punch->materials()->with('status')->get(),
        ]);
    }

    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate([
            'materials' => 'required|array',
            'materials.*.name' => 'required|string',
            'materials.*.size' => 'nullable|string',
            'materials.*.quantity' => 'required|numeric|min:0',
            'materials.*.unit' => 'nullable|string',
        ]);

        foreach ($request->materials as $materialData) {
            $material = $punch->materials()->create($materialData);
            $material->status()->create(['step' => 0]);
        }

        return response()->json([
            'success' => true,
            'data' => $punch->materials()->with('status')->get(),
            'message' => 'Materials added.',
        ], 201);
    }

    public function update(Request $request, Material $material): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string',
            'size' => 'nullable|string',
            'quantity' => 'sometimes|numeric|min:0',
            'unit' => 'nullable|string',
        ]);

        $material->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $material->load('status'),
            'message' => 'Material updated.',
        ]);
    }

    public function destroy(Material $material): JsonResponse
    {
        $material->delete();

        return response()->json([
            'success' => true,
            'message' => 'Material deleted.',
        ]);
    }
}

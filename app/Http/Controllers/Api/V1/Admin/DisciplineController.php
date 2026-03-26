<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discipline;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DisciplineController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Discipline::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:worker_disciplines',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $discipline = Discipline::create($validated);

        return response()->json([
            'success' => true,
            'data' => $discipline,
            'message' => 'Discipline created.',
        ], 201);
    }

    public function show(Discipline $discipline): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $discipline,
        ]);
    }

    public function update(Request $request, Discipline $discipline): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:10', Rule::unique('worker_disciplines')->ignore($discipline->id)],
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $discipline->update($validated);

        return response()->json([
            'success' => true,
            'data' => $discipline,
            'message' => 'Discipline updated.',
        ]);
    }
}

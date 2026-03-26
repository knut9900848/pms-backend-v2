<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $clients = Client::query()
            ->when($request->boolean('active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $clients,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:clients',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $client = Client::create($validated);

        return response()->json([
            'success' => true,
            'data' => $client,
            'message' => 'Client created successfully.',
        ], 201);
    }

    public function show(Client $client): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $client->load(['projects', 'subProjects']),
        ]);
    }

    public function update(Request $request, Client $client): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:10', Rule::unique('clients')->ignore($client->id)],
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $client->update($validated);

        return response()->json([
            'success' => true,
            'data' => $client,
            'message' => 'Client updated successfully.',
        ]);
    }
}

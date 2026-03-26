<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialStatusController extends Controller
{
    public function show(Material $material): JsonResponse
    {
        $status = $material->status;

        if (! $status) {
            $status = $material->status()->create(['step' => 0]);
        }

        return response()->json([
            'success' => true,
            'data' => $status->load('images'),
        ]);
    }

    public function update(Request $request, Material $material): JsonResponse
    {
        $request->validate([
            'step' => 'sometimes|integer|min:0',
            'estimated_delivery_date' => 'nullable|date',
            'ship_address' => 'nullable|string',
            'shipper' => 'nullable|string',
            'receiver' => 'nullable|string',
            'related_document' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $status = $material->status;
        if (! $status) {
            $status = $material->status()->create($request->only(['step', 'estimated_delivery_date', 'ship_address', 'shipper', 'receiver', 'related_document', 'description']));
        } else {
            $status->update($request->only(['step', 'estimated_delivery_date', 'ship_address', 'shipper', 'receiver', 'related_document', 'description']));
        }

        return response()->json([
            'success' => true,
            'data' => $status->fresh('images'),
            'message' => 'Material status updated.',
        ]);
    }
}

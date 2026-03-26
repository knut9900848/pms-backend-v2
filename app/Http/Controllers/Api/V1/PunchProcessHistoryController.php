<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PunchProcessHistoryController extends Controller
{
    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate(['process' => 'required|integer|between:1,4']);

        // Process can only be changed when status is OPEN
        if ($punch->getRawOriginal('status') !== 'OPEN') {
            return response()->json([
                'success' => false,
                'message' => 'Process can only be changed when status is OPEN.',
            ], 422);
        }

        $punch->update(['process' => $request->process]);

        $history = $punch->processHistories()->create([
            'process' => $request->process,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $history->load('user'),
            'message' => 'Process updated.',
        ]);
    }
}

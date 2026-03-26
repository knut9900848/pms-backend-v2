<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PunchStatusHistoryController extends Controller
{
    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate(['status' => 'required|string']);

        // CLOSED requires process to be CLEARED (4)
        if ($request->status === 'CLOSED' && $punch->getRawOriginal('process') != 4) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot close punch. Process must be Cleared first.',
            ], 422);
        }

        $data = ['status' => $request->status];

        if ($request->status === 'CLOSED') {
            $data['closed_date'] = now()->toDateString();
        } elseif ($punch->status->value === 'CLOSED' && $request->status !== 'CLOSED') {
            $data['closed_date'] = null;
        }

        $punch->update($data);

        $history = $punch->statusHistories()->create([
            'status' => $request->status,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $history->load('user'),
            'message' => 'Status updated.',
        ]);
    }
}

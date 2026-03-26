<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JsaController extends Controller
{
    public function show(Punch $punch): JsonResponse
    {
        $jsa = $punch->jsa;

        if (! $jsa) {
            $jsa = $punch->jsa()->create([
                'jsa_no' => $punch->number,
                'ppe' => [],
                'steps' => [],
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $jsa,
        ]);
    }

    public function update(Request $request, Punch $punch): JsonResponse
    {
        $request->validate([
            'jsa_no' => 'nullable|string',
            'submitted_by' => 'nullable|string',
            'reviewed_by' => 'nullable|string',
            'approved_by' => 'nullable|string',
            'job_description' => 'nullable|string',
            'location' => 'nullable|string',
            'date' => 'nullable|date',
            'ppe' => 'nullable|array',
            'steps' => 'nullable|array',
        ]);

        $jsa = $punch->jsa;

        if (! $jsa) {
            $jsa = $punch->jsa()->create($request->only([
                'jsa_no', 'submitted_by', 'reviewed_by', 'approved_by',
                'job_description', 'location', 'date', 'ppe', 'steps',
            ]));
        } else {
            $jsa->update($request->only([
                'jsa_no', 'submitted_by', 'reviewed_by', 'approved_by',
                'job_description', 'location', 'date', 'ppe', 'steps',
            ]));
        }

        return response()->json([
            'success' => true,
            'data' => $jsa->fresh(),
            'message' => 'JSA updated.',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use App\Enums\PunchStatus;
use App\Enums\PunchProcess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Punch::query()
            ->when($request->client_id, fn ($q, $v) => $q->where('client_id', $v))
            ->when($request->project_id, fn ($q, $v) => $q->where('project_id', $v));

        $statusCounts = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $processCounts = (clone $query)
            ->select('process', DB::raw('count(*) as count'))
            ->groupBy('process')
            ->pluck('count', 'process');

        $total = (clone $query)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'status' => [
                    'OPEN' => $statusCounts[PunchStatus::OPEN->value] ?? 0,
                    'CLOSED' => $statusCounts[PunchStatus::CLOSED->value] ?? 0,
                ],
                'process' => [
                    'BEFORE_START' => $processCounts[PunchProcess::BEFORE_START->value] ?? 0,
                    'IN_PROGRESS' => $processCounts[PunchProcess::IN_PROGRESS->value] ?? 0,
                    'UNDER_INSPECTION' => $processCounts[PunchProcess::UNDER_INSPECTION->value] ?? 0,
                    'CLEARED' => $processCounts[PunchProcess::CLEARED->value] ?? 0,
                ],
            ],
        ]);
    }
}

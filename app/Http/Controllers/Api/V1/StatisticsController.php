<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = DB::table('punches')
            ->whereNull('deleted_at')
            ->when($request->client_id, fn ($q, $v) => $q->where('client_id', $v))
            ->when($request->project_id, fn ($q, $v) => $q->where('project_id', $v))
            ->when($request->sub_project_id, fn ($q, $v) => $q->where('sub_project_id', $v));

        $total = (clone $query)->count();

        $statusCounts = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $processCounts = (clone $query)
            ->select('process', DB::raw('count(*) as count'))
            ->groupBy('process')
            ->pluck('count', 'process')
            ->toArray();

        $open = $statusCounts['OPEN'] ?? 0;
        $closed = $statusCounts['CLOSED'] ?? 0;

        $completionRate = $total > 0 ? round($closed / $total * 100, 1) : 0;

        $overdue = (clone $query)
            ->where('status', 'OPEN')
            ->whereNotNull('target_date')
            ->where('target_date', '<', Carbon::today())
            ->count();

        $avgDaysToClose = (clone $query)
            ->where('status', 'CLOSED')
            ->whereNotNull('issued_date')
            ->whereNotNull('closed_date')
            ->select(DB::raw('AVG(JULIANDAY(closed_date) - JULIANDAY(issued_date)) as avg_days'))
            ->value('avg_days');

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $thisWeekCleared = (clone $query)
            ->where('status', 'CLOSED')
            ->whereBetween('closed_date', [$startOfWeek, $endOfWeek])
            ->count();

        // Discipline breakdown
        $disciplineRows = (clone $query)
            ->select('discipline', 'status', DB::raw('count(*) as count'))
            ->whereNotNull('discipline')
            ->groupBy('discipline', 'status')
            ->get();

        $disciplineStatus = $disciplineRows
            ->groupBy('discipline')
            ->map(function ($items, $discipline) {
                $data = ['discipline' => $discipline, 'OPEN' => 0, 'CLOSED' => 0, 'total' => 0];
                foreach ($items as $item) {
                    if (isset($data[$item->status])) {
                        $data[$item->status] = $item->count;
                    }
                    $data['total'] += $item->count;
                }
                $data['completion_rate'] = $data['total'] > 0 ? round($data['CLOSED'] / $data['total'] * 100, 1) : 0;
                return $data;
            })
            ->sortByDesc(fn ($d) => $d['OPEN'])
            ->values();

        // Daily closure trend (last 30 days)
        $dailyTrend = collect();
        for ($i = 29; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $count = (clone $query)
                ->where('status', 'CLOSED')
                ->whereDate('closed_date', $day)
                ->count();
            $dailyTrend->push([
                'date' => $day->format('M d'),
                'count' => $count,
            ]);
        }
        $dailyCumulative = 0;
        $dailyTrend = $dailyTrend->map(function ($d) use (&$dailyCumulative) {
            $dailyCumulative += $d['count'];
            $d['cumulative'] = $dailyCumulative;
            return $d;
        });

        // Weekly closure trend (last 12 weeks)
        $weeklyTrend = collect();
        for ($i = 11; $i >= 0; $i--) {
            $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            $count = (clone $query)
                ->where('status', 'CLOSED')
                ->whereBetween('closed_date', [$weekStart, $weekEnd])
                ->count();
            $weeklyTrend->push([
                'week' => 'W' . $weekStart->weekOfYear,
                'label' => $weekStart->format('M d'),
                'count' => $count,
            ]);
        }
        $cumulative = 0;
        $weeklyTrend = $weeklyTrend->map(function ($w) use (&$cumulative) {
            $cumulative += $w['count'];
            $w['cumulative'] = $cumulative;
            return $w;
        });

        // S-Curve data
        $allPunches = (clone $query)->select('issued_date', 'closed_date')->get();
        $sCurveWeeks = collect();
        $minDate = (clone $query)->min('issued_date');
        if ($minDate) {
            $start = Carbon::parse($minDate)->startOfWeek();
            $end = Carbon::now()->endOfWeek();
            $cumulativeIssued = 0;
            $cumulativeClosed = 0;
            while ($start <= $end) {
                $weekEnd = $start->copy()->endOfWeek();
                $issued = $allPunches->filter(fn ($p) => $p->issued_date && Carbon::parse($p->issued_date)->between($start, $weekEnd))->count();
                $closedW = $allPunches->filter(fn ($p) => $p->closed_date && Carbon::parse($p->closed_date)->between($start, $weekEnd))->count();
                $cumulativeIssued += $issued;
                $cumulativeClosed += $closedW;
                $sCurveWeeks->push([
                    'label' => $start->format('M d'),
                    'issued' => $cumulativeIssued,
                    'closed' => $cumulativeClosed,
                ]);
                $start->addWeek();
            }
        }

        // Grade distribution
        $gradeRows = (clone $query)
            ->select('grade', 'status', DB::raw('count(*) as count'))
            ->groupBy('grade', 'status')
            ->get();

        $gradeStatus = $gradeRows
            ->groupBy('grade')
            ->map(function ($items, $grade) {
                $open = $items->where('status', 'OPEN')->sum('count');
                $closed = $items->where('status', 'CLOSED')->sum('count');
                $total = $items->sum('count');
                return [
                    'grade' => $grade,
                    'open' => $open,
                    'closed' => $closed,
                    'rate' => $total > 0 ? round($closed / $total * 100, 1) : 0,
                ];
            })->values();

        // MC/PC type comparison
        $typeRows = (clone $query)
            ->select('type', 'status', DB::raw('count(*) as count'))
            ->whereNotNull('type')
            ->groupBy('type', 'status')
            ->get();

        $typeStatus = $typeRows
            ->groupBy('type')
            ->map(function ($items, $type) {
                $data = ['type' => $type, 'OPEN' => 0, 'CLOSED' => 0, 'total' => 0];
                foreach ($items as $item) {
                    if (isset($data[$item->status])) {
                        $data[$item->status] = $item->count;
                    }
                    $data['total'] += $item->count;
                }
                $data['completion_rate'] = $data['total'] > 0 ? round($data['CLOSED'] / $data['total'] * 100, 1) : 0;
                return $data;
            })->values();

        // Priority distribution (open only)
        $priorityDist = (clone $query)
            ->where('status', 'OPEN')
            ->select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->orderBy('priority')
            ->pluck('count', 'priority')
            ->toArray();

        // Overdue aging
        $today = Carbon::today();
        $overdueItems = (clone $query)
            ->where('status', 'OPEN')
            ->whereNotNull('target_date')
            ->where('target_date', '<', $today)
            ->select('target_date')
            ->get();

        $aging = ['1-7' => 0, '8-14' => 0, '15-30' => 0, '30+' => 0];
        foreach ($overdueItems as $item) {
            $days = Carbon::parse($item->target_date)->diffInDays($today);
            if ($days <= 7) $aging['1-7']++;
            elseif ($days <= 14) $aging['8-14']++;
            elseif ($days <= 30) $aging['15-30']++;
            else $aging['30+']++;
        }

        // Sub-project progress
        $spRows = (clone $query)
            ->select('sub_project_id', 'status', DB::raw('count(*) as count'))
            ->groupBy('sub_project_id', 'status')
            ->get();

        $subProjectProgress = $spRows
            ->groupBy('sub_project_id')
            ->map(function ($items, $spId) {
                $total = $items->sum('count');
                $closed = $items->where('status', 'CLOSED')->sum('count');
                return [
                    'sub_project_id' => (int) $spId,
                    'total' => $total,
                    'open' => $items->where('status', 'OPEN')->sum('count'),
                    'closed' => $closed,
                    'rate' => $total > 0 ? round($closed / $total * 100, 1) : 0,
                ];
            })->values();

        $spIds = $subProjectProgress->pluck('sub_project_id');
        $spNames = DB::table('sub_projects')->whereIn('id', $spIds)->pluck('name', 'id');
        $subProjectProgress = $subProjectProgress->map(function ($sp) use ($spNames) {
            $sp['name'] = $spNames[$sp['sub_project_id']] ?? 'Unknown';
            return $sp;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'kpi' => [
                    'total' => $total,
                    'open' => $open,
                    'closed' => $closed,
                    'completion_rate' => $completionRate,
                    'overdue' => $overdue,
                    'avg_days_to_close' => round($avgDaysToClose ?? 0, 1),
                    'this_week_cleared' => $thisWeekCleared,
                ],
                'status_counts' => $statusCounts,
                'process_counts' => $processCounts,
                'discipline_status' => $disciplineStatus,
                'daily_trend' => $dailyTrend,
                'weekly_trend' => $weeklyTrend,
                's_curve' => $sCurveWeeks,
                'grade_status' => $gradeStatus,
                'type_status' => $typeStatus,
                'priority_distribution' => $priorityDist,
                'overdue_aging' => $aging,
                'sub_project_progress' => $subProjectProgress,
            ],
        ]);
    }
}

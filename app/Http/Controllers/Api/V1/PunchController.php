<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePunchRequest;
use App\Http\Requests\UpdatePunchRequest;
use App\Models\Punch;
use App\Models\User;
use App\Models\Position;
use App\Enums\PunchStatus;
use App\Enums\PunchProcess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PunchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Punch::with(['client', 'project', 'subProject', 'users'])
            ->when($user->hasRole('Technician'), fn ($q) => $q->whereHas('users', fn ($q) => $q->where('users.id', $user->id)))
            ->when($request->client_id, fn ($q, $v) => $q->where('client_id', $v))
            ->when($request->project_id, fn ($q, $v) => $q->where('project_id', $v))
            ->when($request->sub_project_id, fn ($q, $v) => $q->where('sub_project_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->process, fn ($q, $v) => $q->where('process', $v))
            ->when($request->discipline, fn ($q, $v) => $q->where('discipline', $v))
            ->when($request->grade, fn ($q, $v) => $q->where('grade', $v))
            ->when($request->priority, fn ($q, $v) => $q->where('priority', $v))
            ->when($request->target_date_from, fn ($q, $v) => $q->where('target_date', '>=', $v))
            ->when($request->target_date_to, fn ($q, $v) => $q->where('target_date', '<=', $v))
            ->when($request->closed_date_from, fn ($q, $v) => $q->where('closed_date', '>=', $v))
            ->when($request->closed_date_to, fn ($q, $v) => $q->where('closed_date', '<=', $v))
            ->when($request->search, fn ($q, $v) => $q->where(function ($q) use ($v) {
                $q->where('number', 'like', "%{$v}%")
                  ->orWhere('tag_no', 'like', "%{$v}%")
                  ->orWhere('description', 'like', "%{$v}%");
            }))
            ->orderBy($request->sort_by ?? 'created_at', $request->sort_order ?? 'desc');

        $statusCounts = (clone $query)->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $punches = $request->per_page
            ? $query->paginate($request->per_page)
            : $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $punches->items(),
            'meta' => [
                'current_page' => $punches->currentPage(),
                'per_page' => $punches->perPage(),
                'total' => $punches->total(),
                'last_page' => $punches->lastPage(),
            ],
            'status_counts' => [
                'total' => $punches->total(),
                'OPEN' => $statusCounts['OPEN'] ?? 0,
                'CLOSED' => $statusCounts['CLOSED'] ?? 0,
            ],
        ]);
    }

    public function store(StorePunchRequest $request): JsonResponse
    {
        $punch = Punch::create($request->validated());

        $punch->statusHistories()->create([
            'status' => PunchStatus::OPEN->value,
            'user_id' => auth()->id(),
        ]);

        $punch->processHistories()->create([
            'process' => PunchProcess::BEFORE_START->value,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $punch->load(['client', 'project', 'subProject']),
            'message' => 'Punch created successfully.',
        ], 201);
    }

    public function show(Punch $punch): JsonResponse
    {
        $punch->load([
            'client', 'project', 'subProject',
            'materials.status', 'users.position',
            'statusHistories.user', 'processHistories.user',
            'technicianHistories.technician', 'technicianHistories.performer',
            'scopes', 'images', 'files',
        ]);

        return response()->json([
            'success' => true,
            'data' => $punch,
        ]);
    }

    public function update(UpdatePunchRequest $request, Punch $punch): JsonResponse
    {
        $punch->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $punch->fresh(['client', 'project', 'subProject']),
            'message' => 'Punch updated successfully.',
        ]);
    }

    public function destroy(Punch $punch): JsonResponse
    {
        $punch->delete();

        return response()->json([
            'success' => true,
            'message' => 'Punch deleted successfully.',
        ]);
    }

    public function generateReport(Request $request, Punch $punch)
    {
        // Authenticate via query token (for browser new tab access)
        $token = $request->query('token');
        if ($token) {
            $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
            if (! $accessToken) {
                abort(401, 'Unauthorized');
            }
        } else {
            abort(401, 'Token required');
        }

        $punch->load([
            'client', 'project', 'subProject',
            'materials.status', 'users.position',
            'images', 'jsa', 'comments.user',
        ]);

        $companyInfo = \App\Models\CompanyInfo::first();

        return view('reports.punch', compact('punch', 'companyInfo'));
    }

    public function updatePtwStatus(Request $request, Punch $punch): JsonResponse
    {
        $request->validate(['status' => 'required|string']);

        $punch->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'data' => $punch,
            'message' => 'PTW status updated.',
        ]);
    }

    public function getAssignedTechnicians(Punch $punch): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $punch->users()->with(['position', 'roles'])->get(),
        ]);
    }

    public function updateAssignedTechnicians(Request $request, Punch $punch): JsonResponse
    {
        $request->validate(['user_ids' => 'array', 'user_ids.*' => 'exists:users,id']);

        $newIds = collect($request->user_ids ?? []);
        $currentIds = $punch->users()->pluck('users.id');

        $assigned = $newIds->diff($currentIds);
        $unassigned = $currentIds->diff($newIds);

        $punch->users()->sync($newIds->toArray());

        $performedBy = auth()->id();

        foreach ($assigned as $technicianId) {
            $punch->technicianHistories()->create([
                'action' => 'assigned',
                'technician_id' => $technicianId,
                'performed_by' => $performedBy,
            ]);
        }

        foreach ($unassigned as $technicianId) {
            $punch->technicianHistories()->create([
                'action' => 'unassigned',
                'technician_id' => $technicianId,
                'performed_by' => $performedBy,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $punch->users()->with('position')->get(),
            'message' => 'Technicians updated.',
        ]);
    }

    public function getTechnicians(): JsonResponse
    {
        $technicians = User::where('is_active', true)
            ->whereHas('position', fn ($q) => $q->where('name', 'Technician'))
            ->with(['position', 'roles'])
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $technicians,
        ]);
    }
}

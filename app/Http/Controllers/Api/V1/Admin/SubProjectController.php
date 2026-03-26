<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SubProject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubProjectController extends Controller
{
    public function index(Project $project): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $project->subProjects()->with('client')->get(),
        ]);
    }

    public function store(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:30',
            'code' => 'required|string|unique:sub_projects',
            'client_id' => 'required|exists:clients,id',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $validated['project_id'] = $project->id;
        $subProject = SubProject::create($validated);

        return response()->json([
            'success' => true,
            'data' => $subProject->load('client'),
            'message' => 'Sub-project created successfully.',
        ], 201);
    }

    public function update(Request $request, Project $project, SubProject $subProject): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:30',
            'code' => ['required', 'string', Rule::unique('sub_projects')->ignore($subProject->id)],
            'client_id' => 'required|exists:clients,id',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $subProject->update($validated);

        return response()->json([
            'success' => true,
            'data' => $subProject->load('client'),
            'message' => 'Sub-project updated successfully.',
        ]);
    }

    public function getByCompanyAndProject(Request $request): JsonResponse
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'required|exists:projects,id',
        ]);

        $subProjects = SubProject::where('client_id', $request->client_id)
            ->where('project_id', $request->project_id)
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subProjects,
        ]);
    }
}

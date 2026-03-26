<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PunchScopeController extends Controller
{
    public function index(Punch $punch): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $punch->scopes,
        ]);
    }

    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate(['scopes' => 'required|array', 'scopes.*' => 'string']);

        $punch->scopes()->delete();

        $scopes = collect($request->scopes)->map(fn ($name) => ['name' => $name]);
        $punch->scopes()->createMany($scopes->toArray());

        return response()->json([
            'success' => true,
            'data' => $punch->scopes,
            'message' => 'Scopes updated.',
        ]);
    }
}

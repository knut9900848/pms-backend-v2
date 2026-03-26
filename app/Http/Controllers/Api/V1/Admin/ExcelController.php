<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Exports\PunchExport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'required|exists:projects,id',
        ]);

        // TODO: Implement PunchImport using Maatwebsite Excel

        return response()->json([
            'success' => true,
            'message' => 'Import not yet implemented.',
        ]);
    }

    public function export(Request $request)
    {
        $filename = 'punches_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new PunchExport($request), $filename);
    }
}

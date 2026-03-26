<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Punch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function index(Punch $punch): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $punch->files,
        ]);
    }

    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:5120|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $file->storeAs('files', $name, 'public');

            $uploaded[] = $punch->files()->create([
                'name' => $name,
                'origin_name' => $file->getClientOriginalName(),
                'extension' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $uploaded,
            'message' => count($uploaded) . ' file(s) uploaded.',
        ], 201);
    }

    public function download(File $file): StreamedResponse
    {
        return Storage::disk('public')->download(
            'files/' . $file->name,
            $file->origin_name
        );
    }

    public function destroy(File $file): JsonResponse
    {
        Storage::disk('public')->delete('files/' . $file->name);

        $file->delete();

        return response()->json([
            'success' => true,
            'message' => 'File deleted.',
        ]);
    }
}

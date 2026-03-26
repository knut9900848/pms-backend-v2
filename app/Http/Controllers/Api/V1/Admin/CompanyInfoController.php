<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompanyInfoController extends Controller
{
    public function show(): JsonResponse
    {
        $info = CompanyInfo::first();

        if (! $info) {
            $info = CompanyInfo::create([]);
        }

        $data = $info->toArray();
        $data['logo_url'] = $info->logo ? '/storage/logos/' . $info->logo : null;

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'representative_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|string|email|max:255',
            'fax' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'address_en' => 'nullable|string|max:500',
            'website' => 'nullable|string|max:255',
        ]);

        $info = CompanyInfo::first() ?? CompanyInfo::create([]);

        $info->update($request->only([
            'name', 'name_en', 'representative_name',
            'phone', 'email', 'fax',
            'address', 'address_en', 'website',
        ]));

        $data = $info->fresh()->toArray();
        $data['logo_url'] = $info->logo ? '/storage/logos/' . $info->logo : null;

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Company info updated.',
        ]);
    }

    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => 'required|image|max:5120',
        ]);

        $info = CompanyInfo::first() ?? CompanyInfo::create([]);

        // Delete old logo
        if ($info->logo) {
            Storage::disk('public')->delete('logos/' . $info->logo);
        }

        $name = Str::uuid() . '.' . $request->file('logo')->getClientOriginalExtension();
        $request->file('logo')->storeAs('logos', $name, 'public');

        $info->update(['logo' => $name]);

        $data = $info->fresh()->toArray();
        $data['logo_url'] = '/storage/logos/' . $name;

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Logo uploaded.',
        ]);
    }

    public function deleteLogo(): JsonResponse
    {
        $info = CompanyInfo::first();

        if ($info && $info->logo) {
            Storage::disk('public')->delete('logos/' . $info->logo);
            $info->update(['logo' => null]);
        }

        $data = $info ? $info->fresh()->toArray() : [];
        $data['logo_url'] = null;

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Logo deleted.',
        ]);
    }
}

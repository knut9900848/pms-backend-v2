<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::with(['position', 'roles', 'permissions'])
            ->when($request->boolean('active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $user->load('position'),
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'mobile' => 'nullable|string',
            'worker_position_id' => 'nullable|exists:worker_positions,id',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $roles = $validated['roles'] ?? [];
        $permissions = $validated['permissions'] ?? [];
        unset($validated['roles'], $validated['permissions']);

        $user = User::create($validated);

        if ($roles) {
            $user->syncRoles($roles);
        }
        if ($permissions) {
            $user->syncPermissions($permissions);
        }

        return response()->json([
            'success' => true,
            'data' => $user->load(['position', 'roles', 'permissions']),
            'message' => 'User created successfully.',
        ], 201);
    }

    public function updateUser(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'mobile' => 'nullable|string',
            'worker_position_id' => 'nullable|exists:worker_positions,id',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $roles = $validated['roles'] ?? [];
        $permissions = $validated['permissions'] ?? [];
        unset($validated['roles'], $validated['permissions']);

        $user->update($validated);
        $user->syncRoles($roles);
        $user->syncPermissions($permissions);

        return response()->json([
            'success' => true,
            'data' => $user->fresh(['position', 'roles', 'permissions']),
            'message' => 'User updated successfully.',
        ]);
    }

    public function syncPermissions(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'string',
        ]);

        $user->syncPermissions($request->permissions);

        return response()->json([
            'success' => true,
            'data' => $user->getAllPermissions()->pluck('name'),
            'message' => 'Permissions synced.',
        ]);
    }

    public function updateAvatar(Request $request, User $user): JsonResponse
    {
        $request->validate(['avatar' => 'required|image|max:2048']);

        if ($user->avatar) {
            Storage::disk('public')->delete('avatars/' . $user->avatar);
        }

        $name = Str::uuid() . '.' . $request->file('avatar')->getClientOriginalExtension();
        $request->file('avatar')->storeAs('avatars', $name, 'public');

        $user->update(['avatar' => $name]);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Avatar updated.',
        ]);
    }

    public function updateProfile(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Profile updated.',
        ]);
    }

    public function updatePassword(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.',
            ], 422);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated.',
        ]);
    }
}

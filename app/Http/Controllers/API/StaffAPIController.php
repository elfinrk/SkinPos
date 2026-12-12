<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StoreStaffRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffAPIController extends BaseController
{
    public function index(): JsonResponse
    {
        $staff = User::orderBy('role')->orderBy('name')->get(['id', 'name', 'username', 'email', 'role', 'is_active']);

        return $this->sendResponse($staff, 'Data karyawan berhasil diambil.');
    }

    public function store(StoreStaffRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $username = strtolower($validated['username']);
        $email = $validated['email'] ?? "{$username}@skinpos.id";

        $user = User::create([
            'name' => $validated['name'],
            'username' => $username,
            'email' => $email,
            'role' => $validated['role'],
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        return $this->sendResponse(
            $user->only(['id', 'name', 'username', 'email', 'role', 'is_active']),
            'Akun karyawan berhasil dibuat.',
            201
        );
    }

    public function toggleActive(Request $request, User $user): JsonResponse
    {
        if ($request->user()?->id === $user->id) {
            return $this->sendError('Anda tidak dapat menonaktifkan akun Anda sendiri.', [], 422);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return $this->sendResponse(
            $user->only(['id', 'name', 'username', 'email', 'role', 'is_active']),
            $user->is_active ? 'Akun karyawan diaktifkan.' : 'Akun karyawan dinonaktifkan.'
        );
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user()?->id === $user->id) {
            return $this->sendError('Anda tidak dapat menghapus akun Anda sendiri.', [], 422);
        }

        $user->delete();

        return $this->sendResponse(null, 'Akun karyawan berhasil dihapus.');
    }
}

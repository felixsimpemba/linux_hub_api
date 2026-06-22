<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::select('id', 'name', 'email', 'is_admin', 'created_at')
            ->latest()
            ->get();

        return response()->json(['data' => $users]);
    }

    public function toggleAdmin(int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Cannot change your own admin status'], 422);
        }

        $user->update(['is_admin' => !$user->is_admin]);

        return response()->json([
            'message'  => $user->is_admin ? 'Admin access granted' : 'Admin access revoked',
            'is_admin' => $user->is_admin,
        ]);
    }
}

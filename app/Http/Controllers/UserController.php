<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * =========================
     * LIST USERS
     * SEARCH + FILTER + PAGINATION
     * =========================
     */
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $search  = trim($request->get('search', ''));
        $role    = $request->get('role');

        $query = User::query();

        // 🎭 FILTER ROLE
        if (!empty($role)) {
            $query->where('role', $role);
        }

        // 🔍 SEARCH NAME / EMAIL + PRIORITAS
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });

            // ⭐ Prioritas hasil pencarian
            $query->orderByRaw("
                CASE
                    WHEN email LIKE ? THEN 1
                    WHEN name LIKE ? THEN 2
                    ELSE 3
                END
            ", ["%{$search}%", "%{$search}%"]);
        } else {
            // ⏱ Default sorting
            $query->orderBy('created_at', 'desc');
        }

        // 📄 PAGINATION (INI KUNCI)
        $users = $query->paginate($perPage);

        // ✅ RETURN PAGINATION ASLI LARAVEL
        return response()->json($users);
    }

    /**
     * =========================
     * STORE USER
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,pelanggan',
            'address'  => 'nullable|string',
            'phone'    => 'nullable|string',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'User berhasil ditambahkan',
            'data'    => $user,
        ], 201);
    }

    /**
     * =========================
     * SHOW USER
     * =========================
     */
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $user,
        ]);
    }

    /**
     * =========================
     * UPDATE USER
     * =========================
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'sometimes|string|max:255',
            'email'    => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role'     => 'sometimes|in:admin,pelanggan',
            'address'  => 'nullable|string',
            'phone'    => 'nullable|string',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'User berhasil diupdate',
            'data'    => $user,
        ]);
    }

    /**
     * =========================
     * DELETE USER
     * =========================
     */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'User berhasil dihapus',
        ]);
    }
}

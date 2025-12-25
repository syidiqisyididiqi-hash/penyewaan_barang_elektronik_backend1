<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * =========================
     * LIST CATEGORY
     * SEARCH + PAGINATION
     * =========================
     */
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $search  = $request->get('search');

        $query = Category::query();

        // 🔍 SEARCH
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        // 📄 PAGINATION
        $categories = $query
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Data category berhasil diambil',
            'data' => $categories->items(),
            'current_page' => $categories->currentPage(),
            'last_page' => $categories->lastPage(),
            'per_page' => $categories->perPage(),
            'total' => $categories->total(),
        ]);
    }

    /**
     * =========================
     * CREATE CATEGORY
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Category berhasil ditambahkan',
            'data' => $category
        ], 201);
    }

    /**
     * =========================
     * SHOW CATEGORY
     * =========================
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Detail category berhasil diambil',
            'data' => $category
        ]);
    }

    /**
     * =========================
     * UPDATE CATEGORY
     * =========================
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $id,
        ]);

        $category->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Category berhasil diupdate',
            'data' => $category
        ]);
    }

    /**
     * =========================
     * DELETE CATEGORY
     * =========================
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category berhasil dihapus',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categori = Category::all();

        return response()->json([
            'status' => true,
            'message' => 'Category berhasil diambil',
            'data' => $categori
        ], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $categori = Category::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Category berhasil kamu tambahkan',
            'data' => $categori
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categori = Category::findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Detail category berhasil kamu temukan',
            'data' => $categori
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categori = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        $categori->update($validated);

        return response()->json([
            'status' => true, // ← SUDAH DIBENERIN
            'message' => 'Category berhasil kamu update',
            'data' => $categori
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categori = Category::findOrFail($id);

        $categori->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category berhasil kamu hapus',
            'data' => $categori
        ], 200);
    }
}

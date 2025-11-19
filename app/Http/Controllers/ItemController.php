<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $item = Item::with(['category'])->get();

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil kamu ambil',
            'data' => $item
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rental_price' => 'required|integer',
            'stock' => 'required|integer',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('item_photos', 'public');
        }

        $item = Item::create($validated);

        $item->photo = $item->photo ? Storage::url($item->photo) : null;

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = Item::with('category')->findOrFail($id);

        // return public URL for photo if exists
        $item->photo = $item->photo ? Storage::url($item->photo) : null;

        return response()->json([
            'status' => true,
            'message' => 'Detail Item berhasil diambil',
            'data' => $item
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'rental_price' => 'sometimes|integer',
            'stock' => 'sometimes|integer',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('item_photos', 'public');
        }

        $item->update($validated);

        // return public URL for photo if exists
        $item->photo = $item->photo ? Storage::url($item->photo) : null;

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil diupdate',
            'data' => $item
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil didelete',
            'data' => $item
        ], 200);
    }
}

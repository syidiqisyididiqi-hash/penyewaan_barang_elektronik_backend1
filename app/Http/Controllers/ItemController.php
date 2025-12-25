<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * =========================
     * LIST ITEMS
     * SEARCH + PAGINATION
     * =========================
     */
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $search = $request->search;

        $query = Item::with('category');

        // 🔍 SEARCH BY NAME
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        // 📄 PAGINATION
        $items = $query->latest()->paginate($perPage);

        // 🔗 UBAH PHOTO JADI PUBLIC URL
        $items->getCollection()->transform(function ($item) {
            $item->photo = $item->photo
                ? asset('storage/' . $item->photo)
                : null;
            return $item;
        });

        // ⚠️ JANGAN WRAP RESPONSE
        return response()->json($items, 200);
    }

    /**
     * =========================
     * STORE ITEM
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rental_price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request
                ->file('photo')
                ->store('item_photos', 'public');
        }

        $item = Item::create($validated);
        $item->photo = $item->photo ? asset('storage/' . $item->photo) : null;

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    /**
     * =========================
     * SHOW ITEM
     * =========================
     */
    public function show($id)
    {
        $item = Item::with('category')->findOrFail($id);
        $item->photo = $item->photo ? asset('storage/' . $item->photo) : null;

        return response()->json([
            'status' => true,
            'data' => $item
        ], 200);
    }

    /**
     * =========================
     * UPDATE ITEM
     * =========================
     */
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'rental_price' => 'sometimes|integer|min:0',
            'stock' => 'sometimes|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }

            $validated['photo'] = $request
                ->file('photo')
                ->store('item_photos', 'public');
        }

        $item->update($validated);
        $item->photo = $item->photo ? asset('storage/' . $item->photo) : null;

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil diupdate',
            'data' => $item
        ], 200);
    }

    /**
     * =========================
     * DELETE ITEM
     * =========================
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Item berhasil dihapus'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\RentalItem;
use Illuminate\Http\Request;

class RentalItemController extends Controller
{
    /**
     * =========================
     * LIST RENTAL ITEMS
     * FILTER BY RENTAL
     * =========================
     */
    public function index(Request $request)
    {
        $rentalId = $request->query('rental_id');

        $query = RentalItem::with(['rental', 'item']);

        // 🔽 FILTER BY RENTAL ID
        if ($rentalId) {
            $query->where('rental_id', $rentalId);
        }

        $items = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Rental item berhasil diambil',
            'data'    => $items
        ], 200);
    }

    /**
     * =========================
     * STORE RENTAL ITEM
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'item_id'   => 'required|exists:items,id',
            'quantity'  => 'required|integer|min:1'
        ]);

        $item = RentalItem::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Rental item berhasil ditambahkan',
            'data'    => $item
        ], 201);
    }

    /**
     * =========================
     * SHOW RENTAL ITEM
     * =========================
     */
    public function show($id)
    {
        $item = RentalItem::with(['rental', 'item'])->findOrFail($id);

        return response()->json([
            'status'  => true,
            'message' => 'Detail rental item berhasil diambil',
            'data'    => $item
        ], 200);
    }

    /**
     * =========================
     * UPDATE RENTAL ITEM
     * =========================
     */
    public function update(Request $request, $id)
    {
        $item = RentalItem::findOrFail($id);

        $validated = $request->validate([
            'rental_id' => 'sometimes|exists:rentals,id',
            'item_id'   => 'sometimes|exists:items,id',
            'quantity'  => 'sometimes|integer|min:1'
        ]);

        $item->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Rental item berhasil diupdate',
            'data'    => $item
        ], 200);
    }

    /**
     * =========================
     * DELETE RENTAL ITEM
     * =========================
     */
    public function destroy($id)
    {
        $item = RentalItem::findOrFail($id);
        $item->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Rental item berhasil dihapus'
        ], 200);
    }
}

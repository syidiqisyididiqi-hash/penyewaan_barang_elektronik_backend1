<?php

namespace App\Http\Controllers;

use App\Models\RentalItem;
use Illuminate\Http\Request;

class RentalItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Rentalitems = RentalItem::with(['rental', 'item'])->get();

        return response()->json([
            'status' => true,
            'message' => 'Rental item berhasil diambil',
            'data' => $Rentalitems
        ]);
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
            'rental_id' => 'required|exists:rentals,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $Rentalitems = RentalItem::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Rental item berhasil ditambahkan',
            'data' => $Rentalitems
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $Rentalitems = RentalItem::with(['rental', 'item'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Detail rental item berhasil diambil',
            'data' => $Rentalitems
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
        $Rentalitems = RentalItem::findOrFail($id);

        $validated = $request->validate([
            'rental_id' => 'exists:rentals,id',
            'item_id' => 'exists:items,id',
            'quantity' => 'integer|min:1'
        ]);

        $Rentalitems->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Rental item berhasil diupdate',
            'data' => $Rentalitems
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $Rentalitems = RentalItem::findOrFail($id);

        $Rentalitems->delete();

        return response()->json([
            'status' => true,
            'message' => 'Rental item berhasil didelete',
            'data' => $Rentalitems
        ], 200);
    }
}

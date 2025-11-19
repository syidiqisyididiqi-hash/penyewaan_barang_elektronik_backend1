<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rental = Rental::with(['user', 'rentalItems.item'])->get();

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil diambil',
            'data' => $rental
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
            'user_id' => 'required|exists:users,id',
            'rental_date' => 'required|date',
            'rental_days' => 'required|integer|min:1',
            'payment_status' => 'required|string',
            'total_price' => 'nullable|numeric'
        ]);

        if (!isset($validated['total_price'])) {
            $validated['total_price'] = 0;
        }

        $rental = Rental::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil kamu tambahkan',
            'data' => $rental
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $rental = Rental::with('user', 'rentalItems')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Detail rental berhasil kamu temukan',
            'data' => $rental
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
        $rental = Rental::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'rental_date' => 'sometimes|date',
            'rental_days' => 'sometimes|integer|min:1',
            'payment_status' => 'sometimes|string',
            'total_price' => 'sometimes|numeric'
        ]);

        $rental->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil kamu update',
            'data' => $rental
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rental = Rental::findOrFail($id);

        $rental->delete();

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil kamu delete',
            'data' => $rental
        ], 200);
    }
}

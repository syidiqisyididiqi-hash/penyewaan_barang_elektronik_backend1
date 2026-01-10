<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    /**
     * =========================
     * LIST RENTALS
     * SEARCH + FILTER + PAGINATION
     * =========================
     */
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $search = $request->query('search');
        $status = $request->query('status');

        // Validate status filter if provided
        $allowedStatuses = ['pending', 'paid', 'failed', 'refunded', 'cancelled'];
        if ($status && !in_array($status, $allowedStatuses)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payment status filter'
            ], 400);
        }

        $query = Rental::with(['user', 'rentalItems.item']);

        // 🔍 SEARCH BY USER NAME
        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // 🔽 FILTER STATUS
        if ($status) {
            $query->where('payment_status', $status);
        }

        // 📄 PAGINATION
        $rentals = $query
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($rentals, 200);
    }

    /**
     * =========================
     * STORE RENTAL
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'rental_date' => 'required|date',
            'rental_days' => 'required|integer|min:1',
            'payment_status' => 'required|string|in:pending,paid,failed,refunded,cancelled',
            'total_price' => 'nullable|numeric'
        ]);

        $validated['total_price'] = $validated['total_price'] ?? 0;

        $rental = Rental::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil ditambahkan',
            'data' => $rental
        ], 201);
    }

    /**
     * =========================
     * SHOW DETAIL RENTAL
     * =========================
     */
    public function show($id)
    {
        $rental = Rental::with(['user', 'rentalItems.item'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Detail rental berhasil diambil',
            'data' => $rental
        ], 200);
    }

    /**
     * =========================
     * UPDATE RENTAL
     * =========================
     */
    public function update(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'rental_date' => 'sometimes|date',
            'rental_days' => 'sometimes|integer|min:1',
            'payment_status' => 'sometimes|string|in:pending,paid,failed,refunded,cancelled',
            'total_price' => 'sometimes|numeric'
        ]);

        $rental->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil diupdate',
            'data' => $rental
        ], 200);
    }

    /**
     * =========================
     * DELETE RENTAL
     * =========================
     */
    public function destroy($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->delete();

        return response()->json([
            'status' => true,
            'message' => 'Rental berhasil dihapus'
        ], 200);
    }

    public function riwayat(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $status = $request->query('rental_status');

        // Validate status filter if provided
        $allowedStatuses = ['pending', 'paid', 'failed', 'refunded', 'cancelled'];
        if ($status && !in_array($status, $allowedStatuses)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payment status filter'
            ], 400);
        }

        $query = Rental::with(['rentalItems.item'])
            ->where('user_id', $request->user()->id);

        if ($status) {
            $query->where('payment_status', $status);
        }

        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate($perPage),
            200
        );
    }

}

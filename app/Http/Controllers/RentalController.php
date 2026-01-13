<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    /**
     * =========================
     * LIST RENTALS
     * =========================
     */
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $search = $request->query('search');
        $status = $request->query('status');

        $allowedStatuses = ['pending', 'paid', 'failed', 'refunded', 'cancelled'];
        if ($status && !in_array($status, $allowedStatuses)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payment status filter'
            ], 400);
        }

        $query = Rental::with(['user', 'rentalItems.item']);

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('payment_status', $status);
        }

        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate($perPage),
            200
        );
    }

    /**
     * =========================
     * STORE RENTAL (FIX)
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'rental_date' => 'required|date',
            'rental_days' => 'required|integer|min:1',
            'payment_status' => 'required|in:pending,paid,failed,refunded,cancelled',

            // ITEMS
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {

            // 1️⃣ Buat rental (total_price sementara = 0)
            $rental = Rental::create([
                'user_id' => $validated['user_id'],
                'rental_date' => $validated['rental_date'],
                'rental_days' => $validated['rental_days'],
                'payment_status' => $validated['payment_status'],
                'total_price' => 0,
            ]);

            $totalPrice = 0;

            // 2️⃣ Loop items → hitung harga BENAR
            foreach ($validated['items'] as $it) {

                $item = Item::findOrFail($it['item_id']);
                $qty = (int) $it['quantity'];

                // 🔥 RUMUS FINAL (PER HARI)
                $subtotal = $item->rental_price * $qty * $validated['rental_days'];

                RentalItem::create([
                    'rental_id' => $rental->id,
                    'item_id' => $item->id,
                    'quantity' => $qty,
                ]);

                $totalPrice += $subtotal;
            }

            // 3️⃣ Update total_price FINAL
            $rental->update([
                'total_price' => $totalPrice
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Rental berhasil ditambahkan',
                'data' => $rental->load(['user', 'rentalItems.item'])
            ], 201);
        });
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
            'rental_date' => 'sometimes|date',
            'rental_days' => 'sometimes|integer|min:1',
            'payment_status' => 'sometimes|in:pending,paid,failed,refunded,cancelled',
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

    /**
     * =========================
     * RIWAYAT RENTAL USER
     * =========================
     */
    public function riwayat(Request $request)
    {
        $perPage = $request->integer('per_page', 10);
        $status = $request->query('status');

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

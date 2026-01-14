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

        $allowedStatuses = ['unpaid', 'paid', 'cancelled'];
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
     * STORE RENTAL
     * =========================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'rental_date' => 'required|date',
            'rental_days' => 'required|integer|min:1',

            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {

            // 1️⃣ Buat rental
            $rental = Rental::create([
                'user_id' => $validated['user_id'],
                'rental_date' => $validated['rental_date'],
                'rental_days' => $validated['rental_days'],
                'status_barang' => 'rented',
                'payment_status' => 'unpaid',
                'total_price' => 0,
            ]);

            $totalPrice = 0;

            // 2️⃣ Loop item → cek & kurangi stok
            foreach ($validated['items'] as $it) {

                $item = Item::lockForUpdate()->findOrFail($it['item_id']);
                $qty = (int) $it['quantity'];

                if ($item->stock < $qty) {
                    abort(400, "Stok {$item->name} tidak mencukupi");
                }

                // Kurangi stok
                $item->decrement('stock', $qty);

                // Hitung subtotal
                $subtotal = $item->rental_price * $qty * $validated['rental_days'];

                RentalItem::create([
                    'rental_id' => $rental->id,
                    'item_id' => $item->id,
                    'quantity' => $qty,
                ]);

                $totalPrice += $subtotal;
            }

            // 3️⃣ Update total harga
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
        return DB::transaction(function () use ($request, $id) {

            $rental = Rental::with('rentalItems')->findOrFail($id);

            // Simpan status lama
            $oldPaymentStatus = $rental->payment_status;
            $oldStatusBarang = $rental->status_barang;

            $validated = $request->validate([
                'rental_date' => 'sometimes|date',
                'rental_days' => 'sometimes|integer|min:1',
                'payment_status' => 'sometimes|in:unpaid,paid,cancelled',
                'status_barang' => 'sometimes|in:rented,returned',
            ]);

            // Update rental
            $rental->update($validated);

            // Cek apakah perlu kembalikan stok
            $isCancelled = isset($validated['payment_status'])
                && $oldPaymentStatus !== 'cancelled'
                && $validated['payment_status'] === 'cancelled';

            $isReturned = isset($validated['status_barang'])
                && $oldStatusBarang !== 'returned'
                && $validated['status_barang'] === 'returned';

            if ($isCancelled || $isReturned) {
                foreach ($rental->rentalItems as $rentalItem) {
                    Item::where('id', $rentalItem->item_id)
                        ->increment('stock', $rentalItem->quantity);
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Rental berhasil diupdate',
                'data' => $rental->load(['user', 'rentalItems.item'])
            ], 200);
        });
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

        $allowedStatuses = ['unpaid', 'paid', 'cancelled'];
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $table = 'rentals';

    protected $fillable = [
        'user_id',
        'rental_date',
        'rental_days',
        'status_barang',
        'payment_status',
        'total_price'
    ];

    // Append label untuk frontend
    protected $appends = [
        'payment_status_label',
        'status_barang_label'
    ];

    /* ================= RELATION ================= */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rentalItems()
    {
        return $this->hasMany(RentalItem::class);
    }

    /* ================= ACCESSOR ================= */
    public function getPaymentStatusLabelAttribute()
    {
        $map = [
            'unpaid' => 'Belum dibayar',
            'paid' => 'Sudah dibayar',
            'cancelled' => 'Dibatalkan',
        ];

        return $map[$this->payment_status] ?? $this->payment_status;
    }

    public function getStatusBarangLabelAttribute()
    {
        $map = [
            'rented' => 'Disewa',
            'returned' => 'Dikembalikan',
        ];

        return $map[$this->status_barang] ?? $this->status_barang;
    }
}

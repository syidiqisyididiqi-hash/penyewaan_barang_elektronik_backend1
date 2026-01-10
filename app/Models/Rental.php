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
        'payment_status',
        'total_price'
    ];

    // Append a human-readable label for frontend display
    protected $appends = ['payment_status_label'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rentalItems()
    {
        return $this->hasMany(RentalItem::class);
    }

    public function getPaymentStatusLabelAttribute()
    {
        $map = [
            'pending' => 'Belum dibayar',
            'paid' => 'Sudah dibayar',
            'failed' => 'Pembayaran gagal',
            'refunded' => 'Dana dikembalikan',
            'cancelled' => 'Pembayaran dibatalkan',
        ];

        return $map[$this->payment_status] ?? $this->payment_status;
    }
}

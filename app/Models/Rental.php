<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $table= 'rentals';
    protected $fillable = [
        'user_id',
        'rental_date',
        'rental_days',
        'payment_status',
        'total_price'
    ];

    // Relasi: Rental milik User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Rental punya banyak RentalItem
    public function rentalItems()
    {
        return $this->hasMany(RentalItem::class);
    }
}

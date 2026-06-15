<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'booking_code', 'check_in_date', 'check_out_date',
        'total_price', 'status', 'nights', 'guests', 'payment_status',
        'payment_method', 'paid_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'booking_details')
            ->withPivot('price', 'nights');
    }
}

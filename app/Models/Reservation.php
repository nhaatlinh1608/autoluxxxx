<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_code',
        'customer_id',
        'vehicle_id',
        'showroom_id',
        'deposit_amount',
        'status',
        'payment_method',
        'payment_status',
        'expires_at',
        'consultant_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'deposit_amount' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function showroom()
    {
        return $this->belongsTo(Showroom::class);
    }

    public function consultant()
    {
        return $this->belongsTo(Employee::class, 'consultant_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }
}

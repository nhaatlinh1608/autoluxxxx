<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'customer_id',
        'vehicle_id',
        'showroom_id',
        'consultant_id',
        'reservation_id',
        'promotion_id',
        'vehicle_price',
        'discount_amount',
        'registration_fee',
        'insurance_fee',
        'service_fee',
        'vat_amount',
        'total_amount',
        'paid_amount',
        'status',
        'payment_status',
        'delivery_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'vehicle_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'registration_fee' => 'decimal:2',
            'insurance_fee' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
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

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function getRemainingBalanceAttribute(): float
    {
        return (float) max(0, $this->total_amount - $this->paid_amount);
    }
}

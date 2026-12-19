<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_code',
        'order_id',
        'vehicle_id',
        'delivery_date',
        'delivery_location',
        'recipient_name',
        'recipient_phone',
        'license_plate',
        'odometer_reading',
        'status',
        'handover_checklist',
        'customer_signature',
        'delivered_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'datetime',
            'odometer_reading' => 'integer',
            'handover_checklist' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function deliverer()
    {
        return $this->belongsTo(Employee::class, 'delivered_by');
    }
}

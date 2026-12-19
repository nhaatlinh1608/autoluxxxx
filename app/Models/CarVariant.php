<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_model_id',
        'variant_name',
        'model_year',
        'engine',
        'engine_capacity',
        'horsepower',
        'torque',
        'transmission',
        'drivetrain',
        'fuel_type',
        'seat_count',
        'warranty_period',
        'warranty_mileage',
        'warranty_description',
        'base_price',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'horsepower' => 'integer',
            'seat_count' => 'integer',
            'model_year' => 'integer',
        ];
    }

    public function model()
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}

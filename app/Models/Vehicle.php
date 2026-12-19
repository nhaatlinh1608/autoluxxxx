<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'car_variant_id',
        'showroom_id',
        'vin',
        'stock_code',
        'exterior_color',
        'interior_color',
        'manufacturing_year',
        'import_date',
        'mileage',
        'cost_price',
        'selling_price',
        'location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'mileage' => 'integer',
            'manufacturing_year' => 'integer',
            'import_date' => 'date',
        ];
    }

    public function variant()
    {
        return $this->belongsTo(CarVariant::class, 'car_variant_id');
    }

    public function showroom()
    {
        return $this->belongsTo(Showroom::class);
    }

    public function images()
    {
        return $this->hasMany(VehicleImage::class)
            ->where('media_type', 'image')
            ->orderBy('display_order');
    }

    public function videos()
    {
        return $this->hasMany(VehicleImage::class)
            ->where('media_type', 'video')
            ->orderBy('display_order');
    }

    public function media()
    {
        return $this->hasMany(VehicleImage::class)->orderBy('display_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(VehicleImage::class)
            ->where('media_type', 'image')
            ->where('is_primary', true);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function testDriveBookings()
    {
        return $this->hasMany(TestDriveBooking::class);
    }

    // Accessor for vehicle title
    public function getTitleAttribute(): string
    {
        if ($this->variant && $this->variant->model && $this->variant->model->brand) {
            return $this->variant->model->brand->name . ' ' . $this->variant->model->name . ' ' . $this->variant->variant_name . ' (' . $this->manufacturing_year . ')';
        }
        return 'Vehicle #' . $this->stock_code;
    }

    public function getThumbnailUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?: $this->images->first();
        if ($primary && $primary->image_path) {
            return $primary->url;
        }
        return asset('uploads/vehicles/porsche-911-gts-1.jpg');
    }
}

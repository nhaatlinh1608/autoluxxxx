<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'phone',
        'email',
        'opening_time',
        'closing_time',
        'latitude',
        'longitude',
        'status',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function testDriveBookings()
    {
        return $this->hasMany(TestDriveBooking::class);
    }
}

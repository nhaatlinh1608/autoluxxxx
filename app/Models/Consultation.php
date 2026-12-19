<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_code',
        'user_id',
        'vehicle_id',
        'showroom_id',
        'full_name',
        'phone',
        'email',
        'preferred_contact',
        'status',
        'customer_notes',
        'assigned_employee_id',
        'staff_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function showroom()
    {
        return $this->belongsTo(Showroom::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }
}

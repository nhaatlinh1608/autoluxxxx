<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lead_code',
        'user_id',
        'full_name',
        'phone',
        'email',
        'source',
        'status',
        'priority',
        'estimated_budget',
        'preferred_variant_id',
        'showroom_id',
        'assigned_employee_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'estimated_budget' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function preferredVariant()
    {
        return $this->belongsTo(CarVariant::class, 'preferred_variant_id');
    }

    public function showroom()
    {
        return $this->belongsTo(Showroom::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class)->orderBy('interaction_date', 'desc');
    }
}

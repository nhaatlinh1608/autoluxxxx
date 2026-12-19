<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'employee_id',
        'activity_type',
        'summary',
        'details',
        'interaction_date',
        'next_follow_up',
    ];

    protected function casts(): array
    {
        return [
            'interaction_date' => 'datetime',
            'next_follow_up' => 'datetime',
        ];
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

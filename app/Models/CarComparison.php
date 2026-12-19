<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarComparison extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'variant_ids',
    ];

    protected function casts(): array
    {
        return [
            'variant_ids' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

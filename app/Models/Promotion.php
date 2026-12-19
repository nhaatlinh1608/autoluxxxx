<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'slug',
        'description',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_amount',
        'start_date',
        'end_date',
        'usage_limit',
        'usage_count',
        'is_active',
        'banner_image',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'is_active' => 'boolean',
            'usage_limit' => 'integer',
            'usage_count' => 'integer',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isValidForAmount(float $amount): bool
    {
        if (!$this->is_active) return false;
        $now = now();
        if ($now->lt($this->start_date) || $now->gt($this->end_date)) return false;
        if ($this->usage_limit > 0 && $this->usage_count >= $this->usage_limit) return false;
        if ($amount < $this->min_order_amount) return false;
        return true;
    }

    public function calculateDiscount(float $amount): float
    {
        if (!$this->isValidForAmount($amount)) return 0;
        if ($this->discount_type === 'PERCENTAGE') {
            $discount = ($amount * $this->discount_value) / 100;
            if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
                return (float) $this->max_discount_amount;
            }
            return (float) $discount;
        }
        return (float) min($this->discount_value, $amount);
    }
}

<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Offerts extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'product_id',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'starts_at',
        'ends_at',
        'usage_limit',
        'times_used',
        'is_active',
        'meta',
    ];


    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'meta' => 'array',
    ];

    // Relación con Product (asume que existe App\Models\Product)
    public function product(): BelongsTo
    {
        return $this->belongsTo(Productos::class);
    }
    public function isValid(): bool
    {
        $now = now();
        return $this->is_active
            && ($this->starts_at === null || $this->starts_at <= $now)
            && ($this->ends_at === null || $this->ends_at >= $now)
            && ($this->usage_limit === null || $this->times_used < $this->usage_limit);
    }
    public function applyDiscount(float $price): float
    {
        if (! $this->isValid()) {
            return $price;
        }

        return $this->discount_type === 'percent'
            ? round($price * (1 - $this->discount_value / 100), 2)
            : max(0, $price - $this->discount_value);
    }
}

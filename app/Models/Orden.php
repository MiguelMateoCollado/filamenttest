<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Orden extends Model
{
    use HasFactory;

    protected $table = 'ordenes';

    protected $fillable = [
        'order_number',
        'user_id',
        'address',
        'items',
        'total',
        'status',
    ];
    protected $casts = [
        'items' => 'array',
        
        'total' => 'decimal:2',
    ];
     protected static function booted()
    {
        static::creating(function ($orden) {
            // Generar un número de orden único
            $orden->order_number = self::generateOrderNumber();
        });
    }

    public static function generateOrderNumber(): string
    {
        // Ejemplo: ORD-20251011-0001
        $date = now()->format('Ymd');
        $lastIdToday = self::whereDate('created_at', now())->count() + 1;
        return 'ORD-' . $date . '-' . str_pad($lastIdToday, 4, '0', STR_PAD_LEFT);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

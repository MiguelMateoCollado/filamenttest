<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\ProductFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'category_id',
        'is_active',
        'image'

    ];

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }
    public function offers()
    {
        return $this->hasMany(Offerts::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_products')->withTimestamps()->withPivot(['quantity', 'unit_price']);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\ProductFactory;
use App\Models\Categorias;
use App\Models\CarritoItem;
class Productos extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'precio',
        'existencia',
        'categoria_id',
        'activo',
        'imagen'
    ];

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }
   
    public function category()
    {
        return $this->belongsTo(Categorias::class);
    }
    public function itemsCarrito()
    {
        return $this->hasMany(CarritoItem::class, 'producto_id');
    }
   
}

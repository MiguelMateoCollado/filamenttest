<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarritoItem extends Model
{
    protected $table = 'carrito_items';

    protected $fillable = [
        'usuario_id',
        'sesion_id',
        'id_producto',
        'cantidad',
    ];

    public function usuario() {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function producto() {
        return $this->belongsTo(Productos::class, 'id_producto');
    }
}
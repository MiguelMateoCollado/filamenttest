<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categorias extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        "nombre",
        "descripcion",
        "activo",
        "codigo"
    ];
    
    // Relación: Una categoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Productos::class);
    }
}

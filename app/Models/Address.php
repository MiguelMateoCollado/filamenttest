<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes;
 
    protected $table = 'addresses'; // o el nombre real exacto de tu tabla

    // use HasFactory;
    protected $fillable = [
        "user_id",
        "address",
        "name",
    ];
    // Relación: Una direccion con un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

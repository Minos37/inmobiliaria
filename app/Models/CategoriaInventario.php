<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaInventario extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'categorias_inventario';

    public function inventarios()
    {
        return $this->hasMany(InventarioOficina::class, 'categoria_id');
    }
}

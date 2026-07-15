<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarioOficina extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'inventario_oficina';

    public function categoria()
    {
        return $this->belongsTo(CategoriaInventario::class, 'categoria_id');
    }
}

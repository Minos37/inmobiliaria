<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoCajaChica extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'pedidos_caja_chica';

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function respondidoPor()
    {
        return $this->belongsTo(User::class, 'respondido_por');
    }
}

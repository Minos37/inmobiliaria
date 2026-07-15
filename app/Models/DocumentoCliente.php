<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoCliente extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'documentos_cliente';

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}

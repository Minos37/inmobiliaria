<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoArchivo extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'pago_archivos';

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }
}

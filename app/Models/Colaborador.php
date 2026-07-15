<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colaborador extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'colaboradores';

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }
}

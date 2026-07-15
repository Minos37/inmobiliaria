<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'proyecto_user');
    }

    public function lotes()
    {
        return $this->hasMany(Lote::class);
    }

    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }

    public function egresos()
    {
        return $this->hasMany(Egreso::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function cronogramaPagos()
    {
        return $this->hasMany(CronogramaPago::class);
    }
}

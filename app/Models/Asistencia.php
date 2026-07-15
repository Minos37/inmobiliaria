<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asistencia extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'asistencias';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

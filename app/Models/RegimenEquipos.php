<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegimenEquipos extends Model
{
    protected $fillable = [
        'regimen_id',
        'numero_equipo',
        'periodo',
    ];

    // public function regimen()
    // {
    //     return $this->belongsTo(Regimen::class);
    // }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegimenInstrumentData extends Model
{
    protected $fillable = [
        'regimen_id',
        'brand',
        'model',
        'serial_number',
        'model_prototype',
        'type_instrument',
        'maximum_range',
        'minimum_division',
        'accuracy_class',
        'uia',
        'hologram',
    ];
}

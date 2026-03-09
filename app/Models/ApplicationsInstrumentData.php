<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationsInstrumentData extends Model
{
    protected $fillable = [
        'application_id',
        'brand',
        'model',
        'serial_number',
        'type_instrument',
        'maximum_range',
        'minimum_division',
        'accuracy_class',
    ];
}

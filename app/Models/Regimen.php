<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regimen extends Model
{
    protected $fillable = [
        'application',
        'application_date',
        'folio',
        'date',
        'company_name',
        'rfc',
        'business_line',
        'company_address',
        'company_zip_code',
        'company_municipality',
        'company_state',
        'phone',
        'email',
        'latitude',
        'longitude',
        'time_start',
        'time_end',
        'transport_unit',
        'placa',
        'identification',
        'calibration_information',
        'meets_standards',
        'team_number',
        'period',
        'user_create',
        'identificacion',
        'calibracion',
        'inspector',
        'user_instrument',
        'user_update',
    ];

    public function regimenInstruments()
    {
        return $this->hasMany(RegimenInstrumentData::class);
    }

    public function regimenEquipos()
    {
        return $this->hasMany(RegimenEquipos::class);
    }  
}

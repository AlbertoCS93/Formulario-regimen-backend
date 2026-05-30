<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'folio',
        'company_name',
        'date',
        'rfc',
        'business_line',
        'company_address',
        'company_zip_code',
        'company_municipality',
        'company_state',
        'phone',
        'email',
        'type_inspection',
        'comments',
        'user_instrument',
        'user_create',
        'user_update',
    ];

    public function applicationInstruments()
    {
        return $this->hasMany(ApplicationsInstrumentData::class);
    }
}

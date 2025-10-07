<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    // ✅ juiste tabelnaam
    protected $table = 'leveranciers_info';

    // ✅ juiste primary key (aanpassen als de kolom anders heet)
    protected $primaryKey = 'leveranciersnummer';

    // ✅ geen timestamps in deze tabel (vermoedelijk)
    public $timestamps = false;

    // ✅ alle velden die je mag invullen (pas aan op basis van kolommen in je tabel)
    protected $fillable = [
        'bedrijfsnaam',
        'contactpersoon',
        'adres',
        'postcode',
        'plaats',
        'telefoonnummer',
        'email',
    ];
}

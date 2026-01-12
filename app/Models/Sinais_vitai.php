<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sinais_vitai extends Model
{
    //
    protected $fillable = [
        'triagen_id','temperatura','pressao_arterial',
        'frequencia_cardiaca','saturacao_oxigenio'
    ];
}

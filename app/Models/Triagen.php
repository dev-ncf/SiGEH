<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Triagen extends Model
{
    //
    protected $fillable = [
        'paciente_id','classificacao_risco','queixa_principal','estado_sync'
    ];
}

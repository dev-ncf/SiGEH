<?php

namespace App\Http\Controllers;

use App\Models\Triagen;
use App\Models\Paciente;
use App\Models\Sinais_vitai;
use Illuminate\Http\Request;

class TriagenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        //
    }
    
    /**
     * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        //
        // DB::transaction(function () use ($request) {
            
            
            $paciente = Paciente::create($request->paciente);
            
            $triagem = Triagen::create([
                'paciente_id' => $paciente->id,
                'classificacao_risco' => $request->triagem['classificacao_risco'],
                'queixa_principal' => $request->triagem['queixa_principal'],
                'estado_sync' => 'sincronizado'
            ]);
            
            Sinais_vitai::create([
                'triagen_id' => $triagem->id,
                'temperatura' => $request->sinais['temperatura'],
                'pressao_arterial' => $request->sinais['pressao_arterial'],
                'frequencia_cardiaca' => $request->sinais['frequencia_cardiaca'],
                'saturacao_oxigenio' => $request->sinais['saturacao_oxigenio'],
            ]);
            // });
            return response()->json($triagem);

    
    }

    /**
     * Display the specified resource.
     */
    public function show(Triagen $triagen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Triagen $triagen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Triagen $triagen)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Triagen $triagen)
    {
        //
    }
}

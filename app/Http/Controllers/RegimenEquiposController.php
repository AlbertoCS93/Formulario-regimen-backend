<?php

namespace App\Http\Controllers;

use App\Models\RegimenEquipos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RegimenEquiposController extends Controller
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
        try {
            $validator = Validator::make($request->all(), [
                'regimen_id' => 'required|integer|exists:regimens,id',
                'numero_equipo' => 'required|integer',
                'periodo' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['message' => 'Error en validacion de datos: '. $validator->errors(), 'errors' => $validator->errors()], 422);
            }
            $regimenEquipo = RegimenEquipos::create([
                'regimen_id' => $request->regimen_id,
                'numero_equipo' => $request->numero_equipo,
                'periodo' => $request->periodo,
            ]);
            return response()->json(['success' => true, 'message' => 'Equipo registrado exitosamente', 'data' => $regimenEquipo], 201);
        } catch (\Throwable $th) {
            Log::error('Error al registrar equipo: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al registrar equipo'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RegimenEquipos $regimenEquipos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RegimenEquipos $regimenEquipos)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RegimenEquipos $regimenEquipos)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RegimenEquipos $regimenEquipos)
    {
        //
    }
}

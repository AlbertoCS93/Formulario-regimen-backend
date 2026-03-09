<?php

namespace App\Http\Controllers;

use App\Models\RegimenInstrumentData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RegimenInstrumentDataController extends Controller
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
                'regimen_id' => 'required|exists:regimens,id',
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'serial_number' => 'required|string|max:255|unique:regimen_instrument_data,serial_number',
                'model_prototype' => 'required|string|max:255',
                'type_instrument' => 'required|string|max:255',
                'maximum_range' => 'required|string|max:255',   
                'minimum_division' => 'required|string|max:255',
                'accuracy_class' => 'required|string|max:255',
                'uia' => 'required|string|max:255',
                'hologram' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $regimenInstrumentData = RegimenInstrumentData::create([
                'regimen_id' => $request->regimen_id,
                'brand' => $request->brand,
                'model' => $request->model,
                'serial_number' => $request->serial_number,
                'model_prototype' => $request->model_prototype,
                'type_instrument' => $request->type_instrument,
                'maximum_range' => $request->maximum_range,
                'minimum_division' => $request->minimum_division,
                'accuracy_class' => $request->accuracy_class,
                'uia' => $request->uia,
                'hologram' => $request->hologram,
            ]);

            return response()->json(['message' => 'Instrumento de régimen creado correctamente', 'data' => $regimenInstrumentData], 201);
        } catch (\Exception $e) {
            Log::error('Error al crear instrumento del regimen: ' . $e->getMessage());
            return response()->json(['error' => 'Error al crear instrumento del regimen'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RegimenInstrumentData $regimenInstrumentData)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RegimenInstrumentData $regimenInstrumentData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RegimenInstrumentData $regimenInstrumentData)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RegimenInstrumentData $regimenInstrumentData)
    {
        //
    }
}

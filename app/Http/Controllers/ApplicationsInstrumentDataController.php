<?php

namespace App\Http\Controllers;

use App\Models\ApplicationsInstrumentData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApplicationsInstrumentDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($application_id)
    {
        try {
            $instruments = ApplicationsInstrumentData::where('application_id', $application_id)->get();
            return response()->json(['success' => true, 'data' => $instruments, 'message' => 'Instrumentos de solicitud obtenidos exitosamente'], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => 'Error al obtener los instrumentos de solicitud', 'error' => $th->getMessage()], 500);
        }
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
            $valdator = Validator::make($request->all(), [
                'application_id' => 'required|exists:applications,id',
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'serial_number' => 'required|string|max:255',
                'type_instrument' => 'required|string|max:255',
                'maximum_range' => 'required|string|max:255',
                'minimum_division' => 'required|string|max:255',
                'accuracy_class' => 'required|string|max:255',
            ]);
            if ($valdator->fails()) {
                return response()->json(['errors' => $valdator->errors()], 422);
            }
            ApplicationsInstrumentData::create([
                'application_id' => $request->application_id,
                'brand' => $request->brand,
                'model' => $request->model,
                'serial_number' => $request->serial_number,
                'type_instrument' => $request->type_instrument,
                'maximum_range' => $request->maximum_range,
                'minimum_division' => $request->minimum_division,
                'accuracy_class' => $request->accuracy_class,
            ]);
            return response()->json(['success' => true, 'message' => 'Instrumento de solicitud creada correctamente'], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear el instrumento de solicitud', 'error' => $e->getMessage()], 500);
        } 
    }

    /**
     * Display the specified resource.
     */
    public function show(ApplicationsInstrumentData $applicationsInstrumentData)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ApplicationsInstrumentData $applicationsInstrumentData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ApplicationsInstrumentData $applicationsInstrumentData)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ApplicationsInstrumentData $applicationsInstrumentData)
    {
        try {
            $applicationsInstrumentData->delete();
            return response()->json(['success' => true, 'message' => 'Instrumento de solicitud eliminada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar el instrumento de solicitud', 'error' => $e->getMessage()], 500);
        }
    }
}

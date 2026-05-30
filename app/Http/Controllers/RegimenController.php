<?php

namespace App\Http\Controllers;

use App\Models\Regimen;
use App\Models\RegimenEquipos;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RegimenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // return $request->all();
        try {
            $query = Regimen::with('regimenInstruments', 'regimenEquipos')
            ->orderBy('folio', 'desc');
            if (auth()->id() != 2 && auth()->id() != 3) {
                $query->where('user_create', auth()->id());
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('folio', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('date', 'like', "%{$search}%")
                    ->orWhere('rfc', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
                    // agrega más columnas según necesites
                });
            }
            $perPage = $request->get('per_page', 10);
            $regimen = $query->paginate($perPage);
            // $regimen = $query->get();

            return response()->json(["data" => $regimen, "message" => "Regimen obtenidos exitosamente"], 200);
        } catch (\Throwable $th) {
            return response()->json(["message" => "Error al obtener regimen", "error" => $th->getMessage()], 500);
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
            $validator = Validator::make($request->all(), [
                'folio' => 'required|string|unique:regimens,folio',
                'date' => 'required|date',
                'company_name' => 'required|string|max:255',
                'rfc' => 'required|string|max:13',
                'business_line' => 'required|string|max:255',
                'company_address' => 'required|string|max:255',
                'company_zip_code' => 'required|string|max:10',
                'company_municipality' => 'required|string|max:255',
                'company_state' => 'required|string|max:255',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|max:255',
                'latitude' => 'required|string',
                'longitude' => 'required|string',
                'time_start' => 'required|string|max:5',
                'time_end' => 'required|string|max:5',
                'transport_unit' => 'required|string|max:255',
                'placa' => 'required|string|max:20',
                'meets_standards' => 'required|boolean',
                'identificacion' => 'nullable|string|max:255',
                'calibracion' => 'nullable|string|max:255',
                'inspector' => 'nullable|string|max:255',
                'user_instrument' => 'nullable|string|max:255',
                'instruments' => 'required|array',
                'instruments.*.brand' => 'required|string|max:255',
                'instruments.*.model' => 'required|string|max:255',
                'instruments.*.serial_number' => 'required|string|max:255|unique:regimen_instrument_data,serial_number',
                'instruments.*.model_prototype' => 'required|string|max:255',
                'instruments.*.type_instrument' => 'required|string|max:255',
                'instruments.*.maximum_range' => 'required|string|max:255',
                'instruments.*.minimum_division' => 'required|string|max:255',
                'instruments.*.accuracy_class' => 'required|string|max:255',
                'instruments.*.uia' => 'required|string|max:255',
                'instruments.*.hologram' => 'required|string|max:255',
                'equipment' => 'required|array',
                'equipment.*numero_equipo' => 'required|integer',
                'equipment.*periodo' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['message' => 'Error en validacion de datos: '. $validator->errors(), 'errors' => $validator->errors()], 422);
            }
            DB::beginTransaction();
            $regimen = Regimen::create([
                'application' => $request->application,
                'application_date' => $request->application_date,
                'folio' => $request->folio,
                'date' => $request->date,
                'company_name' => $request->company_name,
                'rfc' => $request->rfc,
                'business_line' => $request->business_line,
                'company_address' => $request->company_address,
                'company_zip_code' => $request->company_zip_code,
                'company_municipality' => $request->company_municipality,
                'company_state' => $request->company_state,
                'phone' => $request->phone,
                'email' => $request->email,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'time_start' => $request->time_start,
                'time_end' => $request->time_end,
                'transport_unit' => $request->transport_unit,
                'placa' => $request->placa,
                'meets_standards' => $request->meets_standards ?? true,
                'user_create' => auth()->user()->id,
                'identificacion' => $request->identificacion,
                'calibracion' => $request->calibracion,
                'inspector' => $request->inspector,
                'user_instrument' => $request->user_instrument,
            ]);
            $instrument = new RegimenInstrumentDataController();
            foreach ($request->instruments as $key => $instrumentData) {
                $instrument->store(new Request(array_merge($instrumentData, ['regimen_id' => $regimen->id])));
            }
            foreach ($request->equipment as $key => $equipmentData) {
                $equipment = new RegimenEquipos();
                $equipment->regimen_id = $regimen->id;
                $equipment->numero_equipo = $equipmentData['numero_equipo'];
                $equipment->periodo = $equipmentData['periodo'];
                $equipment->save();
                // $equipment->store(new Request(array_merge($equipmentData, ['regimen_id' => $regimen->id])));
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Regimen creado exitosamente', 'regimen_id' => $regimen->id], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Error al crear solicitud: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al crear regimen'], 500);
        }
    }

    public function pdf($id)
    {
        $data = Regimen::with('RegimenInstruments', 'RegimenEquipos')->find($id);
        // return $data->RegimenEquipos[2]->periodo;
        $chunks = $data->RegimenInstruments->chunk(5);
        $equipments = $data->RegimenEquipos->chunk(5);
        $totalPages = $chunks->count();

        $identificado = explode(',', $data->identificacion);
        $calibracion = explode(',', $data->calibracion);

        $pdf = Pdf::loadView('pdfRegimen.pdf', [
            "data" => $data,
            "chunks" => $chunks,
            "equipments" => $equipments,
            "totalPages" => $totalPages,
            "identificado" => $identificado,
            "calibracion" => $calibracion,
        ])->setPaper('letter', 'landscape');
        // $pdf->setPaper('letter', 'portrait');
        
        // return $pdf->stream('solicitud.pdf');
        return $pdf->download("regimen_$data->folio.pdf");
    }
    /**
     * Display the specified resource.
     */
    public function show(Regimen $regimen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Regimen $regimen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Regimen $regimen)
    {
        try {
            $validator = Validator::make($request->all(), [
                'folio' => 'required|string|unique:regimens,folio,' . $regimen->id,
                'date' => 'required|date',
                'company_name' => 'required|string|max:255',
                'rfc' => 'required|string|max:13',
                'business_line' => 'required|string|max:255',
                'company_address' => 'required|string|max:255',
                'company_zip_code' => 'required|string|max:10',
                'company_municipality' => 'required|string|max:255',
                'company_state' => 'required|string|max:255',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|max:255',
                'latitude' => 'required|string',
                'longitude' => 'required|string',
                'time_start' => 'required|string|max:5',
                'time_end' => 'required|string|max:5',
                'transport_unit' => 'required|string|max:255',
                'placa' => 'required|string|max:20',
                'meets_standards' => 'required|boolean',
                'identificacion' => 'nullable|string|max:255',
                'calibracion' => 'nullable|string|max:255',
                'inspector' => 'nullable|string|max:255',
                'user_instrument' => 'nullable|string|max:255',
                // 'instruments' => 'required|array',
                // 'instruments.*.brand' => 'required|string|max:255',
                // 'instruments.*.model' => 'required|string|max:255',
                // 'instruments.*.serial_number' => 'required|string|max:255',
                
                'equipment' => 'required|array',
                'equipment.*.numero_equipo' => 'required|integer',
                'equipment.*.periodo' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => 'Error en validacion de datos', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $regimen->update([
                'application' => $request->application,
                'application_date' => $request->application_date,
                'folio' => $request->folio,
                'date' => $request->date,
                'company_name' => $request->company_name,
                'rfc' => $request->rfc,
                'business_line' => $request->business_line,
                'company_address' => $request->company_address,
                'company_zip_code' => $request->company_zip_code,
                'company_municipality' => $request->company_municipality,
                'company_state' => $request->company_state,
                'phone' => $request->phone,
                'email' => $request->email,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'time_start' => $request->time_start,
                'time_end' => $request->time_end,
                'transport_unit' => $request->transport_unit,
                'placa' => $request->placa,
                'meets_standards' => $request->meets_standards,
                'identificacion' => $request->identificacion,
                'calibracion' => $request->calibracion,
                'inspector' => $request->inspector,
                'user_instrument' => $request->user_instrument,
                'user_update' => auth()->user()->id,
            ]);

            // 2. ELIMINAR instrumentos y equipos actuales para regenerarlos
            // Asumiendo que tienes las relaciones definidas en el modelo Regimen
            // Si no tienes relaciones, usa DB::table('nombre_tabla')->where('regimen_id', $id)->delete();
            
            // Borrar Instrumentos
            // $regimen->regimenInstruments()->delete(); 
            
            // Borrar Equipos
            $regimen->regimenEquipos()->delete(); 

            // 3. GENERAR instrumentos nuevamente
            // $instrumentController = new RegimenInstrumentDataController();
            // foreach ($request->instruments as $instrumentData) {
            //     $instrumentController->store(new Request(array_merge($instrumentData, ['regimen_id' => $regimen->id])));
            // }

            // 4. GENERAR equipos nuevamente
            foreach ($request->equipment as $equipmentData) {
                $equipment = new RegimenEquipos();
                $equipment->regimen_id = $regimen->id;
                $equipment->numero_equipo = $equipmentData['numero_equipo'];
                $equipment->periodo = $equipmentData['periodo'];
                $equipment->save();
            }

            DB::commit();

            return response()->json([
                'success' => true, 
                'message' => 'Regimen actualizado exitosamente', 
                'regimen_id' => $regimen->id
            ], 200);

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Error al actualizar regimen: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar regimen'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Regimen $regimen)
    {
        //
    }
}

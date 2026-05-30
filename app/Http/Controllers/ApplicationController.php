<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Application::with('applicationInstruments')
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
            $applications = $query->paginate($perPage);
            // $applications = $query->get();

            return response()->json(['success' => true, 'data' => $applications, 'message' => 'Solicitudes obtenidas exitosamente'], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => 'Error al obtener las solicitudes', 'error' => $th->getMessage()], 500);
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
                'folio' => 'required|string|unique:applications,folio',
                'company_name' => 'required|string|max:255',
                'date' => 'required|date',
                'rfc' => 'required|string|max:13',
                'business_line' => 'required|string|max:255',
                'company_address' => 'required|string|max:255',
                'company_zip_code' => 'required|string|max:10',
                'company_municipality' => 'required|string|max:255',
                'company_state' => 'required|string|max:255',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|max:255',
                'type_inspection' => 'required|string|max:255',
                'comments' => 'nullable|string|max:500',
                'user_instrument' => 'nullable|string|max:255',
                'instruments' => 'required|array',
                'instruments.*.brand' => 'required|string|max:255',
                'instruments.*.model' => 'required|string|max:255',
                'instruments.*.serial_number' => 'required|string|max:255',
                'instruments.*.type_instrument' => 'required|string|max:255',
                'instruments.*.maximum_range' => 'required|string|max:255',
                'instruments.*.minimum_division' => 'required|string|max:255',
                'instruments.*.accuracy_class' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' =>  $validator->errors()->first()], 422);
            }
            DB::beginTransaction();
            $application = Application::create([
                'folio' => $request->folio,
                'company_name' => $request->company_name,
                'date' => $request->date,
                'rfc' => $request->rfc,
                'business_line' => $request->business_line,
                'company_address' => $request->company_address,
                'company_zip_code' => $request->company_zip_code,
                'company_municipality' => $request->company_municipality,
                'company_state' => $request->company_state,
                'phone' => $request->phone,
                'email' => $request->email,
                'type_inspection' => $request->type_inspection,
                'comments' => $request->comments,
                'user_instrument' => $request->user_instrument,
                'user_create' => auth()->user()->id,
            ]);
            $instrument = new ApplicationsInstrumentDataController();
            foreach ($request->instruments as $instrumentData) {
                $instrument->store(new Request($instrumentData + ['application_id' => $application->id]));
            }
            DB::commit();
            return response()->json(['success' => true, 'message'=>'Solicitud creada exitosamente.', 'application_id' => $application->id], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear solicitud: ' . $e->getMessage());    
            return response()->json(['success' => false, 'message' => 'Error al crear solicitud'], 500);
        }
    }

    public function pdf($id)
    {
        $data = Application::with('applicationInstruments')->find($id);
        $chunks = $data->applicationInstruments->chunk(5);
        $totalPages = $chunks->count();

        $pdf = Pdf::loadView('pdfApplication.pdf', [
            "data" => $data,
            "chunks" => $chunks,
            "totalPages" => $totalPages
        ])->setPaper('letter', 'portrait');

        // $pdf = Pdf::loadView('pdfApplication.pdf', ["data" => $data])
        // ->setPaper('letter', 'portrait');
        
        return $pdf->download("application_$data->folio.pdf");
    }
    /**
     * Display the specified resource.
     */
    public function show($folio)
    {
        try {
            $application = Application::where('folio', $folio)->with('applicationInstruments')->first();
            //   $application->load('applicationInstruments');
            return response()->json(['success' => true, 'data' => $application, 'message' => 'Solicitudes obtenidas exitosamente'], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => 'Error al obtener las solicitudes', 'error' => $th->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application)
    {
        try {
            $validator = Validator::make($request->all(), [
                // 'folio' => 'required|string|unique:applications,folio,' . $id,
                'folio' => 'required|string|unique:applications,folio,' . $application->id,
                'company_name' => 'required|string|max:255',
                'date' => 'required|date',
                'rfc' => 'required|string|max:13',
                'business_line' => 'required|string|max:255',
                'company_address' => 'required|string|max:255',
                'company_zip_code' => 'required|string|max:10',
                'company_municipality' => 'required|string|max:255',
                'company_state' => 'required|string|max:255',
                'phone' => 'required|string|max:15',
                'email' => 'required|email|max:255',
                'type_inspection' => 'required|string|max:255',
                'comments' => 'nullable|string|max:500',
                'user_instrument' => 'nullable|string|max:255',
                // 'instruments' => 'required|array',
                // 'instruments.*.brand' => 'required|string|max:255',
                // 'instruments.*.model' => 'required|string|max:255',
                // 'instruments.*.serial_number' => 'required|string|max:255',
                // 'instruments.*.type_instrument' => 'required|string|max:255',
                // 'instruments.*.maximum_range' => 'required|string|max:255',
                // 'instruments.*.minimum_division' => 'required|string|max:255',
                // 'instruments.*.accuracy_class' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
            }

            DB::beginTransaction();

            // 3. Actualizar datos maestros
            $application->update([
                'folio' => $request->folio,
                'company_name' => $request->company_name,
                'date' => $request->date,
                'rfc' => $request->rfc,
                'business_line' => $request->business_line,
                'company_address' => $request->company_address,
                'company_zip_code' => $request->company_zip_code,
                'company_municipality' => $request->company_municipality,
                'company_state' => $request->company_state,
                'phone' => $request->phone,
                'email' => $request->email,
                'type_inspection' => $request->type_inspection,
                'comments' => $request->comments,
                'user_instrument' => $request->user_instrument,
                'user_update' => auth()->user()->id,
            ]);

            // $application->applicationInstruments()->delete(); 

            // $instrumentController = new ApplicationsInstrumentDataController();
            // foreach ($request->instruments as $instrumentData) {
            //     $instrumentController->store(new Request($instrumentData + ['application_id' => $application->id]));
            // }

            DB::commit();

            return response()->json([
                'success' => true, 
                'message' => 'Solicitud actualizada exitosamente.', 
                'application_id' => $application->id
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar solicitud: ' . $e->getMessage());    
            return response()->json(['success' => false, 'message' => 'Error al actualizar solicitud'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        //
    }
}

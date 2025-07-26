<?php

namespace App\Http\Controllers;

use App\Curricula;
use App\Escuela;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use App\Http\Requests;


class PlanCurricularController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $planes = Curricula::where('Escuela', $escuela->getId())->orderBy('Curricula', 'Desc')->get();
        $escuelas = user()->escuelas;
        if (guard()=='alumno'){
            $escuelas = collect([user()->escuela]);
        }
        return view('pages.plancurricular.index', compact('escuela', 'planes', 'semestres', 'escuelas', 'semestre'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Escuela $escuela, $curricula, Request $request)
    {
        $plan = DB::connection('sqlsrv')->select('exec spIT_CAReportesCurriculares ?,?,?,?', [$escuela->getId(), $curricula, 'A', 'Usako']);

        return PDF::loadView('pages.plancurricular.show', compact('curricula', 'escuela', 'plan'))
            ->setOption('footer-center', 'P-[page]')->stream('Plan Curricular ' . $curricula . ' - ' . $escuela->abreviatura . '.pdf');
    }

    public function all(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $curriculas = Rendimiento::select('Escuela','Curricula')->where('Semestre', $semestre)->distinct()->get();

        // Create directory for temporary files
        $timestamp = Carbon::now()->timestamp;
        $tempDir = 'temp/planes_curriculares_' . $timestamp;
        $tempPath = storage_path('app/' . $tempDir);
        Storage::makeDirectory($tempDir);

        $allData = collect();
        $filesCreated = [];

        foreach ($curriculas as $curricula) {
            // Get the school information
            $escuela = Escuela::where('escuela_id', $curricula->Escuela)->first();
            if (!$escuela) continue;

            // Get plan data from stored procedure
            $planData = DB::connection('sqlsrv')->select('exec spIT_CAReportesCurriculares ?,?,?,?', [
                $curricula->Escuela, 
                $curricula->Curricula, 
                'A', 
                'Usako'
            ]);

            if (empty($planData)) continue;

            // Convert to collection for easier manipulation
            $planCollection = collect($planData);
            
            // Add metadata to each row
            $planCollection = $planCollection->map(function($item) use ($escuela, $curricula) {
                $item = (array) $item;
                $item['Escuela_Nombre'] = $escuela->nombre ?? '';
                $item['Escuela_Abreviatura'] = $escuela->abreviatura ?? '';
                $item['Curricula'] = $curricula->Curricula;
                return $item;
            });

            // Add to consolidated data
            $allData = $allData->merge($planCollection);

            // Create individual Excel file for this curricula
            $safeEscuela = preg_replace('/[^A-Za-z0-9_-]/', '_', $escuela->abreviatura);
            $safeCurricula = preg_replace('/[^A-Za-z0-9_-]/', '_', $curricula->Curricula);
            $filename = 'Plan_Curricular_' . $safeEscuela . '_' . $safeCurricula;
            
            Excel::create($filename, function($excel) use ($planCollection, $escuela, $curricula) {
                $excel->sheet('Plan Curricular', function($sheet) use ($planCollection, $escuela, $curricula) {
                    $sheet->fromArray($planCollection->toArray());
                    $sheet->prependRow(['Plan Curricular - ' . $escuela->nombre . ' - Curricula ' . $curricula->Curricula]);
                });
            })->store('xlsx', $tempPath);

            $filepath = $tempPath . '/' . $filename . '.xlsx';
            if (file_exists($filepath)) {
                $filesCreated[] = $filename . '.xlsx';
            }
        }

        // Create consolidated file with all data
        if ($allData->count() > 0) {
            $consolidatedFilename = 'Planes_Curriculares_Consolidado_' . $semestre;
            
            Excel::create($consolidatedFilename, function($excel) use ($allData, $semestre) {
                $excel->sheet('Todos los Planes', function($sheet) use ($allData, $semestre) {
                    $sheet->fromArray($allData->toArray());
                    $sheet->prependRow(['Planes Curriculares Consolidados - Semestre ' . $semestre]);
                });
            })->store('xlsx', $tempPath);

            $consolidatedFile = $tempPath . '/' . $consolidatedFilename . '.xlsx';
            if (file_exists($consolidatedFile)) {
                $filesCreated[] = $consolidatedFilename . '.xlsx';
            }
        }

        // Create zip file using system command
        $zipFilename = 'Planes_Curriculares_' . $semestre . '_' . $timestamp . '.zip';
        $zipPath = storage_path('app/public/' . $zipFilename);
        
        // Ensure the public directory exists
        Storage::disk('public')->makeDirectory('.');
        
        if (!empty($filesCreated)) {
            // Change to temp directory and create zip
            $currentDir = getcwd();
            chdir($tempPath);
            
            // Create the zip command
            $filesList = implode(' ', array_map('escapeshellarg', $filesCreated));
            $zipCommand = "zip -r " . escapeshellarg($zipPath) . " " . $filesList;
            
            // Execute the zip command
            $output = [];
            $returnCode = 0;
            exec($zipCommand . " 2>&1", $output, $returnCode);
            
            // Change back to original directory
            chdir($currentDir);
            
            // Check if zip was created successfully
            if ($returnCode === 0 && file_exists($zipPath)) {
                // Clean up temporary files after successful zip creation
                // Storage::deleteDirectory($tempDir);
                
                return response()->download($zipPath, $zipFilename);
            } else {
                return response()->json([
                    'error' => 'Error creando el archivo ZIP', 
                    'command' => $zipCommand,
                    'output' => $output,
                    'return_code' => $returnCode,
                    'files_created' => $filesCreated
                ], 500);
            }
        }

        return response()->json(['error' => 'No se pudieron generar archivos'], 500);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

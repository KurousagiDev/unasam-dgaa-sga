<?php

namespace App\Http\Controllers;

use App\Foto;
use App\Semestre;
use App\Traits\AsignaVariables;
use Chumper\Zipper\Facades\Zipper;
use Fenos\Notifynder\Facades\Notifynder;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use ZipArchive;
use DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Evaluacion\Models\ActualizacionPerfil;
use Exception;

class FotoController extends Controller
{
    use AsignaVariables;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Foto $foto
     * @return \Illuminate\Http\Response
     */
    public function edit(Foto $foto)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Foto $foto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Foto $foto)
    {

        //  return;

        if ($request->get('foto')['alumno_id'] != $foto->alumno_id) {
            return;
        }

        $foto->update($request->get('foto'));
        $tipo = $foto->foto_correcta ? 'success' : 'danger';
        if ($foto->notificar) {
            Notifynder::category('carnet.update')->from('App\User', user()->id)->to('App\Alumno', $foto->alumno_id)
                ->extra([
                    'message' => $foto->mensaje, 'title' => 'Importante', 'type' => $tipo
                ])->send();
        }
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

    public function download(Semestre $semestre, Request $request)
    {
        DB::enableQueryLog();
        $storage = Storage::disk('fotos');
        //  $fotos = Foto::where('revisado', 0)->get();
        $semestre = $this->inicializarSemestre($request);
        $fotos = Foto::select('sga.fotos.id', 'sga.fotos.alumno_id', 'Alumno.Dni AS dni', 'Escuela.Abreviatura AS escuela')->join('Alumno', 'Alumno.Alumno', '=', 'sga.fotos.alumno_id')
            ->join('Escuela', 'Escuela.Escuela', '=', 'Alumno.Escuela')
            ->where('foto_correcta', 1)->get();


        $archivos = $storage->allFiles('new');
        $storage->delete($archivos);


        $nombres = collect();

        foreach ($fotos as $foto) {
            $codigo = str_replace(".", "", $foto->alumno_id);


            $codigo = sprintf("%010d", $codigo);
            $nombre = '033_' . str_replace(".", "", $codigo);
            //    $nombre =  $foto->alumno_id;

            // $nombre = $nombre . $foto->alumno->Dni;
            $nombre = $foto->alumno_id .'_' . $foto->dni;
            //  $nombre =  $foto->alumno_id;

            //$nombre = $codigo . ' - ' . $foto->alumno->Dni;
            //  dd($nombre);
            $escuela = Str::slug($foto->escuela);

            try {
                if ($nombres->filter(function ($q) use ($nombre) {
                    return $q == $nombre;
                })->count() > 0) {
                    $nombre = $nombre . '(' . $nombres->filter(function ($q) use ($nombre) {
                        return Str::startsWith($q, $nombre);
                    })->count() . ')';
                }
                $nombres->push($nombre);
                if ($storage->exists($foto->alumno_id . '.jpg')) {
                    $storage->copy($foto->alumno_id . '.jpg', 'new/' . $nombre . '.jpg');
                }
            } catch (Exception $e) {
            }
        }
        $name = $request->has('name') ? $request->get('name') : 'fotos' . Carbon::now()->timestamp;

        $files = glob('res/fotos/new/');
        // $path = public_path() . "/res/fotos/new/fotos.zip";
        //  $headers = [ 'Content-Type' => 'application/octet-stream' ];
        Zipper::make('res/fotos/alumnos/' . $name . '/new/' . $name . '.zip')->add($files)->close();

        return redirect('res/fotos/alumnos/' . $name . '/new/' . $name . '.zip');
        // return Response::download($path, 'fotos.zip', $headers);

    }


    public function downloadDni(Semestre $semestre, Request $request)
    {

        $storage = Storage::disk('dnis_actualizados');
        $archivos = $storage->allFiles('new');
        $storage->delete($archivos);

        $actualizaciones = ActualizacionPerfil::descargables()->get();

        $nombres = collect();

        foreach ($actualizaciones as $foto) {
            $codigo = $foto->alumno_id;

            try {
                if ($nombres->filter(function ($q) use ($codigo) {
                    return $q == $codigo;
                })->count() > 0) {
                    $codigo = $codigo . '(' . $nombres->filter(function ($q) use ($codigo) {
                        return Str::startsWith($q, $codigo);
                    })->count() . ')';
                }
                $nombres->push($codigo);

                if ($storage->exists($foto->imagen_dni)) {
                    $storage->copy($foto->imagen_dni, 'new/' . $foto->usuario_id . '-' . $foto->imagen_dni);
                }
            } catch (Exception $e) {
            }
        }
        $name = $request->has('name') ? $request->get('name') : 'dnis_' . Carbon::now()->timestamp;

        $files = glob('res/dnis_actualizados/new');
        // $path = public_path() . "/res/fotos/new/fotos.zip";
        //  $headers = [ 'Content-Type' => 'application/octet-stream' ];
        Zipper::make('res/dnis_actualizados/new/' . $name . '.zip')->add($files)->close();

        return redirect('res/dnis_actualizados/new/' . $name . '.zip');
        // return Response::download($path, 'fotos.zip', $headers);

    }
}

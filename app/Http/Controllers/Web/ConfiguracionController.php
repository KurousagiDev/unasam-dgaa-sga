<?php

namespace App\Http\Controllers\Web;

use App\Configuracion;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Sga\UsuarioTema;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configuraciones = Configuracion::orderBy('semestre', 'Desc')->get();
        return view('app.configuraciones.index', compact('configuraciones'));
    }

    public function create()
    {
        $configuraciones = Configuracion::orderBy('semestre', 'Desc')->get();

        $semestres = Semestre::whereNotIn('Semestre', $configuraciones->pluck('semestre'))->orderBy('Semestre', 'Desc')->get();
        return view('app.configuraciones.create', compact('semestres'));
    }

    public function store(Request $request)
    {
        Configuracion::create($request->all());

        return redirect(route('configuraciones.index'));
    }

    public function edit($id)
    {
        $configuracion = Configuracion::find($id);
        return view('app.configuraciones.edit', compact('configuracion'));
    }

    public function update(Request $request, $id)
    {
        $configuracion = Configuracion::find($id);
        $configuracion->update($request->all());

        return redirect(route('configuraciones.index'))->with('success', 'Configuración actualizada correctamente');
    }


    public function preferencias(Request $request)
    {
        $preferencia = UsuarioTema::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if (!$preferencia) {

            $preferencia = new UsuarioTema();
            $preferencia->usuario_id = user()->getId();
            $preferencia->usuario_type = get_class(user());
            $preferencia->disenio = 'all-headers';
            $preferencia->color = 'ocean';
            $preferencia->modo_oscuro = 0;
            $preferencia->tema = 'dark';
            $preferencia->created_by = user()->getId();
            $preferencia->save();
        }

        return view('app.configuraciones.preferencias', compact('preferencia'));
    }

    public function updatePreferencias(Request $request)
    {
        $preferencia = UsuarioTema::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        $data = $request->all();
        $data['tema'] = $data['tema'] === 'light'?user()->tema_aplicado['url_default']:'dark';
        $preferencia->update($data);

        return back();
    }

    public function updatePreferenciasTema(Request $request)
    {
        $preferencia = UsuarioTema::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        $theme = $request->get('theme') === 'light'?user()->tema_aplicado['url_default']:'dark';
        if (!$preferencia) {

            $preferencia = new UsuarioTema();
            $preferencia->usuario_id = user()->getId();
            $preferencia->usuario_type = get_class(user());
            $preferencia->disenio = 'all-headers';
            $preferencia->color = 'ocean';
            $preferencia->modo_oscuro = 0;
            $preferencia->tema =  $theme;
            $preferencia->created_by = user()->getId();
            $preferencia->save();
        }

        $preferencia->tema = $theme;
        $preferencia->save();

        return response('Tema guardado');
    }
}

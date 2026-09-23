<?php

namespace App\Http\Controllers\Web;

use App\Configuracion;
use App\Semestre;
use App\User;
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
        $configuracion = Configuracion::orderBy('semestre', 'desc')->first() ?: new Configuracion();

        return view('app.configuraciones.create', compact('semestres', 'configuracion'));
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

    public function activarHorarios()
    {
        $niveles = User::select('nivel')->distinct()->orderBy('nivel')->pluck('nivel');
        $usuarios = User::select('id', 'username', 'NombreCompleto', 'nivel', 'puede_llenar_carga', 'puede_llenar_horarios')
            ->orderBy('username')
            ->get();

        return view('app.configuraciones.activar_horarios', compact('usuarios', 'niveles'));
    }

    public function togglePermisoUsuario(Request $request, $id)
    {
        $campo = $request->get('campo');
        if (!$this->esCampoPermisoValido($campo)) {
            return response(['mensaje' => 'Campo no válido'], 422);
        }

        $usuario = User::findOrFail($id);
        $usuario->{$campo} = $request->get('valor') == 1 ? 1 : 0;
        $usuario->save();

        return response([
            'ok' => true,
            'campo' => $campo,
            'valor' => (bool) $usuario->{$campo},
        ]);
    }

    public function togglePermisoTodos(Request $request)
    {
        $campo = $request->get('campo');
        if (!$this->esCampoPermisoValido($campo)) {
            return response(['mensaje' => 'Campo no válido'], 422);
        }

        $valor = $request->get('valor') == 1 ? 1 : 0;
        $query = User::query();

        if ($request->has('nivel') && $request->get('nivel') !== '') {
            $query->where('nivel', $request->get('nivel'));
        }

        $actualizados = $query->update([$campo => $valor]);

        return response([
            'ok' => true,
            'campo' => $campo,
            'valor' => (bool) $valor,
            'actualizados' => $actualizados,
        ]);
    }

    protected function esCampoPermisoValido($campo)
    {
        return in_array($campo, ['puede_llenar_carga', 'puede_llenar_horarios'], true);
    }
}

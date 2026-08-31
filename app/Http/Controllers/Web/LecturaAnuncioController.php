<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Lectura;
use App\Trabajador;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class LecturaAnuncioController extends Controller
{
    public function index(Request $request)
    {
        $anuncios = $this->toStringList(
            Lectura::select('anuncio_id')->distinct()->orderBy('anuncio_id', 'desc')->lists('anuncio_id')
        );
        $anuncioId = $this->asString($request->get('anuncio_id'));
        if ($anuncioId === '') {
            $anuncioId = count($anuncios) ? $anuncios[0] : '';
        }

        $busqueda = $this->asString($request->get('q'));

        $query = Trabajador::select('Trabajador', 'NombreCompleto', 'Dni', 'DepartamentoAcademico', 'Activo')
            ->where('Activo', 1)
            ->orderBy('NombreCompleto');

        if ($busqueda !== '') {
            $query->where(function ($q) use ($busqueda) {
                $q->where('Trabajador', 'LIKE', '%' . $busqueda . '%')
                    ->orWhere('NombreCompleto', 'LIKE', '%' . $busqueda . '%')
                    ->orWhere('Dni', 'LIKE', '%' . $busqueda . '%');
            });
        }

        $docentes = $query->paginate(25);
        $docentes->appends($request->only('q', 'anuncio_id'));

        $ids = [];
        foreach ($docentes as $docente) {
            $ids[] = $this->asString($docente->getKey());
        }

        $llenados = [];
        if ($anuncioId !== '' && count($ids)) {
            $llenados = $this->toStringList(
                Lectura::where('anuncio_id', $anuncioId)
                    ->where('usuario_type', Trabajador::class)
                    ->whereIn('usuario_id', $ids)
                    ->lists('usuario_id')
            );
        }

        $lista = [];
        foreach ($docentes as $docente) {
            $id = $this->asString($docente->getKey());
            $lista[] = [
                'id' => $id,
                'nombre' => $docente->NombreCompleto,
                'dni' => $docente->Dni,
                'departamento' => $docente->DepartamentoAcademico,
                'lleno' => in_array($id, $llenados, true),
            ];
        }

        return view('app.configuraciones.lecturas_anuncios', compact(
            'anuncios',
            'anuncioId',
            'busqueda',
            'docentes',
            'lista'
        ));
    }

    public function toggle(Request $request)
    {
        $anuncioId = $this->asString($request->get('anuncio_id'));
        $trabajadorId = $this->asString($request->get('trabajador_id'));
        $marcar = $request->get('valor') == 1;

        if ($anuncioId === '' || $trabajadorId === '') {
            return response(['mensaje' => 'Datos incompletos'], 422);
        }

        $trabajador = Trabajador::where('Trabajador', $trabajadorId)->first();
        if (!$trabajador) {
            return response(['mensaje' => 'Docente no encontrado'], 404);
        }

        $usuarioId = $this->asString($trabajador->getId());
        $query = Lectura::where('anuncio_id', $anuncioId)
            ->where('usuario_id', $usuarioId)
            ->where('usuario_type', Trabajador::class);

        if ($marcar) {
            if ($query->count() === 0) {
                Lectura::create([
                    'anuncio_id' => $anuncioId,
                    'usuario_id' => $usuarioId,
                    'usuario_type' => Trabajador::class,
                ]);
            }
        } else {
            $query->delete();
        }

        return response([
            'ok' => true,
            'lleno' => $marcar,
        ]);
    }

    protected function asString($value)
    {
        if (is_array($value) || $value instanceof Collection) {
            return '';
        }
        if ($value === null) {
            return '';
        }

        return trim((string) $value);
    }

    protected function toStringList($values)
    {
        if ($values instanceof Collection) {
            $values = $values->all();
        }
        $values = is_array($values) ? $values : [];

        $lista = [];
        foreach ($values as $value) {
            $texto = $this->asString($value);
            if ($texto !== '') {
                $lista[] = $texto;
            }
        }

        return array_values($lista);
    }
}

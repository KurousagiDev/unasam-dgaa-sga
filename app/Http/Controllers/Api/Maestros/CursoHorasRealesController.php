<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Curso;
use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;

class CursoHorasRealesController extends Controller
{
    protected function selectCampos()
    {
        return [
            'Curso.Escuela',
            'Curso.Curricula',
            'Curso.Curso',
            'Curso.Nombre',
            'Curso.Ciclo',
            'Curso.NumeroCreditos',
            'Curso.HorasTeoria',
            'Curso.HorasPractica',
            'Curso.HorasReales',
            DB::raw('(ISNULL(Curso.HorasTeoria, 0) + ISNULL(Curso.HorasPractica, 0)) as horas_esperadas')
        ];
    }

    public function index()
    {
        $nulos = Curso::select($this->selectCampos())
            ->whereNull('Curso.HorasReales')
            ->orderBy('Curso.Escuela')
            ->orderBy('Curso.Curricula')
            ->orderBy('Curso.Curso')
            ->get();

        $inconsistentes = Curso::select($this->selectCampos())
            ->whereNotNull('Curso.HorasReales')
            ->whereRaw('Curso.HorasReales <> (ISNULL(Curso.HorasTeoria, 0) + ISNULL(Curso.HorasPractica, 0))')
            ->orderBy('Curso.Escuela')
            ->orderBy('Curso.Curricula')
            ->orderBy('Curso.Curso')
            ->get();

        $mapNombre = function ($curso) {
            $curso->Nombre = $curso->Nombre;
            return $curso;
        };

        $nulos->map($mapNombre);
        $inconsistentes->map($mapNombre);

        return response([
            'nulos' => $nulos,
            'inconsistentes' => $inconsistentes,
            'totales' => [
                'nulos' => $nulos->count(),
                'inconsistentes' => $inconsistentes->count()
            ]
        ], 200);
    }

    public function corregirNulos(Request $request)
    {
        $actualizados = DB::connection('sqlsrv')->update(
            'UPDATE Curso SET HorasReales = ISNULL(HorasTeoria, 0) + ISNULL(HorasPractica, 0) WHERE HorasReales IS NULL'
        );

        return response([
            'message' => 'Se actualizaron ' . $actualizados . ' cursos con HorasReales nulas',
            'actualizados' => $actualizados
        ], 200);
    }
}

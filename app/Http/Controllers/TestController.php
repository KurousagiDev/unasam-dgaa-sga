<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;

class TestController extends Controller
{
    public function test()
    {
        $cursos = CursoProgramado::select([
            'Escuela as escuela', 'Curricula as curricula', 'Curso as curso'
        ])->where('Semestre', '2016-1')->orderBy('Escuela', 'Desc')->get()->toArray();

        $silabos = Silabo::select([
            'escuela_id as escuela', 'curricula', 'curso'
        ])->where('semestre', '2016-1')->orderBy('escuela_id', 'Desc')->get()->toArray();

        // $diferencia = $cursos->diff($silabos);

        dd(array_diff($cursos, $silabos));


        return view('test', compact('cursos', 'silabos'));
    }
}

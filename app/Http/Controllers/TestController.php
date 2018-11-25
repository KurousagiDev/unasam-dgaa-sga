<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CargaLectiva;
use App\Curso;
use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Horario;
use App\Models\Maestros\Lugar;
use App\Resolucion;
use App\Trabajador;
use App\User;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;


class TestController extends Controller
{
    public function test()
    {
        /*$cursos_programados = CursoProgramado::where('Semestre', config('settings')->semestre)->distinct()->pluck('TrabajadorTeoria');
        $cursos_programados_grupos = CursoProgramadoGrupo::where('Semestre', config('settings')->semestre)->distinct()->pluck('Trabajador');

        $docentes = $cursos_programados->merge($cursos_programados_grupos)->unique();

        $docCargo = Trabajador::whereIn('Trabajador', $docentes)->whereBetween('CargoAdministrativo', ['05', '10'])
            ->with(['cursoProgramado'=>function($query){ $query->where('Semestre','2017-2'); }])->get();
        foreach($docCargo as $item){
            foreach($item->cursoprogramado as $item2){
                dd($item2->datoscurso);
            }
        }*/


        $Cursos = collect(DB::connection('sqlsrv')->select('Exec Hr_Docentes_Curso'))->whereInLoose('CargoAdministrativo', ['05', '06', '07', '08', '09', '10']);

        foreach ($Cursos as $curso) {
            if ($curso->Tipohora == 'P') {
                $horasProg = $curso->HorasReales - $curso->HorasPractica;
            } else {
                $horasProg = $curso->HorasTeoria;
            }

            $distHoras = collect([]);
            do {
                if ($horasProg == 3) {
                    $horasProg -= 3;
                    $distHoras->push(3);
                } else {
                    $horasProg -= 2;
                    $distHoras->push(2);
                }
            } while ($horasProg != 0);

            dd($this->obtenerDisponibilidadHorarios($curso, 2, true));

        }

        return view('tests.test');
    }

    private function obtenerDisponibilidadHorarios($curso, $HorasProgramar, $esAdministrativo)
    {
        $horario = Horario::get();
        if ($esAdministrativo) {
            $horario = Horario::whereNotBetween('HoraIni', ['1900-01-01 10:00:00.000', '1900-01-01 15:00:00.000'])->get();
        }

        if ($curso->Numero % 2 == 0) {
            $HorarioTurno = Horario::where('Turno', 'T')->get();
        } else {
            $HorarioTurno = Horario::where('Turno', 'M')->get();
        }

        $CargaDocente = CargaLectiva::where('Trabajador', $curso->TrabajadorTeoria)->where('Semestre', $curso->Semestre)->pluck('horario');

        $horario = $horario->intersect($HorarioTurno);

        $horario = $horario->filter(function ($value, $key) use ($CargaDocente) {
            return !in_array($value->Horario, $CargaDocente->toArray());
        });

        /*
         * Filtrar dias ocupados por el curso con un grupo de teoria del mismo curso
         */
        $CargaCursoTeoria = CargaLectiva::where('CargaLectivaZet.Curso', $curso->Curso)->where('CargaLectivaZet.Curricula', $curso->Curricula)->where('CargaLectivaZet.Escuela', $curso->Escuela)->
        where('CargaLectivaZet.Seccion', $curso->Seccion)->where('CargaLectivaZet.TipoHora', 'T')->where('CargaLectivaZet.Semestre', $curso->Semestre)
            ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->pluck('Horario.Dia');

        $horario = $horario->filter(function ($value, $key) use ($CargaCursoTeoria) {
            return !in_array($value->Dia, $CargaCursoTeoria->toArray());
        });

        if ($curso->Grupo == 0) {
            $CargaCursoPractica = CargaLectiva::where('CargaLectivaZet.Curso', $curso->Curso)->where('CargaLectivaZet.Curricula', $curso->Curricula)->where('CargaLectivaZet.Escuela', $curso->Escuela)->
            where('CargaLectivaZet.Seccion', $curso->Seccion)->where('CargaLectivaZet.TipoHora', 'P')->where('CargaLectivaZet.Semestre', $curso->Semestre)
                ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->pluck('Horario.Dia');
        } else {
            $CargaCursoPractica = CargaLectiva::where('CargaLectivaZet.Curso', $curso->Curso)->where('CargaLectivaZet.Curricula', $curso->Curricula)->where('CargaLectivaZet.Escuela', $curso->Escuela)->
            where('CargaLectivaZet.Seccion', $curso->Seccion)->where('CargaLectivaZet.Grupo', $curso->Grupo)->where('CargaLectivaZet.TipoHora', 'P')->where('CargaLectivaZet.Semestre', $curso->Semestre)
                ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->pluck('Horario.Dia');
        }

        $horario = $horario->filter(function ($value, $key) use ($CargaCursoPractica) {
            return !in_array($value->Dia, $CargaCursoPractica->toArray());
        });

        return $horario;
    }

    public function api()
    {
        $alumnos = Lugar::all();
        return response($alumnos, 200);
    }


    public function test2()
    {
        $resoluciones = Resolucion::where('alumnos', '!=', null)->where('motivo', 'reserva')->get();

        foreach ($resoluciones as $resolucion) {
            $alumnos = json_decode($resolucion->alumnos);
            foreach ($alumnos as $alumno) {
                DB::connection('sqlsrv')->table('sga.resoluciones')->insert([
                    'numero_resolucion' => $resolucion->numero_resolucion,
                    'fecha_resolucion' => $resolucion->fecha_resolucion,
                    'alumno_id' => $alumno,
                    'motivo' => $resolucion->motivo,
                    'created_at' => $resolucion->created_at,
                    'semestre' => $resolucion->semestre,
                    'descripcion' => $resolucion->descripcion
                ]);
            }
        }
    }
}

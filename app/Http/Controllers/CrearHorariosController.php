<?php

namespace App\Http\Controllers;

use App\CargaLectivaSimulacion;
use App\Escuela;
use App\Horario;
use App\Models\Maestros\AmbienteSemestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Config;

class CrearHorariosController extends Controller
{
    use AsignaVariables;

    //
    public function index()
    {
        $semestre = $this->inicializarSemestre(request());
        //$escuelas=Escuela::get();
        $esc = $this->asignarVariable('escuela', '01', request());
        $escuelas = collect([$esc]);

        /*
         * Horarios Laboratorios
         */

        /*$cursos = collect(DB::connection('sqlsrv')->select('Exec Hr_Docentes_Curso ?,?,?', [$semestre, '01', '1']));


        $this->programarCurso($cursos,$semestre);
*/
        /*
         * CURSOS GENERAL POR ESCUELA
         */
        $handle = DB::connection('sqlsrv')->getPdo();
        $handle->exec('SET QUOTED_IDENTIFIER ON');
        $handle->exec('SET ANSI_WARNINGS ON');
        $handle->exec('SET ANSI_PADDING ON');
        $handle->exec('SET ANSI_NULLS ON');
        $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');
        foreach ($escuelas as $escuela) {
            //$Escuela=$escuela->Escuela;
            $Escuela = $escuela;

            //$cursos = collect(DB::connection('sqlsrv')->select('Exec Hr_Docentes_Curso ?,?,?', [$semestre,$escuela->Escuela,'0']));
            $cursos = collect(DB::connection('sqlsrv')->select('EXEC Hr_Docentes_Curso ?,?,?', [$semestre, $escuela, '0']));

            dd($cursos);
            $this->programarCurso($cursos, $semestre);
        }

        return $escuelas;

    }

    private function programarCurso($cursos, $semestre)
    {
        foreach ($cursos as $curso) {

            $seProgramo = false;

            $ambientes = collect(DB::connection('sqlsrv')->select('Exec Hr_Ambientes_Curso ?,?,?,?,?,?',
                [$curso->Curso, $curso->Curricula, $curso->Escuela, $curso->TipoHora, $semestre, $curso->CantAlumnos]));

            /*
             * $distribucionDias es para obtener los dias consecutivos para los docentes tomando en cuenta sus cursos
             */

            $distribucionDias = collect(DB::connection('sqlsrv')->select('Exec kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?',
                ['01', $curso->Escuela, $curso->Curricula, $curso->Curso, $semestre, $curso->TrabajadorTeoria]));

            if ($curso->TipoHora == 'P') {
                $horasProg = $curso->HorasReales - $curso->HorasTeoria;
            } else {
                $horasProg = $curso->HorasTeoria;
            }

            /*
             * Ciclo del curso


            if ($curso->Valor % 2 != 0 && $curso->Valor < 11) {
                $turno = 'M';
            } else {
                $turno = 'T';
            }*/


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

            $horario1 = $this->obtenerDisponibilidadHorarios($curso);

            foreach ($distHoras as $horasProgramar) {

                $horario1 = $this->docenteHorarioMaxDia($curso, $horario1, $horasProgramar)->pluck('Horario');

                foreach ($distribucionDias as $distribucion) {

                    foreach ($ambientes as $ambiente) {

                        $horario2 = collect(DB::connection('sqlsrv')->select('Exec kw_horarios_obtener_disponibilidad ?,?,?,?,?,?,?,?,?,?',
                            ['01', $curso->Escuela, $curso->Curricula, $curso->Curso, $semestre, $ambiente->Ambiente, $curso->TrabajadorTeoria, $curso->Seccion, $distribucion->turno, $distribucion->dia]));

                        $interseccion = $horario2->pluck('hora')->intersect($horario1);

                        $horario2 = $horario2->whereInLoose('hora', $interseccion->toArray());

                        $grupos = $horario2->pluck('grupo')->unique();

                        foreach ($grupos as $grupo) {
                            $min = $horario2->where('grupo', $grupo)->pluck('conteo')->min();

                            $horario2->where('grupo', $grupo)->each(function ($item, $key) use ($min, $horario2, $horasProgramar) {
                                $item->conteo = $item->conteo - $min + 1;
                                if ((int)$item->conteo >= $horasProgramar) {
                                    $conteo = 0;
                                    for ($x = 0; $x < $horasProgramar; $x++) {
                                        $conteo = $item->alumnosCruce + $horario2->get($key + $x)->alumnosCruce;
                                    }
                                    $item->alumnosCruce = $conteo;
                                }
                            });

                        }

                        $horario2 = $horario2->sortBy('alumnosCruce');

                        foreach ($horario2 as $programar) {
                            if ($programar->conteo >= $horasProgramar) {
                                for ($x = 0; $x < $horasProgramar; $x++) {
                                    $cargaSimulacion = new CargaLectivaSimulacion;
                                    $cargaSimulacion->Sede = '01';
                                    $cargaSimulacion->Escuela = $curso->Escuela;
                                    $cargaSimulacion->Curricula = $curso->Curricula;
                                    $cargaSimulacion->Curso = $curso->Curso;
                                    $cargaSimulacion->Semestre = $semestre;
                                    $cargaSimulacion->Seccion = $curso->Seccion;
                                    $cargaSimulacion->Grupo = $curso->Grupo == 0 ? '1' : $curso->Grupo;
                                    $cargaSimulacion->TipoHora = $curso->TipoHora;
                                    $cargaSimulacion->Ambiente = $ambiente->Ambiente;
                                    $cargaSimulacion->Horario = $programar->hora + $x;
                                    $cargaSimulacion->Tipito = 'N';
                                    $cargaSimulacion->Ingreso = '';
                                    $cargaSimulacion->Trabajador = $curso->TrabajadorTeoria;
                                    $cargaSimulacion->modificable = '1';
                                    $cargaSimulacion->autogenerado = '1';

                                    $seProgramo = true;
                                    $cargaSimulacion->save();
                                }
                                if ($seProgramo) break;
                            }
                        }
                        if ($seProgramo) break;
                    }
                    if ($seProgramo) break;
                }
                if (!$seProgramo) dd('error no se encontro horario');
            }
        }
    }

    private function obtenerDisponibilidadHorarios($curso)
    {
        $horario = Horario::get();
        $administrativo = ['05', '06', '07', '08', '09', '10'];

        /*
         * Es administrativo
         */

        if (in_array($curso->CargoAdministrativo, $administrativo)) {
            $horario = Horario::whereNotBetween('HoraIni', ['1900-01-01 10:00:00.000', '1900-01-01 15:00:00.000'])->get();
        }

        /*
         * Filtrar dias ocupados por el curso con un grupo de teoria del mismo curso
         */

        $CargaCursoTeoria = CargaLectivaSimulacion::where('Hr_CargaLectivaSimulacion.Curso', $curso->Curso)->where('Hr_CargaLectivaSimulacion.Curricula', $curso->Curricula)->where('Hr_CargaLectivaSimulacion.Escuela', $curso->Escuela)->
        where('Hr_CargaLectivaSimulacion.Seccion', $curso->Seccion)->where('Hr_CargaLectivaSimulacion.TipoHora', 'T')->where('Hr_CargaLectivaSimulacion.Semestre', $curso->Semestre)
            ->join('Horario', 'Horario.Horario', '=', 'Hr_CargaLectivaSimulacion.Horario')->pluck('Horario.Dia');

        $horario = $horario->filter(function ($value, $key) use ($CargaCursoTeoria) {
            return !in_array($value->Dia, $CargaCursoTeoria->toArray());
        });

        /*
         * Bloqueo por el mismo curso (practica)
         */
        if ($curso->Grupo == 0) {
            $CargaCursoPractica = CargaLectivaSimulacion::where('Hr_CargaLectivaSimulacion.Curso', $curso->Curso)->where('Hr_CargaLectivaSimulacion.Curricula', $curso->Curricula)->where('Hr_CargaLectivaSimulacion.Escuela', $curso->Escuela)->
            where('Hr_CargaLectivaSimulacion.Seccion', $curso->Seccion)->where('Hr_CargaLectivaSimulacion.TipoHora', 'P')->where('Hr_CargaLectivaSimulacion.Semestre', $curso->Semestre)
                ->join('Horario', 'Horario.Horario', '=', 'Hr_CargaLectivaSimulacion.Horario')->pluck('Horario.Dia');
        } else {
            $CargaCursoPractica = CargaLectivaSimulacion::where('Hr_CargaLectivaSimulacion.Curso', $curso->Curso)->where('Hr_CargaLectivaSimulacion.Curricula', $curso->Curricula)->where('Hr_CargaLectivaSimulacion.Escuela', $curso->Escuela)->
            where('Hr_CargaLectivaSimulacion.Seccion', $curso->Seccion)->where('Hr_CargaLectivaSimulacion.TipoHora', 'P')->where('Hr_CargaLectivaSimulacion.Semestre', $curso->Semestre)->where('Hr_CargaLectivaSimulacion.Grupo', $curso->Grupo)
                ->join('Horario', 'Horario.Horario', '=', 'Hr_CargaLectivaSimulacion.Horario')->pluck('Horario.Dia');
        }

        $horario = $horario->filter(function ($value, $key) use ($CargaCursoPractica) {
            return !in_array($value->Dia, $CargaCursoPractica->toArray());
        });


        /*
         * nombrados que los miercoles no clases de 4-8
         */

        if ($curso->Condicion == 01) {
            $eliminar = [40, 41, 42, 43];
            $horario = $horario->filter(function ($value, $key) use ($eliminar) {
                return !in_array($value->Dia, $eliminar);
            });
        }

        return $horario;
    }

    private function docenteHorarioMaxDia($curso, $horario, $horasProgramar)
    {
        /*
         * 5 horas Nombrado y 6 Horas contratado
         * 01=nombrado , 02=Contratado
         */

        if ($curso->Condicion == 01) {
            $maxHorasDia = 5;
        } else {
            $maxHorasDia = 6;
        }

        $horasDocenteDia = CargaLectivaSimulacion::select('Dia', DB::raw('COUNT(Horario.Dia) as conteo'))->where('Hr_CargaLectivaSimulacion.Trabajador', $curso->TrabajadorTeoria)->where('Hr_CargaLectivaSimulacion.Semestre', $curso->Semestre)
            ->join('Horario', 'Horario.Horario', '=', 'Hr_CargaLectivaSimulacion.Horario')->groupBy('Dia')->get();

        foreach ($horasDocenteDia as $horaDia) {
            $horasPorDia = $horasProgramar + $horaDia->conteo;
            if ($horasPorDia > $maxHorasDia) {
                $horario = $horario->filter(function ($value, $key) use ($horaDia) {
                    return !in_array($value->Dia, [$horaDia->Dia]);
                });
            }
        }

        return $horario;

    }

}

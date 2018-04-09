<?php

namespace App\Http\Controllers;

use App\CargaLectiva;
use App\Escuela;
use App\Horario;
use App\Models\Maestros\AmbienteSemestre;
use App\Retroalimentacion;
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
        $escuela = $this->asignarVariable('escuela', '08', request());
        $cursos = collect(DB::connection('sqlsrv')->select('Exec Hr_Docentes_Curso ?,?,?', [$semestre, $escuela, '0']));
        $cursos->map(function ($curso) {
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->NombreCompleto = utf8_encode($curso->NombreCompleto);
            $curso->estado = false;
            return $curso;
        });
        $ciclos = $cursos->groupBy('Valor');
        return view('app.chorario.index', compact('ciclos', 'semestre'));
    }

    public function store(Request $request)
    {
        set_time_limit(0);

        $curso = (object)$request->get('curso');
        $semestre = $this->inicializarSemestre($request);
        $programado = $this->programarCurso($curso, $semestre);

        return $programado ? 1 : 0;
    }


    private function programarCurso($curso, $semestre)
    {

        $seProgramo = false;

        $ambientes = collect(DB::connection('sqlsrv')->select('Exec Hr_Ambientes_Curso ?,?,?,?,?,?',
            [$curso->Curso, $curso->Curricula, $curso->Escuela, $curso->TipoHora, $semestre, $curso->CantAlumnos]));

        $cantidadHorasProg = CargaLectiva::where('Escuela', $curso->Escuela)->where('Curricula', $curso->Curricula)
            ->where('Curso', $curso->Curso)->where('Semestre', $semestre)->where('Seccion', $curso->Seccion)
            ->where('Grupo', $curso->Grupo)->where('TipoHora', $curso->TipoHora)->count();

        /*
         * $distribucionDias es para obtener los dias consecutivos para los docentes tomando en cuenta sus cursos
         */

        /*$distribucionDias = collect(DB::connection('sqlsrv')->select('Exec kw_genera_horarios_dias_obten_distribucion ?,?,?,?,?,?',
            ['01', $curso->Escuela, $curso->Curricula, $curso->Curso, $semestre, $curso->TrabajadorTeoria]));*/

        /*
             * Ciclo del curso
        */

        if ($curso->Valor % 2 != 0 && $curso->Valor < 11) {
            $turno = 'M';
        } else {
            $turno = 'T';
        }

        $distribucionDias = collect(DB::connection('sqlsrv')->select('Exec Hr_DistribucionHoras ?,?,?,?',
            ['01', $curso->Escuela, $semestre, $turno]));

        if ($curso->TipoHora == 'P') {
            $horasProg = $curso->HorasReales - $curso->HorasTeoria;
        } else {
            $horasProg = $curso->HorasTeoria;
        }

        $horasProg = $horasProg - $cantidadHorasProg;

        if ($horasProg > 0) {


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

                        $horario2 = collect(DB::connection('sqlsrv')->select('Exec kw_horarios_obtener_disponibilidad ?,?,?,?,?,?,?,?,?,?,?,?',
                            ['01', $curso->Escuela, $curso->Curricula, $curso->Curso, $semestre, $ambiente->Ambiente, $curso->TrabajadorTeoria,
                                $curso->Seccion, $distribucion->turno, $distribucion->dia, $curso->TipoHora, $horasProgramar]));
                        $horarioProbar = $horario2->first();
                        if (isset($horarioProbar)) {

                            $interseccion = $horario2->pluck('hora')->intersect($horario1);

                                $horario2 = $horario2->whereInLoose('hora', $interseccion->toArray());

                                $keys = $horario2->keys();
                                $grupo = 0;

                                foreach ($keys as $key) {
                                    $ExisteHorario = $horario2->get($key + 1);
                                    $horario2->get($key)->grupo = $grupo;
                                    if (!isset($ExisteHorario)) {
                                        $grupo++;
                                    }
                                }

                                $grupos = $horario2->pluck('grupo')->unique();

                                foreach ($grupos as $grupo) {
                                    $min = $horario2->where('grupo', $grupo)->pluck('conteo')->min();

                                    $horario2->where('grupo', $grupo)->each(function ($item, $key) use ($min) {
                                        $item->conteo = $item->conteo - $min + 1;
                                    });

                                }

                                $horario2 = $horario2->sortBy('alumnosCruce');

                                /*de mañana empiece a horas impares empiece horas pares*/
                                //$distribucion->turno = 'M';
                                if ($distribucion->turno == 'T') {
                                    $horario2->each(function ($item, $key) use ($horario2) {
                                        $HoraPar = $item->hora - $item->dia_numero;
                                        if (!($HoraPar % 2 == 0)) {
                                            $horario2->forget($key);
                                        }
                                    });
                                } else {
                                    $horario2->each(function ($item, $key) use ($horario2) {
                                        $HoraPar = $item->hora - $item->dia_numero;
                                        if (($HoraPar % 2 == 0)) {
                                            $horario2->forget($key);
                                        }
                                    });
                                }

                                /*
                                 * Localidad del ambiente
                                 */


                                foreach ($horario2 as $programar) {
                                    if ($programar->conteo >= $horasProgramar) {
                                        for ($x = 0; $x < $horasProgramar; $x++) {
                                            $cargaSimulacion = new CargaLectiva;
                                            $cargaSimulacion->Sede = '01';
                                            $cargaSimulacion->Escuela = $curso->Escuela;
                                            $cargaSimulacion->Curricula = $curso->Curricula;
                                            $cargaSimulacion->Curso = $curso->Curso;
                                            $cargaSimulacion->Semestre = $semestre;
                                            $cargaSimulacion->Seccion = $curso->Seccion;
                                            $cargaSimulacion->Grupo = $curso->Grupo;            // == 0 ? '1' : $curso->Grupo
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
                            }
                        if ($seProgramo) break;
                    }
                    if ($seProgramo) break;
                }
                if (!$seProgramo) {
                    $retroalimentacion = new Retroalimentacion;
                    $retroalimentacion->Curso = $curso->Curso;
                    $retroalimentacion->Escuela = $curso->Escuela;
                    $retroalimentacion->Curricula = $curso->Curricula;
                    $retroalimentacion->TipoHora = $curso->TipoHora;
                    $retroalimentacion->HorasSinProgramar = $horasProgramar;
                    $retroalimentacion->Seccion = $curso->Seccion;
                    $retroalimentacion->Grupo = $curso->Grupo;
                    $retroalimentacion->Semestre = $semestre;
                    $retroalimentacion->save();
                }
            }
        }
    }

    private function obtenerDisponibilidadHorarios($curso)
    {
        $horario = Horario::get();
        $administrativo = ['05', '07', '08', '09', '10'];
        $posgrado = ['06'];

        /*
         * Es administrativo
         */

        if (in_array($curso->CargoAdministrativo, $administrativo)) {
            $horario = Horario::whereNotBetween('HoraIni', ['1900-01-01 10:00:00.000', '1900-01-01 15:00:00.000'])->get();
        }
        if (in_array($curso->CargoAdministrativo, $posgrado)) {
            $horario = Horario::whereIn('HoraIni', ['1900-01-01 07:00:00.000', '1900-01-01 08:00:00.000', '1900-01-01 09:00:00.000', '1900-01-01 14:00:00.000', '1900-01-01 15:00:00.000'])->get();
        }

        /*
         * Filtrar dias ocupados por el curso con un grupo de teoria del mismo curso
         */

        $CargaCursoTeoria = CargaLectiva::where('CargaLectivaZet.Curso', $curso->Curso)->where('CargaLectivaZet.Curricula', $curso->Curricula)->where('CargaLectivaZet.Escuela', $curso->Escuela)->
        where('CargaLectivaZet.Seccion', $curso->Seccion)->where('CargaLectivaZet.TipoHora', 'T')->where('CargaLectivaZet.Semestre', $curso->Semestre)
            ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->pluck('Horario.Dia');

        $horario = $horario->filter(function ($value, $key) use ($CargaCursoTeoria) {
            return !in_array($value->Dia, $CargaCursoTeoria->toArray());
        });

        /*
         * Bloqueo por el mismo curso (practica)
         */

        if ($curso->TipoHora == 'T') {
            $CargaCursoPractica = CargaLectiva::where('CargaLectivaZet.Curso', $curso->Curso)->where('CargaLectivaZet.Curricula', $curso->Curricula)->where('CargaLectivaZet.Escuela', $curso->Escuela)->
            where('CargaLectivaZet.Seccion', $curso->Seccion)->where('CargaLectivaZet.TipoHora', 'P')->where('CargaLectivaZet.Semestre', $curso->Semestre)
                ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->pluck('Horario.Dia');
        } else {
            $CargaCursoPractica = CargaLectiva::where('CargaLectivaZet.Curso', $curso->Curso)->where('CargaLectivaZet.Curricula', $curso->Curricula)->where('CargaLectivaZet.Escuela', $curso->Escuela)->
            where('CargaLectivaZet.Seccion', $curso->Seccion)->where('CargaLectivaZet.TipoHora', 'P')->where('CargaLectivaZet.Semestre', $curso->Semestre)->where('CargaLectivaZet.Grupo', $curso->Grupo)
                ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->pluck('Horario.Dia');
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

        $horasDocenteDia = CargaLectiva::select('Dia', DB::raw('COUNT(Horario.Dia) as conteo'))->where('CargaLectivaZet.Trabajador', $curso->TrabajadorTeoria)->where('CargaLectivaZet.Semestre', $curso->Semestre)
            ->join('Horario', 'Horario.Horario', '=', 'CargaLectivaZet.Horario')->groupBy('Dia')->get();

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

@extends('print.layout')

@section('title', 'Carga y Horario Semanal - ' . ($docenteId ?? '01') . ' - ' . $semestre->Semestre)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h1>Carga y Horario Semanal
                    <small>{{$semestre->Semestre}}</small>
                </h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Docente Categoría A
                    <small>{{$docenteId ?? '01'}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Departamento Académico: </strong>{{$departamento ?? ''}}
                </p>
            </div>
        </div>
        <hr>

        {{-- Tabla de Carga Académica --}}
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-condensed table-bordered" style="border-color: #7f7f7f;">
                    <thead>
                        <tr>
                            <th colspan="11" style="border-color: #7f7f7f; text-align: center;">
                                Carga académica <span class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{$semestre->Semestre}}</span>
                            </th>
                        </tr>
                        <tr>
                            <th width="3%" style="border-color: #7f7f7f;">N°</th>
                            <th width="5%" style="border-color: #7f7f7f;"></th>
                            <th style="border-color: #7f7f7f;">Cursos</th>
                            <th width="5%" style="border-color: #7f7f7f;">Cred.</th>
                            <th width="5%" style="border-color: #7f7f7f;">Ciclo</th>
                            <th style="border-color: #7f7f7f;">Escuela</th>
                            <th width="5%" style="border-color: #7f7f7f;">Sec.</th>
                            <th width="4%" style="border-color: #7f7f7f;">Grup.</th>
                            <th width="4%" style="border-color: #7f7f7f;">HT</th>
                            <th width="6%" style="border-color: #7f7f7f;">HP</th>
                            <th width="4%" style="border-color: #7f7f7f;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $x = 0; ?>
                        @foreach($cargas as $curso)
                            @foreach($curso->cursos as $key=>$hora)
                                <tr>
                                    @if($key == 0)
                                        <td style="border-color: #7f7f7f;">0{{$curso->color}}</td>
                                        <td style="background:{{$curso->codigo_color}}; border-color: #7f7f7f;"></td>
                                        <td style="border-color: #7f7f7f;">{{encode($hora->nombre)}}</td>
                                        <td class="text-center" style="border-color: #7f7f7f;">{{$hora->numerocreditos}}</td>
                                        <td class="text-center" style="border-color: #7f7f7f;">{{$hora->ciclo?:'--'}}</td>
                                        <td style="border-color: #7f7f7f;">{{encode($hora->escuelita) }}</td>
                                    @else
                                        <td colspan="6" style="border-color: #7f7f7f;"></td>
                                    @endif
                                    <td class="text-center" style="border-color: #7f7f7f;">{{$hora->seccion?:'--'}}</td>
                                    <td class="text-center" style="border-color: #7f7f7f;">{{$hora->grupo?:'--'}}</td>
                                    <td class="text-center" style="border-color: #7f7f7f;">{{$hora->horasteoria?:'--'}}</td>
                                    <td class="text-center" style="white-space: nowrap; border-color: #7f7f7f;">{{$hora->horaspractica?:'--'}} @if($hora->horasreales) ({{$hora->horasreales}}) @endif</td>
                                    <td class="text-center" style="border-color: #7f7f7f;">{{($hora->horasteoria?:0) + ($hora->horasreales?:0)}}</td>
                                </tr>
                            @endforeach
                            <?php $x = $x + $curso->cursos->sum('horasteoria') + $curso->cursos->sum('horasreales'); ?>
                        @endforeach
                        <tr>
                            <td colspan="10" class="text-right text-bold" style="border-color: #7f7f7f;">Total de horas asignadas:</td>
                            <td class="text-center" style="border-color: #7f7f7f;"><strong>{{$x}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Horarios por semana --}}
        @for($semana = 1; $semana <= 4; $semana++)
            <div style="page-break-inside: avoid; margin-top: 30px;">
                <h2 class="text-center" style="margin-bottom: 15px; background-color: #f0f0f0; padding: 10px;">SEMANA {{ $semana }}</h2>
                
                <table class="table table-bordered table-condensed" style="border-color: #7f7f7f; font-size: 12px;">
                    <thead>
                        <tr>
                            <th class="text-center" style="border-color: #7f7f7f; width:100px"><b>Hora</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Lunes</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Martes</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Miércoles</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Jueves</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Viernes</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Sábado</b></th>
                            <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Domingo</b></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $horas = ['7am-8am', '8am-9am', '9am-10am', '10am-11am', '11am-12m', '12m-1pm', '1pm-2pm', '2pm-3pm', '3pm-4pm', '4pm-5pm', '5pm-6pm', '6pm-7pm', '7pm-8pm', '8pm-9pm'];
                            $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                            $diasLower = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
                            
                            // Mapeo de colores por curso usando los colores específicos proporcionados
                            $coloresCursos = [
                                'Embriología y Genética' => '#FFFF99',
                                'Fisiopatología Humana' => '#CCFFFF',
                                'HISTOLOGÍA HUMANA' => '#0099FF',
                                'Anatomía Humana' => '#CC99FF',
                                'Histología Humana' => '#FF99FF',
                                'Integración Básica' => '#66CC99',
                                'Inglés Médico II' => '#FF3366',
                            ];
                            
                            // Función para obtener color por nombre de curso
                            $obtenerColor = function($nombreCurso) use ($coloresCursos, $cargas) {
                                // Primero buscar en el mapeo directo
                                foreach ($coloresCursos as $curso => $color) {
                                    if (stripos($nombreCurso, $curso) !== false) {
                                        return $color;
                                    }
                                }
                                
                                // Si no se encuentra, buscar en las cargas para usar el mismo color
                                foreach ($cargas as $carga) {
                                    foreach ($carga->cursos as $curso) {
                                        if (stripos($nombreCurso, $curso->nombre) !== false) {
                                            return $carga->codigo_color;
                                        }
                                    }
                                }
                                
                                return '#FFFFFF';
                            };
                            
                            // Obtener datos de la semana actual
                            $datosSemana = isset($datosSemanales[$semana]) ? $datosSemanales[$semana] : [];
                            
                            // Crear matriz de horarios con colores
                            $matrizHorarios = [];
                            foreach ($horas as $hora) {
                                $matrizHorarios[$hora] = [];
                                foreach ($diasLower as $dia) {
                                    $matrizHorarios[$hora][$dia] = ['contenido' => '', 'color' => '#FFFFFF', 'rowspan' => 1, 'skip' => false];
                                }
                            }
                            
                            // Función para normalizar día
                            $normalizarDia = function($dia) {
                                $diaLower = strtolower($dia);
                                return str_replace(
                                    ['á', 'é', 'í', 'ó', 'ú', 'ñ'],
                                    ['a', 'e', 'i', 'o', 'u', 'n'],
                                    $diaLower
                                );
                            };
                            
                            // Función para normalizar hora (12m -> 12pm)
                            $normalizarHora = function($hora) {
                                return str_replace('12m', '12pm', $hora);
                            };
                            
                            // Llenar matriz con datos semanales
                            foreach ($datosSemana as $dato) {
                                $horaOriginal = trim($dato['hora']);
                                $horaOriginal = $normalizarHora($horaOriginal); // Normalizar 12m a 12pm
                                $diaOriginal = trim($dato['dia']);
                                $diaNormalizado = $normalizarDia($diaOriginal);
                                
                                $colorCurso = $obtenerColor($dato['curso']);
                                $contenido = $dato['curso'] . ' (' . $dato['aula'] . ')';
                                
                                // Extraer rango de horas (ej: "8am-10am" -> inicio: "8am", fin: "10am")
                                if (preg_match('/(\d+[ap]m)-(\d+[ap]m)/', $horaOriginal, $matches)) {
                                    $horaInicio = $matches[1];
                                    $horaFin = $matches[2];
                                    
                                    $llenarRango = false;
                                    $primeraHora = null;
                                    $conteoHoras = 0;
                                    
                                    foreach ($horas as $hora) {
                                        // Extraer hora de inicio del slot (ej: "8am-9am" -> "8am")
                                        $horaSlotInicio = preg_replace('/-\d+[ap]m.*$/', '', $hora);
                                        
                                        // Si la hora de inicio del slot coincide con la hora de inicio del rango, empezar a llenar
                                        if ($horaSlotInicio === $horaInicio) {
                                            $llenarRango = true;
                                            $primeraHora = $hora;
                                        }
                                        
                                        // Si estamos en el rango, llenar esta celda
                                        if ($llenarRango) {
                                            if (isset($matrizHorarios[$hora][$diaNormalizado])) {
                                                if (empty($matrizHorarios[$hora][$diaNormalizado]['contenido'])) {
                                                    $matrizHorarios[$hora][$diaNormalizado] = [
                                                        'contenido' => $contenido,
                                                        'color' => $colorCurso,
                                                        'rowspan' => 0,
                                                        'skip' => false
                                                    ];
                                                    $conteoHoras++;
                                                }
                                            }
                                            
                                            // Extraer hora de fin del slot (ej: "8am-9am" -> "9am")
                                            $horaSlotFin = preg_replace('/^\d+[ap]m-/', '', $hora);
                                            
                                            // Si la hora de fin del slot coincide con la hora de fin del rango, terminar
                                            if ($horaSlotFin === $horaFin) {
                                                break;
                                            }
                                        }
                                    }
                                    
                                    // Configurar rowspan en la primera celda
                                    if ($primeraHora && $conteoHoras > 1) {
                                        $matrizHorarios[$primeraHora][$diaNormalizado]['rowspan'] = $conteoHoras;
                                        
                                        // Marcar las demás celdas para que se salteen
                                        $llenarRango = false;
                                        foreach ($horas as $hora) {
                                            $horaSlotInicio = preg_replace('/-\d+[ap]m.*$/', '', $hora);
                                            
                                            if ($horaSlotInicio === $horaInicio) {
                                                $llenarRango = true;
                                                continue; // Saltar la primera
                                            }
                                            
                                            if ($llenarRango && $hora !== $primeraHora) {
                                                if (isset($matrizHorarios[$hora][$diaNormalizado])) {
                                                    $matrizHorarios[$hora][$diaNormalizado]['skip'] = true;
                                                }
                                                
                                                $horaSlotFin = preg_replace('/^\d+[ap]m-/', '', $hora);
                                                if ($horaSlotFin === $horaFin) {
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    // Si no es un rango, buscar coincidencia exacta o parcial
                                    foreach ($horas as $hora) {
                                        if ($hora === $horaOriginal || 
                                            strpos($hora, substr($horaOriginal, 0, 4)) === 0 ||
                                            strpos($horaOriginal, substr($hora, 0, 4)) === 0) {
                                            if (isset($matrizHorarios[$hora][$diaNormalizado])) {
                                                if (empty($matrizHorarios[$hora][$diaNormalizado]['contenido'])) {
                                                    $matrizHorarios[$hora][$diaNormalizado] = [
                                                        'contenido' => $contenido,
                                                        'color' => $colorCurso,
                                                        'rowspan' => 1,
                                                        'skip' => false
                                                    ];
                                                }
                                            }
                                            break;
                                        }
                                    }
                                }
                            }
                        @endphp
                        
                        @foreach($horas as $hora)
                            <tr style="height:20px">
                                <td width="12.5%" class="text-center" style="border-color: #7f7f7f;">{{ $hora }}</td>
                                @foreach($diasLower as $dia)
                                    @php
                                        $celda = $matrizHorarios[$hora][$dia] ?? ['contenido' => '', 'color' => '#FFFFFF', 'rowspan' => 1, 'skip' => false];
                                        $contenido = $celda['contenido'];
                                        $color = $celda['color'];
                                        $rowspan = $celda['rowspan'] ?? 1;
                                        $skip = $celda['skip'] ?? false;
                                    @endphp
                                    @if(!$skip)
                                        <td width="12.5%" class="text-center" 
                                            @if($rowspan > 1) rowspan="{{ $rowspan }}" @endif
                                            style="background: {{ $color }}; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">
                                            {{ $contenido }}
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endfor
    </div>
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
        .table {
            margin-bottom: 30px;
        }
        .text-bold {
            font-weight: bold;
        }
    </style>
@endsection


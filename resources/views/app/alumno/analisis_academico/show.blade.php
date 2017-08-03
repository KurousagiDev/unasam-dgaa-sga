<!DOCTYPE html>
<html>
<head>
    {{-- <link href="css/bootstrap.min.css" rel="stylesheet"> --}}
    <title>{{$alumno->NombreCompleto . ' - Análisis Académico del Estudiante'}}</title>
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.css');?>
    </style>
    <style>
        @media print {
            table {
                page-break-inside: avoid;
                page-break-after: auto
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto
            }

            th {
                page-break-inside: avoid;
                page-break-after: auto
            }

            td {
                page-break-inside: avoid;
                page-break-after: auto
            }

            thead {
                display: table-header-group
            }

            tfoot {
                display: table-footer-group
            }
        }

        thead {
            display: table-header-group
        }

        tfoot {
            display: table-row-group
        }

        tr {
            page-break-inside: avoid
        }
    </style>
</head>
<body style="font-size: 8px">
<div class="container" style="color: #0a0b0e">
    <div class="row">
        <div class="col-xs-12">
            <h5 class="text-center">
                <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}" width="50px" height="50px" alt="Unasam"
                     style="float: left;">
                UNIVERSIDAD NACIONAL "SANTIAGO ANTÚNEZ DE MAYOLO" <br>
                Una Nueva Universidad Para el Desarrollo
                <br>
                <b>Vicerrectorado Académico</b>
                <br>
                <?php
                $ciclo = 'I     ';
                $contador = 0;
                $total = 0;
                $totalCreditos = 0;
                $totalCreditosSemestre = 0;
                $totalCredObligatorios = 0;
                $totalCredElectivos = 0;
                $totalCredObligatoriosAprob = 0;
                $totalCredElectivosAprob = 0;
                $promedioSemestreAnterior = 0;
                $promedioAcumulado = 0;
                ?>
                @foreach($cursos as $curso)
                    {{--!Quitar PHP--}}
                    <?php
                    $contador++;
                    if ($curso->promedio >= 11) {
                        if ($curso->tipocurso != 'O')
                            $totalCredElectivosAprob += $curso->numerocreditos;
                        else
                            $totalCredObligatoriosAprob += $curso->numerocreditos;
                    }
                    if ($contador == 1) {
                        $ciclo = $curso->ciclo;
                        $totalCredObligatorios = $curso->creditosobligatoriosx;
                        $totalCredElectivos = $curso->creditoselectivosx;
                        $promedioSemestreAnterior = $curso->promediosemestreanterior;
                        $promedioAcumulado = $curso->promediogeneral;
                    } ?>
                @endforeach
            </h5>
        </div>
    </div>
    <div class="row">
        <h3 class="text-center">Ficha de Análisis Académico del Estudiante </h3>
    </div>
    <div class="row" style="font-size: 9px">
        <div class="col-xs-8">
            <p><span class="text-bold">Escuela: </span>{{$alumno->escuela->nombre}}</p>
        </div>
        <div class="col-xs-4  pull-right">
            <p class="text-right"><span class="text-bold">Fecha: </span>{{Carbon::now()}}</p>
        </div>
    </div>
    <hr>
    <div class="row">
        <h4>DATOS GENERALES</h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Apellidos y nombres: </span>{{$alumno->NombreCompleto}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Email: </span>{{$alumno->Email}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Celular: </span>{{$alumno->Celular}} - {{$alumno->Telefono}} </p>
        </div>
    </div>
    <div class="row">
        <h4>ANÁLISIS DE PERMANENCIA</h4>
    </div>
    <div class="row">
        <div class="col-xs-3">
            <p><span class="text-bold">Primera Matrícula: </span>{{$datos->minimo}}</p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Última Matrícula: </span>{{$datos->maximo}}</p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Permanencia en semestres: </span>{{$datos->total_semestres}}</p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Permanencia en años: </span>{{$datos->total_anios}}</p>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p>
                <span class="text-bold">Tiempo de permanencia esperada (semestres): </span>{{$alumno->escuela->duracion_semestres}}
            </p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Tiempo de permanencia real (semestres): </span>{{$datos->total_semestres}}</p>
        </div>
        <div class="col-xs-4">
            <p>
                <span class="text-bold">Tasa de permanencia: </span>{{$alumno->escuela?$datos->total_semestres*100/$alumno->escuela->duracion_semestres:'--'}}
                %</p>
        </div>
    </div>
    <div class="row">
        <h4>ANÁLISIS DE RENDIMIENTO</h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p>
                <span class="text-bold">Número de cursos desaprobados en su currícula actual: </span>{{$datos->cursos_desaprobados}}
            </p>
        </div>
        <div class="col-xs-4">
            <p>
                <span class="text-bold">Número de cursos desaprobados a lo largo de su carrera: </span>{{$datos->cursos_desaprobados_total}}
            </p>
        </div>
        <div class="col-xs-4">
            <p>
                <span class="text-bold">Número de veces totales que ha desaprobado: </span>{{$cursos_curricula_anterior->sum('Veces') + $cursos_curricula_nueva->sum('Veces')}}
            </p>
        </div>
    </div>
    <div class="row">
        <h5>Avance de su
            carrera: {{$avance = 100*($totalCredObligatoriosAprob+$totalCredElectivosAprob)/($totalCredObligatorios+$totalCredElectivos)}}
            %</h5>
    </div>
    <div class="row">
        <div class="col-xs-3">
            Créditos Obligatorios Aprobados: {{$totalCredObligatoriosAprob}}
        </div>
        <div class="col-xs-3">
            Créditos Electivos Aprobados: {{$totalCredElectivosAprob}}
        </div>
        <div class="col-xs-3">
            Créditos Obligatorios Totales: {{$totalCredObligatorios}}
        </div>

    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="progress progress-xs">
                <div style="{{'width:'. $avance}}%"
                     class="progress-bar progress-bar-success active">
                    {{$avance}}%
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-3">
            Porcentaje de
            Eficiencia: {{$eficiencia = (100*($totalCredObligatoriosAprob+$totalCredElectivosAprob)/($totalCredObligatorios+$totalCredElectivos))*100/($datos->total_semestres*100/$alumno->escuela->duracion_semestres)}}
            %
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="progress progress-xs">
                <div style="{{'width:'. $eficiencia}}%"
                     class="progress-bar progress-bar-danger active">
                    {{$eficiencia}}%
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-3">
            <p>
                <span class="text-bold">Ciclo Académico Actual:
                </span>{{$cursos_desaprobados->whereLoose('condicion', '[P]')->whereLoose('TipoCurso','O')->first()?$cursos_desaprobados->whereLoose('condicion', '[P]')->whereLoose('TipoCurso','O')->first()->ciclo:'Terminado'}}(O)
               , {{$cursos_desaprobados->whereLoose('condicion', '[P]')->whereLoose('TipoCurso','E')->first()?$cursos_desaprobados->whereLoose('condicion', '[P]')->whereLoose('TipoCurso','E')->first()->ciclo:'--'}}(E)

            </p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Total de cursos: </span>{{$cursos->count()}}</p>
        </div>
        <div class="col-xs-3">
            <p>
                <span class="text-bold">Créditos aprobados: </span>{{$totalCredObligatoriosAprob + $totalCredElectivosAprob}}
            </p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Promedio ponderado acumulado: </span>{{$promedio}}</p>
        </div>
    </div>
    <div class="row">
        <h4>ANÁLISIS DE COSTOS</h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Costo por estudiante por año: </span>S/4090</p>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p class="text-success">
                <span class="text-bold">Costo normal por formación profesional <br> ({{$alumno->escuela->duracion_anios}} años): </span>S/{{4090 * $alumno->escuela->duracion_anios}}
            </p>
        </div>
        <div class="col-xs-4">
            <p class="text-warning">
                <span class="text-bold">Excedente del costo por formación profesional: </span>S/{{4090 * ($datos->total_anios - $alumno->escuela->duracion_anios)}}
            </p>
        </div>
        <div class="col-xs-4">
            <p class="text-danger">
                <span class="text-bold">Costo total invertido por formación profesional: </span>S/{{4090 * $datos->total_anios}}
            </p>
        </div>
    </div>
    @if($cursos_curricula_anterior->count() > 0)
    <div class="row">
        <h4>Cursos desaprobados en una curricula anterior</h4>
    </div>

    <div class="row">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>CODIGO</th>
                <th>Cur.</th>
                <th>NOMBRE DE LA ASIGNATURA</th>
                <th>Tipo</th>
                <th>Cre.</th>
                <th>Vez</th>
            </tr>
            </thead>
            <tbody>

            {{--Quitar PHP!--}}
            @foreach($cursos_curricula_anterior as $index=>$curso)
                {{--!Quitar PHP--}}
                <tr>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Curso}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Curricula}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{utf8_encode($curso->Nombre)}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->TipoCurso}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->NumeroCreditos}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Veces}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
    <div class="row">
        <h4>Cursos desaprobados en la última curricula</h4>
    </div>
    <div class="row">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>CODIGO</th>
                <th>NOMBRE DE LA ASIGNATURA</th>
                <th>Tipo</th>
                <th>Cre.</th>
                <th>Vez</th>
            </tr>
            </thead>
            <tbody>

            {{--Quitar PHP!--}}
            @foreach($cursos_curricula_nueva as $index=>$curso)
                {{--!Quitar PHP--}}
                <tr>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Curso}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{utf8_encode($curso->Nombre)}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->TipoCurso}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->NumeroCreditos}}</td>
                    <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->Veces}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

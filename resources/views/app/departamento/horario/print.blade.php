@extends('print.layout')
@section('title', 'Carga académica - ' . $departamento->nombre)

{{--Content--}}
@section('content')
    @foreach($docentes as $key=>$docente)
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
                    <h1>Horario
                        <small>{{$semestre}}</small>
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
                    <h3>{{utf8_encode($docente->nombre)}}
                        <small>{{$docente->codigo}}</small>
                    </h3>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Departamento académico: </b>{{utf8_encode($departamento->nombre)}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Cargo: </b>{{utf8_encode($docente->cargo)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3">
                    <p><b>Condición: </b>{{utf8_encode($docente->condicion)}}</p>
                </div>
                <div class="col-xs-3">
                    <p><b>Categoría: </b>{{utf8_encode($docente->categoria)}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Dedicación: </b>{{utf8_encode($docente->dedicacion)}}</p>
                </div>
            </div>
            <hr>
            <table class="table table-bordered table-condensed">
                <tr>
                    <td style="width:15px"><b>Nro</b></td>
                    <td style="width:20px">&nbsp;&nbsp;</td>
                    <td style="width:80px;text-align:center"><b>Código</b></td>
                    <td style="width:280px"><b>Escuela</b></td>
                    <td style="width:15px"><b>Sec</b></td>
                    <td style="width:250px"><b>Curso</b></td>
                    <td style="width:15px"><b>Cre</b></td>
                    <td style="width:15px"><b>Ht</b></td>
                    <td style="width:15px"><b>Hp</b></td>
                </tr>
                <?php $color = 0; ?>
                @foreach ($docente->cabecera as $cab)
                    <?php $color = $color + 1; ?>
                    <tr>
                        <td> 0{{ $color }}</td>
                        <td style="background:{{ $cab->codigo }}"></td>
                        <td>{{ $cab->curricula }}-{{ $cab->curso }}</td>
                        <td>{{ utf8_encode($cab->nombre_escuela) }}</td>
                        <td>{{ $cab->seccion }}</td>
                        <td>{{ utf8_encode($cab->nombrecurso) }}</td>
                        <td>{{ $cab->creditos }}</td>
                        <td>{{ $cab->horasteoria }}</td>
                        <td>{{ $cab->horaspractica }}</td>
                    </tr>
                @endforeach
            </table>
            <table class="table table-bordered table-condensed">
                <tr>
                    <td style="width:100px">Hora</td>
                    <td style="width:85px">Lunes</td>
                    <td style="width:85px">Martes</td>
                    <td style="width:85px">Miércoles</td>
                    <td style="width:85px">Jueves</td>
                    <td style="width:85px">Viernes</td>
                    <td style="width:85px">Sábado</td>
                    <td style="width:85px">Domingo</td>
                </tr>
                @foreach ($docente->horarios as $cuerpo)
                    <tr style="height:20px">
                        <td width="12.5%" class="text-center"
                            style="font-size:11px; background: {{substr($cuerpo->horario,0,7)}}">{{$cuerpo->horario}}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->lunes,0,7)}}">{{substr($cuerpo->lunes,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->martes,0,7)}}">{{substr($cuerpo->martes,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->miercoles,0,7)}}">{{substr($cuerpo->miercoles,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->jueves,0,7)}}">{{substr($cuerpo->jueves,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->viernes,0,7)}}">{{substr($cuerpo->viernes,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->sabado,0,7)}}">{{substr($cuerpo->sabado,7) }}</td>
                        <td width="12.5%" class="text-center"
                            style="background: {{substr($cuerpo->domingo,0,7)}}">{{substr($cuerpo->domingo,7) }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }

        .row {
            page-break-inside: avoid !important;
        }

        .container {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection
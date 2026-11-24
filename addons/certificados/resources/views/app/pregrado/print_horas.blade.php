@extends('print.layout')
@section('content')
    <?php $firmantes = \App\CertificadoFirmante::mapa(); ?>
    <div class="container">
        <div class="row">
            <div class="col-xs-12">

            </div>
        </div>
        <div class="row" style="margin-top: 50px">
            <div class="col-xs-12 text-center">
                <h3>CERTIFICADO DE ESTUDIOS N° C{{$certificado->anio}} - {{sprintf('%04d',$numero)}}</h3>
            </div>
        </div>
        <div class="row" style="margin-top: 10px">
            <div class="col-xs-8">
                <p>La Dirección General de Asuntos Académicos CERTIFICA:</p>
                <p>Que, don (a): <b>{{$alumno->NombreCompleto}}</b>@if($con_dni ?? false) <small>DNI: {{$alumno->Dni}}</small>@endif<br>
                Alumno (a) de la facultad de: <b>{{$alumno->escuela->facultad->nombre}}</b><br>
                    Escuela profesional: <b>{{$alumno->escuela->nombre}}</b></p>
            </div>
            <div class="col-xs-4 text-right">
                <p></p>
                <p>&nbsp;</p>
                <p><b>{{$alumno->alumno}}</b></p>
                <p>Plan de estudios: <b>{{$alumno->Curricula}}</b></p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p>Ha cursado las asignaturas siguientes habiendo obtenido como promedio las notas finales que a
                    continuación se indican:</p>
            </div>
        </div>
        <div class="row" style="page-break-after: always">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" style="font-size: 11px;">
                    <thead>
                    <tr>
                        <th class="text-center">CÓDIGO</th>
                        <th>NOMBRE</th>
                        <th class="text-center">CIC</th>
                        <th class="text-center">CRE.</th>
                        <th class="text-center">HT</th>
                        <th class="text-center">HP</th>
                        <th>NOTA</th>
                        <th class="text-center">SEMESTRE</th>
                        <th>OBSERVACIONES</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cursos['primera_mitad'] as $curso)
                        <tr>
                            <td class="text-center">{{$curso->curso}}</td>
                            <td  style="width: 500px !important">{{$curso->nombre}} <small class="text-muted" style="font-size: 7px; white-space: normal  !important">{{$curso->descripcion}}</small></td>
                            <td class="text-center">{{$curso->ciclo}}</td>
                            <td class="text-center">{{$curso->numerocreditos}}</td>
                            <td class="text-center">{{$curso->horasteoria * 16}}</td>
                            <td class="text-center">{{$curso->horaspractica * 16}}</td>
                            <td>{{$curso->promedio}} ({{$curso->valor}})</td>
                            <td class="text-center">{{$curso->semestre}}</td>
                            <td>{{$curso->observacion}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row" style="/*background-color: #0b5e79;*/height: 900px !important; overflow: hidden">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" style="font-size: 11px; width: 100%">
                    <thead>
                    <tr>
                        <th class="text-center">CÓDIGO</th>
                        <th>NOMBRE</th>
                        <th class="text-center">CIC</th>
                        <th class="text-center">CRE.</th>
                        <th class="text-center">HT</th>
                        <th class="text-center">HP</th>
                        <th>NOTA</th>
                        <th class="text-center">SEMESTRE</th>
                        <th>OBSERVACIONES</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cursos['segunda_mitad'] as $curso)
                        <tr>
                            <td class="text-center">{{$curso->curso}}</td>
                            <td  style="width: 500px !important">{{$curso->nombre}} <small class="text-muted" style="font-size: 7px; white-space: normal  !important">{{$curso->descripcion}}</small></td>
                            <td class="text-center">{{$curso->ciclo}}</td>
                            <td class="text-center">{{$curso->numerocreditos}}</td>
                            <td class="text-center">{{$curso->horasteoria * 16}}</td>
                            <td class="text-center">{{$curso->horaspractica * 16}}</td>
                            <td>{{$curso->promedio}} ({{$curso->valor}})</td>
                            <td class="text-center">{{$curso->semestre}}</td>
                            <td>{{$curso->observacion}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfooter>
                        <tr>
                            <th colspan="3" class="text-right"><b>Totales</b></th>
                            <th class="text-center">{{$cursos_all->sum('numerocreditos')}}</th>
                            <th class="text-center">{{$cursos_all->sum('horasteoria')}}</th>
                            <th class="text-center">{{$cursos_all->sum('horaspractica')}}</th>
                        </tr>
                    </tfooter>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-center">
                <h5><b>FIN DEL CERTIFICADO</b></h5>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <i>Así consta en las actas de notas finales, resoluciones de convalidación o planes de estudios
                    equivalentes.</i>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-6">
                <p><b>TOTAL DE CRÉDITOS APROBADOS:</b></p>
            </div>
            <div class="col-xs-1">
                <p><b>{{$cursos_all->sum('numerocreditos')}}</b></p>
            </div>
            <div class="col-xs-5 text-right">
                {{--{{Carbon::now()->formatLocalized('%d de %B de %Y')}}--}}
                <p>Huaraz, {{ config('certificados.firmas.fecha_emision_dinamica') ? Carbon::now()->format('d/m/Y') : config('certificados.firmas.fecha_emision_estatica') }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p><b>PROMEDIO PONDERADO DE CURSOS APROBADOS:</b></p>
            </div>
            <div class="col-xs-1">
                <p><b>{{sprintf('%.2f',$cursos_all->sum('valor_con_peso')/($cursos_all->sum('numerocreditos')>0?$cursos_all->sum('numerocreditos'):1))}}</b></p>
            </div>
        </div>
        <div class="row" style="margin-top: 55px">
            <div class="col-xs-5 text-center" style="border-top: 1px solid">
                {{ $firmantes['dgaa']->nombre }}
                <br> <span class="signature-subtitle">{{ $firmantes['dgaa']->cargo }}</span>
            </div>
            <!--div class="col-xs-4 text-center" style="border-top: 1px solid">
                Ms. Erick Giovanny Flores Chacón
                <br> <span class="signature-subtitle">Jefe de la Oficina General de Gestión Académica</span>
            </div-->
            <div class="col-xs-2 text-center">
                <h4>V°B°</h4>
            </div>
            <div class="col-xs-5 text-center" style="border-top: 1px solid">
                {{ $firmantes['drca']->nombre }}
                <br> <span
                        class="signature-subtitle">{{ $firmantes['drca']->cargo }}</span>
            </div>
        </div>
        <div class="row" style="margin-top: 30px" style="vertical-align: middle">
            <!--div class="col-xs-9"  style="font-size: 10px">
                <div><b> Puede verificar la validez de este certificado en la siguiente url: </b><span
                            class="text-muted">{{config('app.url').'/certificaciones/verificar/'.$certificado->uuid}}</span>
                </div>
            </div-->
            <div class="col-xs-8 text-right" style="padding-top: 25px">
                <div class="row mar-no pad-no">
                    <div class="col-xs-6 mar-no pad-no text-nowrap">
                        <div style="padding-top: 75px; font-size: 10px; vertical-align: bottom">
                            Puede verificar la validez de este certificado en la siguiente url: </b><span
                            class="text-muted">{{config('app.url').'/certificaciones/verificar/'.$certificado->uuid}}</span>
                        </div>

                    </div>
                    <div class="col-xs-6 mar-no pad-no text-center">
                        <div style="border-top: 1px solid">
                            {{ $firmantes['sg']->nombre }}
                            <br> <span class="signature-subtitle">{{ $firmantes['sg']->cargo }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-4 pad-no mar-no text-right">
                <div style="margin-bottom: 0">{!! QrCode::errorCorrection('L')->margin(0)->size(115)->generate(config('app.url').'/certificaciones/verificar/'.$certificado->uuid) !!}</div>
            </div>
        </div>
        <div class="row" style="margin-top: 30px">
            <!--div class="col-xs-4 text-center" style="border-top: 1px solid">
                Mag. Eva Delfina Zarzosa Márquez
                <br> <span class="signature-subtitle">Secretario General</span>
            </div-->
        </div>
    </div>
@endsection
@section('css')
    <style>
        .signature-subtitle {
            font-size: 12px;
        }

        body {
            color: black;
            font-family: 'Roboto', sans;
        }

        tr, thead, tbody, table, td, th {
            border-color: black !important;
        }

        td, th {
            padding: 3px 2px 3px 2px !important;
            white-space: nowrap !important;
        }

        .container {
            padding-right: 5px !important;
            padding-left: 5px !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }
    </style>
@endsection
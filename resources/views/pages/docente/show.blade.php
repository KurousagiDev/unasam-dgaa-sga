<!DOCTYPE html>
<html>
<head>
    {{-- <link href="css/bootstrap.min.css" rel="stylesheet"> --}}
    <title>{{'Fichas de datos'}}</title>
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.css');?>
    </style>
    <style>
        @media print {
            table {
                page-break-after: auto
            }

            tr {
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
    </style>
</head>
<body style="font-size: 8px">
@foreach($docentes as $docente)
    <div class="container" style="color: #0a0b0e;page-break-after: always">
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
                </h5>
            </div>
        </div>
        <div class="row">
            <h3 class="text-center"> LEGAJO DEL DOCENTE UNIVERSITARIO</h3>
        </div>
        <div class="row" style="font-size: 9px">
            <div class="col-xs-8">
                <p>
                    <span class="text-bold">Esta información será utilizada para acciones de Licenciamiento Institucional de la UNASAM</span>
                    <br>
                    Por favor escriba con letra legible o imprenta
                </p>
            </div>
            <div class="col-xs-4  pull-right">
                <p class="text-right"><span class="text-bold">Fecha: </span>{{Carbon::now()}}</p>
            </div>
        </div>
        <hr>
        {{$seccion->nombre}}
        <div class="row">
            <table class="table table-bordered table-condensed" style="font-size: 8px">
                <tbody>
                <tr class="bg-gray-dark text-center">
                    <td colspan="12" class="text-bold">DATOS PERSONALES</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-bold">APELLIDO PATERNO</td>
                    <td colspan="8">{{$docente->apellido_paterno}}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-bold">APELLIDO MATERNO</td>
                    <td colspan="8">{{$docente->apellido_materno}}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-bold">NOMBRES</td>
                    <td colspan="8">{{$docente->nombres}}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-bold">DNI</td>
                    <td colspan="2">{{$docente->dni}}</td>
                    <td colspan="2" class="text-bold">ESTADO CIVIL</td>
                    <td colspan="2">{{$docente->estado_civil}}</td>
                    <td colspan="2" class="text-bold">FECHA DE NACIMIENTO</td>
                    <td colspan="2">{{$docente->fecha_nacimiento}}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-bold">EMAIL</td>
                    <td colspan="8">{{$docente->email}}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-bold">TELÉFONO</td>
                    <td colspan="4">{{$docente->telefono}}</td>
                    <td colspan="2" class="text-bold">CELULAR</td>
                    <td colspan="4">{{$docente->celular}}</td>
                </tr>
                <tr class="bg-gray-dark text-center">
                    <td colspan="12" class="text-bold">INFORMACIÓN DE LA UNASAM</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-bold">N° DE RESOLUCIÓN DE INGRESO</td>
                    <td colspan="4">{{$docente->num_resolucion_ingreso}}</td>
                    <td colspan="2" class="text-bold">FECHA</td>
                    <td colspan="2">{{$docente->fecha_resolucion_ingreso}}</td>
                </tr>
                <tr>
                    <td colspan="8" class="text-bold">FECHA DE INGRESO A LA LABOR DOCENTE EN LA UNASAM</td>
                    <td colspan="2" class="text-bold">FECHA</td>
                    <td colspan="2">{{$docente->fecha_ingreso_unasam}}</td>
                </tr>
                <tr class="bg-gray-dark text-center">
                    <td colspan="3">CONDICIÓN</td>
                    <td colspan="3">REGIMEN DE DEDICACIÓN</td>
                    <td colspan="3">CATEGORÍA</td>
                    <td colspan="3" style="font-size: 8px">NIVELES EN EL QUE EJERCE LA DOCENCIA</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="6">Nombrado</td>
                    <td rowspan="6"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->tipo_contrato=='Nombrado'?'X':''}}</p>
                    </td>
                    <td colspan="2" rowspan="4">Tiempo Completo</td>
                    <td rowspan="4"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->dedicacion=='Tiempo completo'?'X':''}}</p>
                    </td>
                    <td colspan="2" rowspan="3">Principal</td>
                    <td rowspan="3"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->categoria=='Principal'?'X':''}}</p>
                    </td>
                    <td colspan="2" rowspan="4">Pregrado</td>
                    <td rowspan="4"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->docencia_pregrado?'X':''}}</p>
                    </td>
                </tr>
                <tr>
                </tr>
                <tr>
                </tr>
                <tr>
                    <td colspan="2" rowspan="3">Asociado</td>
                    <td rowspan="3"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->categoria=='Asociado'?'X':''}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="4">Dedicación Exclusiva</td>
                    <td rowspan="4"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->dedicacion=='Dedicación exclusiva'?'X':''}}</p>
                    </td>
                    <td colspan="2" rowspan="4">Postgrado - Maestría</td>
                    <td rowspan="4"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->docencia_postgrado_maestria?'X':''}}</p>
                    </td>
                </tr>
                <tr>
                </tr>
                <tr>
                    <td colspan="2" rowspan="6">Contratado</td>
                    <td rowspan="6"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->tipo_contrato=='Contratado'?'X':''}}</p>
                    </td>
                    <td colspan="2" rowspan="3">Auxiliar</td>
                    <td rowspan="3"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->categoria=='Auxiliar'?'X':''}}
                    </td>
                </tr>
                <tr>
                </tr>
                <tr>
                    <td colspan="2" rowspan="4">Tiempo Parcial</td>
                    <td rowspan="4"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->dedicacion=='Tiempo parcial'?'X':''}}</p>
                    </td>
                    <td colspan="2" rowspan="4">Postgrado - Doctorado</td>
                    <td rowspan="4"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle">{{$docente->docencia_postgrado_doctorado?'X':''}}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="3">Jefe de práctica</td>
                    <td rowspan="3"><p
                                style="font-size: 12px; text-align: center; vertical-align: middle; text-align: center; vertical-align: middle text-align: center; vertical-align: middle">{{$docente->categoria=='Jefe de práctica'?'X':''}}
                    </td>
                </tr>
                <tr></tr>
                <tr></tr>
                </tbody>
            </table>
            <br>
            <br>
            <table class="table table-bordered  table-condensed" style="font-size: 8px">
                <tr>
                    <th colspan="12" class="bg-gray-dark">GRADOS Y TITULOS</th>
                </tr>
                <tr>
                    <td colspan="4">BACHILLER EN:</td>
                    <td colspan="8">{{$docente->bachiller}}</td>
                </tr>
                <tr>
                    <td colspan="4">TÍTULO PROFESIONAL</td>
                    <td colspan="8">{{$docente->titulo_profesional}}</td>
                </tr>
                <tr>
                    <td colspan="4">UNIVERSIDAD QUE LE OTORGÓ</td>
                    <td colspan="8">{{$docente->universidad_titulo}}</td>
                </tr>
                @foreach($docente->titulos as $titulo)
                    <tbody style="page-break-inside: avoid;">
                    <tr style="page-break-inside: avoid;">
                        <th colspan="12" class="bg-gray">Estudios de {{$titulo->nivel}}</th>
                    </tr>
                    <tr style="page-break-inside: avoid;">
                        <td colspan="4">¿Está actualmente estudiando?</td>
                        <td colspan="8">Sí</td>
                    </tr>
                    <tr style="page-break-inside: avoid;">
                        <td colspan="3">¿Estudios concluidos?</td>
                        <td colspan="3">{{$titulo->estudios_concluidos?'Sí':'No'}}</td>
                        <td colspan="3">Graduado</td>
                        <td colspan="3">{{$titulo->graduado?'Sí':'No'}}</td>
                    </tr>
                    <tr>
                        <td colspan="4">{{$titulo->nivel}} en:</td>
                        <td colspan="8">{{$titulo->titulo}}</td>
                    </tr>
                    <tr>
                        <td colspan="4">Mención:</td>
                        <td colspan="8">{{$titulo->mencion}}</td>
                    </tr>
                    <tr>
                        <td colspan="5">Universidad que otorgó el grado:</td>
                        <td colspan="7">{{$titulo->universidad_titulo}}</td>
                    </tr>
                    <tr>
                        <td colspan="5">País en el que se otorgó el grado:</td>
                        <td colspan="7">{{$titulo->pais_titulo}}</td>
                    </tr>
                    <tr>
                        <td colspan="4">Año de graduación</td>
                        <td colspan="8">{{$titulo->anio_graduacion}}</td>
                    </tr>
                    </tbody>
                @endforeach
            </table>
        </div>
        <div style="page-break-inside: avoid">
            <div class="row">
                <table class="table table-bordered  table-condensed" style="font-size: 8px">
                    <tr class="bg-gray-dark">
                        <td colspan="3">OTROS DATOS</td>
                    </tr>
                    @foreach($docente->idiomas as $idioma)
                        <tr>
                            <td>{{$idioma->idioma}}</td>
                            <td>{{$idioma->nivel}}</td>
                            <td>{{$idioma->lugar}}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <b> ¿Actualmente es integrante en algún proyecto de investigación?</b>
                </div>
                <div class="col-xs-6">
                    {{$docente->tiene_proyecto?'Sí':'No'}}
                </div>
            </div>
            @if($docente->tiene_proyecto)
                <div class="row">
                    <div class="col-xs-4">
                        <b> Fuente de financiamiento</b>
                    </div>
                    <div class="col-xs-2">
                        {{$docente->fuente_financiamiento}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-4">
                        <b> Título de su proyecto</b>
                    </div>
                    <div class="col-xs-8">
                        {{$docente->titulo_proyecto}}
                    </div>
                </div>
            @endif
            <div class="row">
                <div class="col-xs-6">
                    <b> ¿Se encuentra inscrito en el DINA?</b>
                </div>
                <div class="col-xs-6">
                    {{$docente->dina?'Sí':'No'}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <b>¿Actualmente ocupa algún cargo administrativo en la UNASAM?</b>
                </div>
                <div class="col-xs-6">
                    {{$docente->tiene_cargo_administrativo?'Sí':'No'}}
                </div>
            </div>
            @if($docente->tiene_cargo_administrativo)
                <div class="row">
                    <div class="col-xs-4">
                        <b>Especifique el cargo</b>
                    </div>
                    <div class="col-xs-8">
                        {{$docente->cargo}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-4">
                        <b>Unidad o dependencia</b>
                    </div>
                    <div class="col-xs-8">
                        {{$docente->dependencia}}
                    </div>
                </div>
            @endif
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <b>Declaro bajo juramento que la información consignada en este documento es veraz.</b>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 pull-right">

                    Huaraz, {{Carbon::now()->format('d \d\e M \d\e Y')}}
                </div>
            </div>
            <hr>
            <div class="row" style="padding-top: 80px">
                <div class="col-md-4 pull-right text-center">
                    ____________________________________________
                    <br>
                    Firma
                </div>
            </div>
        </div>
    </div>
@endforeach
</body>
</html>

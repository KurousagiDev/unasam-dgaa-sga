@extends('print.layout')

@section('title', 'Encuesta docente - ' . $trabajador->Trabajador . ' - ' . $curso->semestre)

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
                <h2>Reporte de Encuesta docente
                    <small>{{$curso->semestre}}</small>
                </h2>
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
            <div class="col-xs-12">
                <h3>{{$datos_curso->Nombre}}
                    <small>{{$datos_curso->escuela->nombre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p>
                    <strong>Departamento Académico: </strong>{{$trabajador->departamento->nombre}}
                </p>
            </div>
        </div>
        <hr>
        <table class="table table-bordered table-condensed">
            <tr>
                <td class="bold" style="width:100px">Escuela: </td>
                <td>&nbsp;&nbsp;{{$datos_curso->escuela->nombre}}</td>
            </tr>
            <tr>
                <td class="bold">Docente: </td>
                <td>&nbsp;&nbsp;{{$trabajador->NombreCompleto}}</td>
            </tr>
            <tr>
                <td class="bold">Curso: </td>
                <td>&nbsp;&nbsp;{{$datos_curso->Curso}}</td>
            </tr>
            <tr>
                <td class="bold">Nombre curso: </td>
                <td>&nbsp;&nbsp;{{$datos_curso->Nombre}}</td>
            </tr>
            <tr>
                <td class="bold">Sección: </td>
                <td>&nbsp;&nbsp;{{$curso->seccion}}</td>
            </tr>
        </table>
        <table class="table table-bordered table-condensed">
            <tr>
                <td>1. Nunca</td>
                <td>2. Muy pocas veces</td>
                <td>3. A veces</td>
                <td>4. Frecuentemente</td>
                <td>5. Siempre</td>
            </tr>
        </table>
        <br>
        <table class="table table-bordered table-condensed">
            <tr>
                <th style="width:50px">Cod</th>
                <th>Pregunta</th>
                <th style="width:20px">1</th>
                <th style="width:20px">2</th>
                <th style="width:20px">3</th>
                <th style="width:20px">4</th>
                <th style="width:20px">5</th>
                <th style="width:50px;">Prom</th>
            </tr>

            @if($resultados)
                @foreach($resultados as $resultado)
                    <tr>
                        <td>{{utf8_encode($resultado->pregunta)}}</td>
                        <td style="color:#5454A6">{{utf8_encode($resultado->descripcionpregunta)}}</td>
                        <td style="text-align: right">{{$resultado->v1}}</td>
                        <td style="text-align: right">{{$resultado->v2}}</td>
                        <td style="text-align: right">{{$resultado->v3}}</td>
                        <td style="text-align: right">{{$resultado->v4}}</td>
                        <td style="text-align: right">{{$resultado->v5}}</td>
                        <td style="text-align: right">{{$resultado->promedio}}</td>
                    </tr>
                @endforeach
            @endif
        </table>
    </div>
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
         td {
             vertical-align: middle !important;
         }
    </style>
@endsection
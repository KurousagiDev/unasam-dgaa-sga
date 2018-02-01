@extends('print.layout')
@section('title', 'Constancia de verificación de preactas - ' . $docente->NombreCompleto)

{{--Content--}}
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
                <h1>Constancia de verificación de preactas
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
            <div class="col-xs-12">
                <h2>{{$departamento->nombre}}</h2>
            </div>
        </div>
        <hr>
        <div class="row" style="padding-top: 100px">

        </div>
        <div class="row">
            <div class="row">
                <h3 class="text-center">
                    CONSTANCIA
                </h3>
            </div>
            <div class="col-xs-8 col-xs-offset-2">
                <h4 class="text-justify">
                    Mediante el presente documento, el Director del Departamento Académico de {{$departamento->nombre}},
                    hace constar que el
                    docente {{utf8_encode($docente->NombreCompleto)}} ha completado el proceso de validación de preactas para el
                    semestre {{$semestre}} según especificado a continuación.
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <h3>Cursos</h3>
        </div>
        <div class="row">
            <table class="table table-bordered table-condensed">
                <thead class="bg-dark-grey">
                <tr>
                    <th>Escuela</th>
                    <th>Currícula</th>
                    <th>Curso</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th>Fecha validación</th>
                </tr>
                </thead>
                <tbody>
                @foreach($docente->cursos as $curso)
                    <tr>
                        <td class="text-left">{{ $curso->escuela->nombre }}</td>
                        <td class="text-left">{{ $curso->Curricula }}</td>
                        <td class="text-left">{{ $curso->Curso }}</td>
                        <td class="text-left">
                            {{ $curso->nombre_curso }}
                        </td>
                        <td>
                            @if($curso->acta->aprobado)
                                <div class="label label-primary">
                                    Validado
                                </div>
                            @else
                                <div class="label label-danger">No validado</div>
                            @endif
                        </td>
                        <td class="text-left">
                            {{ $curso->acta->updated_at?$curso->acta->updated_at->format('d/m/Y H:i:s'):'--' }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="row" style="padding-top: 250px">

        </div>
        <div class="row">
            <div class="col-xs-8">

            </div>
            <div class="col-xs-4">
                <p class="text-center">
                    _______________________________ <br>
                    Director del Departamento Académico <br>
                    {{$departamento->nombre}}
                </p>
            </div>
        </div>
    </div>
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

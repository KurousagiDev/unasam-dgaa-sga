@extends('print.layout')

@section('title', 'Cursos dictados - ' . $alumno->getId())

@section('content')

    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Reporte de cursos dictados</h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                Consulta realizada sobre el estudiante: <b>{{ $alumno->NombreCompleto }}</b>
                de código <b>{{ $alumno->codigo }}</b> de la escuela de <b>{{ $escuela->nombre }}</b>, y sobre los cursos:
                <b>{{ $cursos->pluck('Nombre')->implode(', ') }}</b>, durante los semestres:
                <b>{{ collect($semestres)->implode(', ') }}</b>.
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12">
                <h3>Cursos dictados por semestre</h3>
            </div>
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        @foreach ($cursos_dictados->first() as $header => $curso_dictado)
                            <th>{{ $header }}</th>
                        @endforeach
                    </thead>
                    <tbody>
                        @foreach ($cursos_dictados as $key => $curso_dictado)
                            <tr>
                                @foreach ($cursos_dictados->first() as $header => $co)
                                    @if ($header == 'Nombre')
                                        <td> {{ $curso_dictado->$header }} </td>
                                    @elseif ($header == 'Curso')
                                        <td> {{ $curso_dictado->$header }} </td>
                                    @else
                                        <td class="text-center">
                                            <b>{{ $curso_dictado->$header }}</b>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12">
                <h3>Cursos llevador por el alumno</h3>
            </div>
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        @foreach ($cursos_dictados_alumno->first() as $header => $curso_dictado)
                            <th>{{ $header }}</th>
                        @endforeach
                    </thead>
                    <tbody>
                        @foreach ($cursos_dictados_alumno as $key => $curso_dictado)
                            <tr>
                                @foreach ($cursos_dictados_alumno->first() as $header => $co)
                                    @if ($header == 'Nombre')
                                        <td> {{ $curso_dictado->$header }} </td>
                                    @elseif ($header == 'Curso')
                                        <td> {{ $curso_dictado->$header }} </td>
                                    @else
                                        <td class="text-center">
                                            <b>{{ $curso_dictado->$header }}</b>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12">
                Así mismo se debe presisar que describir los motivos por los que un estudiante no se matricula a un curso durante un semestre no son competencia de la OGE, sino del mismo
                estudiante, su tutor asignado y las escuela quienes conocen la situación particular y trayectoria académica de cada estudiante.
            </div>
        </div>
    </div>
@endsection

@extends('layout.principal')
@section('pagetitle', 'Lista de matrículas - ' . $alumno->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">
        {{$alumno->NombreCompleto}}
    </h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-bordered-primary">
            <div class="panel-heading">
                <h2 class="panel-title">Lista de matrículas por semestre</h2>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered table-hover table-condensed">
                            <thead class="bg-gray-dark">
                            <tr>
                                <th>Semestre</th>
                                <th>Cursos</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($semestres as $semestre)
                                <tr>
                                    <td>{{$semestre}}</td>
                                    <td>{{$alumno->rendimientosSinCurricula($semestre)->count()}}</td>
                                    <td>
                                        @if (user()->administrador())
                                            <a class="btn btn-labeled btn-xs btn-default btn-hover-purple fa fa-edit"
                                               href="{{route('alumno.matricula.edit', [$alumno, $semestre])}}">
                                                Modificar matrícula
                                            </a>
                                        @endif
                                        <a class="btn btn-labeled btn-xs btn-default btn-hover-mint fa fa-file-o"
                                           href="{{route('alumno.matricula.show', [$alumno, $semestre])}}">
                                            Ver ficha
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            @if (config('settings')->matricula)
                                {{-- @if (in_array(config('settings')->semestre, $semestres->toArray()))
                                     <a class="btn btn-labeled btn-default btn-hover-purple fa fa-edit"
                                        href="{{route('alumno.matricula.edit', [$alumno, config('settings')->semestre])}}">
                                         Modificar matrícula
                                     </a>
                                 @else--}}
                            @if(in_array($alumno->Escuela, [
                '01', '03', '17', '18', '24', '27', '22', '26', '33', '29', '20', '21', '23', '34', '19', '28', '35', '02', '09', '36'
            ]))
                                <a href="{{route('alumno.matricula.create', [$alumno])}}"
                                   class="btn btn-labeled btn-default btn-hover-info fa fa-edit">
                                    Matricularse
                                </a>
                                @else
                                No está en fechas de matrícula
                                @endif
                                {{--@endif--}}
                            @else
                                <h3>Matrícula no habilitada</h3>
                                <p>La matrícula no está habilitada, por favor revise su programación para este
                                    semestre.</p>

                                @if(guard()=='admin')
                                    <a href="{{route('alumno.matricula.create', [$alumno])}}"
                                       class="btn btn-labeled btn-default btn-hover-info fa fa-edit">
                                        Matricularse
                                    </a>
                                @endif
                            @endif
                        </div>
                        <div class="row mar-top">
                            <h4>Horarios</h4>
                            <ul class="pagination mar-no">
                                @foreach ($ciclos as $ciclo)
                                    <li>
                                        <a href="{{route('escuela.horario.show', [$alumno->escuela, config('settings')->semestre, 'ciclo' => trim($ciclo->Ciclo)])}}"
                                           target="_blank">
                                            {{trim($ciclo->Ciclo)}}
                                        </a>
                                    </li>
                                @endforeach
                                <li>
                                    <a href="{{route('escuela.horario.show', [$alumno->escuela, config('settings')->semestre, 'ciclo' => 'All'])}}">Todos</a>
                                </li>
                            </ul>
                        </div>
                        <div class="row mar-top">
                            <h4>Recursos</h4>
                            <a href="{{route('alumno.rci.show', $alumno)}}"
                               class="btn btn-labeled btn-default btn-hover-danger fa fa-file-archive-o">
                                Record Curricular Integral (RCI)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

@endsection
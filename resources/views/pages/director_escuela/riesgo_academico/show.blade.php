@extends('print.layout')

@section('title', 'Alumnos en riesgo académico - ' . $semestre)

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
                <h1>Listado de alumnos en riesgo académico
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
                <h3>{{$escuela->nombre}}
                    <small>{{$escuela->facultad->nombre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Semestre: </strong>{{$semestre}}
                </p>
            </div>
            <div class="col-xs-4">

            </div>
        </div>
        <div class="row">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                <tr>
                    <th>N°</th>
                    <th>Código del alumno</th>
                    <th>Apellidos y Nombres</th>
                    <th>Código del curso</th>
                    <th>Curso</th>
                    <th>Veces</th>
                    <th>Matriculado</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($alumnos as $alumno)
                    @if(\App\Rendimiento::where('alumno', $alumno->alumno)->where('semestre', '2016-2')->where('curso',$alumno->codigo_curso)->get())
                    <tr style="page-break-inside: avoid">
                        <td>{{ $index=$index+1 }}</td>
                        <td>{{ $alumno->alumno }}</td>
                        <td>{{ utf8_encode($alumno->nombres) }}</td>
                        <td>{{ $alumno->codigo_curso }}</td>
                        <td>{{ utf8_encode($alumno->curso) }}</td>
                        <td>{{ $alumno->veces }}</td>
                        <td>
                            {{\App\Rendimiento::where('alumno', $alumno->alumno)->where('semestre', '2016-2')
                            ->where('curso',$alumno->codigo_curso)->get()->isEmpty()?'Sí':'No'}}
                        </td>
                    </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@extends('print.layout')

@section('title', 'Comparación de resultados de matrícula - ' . $escuela->nombre)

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
            <div class="col-xs-12">
                <h1>Alternativas docentes <br>
                    <small>Para alumnos que llevan un curso por tercera vez</small>
                </h1>
            </div>

        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{$escuela->nombre}}
                    <small>{{$escuela->facultad->nombre}}</small>
                </h3>
            </div>
            <div class="col-xs-4 pull-right" style="float: right;">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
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
            <h3></h3>
        </div>
        <div class="row"  style="page-break-inside: avoid">
            @if ($alternativas_curso->count() > 0)
                <h3>Alternativas por materia similar en otras departamentos</h3>
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Curso</th>
                        <th>Departamento</th>
                        <th>Docente</th>
                        <th>Semestre</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alternativas_curso as $curso)
                        <tr  style="page-break-inside: avoid">
                            <td>{{ $curso->curso }}</td>
                            <td>{{ $curso->nombre_curso }}</td>
                            <td>{{ $curso->departamento }}</td>
                            <td>{{ $curso->docente }}</td>
                            <td>{{ $curso->semestre }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        <div class="row"  style="page-break-inside: avoid">
            @if ($alternativas_docente->count() > 0)
                <h3>Alternativas por docentes que dictaron la materia en semestres anteriores</h3>
                <table class="table table-bordered table-condensed" id="table_proyeccion">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Ciclo</th>
                        <th>Tipo</th>
                        <th>PreMatriculados</th>
                        <th>Estimación</th>
                        <th>Matriculados</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="curso in cursos">
                        <td width="10%">@{{ curso.Curso }}</td>
                        <td width="40%">@{{ curso.Nombre }}</td>
                        <td width="5%">@{{ curso.Ciclo }}</td>
                        <td width="5%">@{{ curso.TipoCurso }}</td>
                        <td width="10%" :class="{'success': Math.abs(curso.prematriculados-curso.proyeccion) < Math.abs(curso.matriculados-curso.proyeccion) }">@{{ curso.prematriculados }}</td>
                        <td width="10%" :class="{'success': Math.abs(curso.matriculados-curso.proyeccion) < Math.abs(curso.prematriculados-curso.proyeccion) }">@{{ curso.matriculados }}</td>
                        <td width="20%">
                            @{{ curso.proyeccion }}
                        </td>
                    </tr>
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection

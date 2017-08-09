@extends('print.layout')

@section('title', 'Cursos Faltantes - ' . $alumno->id)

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
                <h1>Veces desaprobadas por curso</h1>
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
                <h3>{{$alumno->NombreCompleto}}
                    <small>{{$alumno->getId()}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <table class="table table-bordered table-condensed" width="100%">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Curso</th>
                    <th>Ciclo</th>
                    <th>Tipo</th>
                    <th>Creditos</th>
                    <th>Veces</th>
                </tr>
                </thead>
                <tbody>
                <?php $totalCreditos = 0; ?>
                @if(!is_null($cursos))
                    @foreach ($cursos->sortBy('Nombre') as $k=>$curso)
                        <?php $totalCreditos += $curso->Veces ?>
                        <tr>
                            <td>{{$curso->Curricula.' '.$curso->Curso}}</td>
                            <td>{{utf8_encode($curso->Nombre)}}</td>
                            <td class="text-center">{{$curso->Ciclo}}</td>
                            <td class="text-center">{{$curso->TipoCurso}}</td>
                            <td class="text-right">{{$curso->NumeroCreditos}}</td>
                            <td class="text-right">{{$curso->Veces}}</td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><b>TOTAL: </b></td>
                    <td class="text-right"><b>{{$totalCreditos}}</b></td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
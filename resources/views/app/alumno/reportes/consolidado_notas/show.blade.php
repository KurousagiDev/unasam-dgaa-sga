@extends('print.layout')

@section('title', 'Boleta de notas - ' . $alumno->getId() . ' - ' . $semestre->Semestre)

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
                <h1>Consolidado de notas - {{$tipo == 'aprobados' ? 'Aprobados' : 'Histórico'}}
                    <small>{{$semestre->Semestre}}</small>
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
            <table style="width:100%" class="table table-bordered table-condensed">
                <tr class="border-top-bottom">
                    <th style='width:80px' class="leftText">Semestre</th>
                    <th class='leftText'>Código</th>
                    <th style='width:30px'>TC</th>
                    <th>Nombre del Curso</th>
                    <th style='width:30px'>Cred</th>
                    <th style='width:30px'>Nota</th>
                </tr>
                {!! $table !!}
            </table>
        </div>
    </div>
@endsection
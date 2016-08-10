@extends('layout.principal')
@section('pagetitle', 'Prematrícula')

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <input type="hidden" id="cursos_pendientes" value="{{$cursos_pendientes}}">
        <input type="hidden" id="cursos_actuales" value="{{$cursos_actuales}}">

        <div class="panel-heading">
            <h3 class="panel-title">
                Formulario de PREMATRICULA
            </h3>
        </div>
        <div class="panel-body">
            <div class="row" v-if="aviso">
                <div class="jumbotron text-main">
                    <h2>Estimado estudiante Santiaguino:</h2>

                    <p>Se le invoca realizar la <b><i><s>PREMATRICULA</s> </i></b>, de manera consciente y bajo
                        responsabilidad
                        personal de preinscribirse a las materias que
                        <b>espera matricularse y aprobar satisfactoriamente</b> en el semestre académico 2016-II</p>

                    <p>
                        <a role="button" class="btn btn-primary btn-sm" v-on:click="aceptarAviso()">
                            Ocultar
                        </a>
                    </p>
                </div>
            </div>
            <div class="row" v-if="!aviso">
                <a role="button" class="btn btn-primary btn-sm" v-on:click="aviso=true">
                    Ver condiciones de prematricula
                </a>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p><b>Alumno:</b> {{$alumno->NombreCompleto}}</p>
                </div>
                <div class="col-xs-4">
                    <p><b>Escuela:</b> {{$alumno->escuela->nombre}}</p>
                </div>
                <div class="col-xs-4">
                    <p><b>Facultad:</b> {{$alumno->escuela->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <p><b>Promedio ponderado: </b>{{$promedios->promediogeneral}}</p>
                </div>
                <div class="col-sm-4">
                    <p><b>Promedio ponderado en el semestre anterior: </b>{{$promedios->promediosemestreanterior}}</p>
                </div>
            </div>
            <div class="row">
                <p class="text-success">Por el periodo de prematrícula, puede matricularse hasta a <b>24</b> créditos
                </p>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h3>Pendientes</h3>
                    <table class="table table-bordered table-condensed" style="font-size: 10px">
                        <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Creditos</th>
                            <th>Tipo</th>
                            <th>Veces</th>
                            <th>Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos_pendientes | orderBy 'valor'" is="curso" :curso="curso"
                            :creditos="countCreditos()">

                        </tr>
                        <tr>
                            <td colspan="5" class="text-bold">Total</td>
                            <td>@{{ countCreditos() }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-4">
                    <h3>Actuales</h3>
                    <table class="table table-bordered table-condensed" style="font-size: 10px">
                        <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Ciclo</th>
                            <th>Creditos</th>
                            <th>TipoCurso</th>
                            <th>Veces</th>
                            <th>Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos_actuales | orderBy 'valor'" is="curso" :curso="curso">

                        </tr>
                        </tbody>
                    </table>
                    <button class="btn btn-primary btn-lg" v-on:click="guardarCursos()">Finalizar PreMatricula</button>
                </div>
            </div>
        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="{{elixir('js/matricula.js')}}"></script>
@endsection
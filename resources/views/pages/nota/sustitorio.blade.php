@extends('layout.principal')
@section('pagetitle', $curso->datoscurso->Nombre . ' - Sustitorio y Aplazados')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ingreso de notas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <div class="panel-control">
            </div>
            <h3 class="panel-title">
                {{$curso->datoscurso->Nombre}}
            </h3>
            <input type="hidden" id="curso" value="{{$curso}}">
            <input type="hidden" id="alumnos" value="{{$alumnos}}">
            <input type="hidden" id="formulas" value="{{$formulas}}">
        </div>
        <div class="panel-body">
            <form action="{{route('sustitorio.update', $curso)}}" method="POST" v-ajax complete="Completado">
                {{method_field('PUT')}}
                <table class="table table-bordered table-condensed table-hover">
                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Código</th>
                        <th>Alumno</th>
                        <th>Sustitutorio</th>
                        <th>Aplazado</th>
                        <th>Variable a reemplazar <br>

                            <div class="form-group">
                                <select class="form-control" id="variable_sv" v-model="variable"
                                        v-on:change="updateVariables(variable)">
                                    <option :value="formula.id"
                                            v-for="formula in formulas">@{{ formula.descripcion }}</option>
                                </select>
                            </div>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(index, alumno) in alumnos">
                        <td>@{{ index+1 }}</td>
                        <td>@{{ alumno.alumno }}</td>
                        <td>@{{ alumno.NombreCompleto }}</td>
                        <td>
                            <input type="number" class="form-control input-sm pad-no" v-model="alumno.sustitutorio"
                                   :value="alumno.sustitutorio >= 21?'No ingresado':alumno.sustitutorio"
                                   min="0" max="20" step="0.01"
                                   placeholder="Sus.">
                        </td>
                        <td>
                            <input type="number" class="form-control input-sm pad-no" v-model="alumno.aplazado"
                                   :value="alumno.aplazado >= 21?'No ingresado':alumno.aplazado"

                                   placeholder="Apl.">
                        </td>
                        <td class="pad-no">
                            <select class="form-control input-sm pad-no" id="variable_sv_sv" v-model="alumno.variable"
                                    placeholder="Variables">
                                <option :value="formula.id"
                                        v-for="formula in formulas">@{{ formula.descripcion }}</option>
                            </select>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <button type="submit" id="submitButton" class="btn btn-primary btn-labeled fa fa-save"
                        data-target="#app">Guardar
                </button>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        $.niftyNav('collapse');
        new Vue({
            el: '#app',
            data: {
                curso: {},
                alumnos: [],
                formulas: [],
                variable: {}
            },
            ready: function () {
                this.curso = JSON.parse($('#curso').val());
                this.alumnos = JSON.parse($('#alumnos').val());
                this.formulas = JSON.parse($('#formulas').val());
                for (formula in this.formulas) {
                    for (alumno in this.alumnos) {
                        if (!this.alumnos[alumno].variable) {
                            this.alumnos[alumno].variable = this.formulas[formula].id;
                        }
                    }
                    break;
                }
                $('#curso').remove();
                $('#alumnos').remove();
                $('#formulas').remove();
                $('#submitButton').niftyOverlay();
            },
            created: function () {


            },
            methods: {
                updateVariables: function (variable) {

                    for (alumno in this.alumnos) {
                        this.alumnos[alumno].variable = variable;
                        console.log(this.alumnos[alumno].variable);
                    }
                },
                submit: function () {
                    $('#submitButton').niftyOverlay('show');
                },
                reset: function () {
                    location.reload();
                    $('#submitButton').niftyOverlay('hide');
                },
                error: function () {
                    $('#submitButton').niftyOverlay('hide');
                }
            }

        });
    </script>
@endsection
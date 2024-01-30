@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de pagos')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Pronabec</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pronabec.cursos_dictados.index') }}">Cursos dictados</a></li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Cursos dictados</h1>
    <p class="lead">
        Reporte de cursos dictados por semestres y alumno
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-12 col-xxl-10 offset-xxl-1">
            <div class="card">
                <div class="card-body">
                    <form class="row">
                        <div class="col-12 col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="floatingSelect" name="escuela_id" onchange="this.closest('form').submit()">
                                    @foreach (user()->escuelas as $escuela)
                                        <option value="{{ $escuela->id }}" {{ $escuela->id == $escuela_id ? 'selected' : '' }}>{{ $escuela->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect">Escuela</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="floatingSelect" name="semestre_id" onchange="this.closest('form').submit()">
                                    @foreach ($semestres as $semestre)
                                        <option value="{{ $semestre->Semestre }}" {{ $semestre_id == $semestre->Semestre ? 'selected' : '' }}>
                                            {{ $semestre->Semestre }}</option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect">Escuela</label>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <form class="row" action="{{route('pronabec.cursos_dictados.show')}}" target="_blank">
                        <div class="col-md-6">
                            <table class="table table-sm" id="table_cursos">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>id</th>
                                        <th>Curso</th>
                                        <th>Nombre</th>
                                        <th>Ciclo</th>
                                        <th>Tipo</th>
                                        <th>Créditos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cursos as $curso)
                                        <tr>
                                            <td class="text-center">
                                                <div class="form-check fs-3">
                                                    <input id="_dm-blockRadios{{ $curso->id }}" class="form-check-input" type="checkbox" v-model="cursos"
                                                           value="{{ $curso->id }}" name="cursos[]">
                                                </div>
                                            </td>
                                            <td>{{ $curso->id }}</td>
                                            <td>{{ $curso->Curso }}</td>
                                            <td>{{ $curso->Nombre }}</td>
                                            <td>{{ $curso->Ciclo }}</td>
                                            <td>{{ $curso->TipoCurso }}</td>
                                            <td>{{ $curso->NumeroCreditos }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-3">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Semestre</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($semestres as $semestre)
                                        <tr>
                                            <td class="text-center">
                                                <div class="form-check fs-3">
                                                    <input id="_dm-Semestre{{ $semestre->Semestre }}" class="form-check-input" type="checkbox" v-model="semestres"
                                                           value="{{ $semestre->Semestre }}" name="semestres[]">
                                                </div>
                                            </td>
                                            <td>{{ $semestre->Semestre }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-3">
                            <div class="row mt-3">
                                <div class="col-md-12  text-center">
                                    <button type="submit" class="btn btn-primary">Obtener reporte</button>
                                </div>
                            </div>
                            <div class="row">
                              <div class="col-md-12">
                                 <div class="form-group mt-3">
                                    <label class="">Alumno</label>
                                    <input type="text" v-model="alumno_id" class="form-control" name="alumno_id">
                                    <input type="hidden" class="form-control" name="escuela_id" value="{{$escuela_id}}">
                                </div>
                                <div class="col-md-12 mt-3">
                                 <b>Cursos seleccionados: </b>@{{cursos.length}}
                                </div>
                              </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !;
        }
    </style>
@endsection
@section('js')
    <script>
        const {
            createApp
        } = Vue

        createApp({
            data() {
                return {
                    cursos: [],
                    semestres: [],
                    alumno_id: ''
                }
            }
        }).mount('#app')
    </script>
@endsection

@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Cambiar carga académica</h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-xs-12 col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Cambio de docente asignado a la carga académica</h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('departamentos.carga.cambios.update') }}" method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PATCH') }}
                        <div class="row">
                            <div class="col-md-8 col-md-offset-2">
                                <label for="semestre">Semestre: </label>
                                <select name="semestre" id="semestre" class="form-control">
                                    @foreach ($semestres as $semestre)
                                        <option value="{{ $semestre->Semestre }}" {{ $semestre->Semestre === config('settings.semestre') ? 'selected' : '' }}>
                                            {{ utf8_encode($semestre->Semestre) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8 col-md-offset-2">
                                <label for="docente_original">Docente original: </label>
                                <select name="docente_original" id="docente_original" class="form-control">
                                    @foreach ($docentes as $docente)
                                        <option value="{{ $docente->Trabajador }}">{{ utf8_encode($docente->NombreCompleto) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8 col-md-offset-2">
                                <label for="docente_nuevo">Docente nuevo: </label>
                                <select name="docente_nuevo" id="docente_nuevo" class="form-control">
                                    @foreach ($docentes as $docente)
                                        <option value="{{ $docente->Trabajador }}">{{ utf8_encode($docente->NombreCompleto) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <button class="btn btn-primary btn-labeled fa fa-exchange">
                                    Cambiar docente
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection
@section('js')
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#docente_original").select2();
            $("#docente_nuevo").select2();
            $("#semestre").select2();
        })
    </script>
@endsection

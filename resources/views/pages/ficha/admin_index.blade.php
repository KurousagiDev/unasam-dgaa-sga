@extends('layout.principal')
@section('pagetitle', 'Fichas socioeconómicas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Lista general de fichas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12" id="ficha_index">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Fichas</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre</label>
                                <select class="form-control" id="semestre" v-model="semestre_activo"
                                        v-on:change="fetchFichas(semestre_activo)">
                                    <option v-for="semestre in semestres | orderBy 'Semestre' -1"
                                            :value="semestre.Semestre">@{{ semestre.Semestre }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <table class="table table-bordered table-hover" id="fichas_table">
                            <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Observaciones</th>
                                <th>Semestre</th>
                                <th>Estado</th>
                                <th>Fecha de registro</th>
                                <th>Ultima modificacion</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr is="fichas" :fichas="fichas">

                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/datatables.js')}}"></script>
    <script src="{{elixir('js/ficha_admin.js')}}"></script>
    <script>
        @if (Session::get('mensaje'))
        $.niftyNoty({
            type: 'danger',
            container: "floating",
            title: 'No se puede crear una nueva ficha',
            message: '{{Session::get('mensaje')}}',
            closeBtn: true,
            timer: 3000
        });
        @endif
    </script>
@endsection
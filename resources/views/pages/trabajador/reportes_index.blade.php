@extends('layout.principal')
@section('pagetitle', 'Perfil - ' . $trabajador->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">{{$trabajador->NombreCompleto}} - Modificación de datos</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        @if (guard()=='admin')
            <div class="col-md-4">
                <div class="panel panel-bordered-primary panel-primary" id="app">
                    <div class="panel-heading">
                        <h3 class="panel-title">Reportes</h3>
                    </div>
                    <div class="panel-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-item-sm list-group-item-mint">Datos del docente</a>

                            <a class="list-group-item"
                               href="{{route('trabajador.docente.index', $trabajador)}}">Legajos</a>
                            <a class="list-group-item"
                               href="{{route('trabajador.actividad_semestral.index', $trabajador)}}">Actividad
                                Semestral</a>

                            <a href="#" class="list-group-item list-item-sm list-group-item-mint">Procesos
                                académicos</a>

                            <a class="list-group-item"
                               href="{{route('trabajador.docente.index', $trabajador)}}">Sílabos</a>
                            <a class="list-group-item"
                               href="{{route('trabajador.docente.index', $trabajador)}}">Formulas</a>
                            <a class="list-group-item"
                               href="{{route('trabajador.docente.index', $trabajador)}}">Notas</a>

                            <a href="#" class="list-group-item list-item-sm list-group-item-mint">Carga académica</a>

                            <a class="list-group-item"
                               href="{{route('trabajador.horario.show', [$trabajador, config('settings')->semestre])}}">Horario</a>
                            <a class="list-group-item"
                               href="{{route('trabajador.carga.show', [$trabajador, config('settings')->semestre])}}">Carga</a>

                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js//plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{elixir('js/trabajador.js')}}"></script>
@endsection
@extends('layout.principal')
@section('pagetitle', 'Búsqueda de alumnos')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header">Búsqueda de alumnos</h1>
@endsection
@section('breadcrumb')
    <div class="row pad-ver mar-btm bg-trans-dark">
        <form action="{{route('alumno.index')}}" method="get">
            <div class='input-group mar-btm col-xs-12 col-sm-10 col-sm-offset-1 pad-hor'>
                <span class="input-group-addon">
					<label class="form-checkbox form-icon active">Solo alumnos activos
                        <input type="checkbox" name="a" class="form-control" checked value="true">
                    </label>
				</span>
                <input type="text" name="q" class="form-control input-lg" placeholder="Buscar..." minlength="4"
                       value="{{$criterio}}">
            <span class="input-group-btn">
			<button type="submit" class="btn btn-primary btn-lg btn-labeled fa fa-search" type="button">Buscar</button>
			</span>
            </div>
        </form>
    </div>
@endsection

{{--Content--}}
@section('content')
    @include('errors.common')
    @if (!empty($criterio))
        <div class="row">
            <div class="pad-btm mar-btm text-center">
                <h2 class="text-thin mar-no">
                    {{$resultados->count()}} resultados encontrados para: <i class="text-primary">"{{$criterio}}"</i>
                </h2>

                <p>Tiempo de respuesta ({{$time}} segundos)</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Alumnos
                        </h3>
                    </div>
                    <div class="panel-body">
                        <table id="busqueda" class="table table-bordered dataTable table-hover"
                               width="100%">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Dni</th>
                                <th>Alumno</th>
                                <th>Escuela</th>
                                <th>Activo</th>
                                <th>Acción</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($resultados as $resultado)
                                {{--@can ('manage', $resultado)--}}
                                <tr>
                                    <td>{{$resultado->alumno}}</td>
                                    <td>{{$resultado->Dni}}</td>
                                    <td>{{$resultado->NombreCompleto}}</td>
                                    <td>{{$resultado->escuela->nombre}}</td>
                                    <td>{{$resultado->Activo?'Sí':'No'}}</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            @unless(user()->esPersonalBienestar() || user()->esConsultas())
                                                <a href="{{route('alumno.matricula.create', [$resultado->alumno])}}"
                                                   class="btn btn-xs btn-success">Matrícula</a>
                                            @endunless
                                            <a href="{{route('alumno.reportes', [$resultado->alumno])}}"
                                               class="btn btn-xs btn-mint">Reportes</a>
                                        </div>
                                    </td>
                                </tr>
                                {{--@endcan--}}
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>
    <script>
        @if(Session::has('message'))
            $.niftyNoty({
            type: '{{Session::get('type')}}',
            container: "floating",
            title: '',
            message: '{{Session::get('message')}}',
            closeBtn: true,
            timer: 3000
        });
        @endif
        $('#busqueda').dataTable({
            "responsive": true,
            "stateSave": false,
            "pageLength": 20,
            "lengthMenu": [10, 20, 50, 75, 100],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json"
            }
        });
    </script>
@endsection

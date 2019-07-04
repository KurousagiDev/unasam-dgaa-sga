@extends('layout.principal')
@section('pagetitle', 'Búsqueda de alumnos')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header">Búsqueda de alumnos</h1>
@endsection
@section('breadcrumb')
    <li class="active">Alumnos</li>
@endsection

{{--Content--}}
@section('content')
    @include('errors.common')
    <div class="row pad-btm">
        <form action="{{route('alumno.index')}}" method="get">
            <div class='input-group mar-btm col-xs-12 col-sm-10 col-sm-offset-1 pad-hor'>
                <span class="input-group-addon">
					<label class="form-checkbox form-icon active">Alumnos activos
                        <input type="checkbox" name="a" class="form-control" checked value="true">
                    </label>
				</span>
                <input type="text" name="q" class="form-control input-lg" placeholder="Buscar..." minlength="4"
                       value="{{$criterio}}">
                <span class="input-group-btn">
			<button type="submit" class="btn btn-default btn-lg btn-labeled" type="button">
                <i class="btn-label pli-search-on-cloud"></i> Buscar
            </button>
			</span>
            </div>
        </form>
    </div>
    @if (!empty($criterio))
        @foreach($resultados->chunk(4) as $chunk)
            <div class="row">
                @foreach($chunk as $resultado)
                    <div class="col-sm-4 col-md-3">
                        @include('app.alumno._index.widget_resultado')
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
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

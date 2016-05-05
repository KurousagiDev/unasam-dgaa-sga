@extends('layout.principal')
@section('pagetitle', 'Fichas de datos del docente')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Mis fichas de datos</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{route('docente.index')}}">Fichas</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-colorful-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Mis fichas</h3>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr>
                            <td>Apellidos y nombres</td>
                            <td>Dni</td>
                            <td>Departamento Académico</td>
                            <td>Semestre</td>
                            <td>Control</td>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($fichas as $ficha)

                            <tr>
                                <td>{{$ficha->apellido_paterno}} {{$ficha->apellido_materno}} {{$ficha->nombres}}</td>
                                <td>{{$ficha->dni}}</td>
                                <td>{{$ficha->departamento->Descripcion}}</td>
                                <td>{{$ficha->semestre}}</td>
                                <td>
                                    @can('view', $ficha)
                                    <a href="{{route('docente.show', $ficha)}}" data-original-title="Ver ficha"
                                       class="add-tooltip btn btn-xs btn-info btn-icon fa fa-search"></a>
                                    @else
                                        {{user()->Dni}} == {{$ficha->dni}}
                                    @endcan
                                </td>
                            </tr>

                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')
    <script>
    </script>
@endsection
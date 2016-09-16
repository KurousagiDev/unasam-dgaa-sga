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
                                <td>{{$ficha->departamento?$ficha->departamento->Descripcion:'No registrado'}}</td>
                                <td>{{$ficha->semestre}}</td>
                                <td>
                                    <form action="{{route('trabajador.docente.destroy', [$trabajador,$ficha])}}"
                                          method="POST">
                                        {{csrf_field()}}
                                        {{method_field('DELETE')}}
                                        <a href="{{route('trabajador.docente.show', [$trabajador, 'docente' => $ficha])}}"
                                           data-original-title="Ver ficha"
                                           class="add-tooltip btn btn-info btn-icon fa fa-search"></a>
                                        <a href="{{route('trabajador.docente.show', [$trabajador, 'docente' => $ficha, 'op' => 'download'])}}"
                                           data-original-title="Descargar"
                                           class="add-tooltip btn btn-mint btn-icon fa fa-download"></a>
                                        @if($ficha->semestre == config('settings')->semestre)
                                            <a href="{{route('trabajador.docente.edit', [$trabajador, $ficha])}}"
                                               data-original-title="Modificar"
                                               class="add-tooltip btn btn-primary btn-icon fa fa-edit"></a>
                                            <button type="submit" data-original-title="Eliminar"
                                                    class="add-tooltip btn btn-danger btn-icon fa fa-remove"></button>
                                        @endif
                                    </form>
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
    </script>
@endsection
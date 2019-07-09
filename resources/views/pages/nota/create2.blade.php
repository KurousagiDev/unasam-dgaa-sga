@extends('layout.principal')
@section('pagetitle', $curso->datoscurso->Nombre . ' - Ingreso de notas')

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
            <h3 class="panel-title">
                {{$curso->datoscurso->Nombre}}
            </h3>
        </div>
        <div class="panel-body">
            <form action="{{route('nota.store')}}" method="POST">
                {{csrf_field()}}
                <table class="table table-bordered table-hover table-striped">
                    <thead class="bg-gray">
                    <tr>
                        <td>Alumno</td>
                        @foreach($variables as $variable)
                            <td>{{$variable->descripcion}}</td>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>
                                {{$alumno->NombreCompleto}}
                                <input type="hidden" value="{{$alumno->getId()}}" name="notas[{{$key}}][alumno]">
                            </td>
                            @foreach($variables as $key2=>$variable)
                                <td>
                                    <div class="form-group mar-no pad-no">
                                        <input type="number" class="form-control" value="0"
                                               name="notas[{{$key}}][notas][{{$key2}}][valor]"
                                               min="0" max="20" required>
                                    </div>
                                    <input type="hidden" value="{{$variable->id}}"
                                           name="notas[{{$key}}][notas][{{$key2}}][formula_id]">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>

                </table>
                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
            <pre>
                @{{ $data | json }}
            </pre>
            </form>
        </div>
    </div>
@endsection|
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {},
            ready: function () {

            }

        });
    </script>
@endsection
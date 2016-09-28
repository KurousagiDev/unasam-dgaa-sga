@extends('layout.principal')
@section('pagetitle', 'Legajos docentes')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Legajos docentes</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{route('docente.index')}}">Legajos</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-colorful-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Legajos docentes</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <form action="">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre: </label>
                                <select name="semestre" id="semestre" class="form-control">
                                    @foreach($semestres as $semestre2)
                                        <option value="{{$semestre2->semestre}}" {{$semestre2->semestre == $semestre?'selected':''}}>
                                            {{$semestre2->semestre}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">&nbsp;</label><br>
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-search">Buscar</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-12">
                    <table class="table table-bordered table-hover table-condensed" id="docentes_table">
                        <thead class="bg-gray-dark">
                        <tr>
                            <th>Apellidos y nombres</th>
                            <th>Dni</th>
                            <th>Departamento Académico</th>
                            <th>Email</th>
                            <th>Celular</th>
                            <th width="10%">Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($fichas as $ficha)
                            <tr>
                                <td>{{$ficha->apellido_paterno}} {{$ficha->apellido_materno}} {{$ficha->nombres}}</td>
                                <td>{{$ficha->dni}}</td>
                                <td>{{$ficha->departamento?$ficha->departamento->nombre:'No registrado'}}</td>
                                <td>{{$ficha->email}}</td>
                                <td>{{$ficha->celular}}</td>
                                <td>
                                    <form action="{{route('docente.destroy', [$ficha])}}"
                                          method="POST">
                                        {{csrf_field()}}
                                        {{method_field('DELETE')}}
                                        <div class="btn-group">
                                            <a href="{{route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha])}}"
                                               data-original-title="Ver ficha" target="_blank"
                                               class="add-tooltip btn btn-xs btn-default btn-hover-info btn-icon fa fa-search"></a>
                                            <a href="{{route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha, 'op' => 'download'])}}"
                                               data-original-title="Descargar"
                                               class="add-tooltip btn btn-xs btn-default btn-hover-mint btn-icon fa fa-download"></a>
                                            @if($ficha->semestre == config('settings')->semestre)
                                                <a href="{{route('trabajador.docente.edit', [$ficha->trabajador, $ficha])}}"
                                                   data-original-title="Modificar"
                                                   class="add-tooltip btn btn-default btn-hover-primary btn-xs btn-icon fa fa-edit"></a>
                                                <button type="submit" data-original-title="Eliminar"
                                                        class="add-tooltip btn btn-xs btn-default btn-hover-danger btn-icon fa fa-remove"></button>
                                            @endif
                                        </div>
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
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/datatables.js')}}"></script>
    <script>
        $('#docentes_table').DataTable();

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
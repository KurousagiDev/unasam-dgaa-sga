@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Configuraciones</h1>
    <p class="text-light">Listado general de configuraciones semestrales</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-body table-responsive">
                    <div class="row">
                        <a class="btn btn-primary btn-labeled fa fa-plus" href="{{route('configuraciones.create')}}">Nueva configuración</a>
                        <a class="btn btn-mint btn-labeled fa fa-calendar" href="{{route('configuraciones.activar_horarios')}}">Activar carga y horarios</a>
                        <a class="btn btn-info btn-labeled fa fa-check-square-o" href="{{route('configuraciones.lecturas_anuncios')}}">Lectura de anuncios</a>
                    </div>
                    <hr>
                    <table class="table" id="tabla_semestres">
                        <thead>
                        <tr>
                            <th>Semestre</th>
                            <th>Activo</th>
                            <th>Actas</th>
                            <th>Matricula</th>
                            <th>Monto de matrícula</th>
                            <th>Cursos máximos</th>
                            <th>Permitir adelantar cursos</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($configuraciones as $configuracion)
                            <tr>
                                <td>{{$configuracion->semestre}}</td>
                                <td>
                                    @if($configuracion->activo)
                                        <div class="label label-success">Sí</div>
                                    @else
                                        <div class="label label-danger">No</div>
                                    @endif
                                </td>
                                <td>
                                    @if($configuracion->actas)
                                        <div class="label label-success">Sí</div>
                                    @else
                                        <div class="label label-danger">No</div>
                                    @endif
                                </td>
                                <td>
                                    @if($configuracion->matrícula)
                                        <div class="label label-success">Sí</div>
                                    @else
                                        <div class="label label-danger">No</div>
                                    @endif
                                </td>
                                <td class="text-right">S/ {{sprintf('%.2f',$configuracion->monto_matricula)}}</td>
                                <td>
                                    @if($configuracion->numero_maximo_cursos)
                                        <div class="label label-success">Sí</div>
                                    @else
                                        <div class="label label-danger">No</div>
                                    @endif
                                </td>
                                <td>
                                    @if($configuracion->permitir_adelantar_cursos)
                                        <div class="label label-success">Sí</div>
                                    @else
                                        <div class="label label-danger">No</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a class="btn btn-primary btn-labeled fa fa-pencil" href="{{route('configuraciones.edit', $configuracion->id)}}">Editar</a>
                                    </div>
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
@section('js')
    <script>
        //$("#tabla_semestres").DataTable();
    </script>
@endsection
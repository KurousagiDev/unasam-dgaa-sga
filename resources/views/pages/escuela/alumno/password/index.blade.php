@extends('layout.principal')
@section('pagetitle', 'Contraseñas de los alumnos')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow"></h1>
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
                    <input type="hidden" id="fichas" value="{{$fichas}}">
                    <table class="table table-bordered table-hover" id="fichas_table">
                        <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Observaciones</th>
                            <th>Semestre</th>
                            {{--<th>Estado</th>--}}
                            <th>Fecha de registro</th>
                            <th>Ultima modificacion</th>
                            <th>Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($fichas as $ficha)
                            {{-- @if ($ficha->estado == 'Aprobado')
                                  <tr class="success">
                              @elseif ($ficha->estado == 'Denegado')
                                  <tr class="danger">
                              @else
                                  <tr class="warning" id="ficha{{$ficha->id}}">
                                      @endif--}}
                            <tr id="ficha{{$ficha->id}}">
                                <td>{{$ficha->alumno->NombreCompleto}}</td>
                                <td>{{substr($ficha->observaciones?$ficha->observaciones:'--------', 0,25)}}...</td>
                                <td>{{$ficha->semestre}}</td>
                                {{-- <td>
                                      @if ($ficha->estado == 'Aprobado')
                                          <span class="label label-success">{{$ficha->estado}}</span>
                                      @elseif ($ficha->estado == 'Denegado')
                                          <span class="label label-danger">{{$ficha->estado}}</span>
                                      @else
                                          <span class="label label-warning">{{$ficha->estado}}</span>
                                      @endif
                                  </td>
                                  --}}
                                <td>{{$ficha->created_at}}</td>
                                <td>{{$ficha->updated_at}}</td>
                                <td>
                                    <form action="{{route('alumno.ficha.destroy',[$alumno,$ficha])}}" method="POST">
                                        {{csrf_field()}}
                                        {{method_field('DELETE')}}
                                        <div class="btn-group">
                                            <a href="{{route('alumno.ficha.show', [$alumno,$ficha])}}"
                                               class="btn btn-info btn-xs btn-labeled fa fa-external-link">
                                                Ver ficha
                                            </a>
                                            {{--
                                            @if ($ficha->estado != 'Denegado')
                                                <a href="#"
                                                   class="btn btn-purple btn-xs btn-labeled fa fa-line-chart">
                                                    Reporte
                                                </a>
                                            @endif
                                            --}}
                                            @if ($ficha->semestre == config('settings')->semestre)
                                                <button type="submit"
                                                        class="btn btn-danger btn-xs btn-labeled fa fa-trash">
                                                    Eliminar
                                                </button>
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
@section('containerclass','aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($escuelas as $escuela)
            <a href="{{route('escuela.alumno.password.index', $escuela)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$escuela->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$escuela->nombre}}</p>
                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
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
        $(document).ready(function () {
            $.niftyNav('collapse');
            $("#fichas_table").dataTable({});
        });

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
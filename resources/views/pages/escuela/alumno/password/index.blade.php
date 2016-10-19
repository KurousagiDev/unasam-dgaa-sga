@extends('layout.principal')
@section('pagetitle', 'Contraseñas de los alumnos - ' . $escuela->nombre)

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
                    <h3 class="panel-title">Lista de contraseñas de los alumnos - {{$escuela->nombre}}</h3>
                </div>
                <div class="panel-body">

                    <div class="row">
                        <form action="">
                            <div class="col-md-3">
                                <label class="form-checkbox form-icon active form-text">
                                    <input type="checkbox" name="matriculados" v-model="matriculados" checked
                                           value="true"> Buscar solo alumnos activos</label>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary btn-labeled fa fa-search" type="submit">
                                    Buscar
                                </button>
                            </div>
                        </form>
                    </div>

                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-condensed" id="table_passwords_alumno"
                               style="font-size: 12px">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Apellidos y Nombres</th>
                                <th>Password</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($alumnos as $alumno)
                                <tr>
                                    <td>{{$alumno->alumno}}</td>
                                    <td>{{$alumno->NombreCompleto}}</td>
                                    <td>{{$alumno->password}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-bright aside-in')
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
    <script>
        $(document).ready(function () {
            $("#table_passwords_alumno").DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.12/i18n/Spanish.json'
                },
                pageLength: 100,
                dom: 'lBfrtip',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Excel',
                        className: 'btn btn-default btn-labeled fa fa-file-excel-o pad-all'
                    },
                    {
                        extend: 'print',
                        text: 'Imprimir',
                        className: 'btn btn-default btn-labeled fa fa-print pad-all',
                        customize: function (win) {
                            $(win.document.body)
                                    .css('font-size', '8pt !important')
                                    .prepend(
                                            '<img src="/images/logo_fras_lg.png" style="position:absolute; top:0; left:0;" />'
                                    );

                            $(win.document.body).find('table')
                                    .addClass('compact')
                                    .addClass('table-condensed')
                                    .css('font-size', '7pt');
                        }
                    }]
            });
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
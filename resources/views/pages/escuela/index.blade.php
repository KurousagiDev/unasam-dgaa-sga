@extends('layout.principal')
@section('pagetitle', 'Lista de alumnos matriculados por escuela')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Escuela</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12" id="ficha_index">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Lista de alumnos matriculados por escuela</h3>
                </div>
                <div class="panel-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-condensed" id="table_data"
                               style="font-size: 12px">
                            <thead>
                            <tr>
                                <th>Abreviación</th>
                                <th>Escuela</th>
                                <th>N° matriculados</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($escuelas as $escuela)
                                <tr>
                                    <td>{{$escuela->abreviatura}}</td>
                                    <td>{{$escuela->nombre}}</td>
                                    <td>{{$escuela->alumnos()->count()}}</td>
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
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/datatables.js')}}"></script>
    <script>
        $(document).ready(function () {
            $("#table_data").DataTable({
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
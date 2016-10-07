@extends('print.layout')

@section('title', 'Alumnos en riesgo académico - '. $escuela->nombre . ' - ' . $semestre)

@section('content')
    <div class="container-fluid">
        @if(!$excel)
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        @endif
        <div class="row">
            <div class="col-xs-8">
                <h1>Listado de alumnos en riesgo académico
                </h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{$escuela->nombre}}
                    <small>{{$escuela->facultad->nombre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Semestre: </strong>{{$semestre}}
                </p>
            </div>
            <div class="col-xs-4">

            </div>
        </div>
        <div class="row">
            <table class="table table-bordered table-striped table-condensed {{$excel?'table-hover':''}}" id="table_alumnos">
                <thead class="{{$excel?'bg-dark':''}}">
                <tr>
                    <th>N</th>
                    <th>Código del alumno</th>
                    <th>Apellidos y Nombres</th>
                    <th>Código del curso</th>
                    <th>Curso</th>
                    @if ($incluir_docentes)
                        <th>Docente</th>
                    @endif
                    <th>Veces</th>
                    <th>Matriculado</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($alumnos as $alumno)
                    @if(($solo_matriculados && $alumno->esta_matriculado)||(!$solo_matriculados))
                        <tr style="page-break-inside: avoid">
                            <td>{{ $index=$index+1 }}</td>
                            <td>{{ $alumno->alumno }}</td>
                            <td>{{ utf8_encode($alumno->nombres) }}</td>
                            <td>{{ $alumno->codigo_curso }}</td>
                            <td>{{ utf8_encode($alumno->curso) }}</td>
                            @if ($incluir_docentes)
                                <td>{{ utf8_encode($alumno->docente) }}</td>
                            @endif
                            <td>{{ $alumno->veces }}</td>
                            <td>
                                {{$alumno->esta_matriculado?'Sí':'No'}}
                            </td>
                        </tr>

                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('css')
    @if ($excel)
        <link href="{{elixir('css/main.css')}}" rel="stylesheet">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
    @endif
@endsection
@section('js')
    @if ($excel)
        <script src="{{elixir('js/main.js')}}"></script>
        <script src="{{asset('js/plugins/jszip.min.js')}}"></script>
        <script src="{{asset('js/plugins/datatables.js')}}"></script>
        <script>
            $(document).ready(function () {
                $("#table_alumnos").DataTable({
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
                        }
                    ]
                });
            });
        </script>
    @endif
@endsection
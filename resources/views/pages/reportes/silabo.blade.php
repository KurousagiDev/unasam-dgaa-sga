@extends('layout.principal')
@section('pagetitle','Silabos docentes - ' . $escuela->nombre)
@section('title')
    <h1 class="page-header text-overflow">Inicio</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row">
        <div class="panel panel-primary panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Docentes que han subido su sílabo</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-striped dataTable" id="silabos">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Curso</th>
                                <th>Docente</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($silabos as $silabo)
                                <tr>
                                    <td>{{ $silabo->curso_programado?$silabo->curso_programado->Curso:''}}</td>
                                    <td>{{ $silabo->curso_programado?$silabo->curso_programado->datoscurso->Nombre:''}}</td>
                                    <td>{{ $silabo->curso_programado?$silabo->curso_programado->Nombredocente:''}}</td>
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
@section('css')
    <link rel="stylesheet" href="{{elixir('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{elixir('js/plugins/datatables.js')}}"></script>
    <script>
        $("#silabos").DataTable({
            dom: 'Bfrtip',
            buttons: [
                'print',
                'pdf',
                'excel',
                'columnsToggle'
            ],
            "responsive": true,
            "stateSave": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
            }
        });
        $('#silabos_report').addClass('active');
    </script>
@endsection
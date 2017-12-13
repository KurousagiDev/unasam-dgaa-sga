@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <div class="col-md-8">
        <h1 class="page-header text-overflow">Reporte de matrículados MINEDU
            <small>{{$semestre}}</small>
        </h1>
    </div>
    <div class="col-md-4">
        <form action="">
            <select name="semestre" id="semestre" class="form-control" title="Semestre"
                    onchange="submit()">
                @foreach($semestres as $sem)
                    <option value="{{$sem->Semestre}}" {{$sem->Semestre == $semestre?'selected':''}}>{{$sem->Semestre}}</option>
                @endforeach
            </select>
        </form>
    </div>

@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-body">
                <div class="row table-responsive">
                    <table class="table table-bordered table-condensed" id="tabla_minedu" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th>nombre_carrera</th>
                            <th>sede_matricula</th>
                            <th>tipo_documento</th>
                            <th>numero_documento</th>
                            <th>apellido_paterno</th>
                            <th>apellido_materno</th>
                            <th>nombres</th>
                            <th>nota_promedio</th>
                            <th>escala_pago</th>
                            <th>periodo_lectivo_ingreso</th>
                            <th>primer_periodo_lectivo_matricula</th>
                            <th>periodo_lectivo_matricula</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($matriculados as $matriculado)
                            <tr>
                                <td>{{ utf8_encode($matriculado->nombre_carrera) }}</td>
                                <td>{{ $matriculado->sede_matricula}}</td>
                                <td>{{ $matriculado->tipo_documento}}</td>
                                <td>{{ $matriculado->numero_documento}}</td>
                                <td>{{ utf8_encode($matriculado->apellido_paterno)}}</td>
                                <td>{{ utf8_encode($matriculado->apellido_materno)}}</td>
                                <td style="white-space: nowrap">{{ $matriculado->nombres}}</td>
                                <td>{{ $matriculado->nota_promedio}}</td>
                                <td>{{ $matriculado->escala_pago}}</td>
                                <td>{{ $matriculado->periodo_lectivo_ingreso}}</td>
                                <td>{{ $matriculado->primer_periodo_matricula?:'--'}}</td>
                                <td>{{ $matriculado->periodo_lectivo_matricula?:'--'}}</td>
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
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .pad-hor {
            pad-left: 10px;
            pad-right: 10px;
            pad-top: 0;
            pad-bottom: 0;
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla_minedu").DataTable();
        })
    </script>
@endsection

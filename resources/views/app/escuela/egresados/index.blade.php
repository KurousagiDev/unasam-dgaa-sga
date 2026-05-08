@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Alumnos egresados</h1>
@endsection
@section('breadcrumb')
    <li>{{ $escuela->nombre }}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Alumnos egresados</h3>
                </div>
                <div class="panel-body">
                    @include('app.escuela._selector_escuelas', compact('semestres', 'escuelas') + ['modulo' => 'egresados', 'exportable' => true])
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <p style="font-size: 18px">
                                    <strong>Atención</strong><br>Se muestran los alumnos que cumplieron con aprobar el número de créditos necesarios para completar
                                    su plan curricular.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            @if (count($egresados) > 0)
                                <table class="table table-bordered" id="table">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Código</th>
                                            <th rowspan="2">Alumno</th>
                                            <th rowspan="2">Email</th>
                                            <th colspan="2" class="text-center">Creditos necesarios</th>
                                            <th colspan="2" class="text-center">Creditos aprobados</th>
                                            <th colspan="3" class="text-center">Promedios</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Obligatorios</th>
                                            <th class="text-center">Electivos</th>
                                            <th class="text-center">Obligatorios</th>
                                            <th class="text-center">Electivos</th>
                                            <th class="text-center">Ponderado</th>
                                            <th class="text-center">Ponderado <br> Aprobados</th>
                                            <th class="text-center">Semestre</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($egresados as $egresado)
                                            <tr>
                                                <td>{{ $egresado->codigo }}</td>
                                                <td>{{ $egresado->nombre_completo }}</td>
                                                <td>{{ $egresado->email }}</td>
                                                <td class="text-center">{{ $egresado->obligatorios_aprobados }}</td>
                                                <td class="text-center">{{ $egresado->electivos_aprobados }}</td>
                                                <td class="text-center">{{ $egresado->obligatorios_necesarios }}</td>
                                                <td class="text-center">{{ $egresado->electivos_necesarios }}</td>
                                                <td class="text-center">{{ $egresado->promedio_ponderado }}</td>
                                                <td class="text-center">{{ $egresado->promedio_ponderado_aprobados }}</td>
                                                <td class="text-center">{{ $egresado->promedio_semestre }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-danger">
                                    <p>
                                        No se han encontrado alumnos egresados para este semestre.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{ $escuela->id }}',
                semestre_id: '{{ $semestre }}'
            },
            created: function(){
                $("#escuela_egresados_index").addClass('active-sub active')
            },
            methods: {
                iniciarTabla: function() {
                    $("#table").DataTable();
                }
            }
        });
    </script>
@endsection

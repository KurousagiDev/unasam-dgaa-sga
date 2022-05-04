@extends('print.layout')

@section('title', 'Requerimientos de materias - ' . $departamento->nombre)
{{-- Titulo --}}

{{-- Contenido --}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h2>{{ $departamento->nombre }}
                    <small>{{ $semestre->Semestre }}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Requerimientos de materias</h3>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-condensed table-hover" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th>Escuela</th>
                            <th>Currícula</th>
                            <th>Código</th>
                            <th>Curso</th>
                            <th>Créd.</th>
                            <th>HT</th>
                            <th>HP</th>
                            <th>Ciclo</th>
                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                <th class="text-center">Predicción <br> de matriculados</th>
                            @else
                                <th class="text-center">Prematriculados</th>
                            @endif
                            <th>Ingresantes</th>
                            <th>Solicitado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos as $curso)
                            <tr>
                                <td>{{ ($curso->escuela) }}</td>
                                <td>{{ $curso->curricula_id }}</td>
                                <td style="white-space: nowrap">{{ $curso->curso_id }}</td>
                                <td>{{ ($curso->curso) }}</td>
                                <td class="text-center">{{ $curso->creditos }}</td>
                                <td class="text-center">{{ $curso->horas_teoria }}</td>
                                <td class="text-center">{{ $curso->horas_practica }}({{ $curso->horas_reales }})
                                </td>
                                <td class="text-center">{{ $curso->ciclo_romano }}</td>
                                @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                <td class="text-center">{{ $curso->alumnos_prediccion_count }}</td>
                                @else
                                <td class="text-center">{{ $curso->alumnos_count }}</td>
                                @endif
                                <td class="text-center">{{ $curso->ingresantes_count }}</td>

                                <td>
                                    @if ($curso->solicitado)
                                        <div class="label label-success">Solicitado</div>
                                    @else
                                        <div class="label label-danger">No</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

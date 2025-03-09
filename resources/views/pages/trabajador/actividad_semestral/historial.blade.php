@extends('print.layout')

{{-- Cabecera --}}

@section('pagetitle', 'Declaración de actividad semestral - ' . $trabajador->NombreCompleto)
{{-- Content --}}
@section('content')
    <div class="col-xs-12" id="app">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}" style="float: left;" width="250px" height="70px"
                    alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-10">
                <h2 class="mar-no">{{ $trabajador->NombreCompleto }}
                </h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h3>Declaración de Actividad Semestral
                    <small>{{ $semestre }}</small>
                </h3>
            </div>
        </div>
        <br>
        <div class="col-xs-12">
            <h4>I. Datos actualizados del docente</h4>
            <div class="row">
                <table class="table table-condensed table-bordered" style="font-size: 11px">
                    <tbody>
                        <tr>
                            <th>Apellidos y Nombres Completos</th>
                            <th>Condición</th>
                            <th>Categoria</th>
                            <th>Regimen de dedicación</th>
                            <th>Departamento académico</th>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>{{ encode($trabajador->NombreCompleto) }}</td>
                            <td>{{ encode($trabajador->condicion->Descripcion) }}</td>
                            <td>{{ encode($trabajador->categoria->Descripcion) }}</td>
                            <td>{{ encode($trabajador->dedicacion->Descripcion) }}</td>
                            <td>{{ encode($trabajador->departamento->nombre) }}</td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <th>Dirección actual</th>
                            <th>Teléfono</th>
                            <th>Celular</th>
                            <th>Fecha de nacimiento</th>
                            <th>Fecha de ingreso a la UNASAM</th>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>{{ encode($trabajador->Direccion) }}</td>
                            <td>{{ $trabajador->Telefono }}</td>
                            <td>{{ $trabajador->Celular }}</td>
                            <td>{{ $trabajador->FechaNacimiento }}</td>
                            <td>{{ $trabajador->FechaIngreso }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <br>
            <h4 class="mar-no">II. Distribución horaria semanal</h4>

            <div class="row">
                <table class="table table-condensed table-bordered" style="font-size: 11px">
                    <tbody>
                        <tr>
                            <th colspan="3">1. Carga académica
                            </th>
                            <th colspan="6" class="text-right">AÑO Y SEMESTRE ACADÉMICO: {{ $semestre }}</th>
                        </tr>
                        <tr>
                            <th colspan="2" width="35%">Materias asignadas</th>
                            <th>Ciclo</th>
                            <th width="25%">Escuela</th>
                            <th>Créditos</th>
                            <th>HT</th>
                            <th>HP</th>
                            <th width="10%">Total horas</th>
                            <th></th>
                        </tr>
                    </tbody>
                    <tbody>
                        @foreach ($cursos as $key => $curso)
                            <tr>
                                <td colspan="2">{{ $key + 1 }}. {{ encode($curso->nombre) }}</td>
                                <td>{{ $curso->ciclo }}</td>
                                <td>{{ encode($curso->escuelita) }}</td>
                                <td>{{ $curso->numerocreditos }}</td>
                                <td>{{ $curso->horasteoria }}</td>
                                <td>{{ $curso->horaspractica }}</td>
                                <td>{{ $curso->horasteoria + $curso->horaspractica }}</td>
                                @if ($key == 0)
                                    <td rowspan="{{ count($cursos) }}" class="text-center text-bold">
                                        TOTAL HORAS SEMANAL
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tr>
                        <td colspan="7"></td>
                        <td>{{ $actividad_semestre->horas->horas_carga }}
                            <input type="hidden" v-model="actividad.horas.horas_carga"
                                value="{{ $cursos->sum('horasteoria') + $cursos->sum('horaspractica') }}">
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="9"></td>
                    </tr>
                    <tbody>
                        <tr>
                            <td colspan="4"><b>2. Preparación de clases y evaluaciones</b><br>
                                60% de la carga académica total
                            </td>
                            <td colspan="4"></td>
                            <td class="text-center">{{ $actividad_semestre->horas->horas_preparacion }}
                                <input type="hidden" v-model="actividad.horas.horas_preparacion"
                                    value="{{ round(($cursos->sum('horasteoria') + $cursos->sum('horaspractica')) * 0.6, 0) }}">
                            </td>

                        </tr>
                        <tr>
                            <td colspan="4"><b>3. Tutoría y consejería estudiantil</b><br>(02 horas/curso)</td>
                            <td colspan="4"></td>
                            <td class="text-center">{{ $actividad_semestre->horas->horas_tutoria }}
                                <input type="hidden" v-model="actividad.horas.horas_tutoria"
                                    value="{{ count($cargas) * 2 }}">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>4. Investigación</b></td>
                            <td colspan="4">
                                {{ isset($actividad_semestre->investigacion) ? $actividad_semestre->investigacion : '' }}
                            </td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_investigacion }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>5. Responsabilidad Social, Proyección Social y Extensión
                                    Universitaria</b><br>(Máximo 02 horas
                                semanales)
                            </td>
                            <td colspan="4">
                                {{ isset($actividad_semestre->proyeccion) ? $actividad_semestre->proyeccion : '' }}</td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_proyeccion }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>6. Cargos directivos</b><br>Director de la unidad de investigación,
                                Director de la unidad de postgrado,
                                Jefe de laboratorio, Jefe de sección, Secretario de consejo de facultad, Otros cargos
                                similares. Otros cargos similares.
                            </td>
                            <td colspan="4">
                                @foreach ($actividad_semestre->cargos as $cargo)
                                    - {{ $cargo }} <br>
                                @endforeach
                            </td>
                            <td class="text-center mar-no pad-no">

                                {{ $actividad_semestre->horas->horas_cargos }}

                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>7. Autoridades</b><br>Decanos, Directores generales, Directores y Jefes
                                de Oficina, Directores de Escuela, Director de Departamento.
                            </td>
                            <td colspan="4">
                                @foreach ($actividad_semestre->autoridades as $autoridad)
                                    - {{ $autoridad }} <br>
                                @endforeach
                            </td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_autoridades }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>8. Comisiones Permanentes</b><br>(Mínimo 02 horas
                                semanales)
                            </td>
                            <td colspan="4">
                                @foreach ($actividad_semestre->comisiones_permanentes as $comision)
                                    - {{ $comision }} <br>
                                @endforeach
                            </td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_comision_permanente }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>9. Comisiones Transitorias</b><br>Jurado de Tesis, Asesor de Tesis, Apoyo
                                Adm, Asesor de prácticas pre profesionales, Organización de eventos, etc.<br>(Mínimo 02
                                horas
                                semanales)
                            </td>
                            <td colspan="4">
                                @foreach ($actividad_semestre->comisiones_transitorias as $comision)
                                    - {{ $comision }} <br>
                                @endforeach
                            </td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_comision_transitorias }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>10. Producción Intelectual</b><br>Formulación y desarrollo de proyectos,
                                Publicaciones, Otros similares.<br>(Mínimo 02 horas semanales)
                            </td>
                            <td colspan="4">
                                @foreach ($actividad_semestre->producciones as $produccion)
                                    - {{ $produccion }} <br>
                                @endforeach
                            </td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_produccion }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>11. Capacitación</b><br>(Mínimo 01 hora semanal)
                            </td>
                            <td colspan="4">
                                {{ isset($actividad_semestre->capacitacion) ? $actividad_semestre->capacitacion : '' }}</td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_capacitacion }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>12. Registro de información digital</b><br>(Mínimo 02 horas semanales /
                                materia)
                            </td>
                            <td colspan="4">{{ isset($actividad_semestre->registro) ? $actividad_semestre->registro : '' }}
                            </td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_registro_digital }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>13. Elaboración de material digital</b><br>(Mínimo 02 horas semanales /
                                materia)
                            </td>
                            <td colspan="4">
                                {{ isset($actividad_semestre->elaboracion) ? $actividad_semestre->elaboracion : '' }}</td>
                            <td class="text-center mar-no pad-no">
                                {{ $actividad_semestre->horas->horas_elaboracion_digital }}
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4"><b>14.Actividades con grupos de interés</b>
                            </td>
                            <td colspan="4">
                                @if (isset($actividad_semestre->grupos_interes))
                                    @foreach ($actividad_semestre->grupos_interes as $grupo)
                                        - {{ $grupo }} <br>
                                    @endforeach
                                @endif
                            </td>
                            <td class="text-center mar-no pad-no">
                                @if (isset($actividad_semestre->horas->horas_grupos_interes))
                                    {{ $actividad_semestre->horas->horas_grupos_interes }}
                                @else
                                    0
                                @endif
                            </td>
                        </tr>
                    </tbody>
                    <tr>
                        <th colspan="8" class="text-right">TOTAL DE HORAS SEMANALES (Mínimo 40)</th>
                        <th class="text-center">
                            {{ $horas }}
                        </th>
                    </tr>
                </table>
            </div>
            <div class="row">

                <div style="position: absolute; opacity: 0.35">
                    <h2 class="text-primary" style="font-size: 60px">Copia de auditoría. <br> Documento creado el
                        {{ $actividad->created_at }}</h2>
                </div>
                <div class="col-md-12">
                    {{-- <b>Declaro bajo juramento que la información consignada en este documento es veraz.</b> --}}
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 pull-right">

                    Huaraz, {{ $actividad->created_at->format('d/m/Y') }}
                </div>
            </div>
            <hr>
            <div class="row" style="padding-top: 100px">
                <div class="col-md-4 pull-left text-center">
                    ____________________________________________
                    <br>
                    Firma docente
                </div>
                <div class="col-md-4 col-md-offset-4 pull-right text-center">
                    ____________________________________________
                    <br>
                    Firma director de departamento
                </div>
            </div>
            <div class="row">
                
                @if ($actividad->trashed())
                    <div style="position: absolute; opacity: 0.35">
                        <h2 class="text-danger" style="font-size: 72px">Documento eliminado. <br> Fue eliminado el
                            {{ $actividad->deleted_at }}</h2>
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th,
        table,
        tbody,
        tbody {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }

        th {
            border-top-width: 3px !important;
        }

        tr {
            page-break-inside: avoid !important;
        }

        td {
            padding: 3px !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                actividad: {
                    horas: {},
                    cargo: '',
                    autoridad: '',
                    cargos: [],
                    autoridades: [],
                    comisiones_permanentes: [],
                    comision_permanente: '',
                    comisiones_transitorias: [],
                    comision_transitoria: '',
                    producciones: [],
                    produccion: ''
                },
            },
            ready: function() {
                this.fetchActividad();
            },
            methods: {
                saveActividad: function() {
                    var self = this;
                    swal({
                        title: "Guardar Actividad Semestral",
                        text: "¿Está seguro de que desea guardar estos datos?",
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: 'Sí, validar',
                        showLoaderOnConfirm: true
                    }, function() {
                        self.$http.post('.', self.$data).then(function(response) {
                            swal('Completado', 'Ficha guardada', 'success');
                        }).catch(function(response) {
                            swal('Completado', 'Ficha guardada', 'success');
                        });
                    });
                },
                fetchActividad: function() {
                    this.$http.get('', {
                        ajax: true
                    }).then(function(response) {
                        if (response.data) {
                            // console.log(response.data.contenido)
                            this.actividad = JSON.parse(response.data.contenido).actividad;
                        }
                    });
                },
                editItem: function(item) {
                    $(item).modal('toggle');
                },
                addItem: function(item, stack) {
                    if (item.length > 0) {
                        stack.push(item);
                    }
                },
                removeItem: function(item, stack) {
                    stack.$remove(item);
                }
            },
            computed: {
                total_horas: function() {
                    sum = 0;
                    for (var i in this.actividad.horas) {
                        sum = parseInt(this.actividad.horas[i]) + sum;
                    }
                    return sum;
                }
            }
        });
    </script>
@endsection

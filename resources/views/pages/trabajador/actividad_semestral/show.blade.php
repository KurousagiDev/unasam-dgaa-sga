@extends('print.layout')

{{--isset(Cabecera--}}

@section('pagetitle', 'Declaración de actividad semestral - ' . $trabajador->NombreCompleto)
{{--isset(Content--}}
@section('content')
    <div class="col-xs-12" id="app">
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
        <div class="row">
            <div class="col-xs-10">
                <h2>{{$trabajador->NombreCompleto}}
                </h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h3>Declaración de Actividad Semestral
                    <small>2017-1</small>
                </h3>
            </div>
        </div>

    <div class="col-xs-12">
        <h4>I. Datos actualizados del docente</h4>
        <div class="row">
            <table class="table table-condensed table-bordered">
                <tbody>
                <tr>
                    <th>Apellidos y Nombres Completos</th>
                    <th>Condición</th>
                    <th>Categoria</th>
                    <th>Regimen de dedicación</th>
                    <th>Regimen de dedicación</th>
                </tr>
                </tbody>
                <tbody>
                <tr>
                    <td>{{utf8_encode($trabajador->NombreCompleto)}}</td>
                    <td>{{utf8_encode($trabajador->condicion->Descripcion)}}</td>
                    <td>{{utf8_encode($trabajador->categoria->Descripcion)}}</td>
                    <td>{{utf8_encode($trabajador->dedicacion->Descripcion)}}</td>
                    <td>{{utf8_encode($trabajador->departamento->nombre)}}</td>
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
                    <td>{{$trabajador->Direccion}}</td>
                    <td>{{$trabajador->Telefono}}</td>
                    <td>{{$trabajador->Celular}}</td>
                    <td>{{$trabajador->FechaNacimiento}}</td>
                    <td>{{$trabajador->FechaIngreso}}</td>
                </tr>
                </tbody>
            </table>
        </div>
        <h4>II. Distribución horaria semanal</h4>

        <div class="row">
            <table class="table table-condensed table-bordered">
                <tbody>
                <tr>
                    <th colspan="9">1. Carga académica <span
                                class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{config('settings')->semestre}}</span>
                    </th>
                </tr>
                <tr>
                    <th colspan="2" width="35%">Cursos asignados</th>
                    <th>Ciclo</th>
                    <th width="25%">Escuela</th>
                    <th>Creditos</th>
                    <th>HT</th>
                    <th>HP</th>
                    <th width="10%">Total horas</th>
                    <th></th>
                </tr>
                </tbody>
                <tbody>
                @foreach($cursos as $key=>$curso)
                    <tr>
                        <td colspan="2">{{$key+1}}. {{utf8_encode($curso->nombre)}}</td>
                        <td>{{$curso->ciclo}}</td>
                        <td>{{utf8_encode($curso->escuelita) }}</td>
                        <td>{{$curso->numerocreditos}}</td>
                        <td>{{$curso->horasteoria}}</td>
                        <td>{{$curso->horaspractica}}</td>
                        <td>{{$curso->horasteoria + $curso->horaspractica}}</td>
                        @if($key==0)
                            <td rowspan="{{count($cursos)}}" class="text-center text-bold">
                                TOTAL HORAS SEMANAL
                            </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
                <tr>
                    <td colspan="7"></td>
                    <td>{{$cursos->sum('horasteoria') + $cursos->sum('horaspractica')}}
                        <input type="hidden" v-model="actividad.horas.horas_carga"
                               value="{{$cursos->sum('horasteoria') + $cursos->sum('horaspractica')}}">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="9"></td>
                </tr>
                <tbody>
                <tr>
                    <td colspan="3"><b>2. Preparación de clases y evaluaciones</b><br>
                        60% de la carga académica total
                    </td>
                    <td colspan="5"></td>
                    <td class="text-center">{{round(($cursos->sum('horasteoria') + $cursos->sum('horaspractica'))*0.6,0)}}
                        <input type="hidden" v-model="actividad.horas.horas_preparacion"
                               value="{{round(($cursos->sum('horasteoria') + $cursos->sum('horaspractica'))*0.6,0)}}">
                    </td>

                </tr>
                <tr>
                    <td colspan="3"><b>3. Tutoría y consejería estudiantil</b><br>(02 horas/curso)</td>
                    <td colspan="5"></td>
                    <td class="text-center">{{count($cargas) * 2}}
                        <input type="hidden" v-model="actividad.horas.horas_tutoria"
                               value="{{count($cargas) * 2}}">
                    </td>
                </tr>
                <tr>
                    <td colspan="3"><b>4. Investigación</b><br>(Mínimo 03 horas semanales)</td>
                    <td colspan="5">
                        {{isset($actividad_semestre->investigacion)?$actividad_semestre->investigacion:''}}
                    </td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_investigacion}}
                    </td>
                </tr>
                <tr>
                    <td colspan="3"><b>5. Proyección Social y Extención Universitaria</b><br>(Mínimo 02 horas
                        semanales)
                    </td>
                    <td colspan="5">{{isset($actividad_semestre->proyeccion)?$actividad_semestre->proyeccion:''}}</td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_proyeccion}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><b>6. Cargos directivos</b><br>Director de la unidad de investigación,
                        Director de la unidad de postgrado,
                        Jefe de laboratorio, Jefe de sección, Secretario de consejo de facultad, Otros cargos
                        similares. Libre y balanceada disponibilidad
                        de horas semanales que compromete a este rubro.
                    </td>
                    <td>
                    </td>
                    <td colspan="5">
                        @foreach($actividad_semestre->cargos as $cargo)
                            -  {{$cargo}} <br>
                        @endforeach
                    </td>
                    <td class="text-center mar-no pad-no">

                        {{$actividad_semestre->horas->horas_cargos}}

                    </td>
                </tr>
                <tr>
                    <td colspan="2"><b>7. Autoridades</b><br>Decanos, Directores generales, Directores y Jefes
                        de Oficina, Directores de Escuela, Director de Departamento,
                        Libre y balanceada disponibilidad de horas semanales que compromete a este rubro.
                    </td>
                    <td>
                    </td>
                    <td colspan="5">
                        @foreach($actividad_semestre->autoridades as $autoridad)
                            -  {{$autoridad}} <br>
                        @endforeach
                    </td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_autoridades}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><b>8. Comisiones Permanentes</b><br>(duración mínima un año)<br>(02 horas
                        semanales)
                    </td>
                    <td>
                    </td>
                    <td colspan="5">
                        @foreach($actividad_semestre->comisiones_permanentes as $comision)
                            -  {{$comision}} <br>
                        @endforeach
                    </td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_comision_permanente}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><b>9. Comisiones Transitorias</b><br>Jurado de Tesis, Asesor de Tesis, Apoyo
                        Adm, Asesor de prácticas pre profesionales, Organización de eventos, etc.<br>(02 horas
                        semanales)
                    </td>
                    <td>
                    </td>
                    <td colspan="5">
                        @foreach($actividad_semestre->comisiones_transitorias as $comision)
                            -  {{$comision}} <br>
                        @endforeach
                    </td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_comision_transitorias}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><b>10. Producción Intelectual</b><br>Formulación y desarrollo de proyectos,
                        Publicaciones, Otros similares.<br>(01 hora semanal)
                    </td>
                    <td>
                    </td>
                    <td colspan="5">
                        @foreach($actividad_semestre->producciones as $produccion)
                            -  {{$produccion}} <br>
                        @endforeach
                    </td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_produccion}}
                    </td>
                </tr>
                <tr>
                    <td colspan="3"><b>11. Capacitación</b><br>(Mínimo 01 hora semanal)
                    </td>
                    <td colspan="5"></td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_capacitacion}}
                    </td>
                </tr>
                <tr>
                    <td colspan="3"><b>12. Registro de información digital</b><br>(Mínimo 02 horas semanales /
                        materia)
                    </td>
                    <td colspan="5">{{isset($actividad_semestre->registro)?$actividad_semestre->registro:''}}</td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_registro_digital}}
                    </td>
                </tr>
                <tr>
                    <td colspan="3"><b>13. Elaboración de material digital</b><br>(Mínimo 02 horas semanales /
                        materia)
                    </td>
                    <td colspan="5">{{isset($actividad_semestre->elaboracion)?$actividad_semestre->elaboracion:''}}</td>
                    <td class="text-center mar-no pad-no">
                        {{$actividad_semestre->horas->horas_elaboracion_digital}}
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
        <hr>
        <div class="row">
            <div class="col-md-12">
               {{-- <b>Declaro bajo juramento que la información consignada en este documento es veraz.</b>--}}
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 pull-right">

                Huaraz, 8 de Mayo de 2017
            </div>
        </div>
        <hr>
        <div class="row" style="padding-top: 80px">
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
    </div>

    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th, table, tbody, tbody {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }

        th {
            border-top-width: 3px !important;
        }

        tr {
            page-break-inside: avoid !important;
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
            ready: function () {
                this.fetchActividad();
            },
            methods: {
                saveActividad: function () {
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
                            }, function () {
                                self.$http.post('.', self.$data).then(function (response) {
                                    swal('Completado', 'Ficha guardada', 'success');
                                }).catch(function (response) {
                                    swal('Completado', 'Ficha guardada', 'success');
                                });
                            }
                    );
                },
                fetchActividad: function () {
                    this.$http.get('', {
                        ajax: true
                    }).then(function (response) {
                        if (response.data) {
                            // console.log(response.data.contenido)
                            this.actividad = JSON.parse(response.data.contenido).actividad;
                        }
                    });
                },
                editItem: function (item) {
                    $(item).modal('toggle');
                },
                addItem: function (item, stack) {
                    if (item.length > 0) {
                        stack.push(item);
                    }
                },
                removeItem: function (item, stack) {
                    stack.$remove(item);
                }
            },
            computed: {
                total_horas: function () {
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
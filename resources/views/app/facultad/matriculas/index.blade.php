@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Matrículas')
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-md-12">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Seleccione Criterios</h3>
                    </div>
                    <div class="panel-body">
                        <div class="col-md-4 form-group">
                            <label for="semestre" class="control-badge">Semestre: </label>
                            <select v-select="semestre" class="form-control" id="semestre"
                                    name="semestre"
                                    v-model="semestre" style="font-size: 12px">
                                <option value="0">Seleccione el semestre...</option>
                                @foreach($semestres as $semestre)
                                    <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="facultad" class="control-badge">Facultad</label>
                            <select v-select="facultad" class="form-control" id="facultad"
                                    name="facultad"
                                    v-model="facultad" style="font-size: 12px">
                                <option value="0">Seleccione el facultad...</option>
                                @foreach($facultades as $facultad)
                                    <option value="{{$facultad->id}}">{{$facultad->nombre}}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-2 form-group">
                            <div class="form-group text-center">
                                <br>
                                <a :href="link" class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                   id="btn_seleccionar"
                                   data-target="#panel_docentes, #panel_general"
                                   data-toggle="panel-overlay">Seleccionar
                                </a>
                            </div>
                        </div>
                        <div class="col-md-2 form-group">
                            <div class="form-group text-center">
                                <br>
                                <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                                   id="btn_seleccionar"
                                   data-target="#panel_docentes, #panel_general"
                                   data-toggle="panel-overlay">Imprimir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-bordered-primary">
                    <div class="panel-title">
                        <p class="text-bold">Resumen Estadístico (Matrículas) -
                            Facultad
                            de {{$facultad->nombre}}</p>
                    </div>
                    <div class="panel panel-body">
                        <div class="col-md-4">
                            <p class="text-uppercase text-bold text-main ">Resumen general:</p>
                            <div class="panel panel-primary panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Estudiantes</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="media">
                                            <div class="media-right">
                                                <span class="text-4x  text-danger text-bold text-center">{{$total_alumnos}}</span>
                                                <p class="mar-no text-center">Estudiantes matrículados</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <table>
                                                <tbody>
                                                <tr>
                                                    <td width="50%">
                                                        <p>
                                                            <span>Estudiantes varones matrículados</span>
                                                        </p>
                                                    </td>
                                                    <td width="50%">
                                                        <p>
                                                             <span class="pad-lft text-semibold">
                                                                 <span class="text-lg">{{$total_alumnos_m}}</span>
                                                                 <span class="labellabel-success mar-lft">
                                                                     <i class="pci-caret-up text-success"></i>
                                                                     <smal>{{round(100*$total_alumnos_m/($total_alumnos>0?$total_alumnos:1))}}
                                                                         %</smal>
                                                                 </span>
                                                             </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <span>Estudiantes mujeres matrículadas</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-lg">{{$total_alumnos_f}}</span>
                                                                <span class="labellabel-danger mar-lft">
                                                                    <i class="pci-caret-down text-danger"></i>
                                                                    <smal>{{round(100*$total_alumnos_f/($total_alumnos>0?$total_alumnos:1))}}
                                                                        %</smal>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-mint panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Matrículas</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="media">
                                            <div class="media-right">
                                                <span class="text-3x  text-danger text-bold text-center">{{$total_matriculas}}</span>
                                                <p class="mar-no text-left">Matrículas registradas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <table>
                                                <tbody>
                                                <tr>
                                                   <td class="text-center text-bold" colspan="2">En promedio:</td>
                                                </tr>
                                                <tr>
                                                    <td width="45%">
                                                        <p>
                                                            <span>Un estudiante se matriculo  en</span>
                                                        </p>
                                                    </td>
                                                    <td width="55%">
                                                        <p>
                                                             <span class="pad-lft text-semibold">
                                                                 <span class="text-lg">{{round($promedio_general_cm)}} créditos</span>
                                                             </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <span>Un estudiante tuvo</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-lg">{{round($promedio_matriculas)}} matrículas</span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-info panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Recibos de matrícula</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="text-center">
                                                <tbody>
                                                <tr>
                                                    <td width="50%">
                                                        <p>
                                                            <span>Se debió recaudar</span>
                                                        </p>
                                                    </td>
                                                    <td width="50%">
                                                        <p>
                                                             <span class="pad-lft text-semibold">
                                                                 <span class="text-lg">S/. {{$total_a_recaudar}}</span>
                                                             </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <!--tr>
                                                    <td>
                                                        <p>
                                                            <span>Se registro como recaudado</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-lg">S/. {{$total_a_recaudar}}</span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr-->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-dark panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Rendimiento académico</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="text-center">
                                                <tbody>
                                                <tr>
                                                    <td width="50%">
                                                        <p>
                                                            <span>Promedio ponderado acumulado</span>
                                                        </p>
                                                    </td>
                                                    <td width="50%">
                                                        <p>
                                                             <span class="pad-lft text-semibold">
                                                                 <span class="text-lg">{{$ponderado_general}}</span>
                                                             </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <span>Promedio ponderado semestre</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-lg">{{$ponderado_semestre}}</span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            @foreach($resultados as $n=>$result)
                                <div class="panel panel-primary">
                                    <p class="text-uppercase text-bold text-main ">{{$n+1}}) Resumen
                                        escuela profesional de {{$result->escuela}}</p>
                                    <div class="row">
                                        <div class="col-sm-6 col-lg-6">
                                            <div class="panel panel-success panel-colorful">
                                                <div class="pad-all">
                                                    <p class="text-lg text-center text-semibold"><i
                                                                class="demo-pli-data-storage icon-fw"></i>Estudiantes
                                                    </p>
                                                    <p class="mar-no text-bold">
                                                        <span class="pull-right text-bold">{{$result->cant_alumnos}}</span>Estudiantes
                                                        matriculados:
                                                    </p>
                                                    <br>
                                                    <p class="mar-no">
                                                        <span class="pull-right text-bold">{{$result->cant_alumnos_m}}
                                                            ({{round(100*$result->cant_alumnos_m/($result->cant_alumnos>0?$result->cant_alumnos:1))}}
                                                            %) </span>
                                                        Estudiantes varones matriculados:</p>
                                                    <div class="progress progress-sm">
                                                        <div style="width: {{round(100*$result->cant_alumnos_m/($result->cant_alumnos>0?$result->cant_alumnos:1))}}%;"
                                                             class="progress-bar progress-bar-light">
                                                            <span class="sr-only">{{round(100*$result->cant_alumnos_m/($result->cant_alumnos>0?$result->cant_alumnos:1))}}
                                                                %</span>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <p class="mar-no">
                                                        <span class="pull-right text-bold">{{$result->cant_alumnos_f}}
                                                            ({{round(100*$result->cant_alumnos_f/($result->cant_alumnos>0?$result->cant_alumnos:1))}}
                                                            %)</span>
                                                        Estudiantes mujeres matriculadas:</p>
                                                    <div class="progress progress-sm">
                                                        <div style="width: {{round(100*$result->cant_alumnos_f/($result->cant_alumnos>0?$result->cant_alumnos:1))}}%;"
                                                             class="progress-bar progress-bar-light">
                                                            <span class="sr-only">{{round(100*$result->cant_alumnos_f/($result->cant_alumnos>0?$result->cant_alumnos:1))}}
                                                                %</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pad-top text-center">
                                                    <div id="sparkline-area" class="sparklines-full-content"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-lg-6">
                                            <div class="panel panel-info panel-colorful">
                                                <div class="pad-all">
                                                    <p class="text-lg text-center text-semibold">Matrículas
                                                    </p>
                                                    <p class="mar-no text-bold">
                                                        <span class="pull-right text-bold">{{$result->num_matriculas}} </span>Total
                                                        de matrículas registradas:</p>
                                                    <br>
                                                    <p class="mar-no text-bold">
                                                        En promedio:
                                                    </p>
                                                    <br>
                                                    <p class="mar-no text-semibold">
                                                        <span class="pull-right text-bold">{{$result->promedio_creditos_matriculados}}
                                                            créditos </span>- Un estudiante se matriculo en:
                                                    </p>
                                                    <p class="mar-no text-semibold">
                                                        <span class="pull-right text-bold">{{$result->promedio_matriculas}}
                                                            matrículas </span>- Un estudiante tuvo:
                                                    </p>
                                                </div>
                                                <div class="pad-top text-center">
                                                    <div id="sparkline-line" class="sparklines-full-content">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6 col-lg-6">
                                            <div class="panel panel-purple panel-colorful">
                                                <div class="pad-all">
                                                    <p class="text-lg text-center text-semibold">Recibos de
                                                        matrícula</p>
                                                    <p class="mar-no">
                                                        <span class="pull-right text-bold">S/. {{$result->debe_recaudar}}</span>-
                                                        Se debió recaudar:</p>
                                                    <br>
                                                    <!--p class="mar-no">
                                                        <span class="pull-right text-bold">S/. {{$result->debe_recaudar}}</span>-
                                                        Se registro como recaudado:
                                                    </p-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-lg-6">
                                            <div class="panel panel-warning panel-colorful">
                                                <div class="pad-all">
                                                    <p class="text-lg text-center text-semibold">Rendimiento
                                                        académico</p>
                                                    <p class="mar-no text-semibold">
                                                        <span class="pull-right text-bold">{{$result->promedio_ponderado}}</span>Promedio
                                                        ponderado acumulado:</p>
                                                    <br>
                                                    <p class="mar-no text-semibold">
                                                        <span class="pull-right text-bold">{{$result->promedio_semestre}}</span>Promedio
                                                        ponderado del semestre:</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/plugins/easypiechart.min.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                facultad: 0,
                semestre: '{{config('settings.semestre')}}'
            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                this.iniciarGraficoHorariosModificados();

            },
            methods: {
                iniciarGraficoHorariosModificados: function () {
                    $('#grafico_horarios_modificados').easyPieChart({
                        barColor: '#ffffff',
                        scaleColor: '#037684',
                        trackColor: '#037684',
                        lineCap: 'round',
                        lineWidth: 8,
                        onStep: function (from, to, percent) {
                            $(this.el).find('.pie-value').text(Math.round(percent) + '%');
                        }
                    });
                }
            },
            computed: {
                link: function () {
                    return '/facultad/' + this.facultad + '/matriculas/' + this.semestre
                }
            }
        });
    </script>
@endsection
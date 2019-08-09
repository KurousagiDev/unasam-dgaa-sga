@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','silabos_escuela')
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
                        <p class="text-bold">Resumen Estadístico (Sílabos por competencias registrados y validados) -
                            Facultad
                            de {{$facultad->nombre}}</p>
                    </div>
                    <div class="panel panel-body">
                        <div class="col-md-5">
                            <div class="panel panel-default panel-bordered-mint panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Resumen de materias y
                                    secciones aperturadas en la facultad</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="media">
                                            <div class="mar-all">
                                                <span class="text-4x  text-danger text-bold text-center">{{$totalc}}</span>
                                                <p class="mar-no text-center">Materias aperturadas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="media">
                                            <div class="mar-all">
                                                <span class="text-3x  text-dark text-bold text-center">y</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="media">
                                            <div class="mar-all">
                                                <span class="text-4x  text-danger text-bold text-center">{{$totals}}</span>
                                                <p class="mar-no text-center">Secciones aperturadas</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="pad-lft">
                                    <div class="mar-all">
                                        <div class="panel-text">
                                            <p class="text-semibold">Se registraron en total <b
                                                        class="text-2x text-dark"> {{$totalr}} </b> sílabos por
                                                competencias de <b class="text-2x text-dark">{{$totals}} </b>
                                                posibles.</p>
                                        </div>
                                        <div class="progress progress-lg">
                                            <div class="progress-bar progress-bar-{{round(100*$totalr / ($totals>0?$totals:1),2)<=25?'danger':(round(100*$totalr/ ($totals>0?$totals:1),2)<=50?'warning':'info')}}"
                                                 style="width: {{round(100*$totali / ($totals>0?$totals:1),2)}}%;">
                                                            <span class="sr-only">{{round(100*$totalr / ($totals>0?$totals:1),2)}}
                                                                %</span>
                                            </div>
                                            <p class="text-center text-bold text-primary mar-no">{{round(100*$totalr / ($totals>0?$totals:1),2)}}
                                                %</p>
                                        </div>
                                        <br>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-primary panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Resumen de la
                                    Facultad</p>
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="media">
                                            <div class="media-right">
                                                <span class="text-4x  text-danger text-bold text-center">{{$totalc}}</span>
                                                <p class="mar-no text-center">Sílabos por competencia registrados</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <p>
                                            <span>Sílabos por competencias ingresados</span>
                                            <span class="pad-lft text-semibold">
                                            <span class="text-lg">{{$totalr}}</span>
                                            <span class="labellabel-success mar-lft">
                                                <i class="pci-caret-down text-danger"></i>
                                                <smal>{{round(100*$totalr / ($totals>0?$totals:1),2)}}%</smal>
                                            </span>
                                        </span>
                                        </p>
                                        <p>
                                            <span>Sílabos no ingresados por competencias o subidos en pdf</span>
                                            <span class="pad-lft text-semibold">
                                        <span class="text-lg">{{$totals-$totalr}}</span>
                                            <span class="labellabel-danger mar-lft">
                                                <i class="pci-caret-up text-success"></i>
                                                <smal>{{round(100*($totals-$totalr) / ($totals>0?$totals:1),2)}}
                                                    %</smal>
                                            </span>
                                        </span>
                                        </p>
                                    </div>
                                </div>
                                <hr>
                                <div class="pad-lft">
                                    <p class="text-bold text-uppercase text-warning"> Nota:</p>
                                    <p class="text-muted tex-x2 mar-top text-center">Los sílabos por competencia son
                                        revisados y validados
                                        por los directores de escuela profesional</p>
                                    <br>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            @foreach($nums as $n=>$nu)

                                <div class="panel panel-bordered-primary">
                                    <div class="mar-all">
                                        <p class="text-uppercase text-bold text-main text-center">{{$n+1}}) Resumen
                                            departamento académico de {{$nu->departamento}}</p>
                                        <ul class="list-unstyled">
                                            <li>
                                                <div class="media pad-btm">
                                                    <div class="media-left">
                                                        <span class="text-5x tex-mint text-thin text-main text-bold">{{$nu->total_registrado}}</span>
                                                    </div>
                                                    <div class="media-body">
                                                        <p class="mar-no text-dark text-bold text-2x">Sílabos
                                                            registrados de {{$nu->total_secciones}} posibles</p>
                                                    </div>
                                                    <div class="progress progress-lg">
                                                        <div class="progress-bar progress-bar-{{round(100*$nu->total_registrado / ($nu->total_secciones>0?$nu->total_secciones:1),2)<=25?'danger':(round(100*$nu->total_registrado / ($nu->total_secciones>0?$nu->total_secciones:1),2)<=50?'warning':'info')}}"
                                                             style="width: {{round(100*$nu->total_ingresado / ($nu->num_secciones>0?$nu->num_secciones:1),2)}}%;">
                                                            <span class="sr-only">{{round(100*$nu->total_registrado / ($nu->total_secciones>0?$nu->total_secciones:1),2)}}
                                                                %</span>
                                                        </div>
                                                        <p class="text-center text-bold text-dark mar-no">{{round(100*$nu->total_registrado / ($nu->total_secciones>0?$nu->total_secciones:1),2)}}
                                                            %</p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="pad-btm">
                                                <div class="clearfix">
                                                    <p class="pull-left mar-no text-bold text-primary">
                                                        <b>{{$nu->total_ingresado}}</b> sílabos validados</p>
                                                    <p class="text-center text-2x text-mint mar-no">{{round(100*$nu->total_ingresado / ($nu->total_ingresado>0?$nu->total_ingresado:1),2)}}
                                                        %</p>
                                                </div>
                                                <div class="progress progress">
                                                    <div class="progress-bar progress-bar-success"
                                                         style="width: {{round(100*$nu->total_validado / ($nu->total_ingresado>0?$nu->total_ingresado:1),2)}}%;">
                                                        <span class="sr-only">{{round(100*$nu->total_validado / ($nu->total_ingresado>0?$nu->total_ingresado:1),2)}}
                                                            %</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="clearfix">
                                                    <p class="pull-left mar-no text-danger text-bold">
                                                        <b>{{$nu->total_no_validado}}</b> sílabos no validados</p>
                                                    <p class="text-center  text-2x text-warning mar-no">{{round(100*$nu->total_no_validado / ($nu->total_ingresado>0?$nu->total_ingresado:1),2)}}
                                                        %</p>
                                                </div>
                                                <div class="progress progress">
                                                    <div class="progress-bar progress-bar-danger"
                                                         style="width: {{round(100*$nu->total_no_validado / ($nu->total_ingresado>0?$nu->total_ingresado:1),2)}}%;">
                                                        <span class="sr-only">{{round(100*$nu->total_no_validado / ($nu->total_ingresado>0?$nu->total_ingresado:1),2)}}
                                                            %</span>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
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
                    return '/facultad/' + this.facultad + '/silabo/' + this.semestre + '/departamentoc'
                }
            }
        });
    </script>
@endsection
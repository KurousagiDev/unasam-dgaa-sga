@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','silabos escuelao')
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
                        <p class="text-bold">Resumen Estadístico (Sílabos por objetivos ingresados al SGA -
                            Facultad
                            de {{$facultad->nombre}}</p>
                    </div>
                    <div class="panel panel-body">
                        <div class="col-md-5">
                            <div class="panel panel-default panel-bordered-mint panel-colorful">
                                <p class="text-semibold text-uppercase text-primary text-center">Resumen de materias y
                                    secciones aperturadas en las escuelas profesionales de la facultad</p>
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
                                            <p class="text-semibold text-center">Se ingresaron en total <b
                                                        class="text-2x text-dark"> {{$totali}} </b> sílabos por
                                                objetivos de <b class="text-2x text-dark">{{$totals}} </b>
                                                posibles.</p>
                                        </div>

                                        <div class="progress progress-lg">
                                            <div class="progress-bar progress-bar-{{round(100*$totali / ($totals>0?$totals:1),2)<=25?'danger':(round(100*$totali / ($totals>0?$totals:1),2)<=50?'warning':'info')}}"
                                                 style="width: {{round(100*$totali / ($totals>0?$totals:1),2)}}%;">
                                                <span class="sr-only">{{round(100*$totali / ($totals>0?$totals:1),2)}}
                                                    %</span>
                                                <p class="text-center text-purple text-bold mar-no">{{round(100*$totali / ($totals>0?$totals:1),2)}}
                                                    %</p>
                                            </div>
                                        </div>

                                        <br>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            @foreach($silabosD as $n=>$nu)

                                <div class="panel panel-bordered-primary">
                                    <div class="mar-all">
                                        <p class="text-uppercase text-bold text-main text-center">{{$n+1}}) Resumen
                                            escuela profesional de {{$nu->escuela}}</p>
                                        <ul class="list-unstyled">
                                            <li>
                                                <div class="media pad-btm">
                                                    <div class="media-left">
                                                        <span class="text-5x tex-mint text-thin text-main text-bold">{{$nu->num_sr}}</span>
                                                    </div>
                                                    <div class="media-body">
                                                        <p class="mar-no text-dark text-bold text-2x">Sílabos
                                                            ingresados de {{$nu->num_secciones}} posibles</p>
                                                    </div>
                                                    <p class="text-center text-bold text-success text-2x mar-no">{{round(100*$nu->num_sr / ($nu->num_secciones>0?$nu->num_secciones:1),2)}}
                                                        %</p>
                                                    <div class="progress progress-lg">
                                                        <div class="progress-bar progress-bar-{{round(100*$nu->num_sr / ($nu->num_secciones>0?$nu->num_secciones:1),2)<=25?'danger':(round(100*$nu->num_sr / ($nu->num_secciones>0?$nu->num_secciones:1),2)<=50?'warning':'info')}}"
                                                             style="width: {{round(100*$nu->num_sr / ($nu->num_secciones>0?$nu->num_secciones:1),2)}}%;">
                                                            <span class="sr-only">{{round(100*$nu->num_sr / ($nu->num_secciones>0?$nu->num_secciones:1),2)}}
                                                                %</span>
                                                        </div>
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
                    return '/facultad/' + this.facultad + '/silabo/' + this.semestre + '/escuelao'
                }
            }
        });
    </script>
@endsection
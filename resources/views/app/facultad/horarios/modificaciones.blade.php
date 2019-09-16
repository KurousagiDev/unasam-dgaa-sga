@extends('layout.principal')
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
                        <p class="text-bold">Resumen Estadístico (Modificaciones de horario luego de ser publicados) - Facultad de {{$facultad->nombre}}</p>
                    </div>
                    <div class="panel-body">
                        <div class="col-md-4">
                            <div class="panel">
                                <div class="pad-all bg-{{round(100*$totalmodi / ($total>0?$total:1),2)<=10?'success':(round(100*$totalmodi / ($total>0?$total:1),2)<=20?'warning':'danger')}} text-center">

                                    <!--Placeholder-->
                                    <div id="grafico_horarios_modificados"
                                         data-percent="{{round(100*$totalmodi / ($total>0?$total:1),2)}}"
                                         class="pie-title-center">
                                      <span class="pie-value">{{round(100*$totalmodi / ($total>0?$total:1),2)}}
                                      %</span>
                                    </div>

                                </div>
                                <div class="pad-all text-center">
                                    <p class="text-semibold mar-no">Horarios modificados luego de ser publicados</p>

                                    <p class="text-2x">{{$totalmodi}} de {{$total}}</p>

                                </div>
                            </div>

                        </div>
                        <div class="col-md-8">
                            @foreach($modi as $n=>$m)
                                @php($n+1)
                                <div class="col-md-6">
                                    <div class="panel panel-{{$n==0?'mint':($n==1?'primary':($n==2?'info':($n==3?'primary':($n==4?'success':'mint')))) }} panel-colorful">
                                        <div class="pad-all media">
                                            <div class="media-left">
                                                <i class="pli-calendar icon-4x icon-fw"></i>
                                            </div>
                                            <div class="media-body">
                                                <p class="h3 text-light mar-no media-heading">{{$m->cantidad}} horarios
                                                    modificados
                                                    de {{$m->total}}</p>horarios registrados,
                                                <span>despues de ser publicados</span>
                                            </div>
                                        </div>
                                        <div class="progress progress-xs progress-dark-base mar-no">
                                            <div role="progressbar" aria-valuenow="{{$m->porcentaje*100}}"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100"
                                                 class="progress-bar progress-bar-light"
                                                 style="width: {{$m->porcentaje*100}}%"></div>
                                        </div>
                                        <div class="pad-all text-sm bg-trans-dark">
                                            <span class="text-semibold">{{$m->porcentaje*100}}%</span> de horarios
                                            modificados
                                            en la
                                            escuela de {{$m->escuela}}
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
                    return '/facultad/' + this.facultad + '/modificaciones/' + this.semestre
                }
            }
        });
    </script>
@endsection
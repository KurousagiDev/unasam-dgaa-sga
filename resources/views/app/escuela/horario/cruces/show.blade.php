@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte de estudiantes y matrículas con cruces de horarios por escuela')
{{--Contenido--}}

@section('content')
    <div class="row" id="app">
        @if(user()->esDecano())
        <div class="cold-md-12">
            @foreach($num as $n=>$nu)
            @php($n+1)

                <div class="col-md-4">
                    <div class="panel panel-{{$n==0?'danger':($n==1?'warning':($n==2?'info':($n==3?'primary':($n==4?'success':'mint')))) }}  panel-colorful full middle pad-all">
                        <div class="media-left">
                            <div class="pad-hor">
                                <i class="ti-layers-alt icon-5x"></i>
                            </div>
                        </div>
                        <div class="media-right">
                            <p class="text-4x mar-no text-semibold"><font style="vertical-align: inherit;"><font
                                            style="vertical-align: inherit;">{{$nu->num_m}}</font></font></p>
                            <p class="mar-no text-center"><font style="vertical-align: inherit;"><font
                                            style="vertical-align: inherit;">Estudiantes matriculados en la escuela profesional de {{$nu->escuela}}</font></font></p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
        <div class="col-md-12">
            <div class="col-md-4">
                <div class="row">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title text-center">Seleccione criterios</h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label for="semestre" class="control-badge">Semestre: </label>
                                    <select v-select="semestre" class="form-control" id="semestre"
                                            name="semestre"
                                            v-model="semestre" style="font-size: 12px">
                                        <option value="0">Seleccione el semestre...</option>
                                        @foreach($semestres as $s)
                                            <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label for="escuela" class="control-badge">Escuela</label>
                                    <select v-select="escuela" class="form-control" id="escuela"
                                            name="escuela"
                                            v-model="escuela" style="font-size: 12px">
                                        <option value="0">Seleccione el escuela...</option>
                                        @foreach($escuelas as $escuela)
                                            <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <a :href="link" class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                           id="btn_seleccionar"
                                           data-target="#panel_docentes, #panel_general"
                                           data-toggle="panel-overlay">Seleccionar
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4 col-md-offset-4">
                                    <div class="form-group pull-right">
                                        <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                                           id="btn_seleccionar"
                                           data-target="#panel_docentes, #panel_general"
                                           data-toggle="panel-overlay">Imprimir
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="panel panel-bordered-primary">
                        <div class="panel panel-success ">
                            <div class="pad-all">
                                <p class="text-lg text-semibold text-center"><i class="demo-pli-data-storage icon-fw"></i>Resumen
                                    estadístico </p>
                                <p class="text-lg text-semibold text-center"><i class="demo-pli-data-storage icon-fw"></i>{{$escuela->nombre}} </p>
                            </div>
                            <div class="list-group bg-trans pad-btm">
                                <a class="list-group-item">
                                    <i class="pli-calendar-4 icon-lg icon-fw"></i>
                                    <span class="pull-right text-bold">{{$semestre}}</span>
                                    Semestre Académico
                                </a>
                                <a class="list-group-item">
                                    <i class="pli-calendar-3 icon-lg icon-fw"></i>
                                    <span class="pull-right text-bold">{{$testudiantes}}</span>
                                    Total de estudiantes con cruces de horario
                                </a>
                                <a class="list-group-item">
                                    <i class="pli-students icon-lg icon-fw"></i>
                                    <span class="pull-right text-bold">{{$totalesc}}</span>
                                    Total de estudiantes matriculados
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="panel panel-bordered-primary" id="panel_estudiantes">
                    <div class="panel-heading">
                        <h3 class="panel-title text-center">Reporte de estudiantes con cruce de horario</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-condensed table-hover" id="tab" style="font-size: 12px">
                                    <thead>
                                    <tr>
                                        <th class="text-center" width="%5">N°</th>
                                        <th class="text-center">Codigo</th>
                                        <th class="text-center">Estudiante</th>
                                        <th class="text-center"># de horas con cruce</th>
                                        <th class="text-center">Opciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($scruces as $k=>$cruces)
                                        <tr>
                                            <td class="text-center">{{$k+1}}</td>
                                            <td class="text-left"> {{$cruces->Codigo}}</td>
                                            <td class="text-left">{{$cruces->NombreCompleto}}</td>
                                            <td class="text-center">{{$cruces->num_horas_cruces}}</td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/alumno/{{$cruces->Codigo}}/horario/{{$semestre}}"
                                                       class="btn btn-info btn-xs btn-labeled fa fa-desktop"
                                                       id="btn_verh">Horario</a>
                                                    <a href="/alumno/{{$cruces->Codigo}}/reportes"
                                                       class="btn btn-success  btn-xs btn-labeled fa fa-user-circle"
                                                       id="btn_verp">Perfil</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }

        td {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela: 0,
                semestre: '{{config('settings.semestre')}}'
            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
            },
            methods: {},
            computed: {
                link: function () {
                    return '/estudiante/' + this.escuela + '/cruces/' + this.semestre
                }
            }
        });
    </script>
@endsection

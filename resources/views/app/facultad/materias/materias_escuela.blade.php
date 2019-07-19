@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Materias Solicitadas')
@section('content')
    <div class="fixed-fluid">
        <div class="col-md-12">
            <h3 class="text-bold text-center" style="color: #f5f8fa">
                Resumen de materias aperturadas y solicitadas por escuela profesional
            </h3>
        </div>

    </div>
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Facultad</h3>
                    </div>
                    <div class="panel-body">

                        <div class="row">
                            <div class="col-md-12 form-group">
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
                            <div class="col-md-12 form-group">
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

        </div>
        <div class="col-md-9">
            @php($sum=0)
            @php($sum1=0)
            @php($sum2=0)
            @foreach($escuelas as $e=>$escuela)

                <div class="panel">
                    <div class="panel-heading">
                        <h3 class="panel-title"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">{{$e+1}}) {{$escuela->nombre}}</font></font>
                        </h3>
                    </div>
                    <!-- Foo Table - Row Toggler -->
                    <!--===================================================-->
                    <div class="panel-body">
                        <table id="table" class="table table-bordered table-responsive">
                            <thead>
                            <tr>
                                <th class="text-center">N°</th>
                                <th class="text-center">Departamento Académico al que se solicita</th>
                                <th class="text-center">Número de materias solicitadas</th>
                                <th class="text-center">Número de materias aperturadas</th>
                                <th class="text-center">Número de secciones aperturadas</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php($k=0)
                            @foreach($requeridos as $re)
                                @if($re->escuela_id==$escuela->escuela_id)
                                    @php($k++)

                                    <tr style="" class="footable-even ">
                                        <td>{{$k}}</td>
                                        <td>{{$re->Departamento}}</td>
                                        <td class="text-center">{{$re->Num_requeridos}}</td>
                                        <td class="text-center">{{$re->MateriasA}}</td>
                                        <td class="text-center">{{$re->SeccionesA}}</td>
                                    </tr>
                                    @php($sum +=$re->Num_requeridos)
                                    @php($sum1 +=$re->MateriasA)
                                    @php($sum2 +=$re->SeccionesA)
                                @endif
                            @endforeach
                            @php($k=0)

                            </tbody>
                        </table>

                        <table id="table" class="table table-bordered table-responsive">
                            <thead>
                            <tr>
                                <th class="text-center" colspan="3">Resumen de materias solicitadas y aperturadas</th>
                            </tr>
                            <tr>
                                <th>Total de materias solicitadas:</th>
                                <th>Total de materias aperturadas:</th>
                                <th>Total de secciones aperturadas</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr style="" class="footable-even ">
                                <td class="text-center">{{$sum}}</td>
                                <td class="text-center">{{$sum1}}</td>
                                <td class="text-center">{{$sum2}}</td>
                            </tr>
                            </tbody>
                        </table>
                        @php($sum=0)
                        @php($sum1=0)
                        @php($sum2=0)
                    </div>
                    <!--===================================================-->
                    <!-- End Foo Table - Row Toggler -->

                </div>

            @endforeach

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
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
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

            },
            methods: {},
            computed: {
                link: function () {
                    return '/facultad/' + this.facultad + '/materias/' + this.semestre
                }
            }
        });

    </script>
@endsection
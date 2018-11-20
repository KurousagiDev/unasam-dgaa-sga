@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <div class="panel-control">
                            <a href="/departamento/{{$departamento->id}}/horario/{{$semestre}}?&pdf=true&filtro={{$filtro}}" class="btn btn-labeled btn-primary fa fa-print">Imprimir
                            </a>
                    </div>
                    <h3 class="panel-title">Horario - {{$departamento->nombre}} - {{$semestre}}</h3>
                </div>
                <div class="panel-body">
                    @foreach($docentes as $key=>$docente)
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Horario</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Docente: </b>{{utf8_encode($docente->nombre)}}</p>
                            </div>
                            <div class="col-md-3">
                                <p><b>Código: </b>{{utf8_encode($docente->codigo)}}</p>
                            </div>
                            <div class="col-md-3">
                                <p><b>Semestre: </b>{{utf8_encode($semestre)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Departamento académico: </b>{{utf8_encode($departamento->nombre)}}</p>
                            </div>
                            <div class="col-md-6">
                                <p><b>Cargo: </b>{{utf8_encode($docente->cargo)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <p><b>Condición: </b>{{utf8_encode($docente->condicion)}}</p>
                            </div>
                            <div class="col-md-3">
                                <p><b>Categoría: </b>{{utf8_encode($docente->categoria)}}</p>
                            </div>
                            <div class="col-md-6">
                                <p><b>Dedicación: </b>{{utf8_encode($docente->dedicacion)}}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed">
                                    <tr>
                                        <td style="width:15px"><b>Nro</b></td>
                                        <td style="width:20px">&nbsp;&nbsp;</td>
                                        <td style="width:80px;text-align:center"><b>Código</b></td>
                                        <td style="width:280px"><b>Escuela</b></td>
                                        <td style="width:15px"><b>Sec</b></td>
                                        <td style="width:250px"><b>Curso</b></td>
                                        <td style="width:15px"><b>Cre</b></td>
                                        <td style="width:15px"><b>Ht</b></td>
                                        <td style="width:15px"><b>Hp</b></td>
                                    </tr>
                                    <?php $color = 0; ?>
                                    @foreach ($docente->cabecera as $cab)
                                        <?php $color = $color + 1; ?>
                                        <tr>
                                            <td> 0{{ $color }}</td>
                                            <td style="background:{{ $cab->codigo }}"></td>
                                            <td>{{ $cab->curricula }}-{{ $cab->curso }}</td>
                                            <td>{{ utf8_encode($cab->nombre_escuela) }}</td>
                                            <td>{{ $cab->seccion }}</td>
                                            <td>{{ utf8_encode($cab->nombrecurso) }}</td>
                                            <td>{{ $cab->creditos }}</td>
                                            <td>{{ $cab->horasteoria }}</td>
                                            <td>{{ $cab->horaspractica }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                                <table class="table table-bordered table-condensed">
                                    <tr>
                                        <td style="width:100px">Hora</td>
                                        <td style="width:85px">Lunes</td>
                                        <td style="width:85px">Martes</td>
                                        <td style="width:85px">Miércoles</td>
                                        <td style="width:85px">Jueves</td>
                                        <td style="width:85px">Viernes</td>
                                        <td style="width:85px">Sábado</td>
                                        <td style="width:85px">Domingo</td>
                                    </tr>
                                    @foreach ($docente->horarios as $cuerpo)
                                        <tr style="height:20px">
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->horario,0,7)}}">{{$cuerpo->horario}}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->lunes,0,7)}}">{{substr($cuerpo->lunes,7) }}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->martes,0,7)}}">{{substr($cuerpo->martes,7) }}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->miercoles,0,7)}}">{{substr($cuerpo->miercoles,7) }}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->jueves,0,7)}}">{{substr($cuerpo->jueves,7) }}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->viernes,0,7)}}">{{substr($cuerpo->viernes,7) }}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->sabado,0,7)}}">{{substr($cuerpo->sabado,7) }}</td>
                                            <td width="12.5%" class="text-center"
                                                style="background: {{substr($cuerpo->domingo,0,7)}}">{{substr($cuerpo->domingo,7) }}</td>
                                        </tr>
                                    @endforeach
                                </table>

                            </div>
                        </div>
                    @endforeach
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
            font-weight: bold;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                docentes: [],
                departamento: 0,
                semestre: '2017-1'
            },
            ready: function () {
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                $('#btn_seleccionar').niftyOverlay('hide');
                $('#btn_seleccionar').niftyOverlay('hide');

            },
            methods: {
                fetchDocentes: function () {
                    $('#btn_seleccionar').niftyOverlay('show');

                    this.$http.get('/api/carga', {
                        departamento: this.departamento,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.docentes = response.data;
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                    }).catch(function (response) {
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            },
            computed: {
                docentes_nombrados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == '01';
                    }).true;
                },
                docentes_contratados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == '02';
                    }).true;
                }
            }
        });
    </script>
@endsection

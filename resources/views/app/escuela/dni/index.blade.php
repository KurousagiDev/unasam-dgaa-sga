@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Validación de DNI</h3>
                    </div>
                    <div class="panel-body">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Dni</th>
                                <th>Datos</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($dnis as $alumno_id=>$dni)
                                <tr>
                                    <td style="vertical-align: middle">
                                        <h4>{{$alumno_id}}</h4>
                                        {{$dni->alumno->NombreCompleto}}
                                    </td>
                                    <td>
                                        @foreach($dni as $imagen)
                                            <a href="/res/dnis/{{$imagen->slug}}"
                                               data-fancybox="alumno{{--str_replace('.','-',$imagen->alumno_id)--}}"
                                               data-caption="Imágenes"
                                                    {{substr($imagen->slug, -3) =='pdf'?'width="300" height="300"':''}}>

                                                @if(substr($imagen->slug, -3) =='pdf')
                                                    <div>
                                                        <iframe src="/res/dnis/{{$imagen->slug}}"
                                                                width="300" height="300"></iframe>
                                                    </div>
                                                @else
                                                    <img src="/res/dnis/{{$imagen->slug}}"
                                                         width="150" height="150">
                                                @endif
                                            </a>
                                        @endforeach
                                    </td>
                                    <td>
                                        <dl>
                                            <dt>Dni</dt>
                                            <dd>{{$dni->alumno->Dni}}</dd>
                                            <dt>Fecha de nacimiento</dt>
                                            <dd>{{$dni->alumno->FechaNacimiento}}</dd>
                                            <dt>Dirección</dt>
                                            <dd>{{$dni->alumno->Direccion}}</dd>
                                            <dt>Email</dt>
                                            <dd>{{$dni->alumno->Email}}</dd>
                                            <dt>Telefono</dt>
                                            <dd>{{$dni->alumno->Telefono}}</dd>
                                            <dt>Celular</dt>
                                            <dd>{{$dni->alumno->Celular}}</dd>
                                            <dt>Pagina Web</dt>
                                            <dd>{{$dni->alumno->PaginaWeb}}</dd>
                                        </dl>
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
@endsection
@section('containerclass','aside-in aside-bright aside-left')
@section('aside')
    <div class="searchbox pad-all">
        <div class="input-group custom-search-form">
            <input type="text" class="form-control" placeholder="Filtrar...">
                <span class="input-group-btn">
                    <button class="text-muted" type="button">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
        </div>
    </div>

    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans" style="font-size: 12px">
        @foreach($escuelas as $escuela)
            <a href="{{route('escuela.dni.index', $escuela)}}" class="list-group-item">
                @if($escuela->dnis()->count() > 0)
                <span class="pull-right badge badge-success">{{$escuela->dnis()->distinct('alumno_id')->count()}}</span>
                @endif
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="/images/av2.png" alt="Seleccionar">
                    @if($escuela->activo)
                        <i class="badge badge-success badge-stat badge-icon pull-left"></i>
                    @else
                        <i class="badge badge-danger badge-stat badge-icon pull-left"></i>
                    @endif
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$escuela->nombre}}</p>
                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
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
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/jquery.fancybox.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/jquery.fancybox.js')}}"></script>
    <script>
        $.niftyNav('collapse');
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

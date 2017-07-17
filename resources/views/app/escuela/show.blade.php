@extends('layout.principal')
@section('content')
    <div class="fluid" id="app" data-target="#app">
        <div class="col-md-4">
            <div class="panel">
                <div class="pad-all bg-success">
                    <div class="media">
                        <div class="media-left">
                            <img alt="Profile Picture" class="img-md img-circle" src="/images/av3.png">
                        </div>
                        <div class="media-body pad-top">
                            <span class="text-lg text-semibold">{{$escuela->nombre}}</span>
                            <p class="text-sm">{{$escuela->facultad->nombre}}</p>
                        </div>
                    </div>
                </div>
                <hr>

                <hr>
                <div class="list-group bg-trans mar-no">
                    <a class="list-group-item list-item-sm" href="{{route('escuela.alumnos.index', [$escuela->id])}}">
                        <span class="label label-primary pull-right">{{$escuela->matriculas_totales}}</span>
                        Alumnos
                    </a>
                    <a class="list-group-item list-item-sm" href="{{route('escuela.alumnos.index', [$escuela->id])}}">
                        <span class="label label-danger pull-right">{{$escuela->cursos()->count()}}</span>
                        Cursos
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel">
                <div class="pad-all bg-info text-center">

                    <!--Placeholder-->
                    <div id="grafico_matriculas_validadas"
                         data-percent="{{round($escuela->matriculas_validadas / $escuela->matriculas_totales,2)}}"
                         class="pie-title-center">
                        <span class="pie-value">{{round($escuela->matriculas_validadas / $escuela->matriculas_totales,2)}}
                            %</span>
                    </div>

                </div>
                <div class="pad-all text-center">
                    <p class="text-semibold mar-no">Matrículas validadas</p>

                    <p class="text-2x">{{$escuela->matriculas_validadas}} de {{$escuela->matriculas_totales}}</p>

                    <div class="row">
                        <a href="{{route('escuela.matricula.sinpago.index', $escuela)}}" class="btn btn-info btn-block">Ver matriculados sin pago</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('containerclass','aside-bright')
@section('aside')
    <div class="searchbox pad-all">
        <div class="input-group custom-search-form">
            <input type="text" class="form-control" v-model="filtro" placeholder="Filtrar...">
                <span class="input-group-btn">
                    <button class="text-muted" type="button">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
        </div>
    </div>

    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">@{{semestres.length}}</span>Semestres
    </p>
    <!--Family-->
    <div class="list-group bg-trans" id="semestres" style="font-size: 12px">
        <a href="#" class="list-group-item" v-for="semestre in semestres_filtrados | filterBy filtro in 'Semestre'">
            <div class="media-left pos-rel">
                <img class="img-circle img-xs" src="/images/av2.png" alt="Seleccionar">
            </div>
            <div class="media-body">
                <p class="mar-no">@{{semestre.Semestre}}</p>
                <small class="text-muted">@{{semestre.Semestre}}</small>
            </div>
        </a>
    </div>
@endsection
@section('js')
    <script src="{{asset('js/plugins/easypiechart.min.js')}}"></script>
    <script>
        new Vue({
            el: "#container",
            data: {
                semestre: '',
                semestres: [],
                filtro: ''
            },
            ready: function () {
                $("#semestres").niftyOverlay();
                this.cargarSemestres("#semestres");
                this.iniciarGraficoMatriculasValidadas();
            },
            methods: {
                iniciarGraficoMatriculasValidadas: function () {
                    $('#grafico_matriculas_validadas').easyPieChart({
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
                semestres_filtrados: function () {
                    if (this.filtro.length < 2)
                        return this.semestres.slice(0, 10);

                    return this.semestres;
                }
            }

        });
    </script>
@endsection

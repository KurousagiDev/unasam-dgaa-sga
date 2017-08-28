@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="col-md-2">
            <div class="panel">

                <div class="pad-all bg-info text-center">

                    <!--Placeholder-->
                    <div id="grafico_matriculas_validadas"
                         data-percent="{{round(100*$indicadores->actas_validadas / ($indicadores->actas_transferidas>0?$indicadores->actas_transferidas:1),2)}}"
                         class="pie-title-center">
                        <span class="pie-value">{{round(100*$indicadores->actas_validadas / ($indicadores->actas_transferidas>0?$indicadores->actas_transferidas:1),2)}}
                            %</span>
                    </div>

                </div>
                <div class="pad-all text-center">
                    <p class="text-semibold mar-no">Matrículas validadas</p>

                    <p class="text-2x">{{$indicadores->actas_validadas}} de {{$indicadores->actas_transferidas}}</p>

                    <div class="row">
                        <a href="/actas/create?semestre={{$semestre}}" target="_blank" class="btn btn-info btn-block">Ver
                            actas</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-info">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Indicadores de ingreso de recursos al SGA
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h5>Cursos programados: </h5>
                            <span class="label label-info">{{$indicadores->cursos_programados}}</span>
                        </div>
                        <div class="col-md-3">
                            <h5>Actas totales: </h5>
                            <span class="label label-info">{{$indicadores->actas_transferidas}}</span>
                        </div>
                        <div class="col-md-3">
                            <h5>Preactas validadas: </h5>
                            <span class="label label-info">{{$indicadores->actas_validadas}}</span>
                        </div>
                        <div class="col-md-3">
                            <h5>Fórmulas registradas: </h5>
                            <span class="label label-info">{{$indicadores->formulas}}</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <h5>Sílabos subidos: </h5>
                            <span class="label label-info">{{$indicadores->silabos}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <!--Progressbar -->
            <div class="panel panel-info panel-colorful">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Resumen
                    </h3>
                </div>
                <div class="pad-all">
                    <p class="mar-no">
                        <span class="pull-right text-bold">34</span>
                        Completed
                    </p>
                    <p class="mar-no">
                        <span class="pull-right text-bold">79</span>
                        Total
                    </p>
                </div>
                <div class="pad-all">
                    <span class="label label-mint    pull-right">15%</span>
                    <p>Progress</p>
                    <div class="progress progress-md">
                        <div style="width: 15%;" class="progress-bar progress-bar-light">
                            <span class="sr-only">15%</span>
                        </div>
                    </div>
                    <div class="progress progress-md">
                        <div style="width: 55%;" class="progress-bar progress-bar-light">
                            <span class="sr-only">55%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{asset('js/plugins/easypiechart.min.js')}}"></script>
    <script>
        $(document).ready(function () {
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
        });
    </script>
@endsection

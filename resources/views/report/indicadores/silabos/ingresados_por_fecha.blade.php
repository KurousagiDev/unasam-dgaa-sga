@extends('layout.principal')
@section('pagetitle', 'Indicadores de silabos subidos por fecha')

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">
                Indicadores de silabos subidos por fecha
            </h3>
            <input type="hidden" id="data_escuelas" value="{{$data_escuelas}}">
            <input type="hidden" id="data_fechas" value="{{$data_fechas}}">
            <input type="hidden" id="data_silabos" value="{{$data_silabos}}">
        </div>
        <div class="panel-body">
            <form action="" method="GET" target="_blank">
                <h4>Búsqueda</h4>

                <div class="row">
                    <div class="col-md-2">
                        <label for="tipo" class="control-label">Separar por: </label>
                        <select class="form-control" id="tipo" name="tipo">
                            <option value="week" selected>Semanas</option>
                            <option value="day">Días</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <label for="intervalo" class="control-label">Intervalo: </label>
                            <input type="number" min="1" class="form-control" id="intervalo" name="intervalo"
                                   value="1" placeholder="Intervalo">
                        </div>
                    </div>
                    <div class="col-md-1 text-right">
                        <br>
                        <label class="form-checkbox form-icon active form-text">
                            <input type="checkbox" id="checkbox_escuelas">
                            Todos
                        </label>
                    </div>
                    <div class="col-md-3">
                        <label for="escuelas" class="control-label">Escuela</label>
                        <select class="form-control" id="escuelas" name="escuelas[]" multiple>
                            @foreach($escuelas as $key=>$escuela)
                                <option value="{{$escuela->id}}" {{$key==0?'selected':''}}>{{$escuela->nombre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label><br>
                        <button type="submit" class="btn btn-primary btn-labeled fa fa-search">Buscar</button>
                    </div>
                </div>
            </form>
            <hr>
            <h4>Gráfico</h4>

            <div class="row" id="app" style="width: 100%; height: 600px">

            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/select2.css')}}">
    <style>
        .select2-choices, .select2-selection--multiple {
            max-height: 80px !important;
            overflow-y: auto;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        $("#escuelas").select2();
        $("#checkbox_escuelas").click(function () {
            if ($("#checkbox_escuelas").is(':checked')) {
                $("#escuelas").find("> option").prop("selected", "selected");
                $("#escuelas").trigger("change");
            } else {
                $("#escuelas").find("> option").removeAttr("selected");
                $("#escuelas").trigger("change");
            }
        });

        var myChart = echarts.init(document.getElementById('app'));
        var option = {
            tooltip: {
                trigger: 'axis'
            },
            legend: {
                data: JSON.parse($("#data_escuelas").val())
            },
            toolbox: {
                show: true,
                feature: {
                    mark: {show: true},
                    dataView: {show: true, readOnly: false},
                    magicType: {show: true, type: ['line', 'bar', 'stack', 'tiled']},
                    restore: {show: true},
                    saveAsImage: {show: true}
                }
            },
            calculable: true,
            xAxis: [
                {
                    type: 'category',
                    boundaryGap: false,
                    data: JSON.parse($("#data_fechas").val())
                }
            ],
            yAxis: [
                {
                    type: 'value'
                }
            ],
            series: JSON.parse($("#data_silabos").val())
        };

        myChart.setOption(option);
    </script>
@endsection
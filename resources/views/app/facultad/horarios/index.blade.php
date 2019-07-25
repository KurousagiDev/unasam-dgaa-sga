@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-5">
            <div class="row">
                <div class="panel panel-bordered-primary">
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
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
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
                    return '/facultad/' + this.facultad + '/materias/' + this.semestre +'/aperturadas'
                }
            }
        });

    </script>
@endsection
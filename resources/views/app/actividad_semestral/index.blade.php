@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Declaración de actividad semestral</h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Reporte por departamento académico</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="departamento" class="control-label text-bold">
                                    Cambiar departamento académico</label>
                                <select v-model="departamento" id="departamento" class="form-control">
                                    <option value="0">Seleccione un departamento</option>
                                    @foreach($departamentos as $dep)
                                        <option value="{{$dep->id}}">{{$dep->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="filtro" class="control-label text-bold">
                                Filtro
                            </label>
                            <select v-model="filtro" id="filtro" class="form-control">
                                <option value="1">Sólo Nombrados</option>
                                <option value="2">Sólo Contratados</option>
                                <option value="3">Sólo Jefes de práctica</option>
                                <option value="4">Todos</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="semestre" class="control-label text-bold">
                                Semestre
                            </label>
                            <select v-model="semestre" id="semestre" class="form-control">
                                @foreach($semestres as $semestre)
                                    <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>    
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label text-bold">&nbsp;</label><br>
                            <a :disabled="departamento == 0"
                               :href="'/actividad_semestral/departamento/'+departamento+'?filtro='+filtro+'&semestre='+semestre"
                               class="btn btn-bordered-primary btn-hover-primary btn-rounded"
                               :class="{'disabled' : departamento == 0}" target="_blank">
                                <i class="ti-check"> </i> Imprimir reporte
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                departamento: '{{$departamentos->first()->id}}',
                filtro: 4,
                semestre: '{{$semestres->first()->Semestre}}'
            }
        });
    </script>
@endsection
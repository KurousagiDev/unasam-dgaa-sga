@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Fichas de matrícula</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre: </label>
                                <select name="semestre" id="semestre" v-model="semestre" class="form-control">
                                    @foreach($semestres as $semestre)
                                        <option value="{{$semestre->Semestre}}" {{$semestre == config('settings.semestre')?'selected':''}}>{{$semestre->Semestre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="criterio" class="control-label">Criterio: </label>
                                <select id="criterio" name="criterio" v-model="criterio" class="form-control">
                                    <option value="221.%">Código 221</option>
                                    <option value="211.%">Código 211</option>
                                    <option value="201.%">Código 201</option>
                                    <option value="191.%">Código 191</option>
                                    <option value="181.%">Código 181</option>
                                    <option value="171.%">Código 171</option>
                                    <option value="161.%">Código 161</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>&nbsp;</label><br>
                                <a :href="'/escuela/{{$escuela->id}}/matricula/'+semestre+'?criterio='+criterio"
                                   type="submit"
                                   target="_blank"
                                   class="btn btn-primary btn-labeled fa fa-search">
                                    Consultar
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-md-offset-4">
                            @if(user()->administrador())
                                <input type="text" class="form-control" id="criterio" name="criterio"
                                       v-model="criterio"
                                       placeholder="Criterio">
                            @endif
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
            el: '#app',
            data: {
                criterio: '221.%',
                semestre: '{{config('settings.semestre')}}'
            }
        });
    </script>
@endsection
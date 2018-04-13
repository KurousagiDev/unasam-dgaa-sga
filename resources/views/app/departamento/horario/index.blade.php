@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Reportes de horarios para departamentos académicos
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h4>Por Escuela</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="escuela" class="control-label">Escuela: </label>
                            <select name="escuela" id="escuela" class="form-control">
                                @foreach($escuelas as $key=>$escuela)
                                    <option value="{{$escuela->id}}" {{$key==0?'selected':''}}>{{$escuela->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="semestre" class="control-label">Semestre: </label>
                            <select name="semestre" id="semestre" class="form-control">
                                @foreach($semestres as $key=>$semestre)
                                    <option value="{{$semestre->id}}" {{$semestre==config('settings.semestre')?'selected':''}}>{{$semestre->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <a :href="'/escuela/'+escuela+'/horario/'+semestre"
                                   target="_blank"
                                   class="btn btn-primary">Consultar</a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <h4>Por Ambiente</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="ambiente" class="control-label">Escuela: </label>
                            <select name="ambiente" id="ambiente" class="form-control">
                                @foreach($ambientes as $key=>$ambiente)
                                    <option value="{{$ambiente->Ambiente}}" {{$key==0?'selected':''}}>{{$ambiente->Ambiente}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="semestre" class="control-label">Semestre: </label>
                            <select name="semestre" id="semestre" class="form-control">
                                @foreach($semestres as $key=>$semestre)
                                    <option value="{{$semestre->id}}" {{$semestre==config('settings.semestre')?'selected':''}}>{{$semestre->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <a :href="'/ambiente/'+ambiente+'/horario/'+semestre"
                                   target="_blank"
                                   class="btn btn-primary">Consultar</a>
                            </div>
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
                semestre: '2018-1',
                escuela: 1,
                ambiente: 'B202'
            }
        });
    </script>
@endsection
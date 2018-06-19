@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Reprogramar clase</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <p><b>Escuela: </b>{{$curso->escuela->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Facultad: </b>{{$curso->escuela->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><b>Departamento académico: </b>{{$curso->datoscurso->departamento->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Semestre: </b>{{$curso->Semestre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <p><b>Docente: </b>{{utf8_encode($trabajador->NombreCompleto)}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Asignatura: </b>{{utf8_encode($curso->datoscurso->Nombre)}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Créditos: </b>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <p><b>Semana: </b>{{$clase->numero_semana}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Fecha y hora de inicio: </b>{{Carbon::parse($clase->fechaini)->format('d/m/Y h:i A')}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Fecha y hora de fin: </b>{{Carbon::parse($clase->fechafin)->format('d/m/Y h:i A')}}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <h4>Reprogramar</h4>
                </div>
            </div>
            <form action="{{route('asistencia.curso.reprogramacion.update', [$clase->cronograma->id, $clase->id])}}" method="POST">
                {{csrf_field()}}
                {{method_field('PATCH')}}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fecha_inicio" class="control-label">Fecha en la que se recuperará la clase</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required
                                   v-model="fecha_inicio">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="hora_inicio" class="control-label">Hora en la que se recuperará la clase</label>
                            <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" required
                                   v-model="hora_inicio">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection
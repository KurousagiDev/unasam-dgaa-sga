@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Configuraciones</h1>
    <p class="text-light">Agregar nueva configuracion</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-body table-responsive">
                    <form action="{{route('configuraciones.store')}}" method="POST">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semestre" class="control-label">Semestre: </label>
                                    <select class="form-control" id="semestre" name="semestre">
                                        @foreach($semestres as $semestre)
                                            <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="actas" class="control-label">Actas: </label>
                                <input type="hidden" name="actas" id="actas1" value="0">
                                <input type="checkbox" name="actas" id="actas" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1">
                            </div>
                            <div class="col-md-4">
                                <label for="matricula" class="control-label">Matrícula: </label>
                                <input type="hidden" name="matricula" id="matricula1" value="0">
                                <input type="checkbox" checked name="matricula" id="matricula" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1">
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="monto_matricula" class="control-label">Monto de matrícula: </label>
                                    <input type="number" step="any" class="form-control" id="monto_matricula"
                                           name="monto_matricula" value="30"
                                           placeholder="" required="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="numero_maximo_cursos" class="control-label">Cursos máximos
                                        permitidos: </label>
                                    <input type="number" step="1" class="form-control" id="numero_maximo_cursos"
                                           name="numero_maximo_cursos" value="100"
                                           placeholder="" required min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="permitir_adelantar_cursos" class="control-label">Permitir adelantar
                                        cursos: </label>
                                    <input type="hidden" name="permitir_adelantar_cursos" id="permitir_adelantar_cursos1" value="0">
                                    <input type="checkbox" checked name="permitir_adelantar_cursos" value="1"
                                           id="permitir_adelantar_cursos" class="labelauty"
                                           data-labelauty="No permitir|Permitir">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        //$("#tabla_semestres").DataTable();
    </script>
@endsection
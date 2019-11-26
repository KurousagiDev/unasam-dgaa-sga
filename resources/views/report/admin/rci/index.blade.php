@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">RCI en bloque</h1>
@endsection
@section('breadcrumb')
    <li>Reportes</li>
    <li class="active">RCI</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <form action="{{route('reportes.rci')}}" method="POST">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="alumnos" class="control-label">Alumnos: </label>
                                    <textarea class="form-control" id="alumnos" name="alumnos"
                                              v-model="alumnos" rows="10"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="checkbox">
                                        <input id="codigos_exactos" class="magic-checkbox" type="checkbox"
                                               name="codigos_exactos" value="1">
                                        <label for="codigos_exactos">Códigos inexactos</label>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Ver RCIs</button>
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
        new Vue({
            el: "#app",
            data: {
                alumnos: ''
            }
        });
    </script>
@endsection
@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Configuraciones</h1>
    <p class="text-light">Agregar nueva configuración (valores prellenados desde el último semestre)</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-body table-responsive">
                    <form action="{{ route('configuraciones.store') }}" method="POST">
                        {{ csrf_field() }}

                        @include('app.configuraciones._form', ['configuracion' => $configuracion, 'mode' => 'create', 'semestres' => $semestres])

                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('configuraciones.index') }}" class="btn btn-default btn-labeled fa fa-arrow-left">Cancelar</a>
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
    </script>
@endsection

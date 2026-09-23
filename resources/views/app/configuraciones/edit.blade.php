@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Configuraciones</h1>
    <p class="text-light">Editar configuración del semestre {{ $configuracion->semestre }}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-body table-responsive">
                    <form action="{{ route('configuraciones.update', $configuracion->id) }}" method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        @include('app.configuraciones._form', ['configuracion' => $configuracion, 'mode' => 'edit'])

                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('configuraciones.index') }}" class="btn btn-default btn-labeled fa fa-arrow-left">Cancelar</a>
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Actualizar configuración</button>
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

@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Validación de sílabos</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li>{{$silabo->curso_programado->Semestre}}</li>
    <li class="active">{{$silabo->curso_programado->datoscurso->Nombre}}</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <input type="hidden" id="ruta_update"
               value="{{route('escuela.validacion_silabo.update', [$escuela->escuela_id, $silabo->id])}}">
        <input type="hidden" id="silabo_validado" value="{{$silabo->validado}}">
        <div class="col-md-10 col-md-offset-1">
            @include('app.escuela.silabo.validacion.edit._panel_ver_silabo')
        </div>
    </div>
@endsection
@section('js')
    <script type="text/x-mathjax-config">
        MathJax.Hub.Config({
            tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
        });
    </script>
    <script src="/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
@endsection
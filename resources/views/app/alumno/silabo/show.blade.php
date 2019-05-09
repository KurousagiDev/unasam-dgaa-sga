@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Sílabos</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{$silabo->curso_programado->datoscurso->Nombre}}</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-md-10 col-md-offset-1">
            @include('app.alumno.silabo.show._panel_ver_silabo')
        </div>
        <div class="col-md-1">
            <form action="" method="GET">
                <input type="hidden" name="pdf" value="1">
                <button tyhpe="submit" class="btn btn-icon btn-default btn-circle">
                    <i class="pli-printer icon-2x"></i>
                </button>
            </form>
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
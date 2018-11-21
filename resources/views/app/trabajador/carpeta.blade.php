@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Carpeta digital docente</h1>
    <p class="text-light">Semestre {{$semestre->Semestre}}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title"></h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h4>Misión</h4>
                            <p>Formar Profesionales líderes y emprendedores con valores éticos, comprometidos con el
                                desarrollo sostenible de la región a través de la investigación con responsabilidad
                                social.</p>
                        </div>
                        <div class="col-md-6 text-center">
                            <h4>Visión</h4>
                            <p>Ser reconocidos nacional e internacionalmente por la calidad en la formación profesional
                                científica, tecnológica y humanística.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>

    </script>
@endsection
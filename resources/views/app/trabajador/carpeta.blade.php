@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Carpeta digital docente</h1>
    <p class="text-light">Semestre {{$semestre->Semestre}}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary panel-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png')}}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                        <div class="col-md-4 text-center">
                            <h5 class="text-center">Vicerrectorado académico <br>
                                <small> Oficina General de Estudios</small>
                            </h5>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h3>Misión</h3>
                            <p>Formar Profesionales líderes y emprendedores con valores éticos, comprometidos con el
                                desarrollo sostenible de la región a través de la investigación con responsabilidad
                                social.</p>
                        </div>
                        <div class="col-md-6 text-center">
                            <h3>Visión</h3>
                            <p>Ser reconocidos nacional e internacionalmente por la calidad en la formación profesional
                                científica, tecnológica y humanística.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h4>Carga</h4>
                        </div>
                        <div class="col-md-6 text-center">
                            <h4>Horario</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <p>Puede encontrar su carga académica de este semestre en el siguiente enlace: </p>
                            <a href="{{route('trabajador.carga.show', [$trabajador->Trabajador, $semestre->Semestre])}}"
                               class="btn btn-bordered-primary btn-hover-primary bord-no">CARGA DOCENTE</a>
                        </div>
                        <div class="col-md-6 text-center">
                            <p>Puede encontrar su horario de clases de este semestre en el siguiente enlace: </p>
                            <a href="{{route('trabajador.horario.show', [$trabajador->Trabajador, $semestre->Semestre])}}"
                               class="btn btn-bordered-primary btn-hover-primary bord-no">HORARIO DOCENTE</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 text-center">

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
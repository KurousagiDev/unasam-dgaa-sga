@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow text-center">Mejora continua de planes de estudios basado en el enfoque por competencias</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <iframe width="560" height="315" src="https://www.youtube.com/embed/pj0BIfSZ4QI" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="row mar-top">
                            <div class="col-md-4 col-md-offset-4 text-center">
                                <a href="https://drive.google.com/drive/folders/1Rm4xnRb8-gbSVs01giOSOrmvU05f2VYq"
                                   target="_blank" class="btn btn-info btn-lg btn-block">Descargar archivos</a>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue ({
            el: '#app',
            ready: function () {
                var self = this;
                setTimeout(function () {
                   // self.finalizarActa();
                }, 2000);
            }
        });
    </script>
@endsection
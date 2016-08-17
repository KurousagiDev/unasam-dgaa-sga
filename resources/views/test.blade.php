@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Inicio</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-6">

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
                    self.finalizarActa();
                }, 2000);
            }
        });
    </script>
@endsection
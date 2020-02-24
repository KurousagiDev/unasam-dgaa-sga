@extends('print.layout')
@section('content')
<div class="container">
    @include('plan_estudios.planes.show.caratula')
    @include('plan_estudios.planes.show.1_descripcion')
</div>

@endsection
@section('css')
    <style>
        .container {
            font-size: 18px;
            text-align: justify;
        }
        .break-after {
            page-break-after: always !important;
        }


        .m-t-20 {
            margin-top: 20px
        }
        .m-t-40 {
            margin-top: 40px
        }
        .m-t-80 {
            margin-top: 80px
        }
    </style>
    @endsection
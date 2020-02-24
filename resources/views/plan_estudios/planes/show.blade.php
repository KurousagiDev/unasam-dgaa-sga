@extends('print.layout')
@section('content')
<div class="container">
    {{----}}
    @include('plan_estudios.planes.show.caratula')
    @include('plan_estudios.planes.show.1_descripcion')
    @include('plan_estudios.planes.show.2_estudio_demanda')
    @include('plan_estudios.planes.show.3_modelo')

    @include('plan_estudios.planes.show.4_perfil')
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
        .no-break {
            page-break-inside: avoid !important;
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
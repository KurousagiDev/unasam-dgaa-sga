@extends('print.layout')
@section('content')
    <div class="container">
        {{--

        --}}

        @include('addons.plan_estudios.planes.show.caratula')
        @include('addons.plan_estudios.planes.show.1_descripcion')
        @include('addons.plan_estudios.planes.show.2_estudio_demanda')
        @include('addons.plan_estudios.planes.show.3_modelo')
        @include('addons.plan_estudios.planes.show.4_perfil')
        @include('addons.plan_estudios.planes.show.5_area_general')
        @include('addons.plan_estudios.planes.show.6_area_especifica')
        @include('addons.plan_estudios.planes.show.7_plan_estudios')
        @include('addons.plan_estudios.planes.show.8_perfil_docente')
        @include('addons.plan_estudios.planes.show.9_silabo')
        @include('addons.plan_estudios.planes.show.10_curriculo')
        @include('addons.plan_estudios.planes.show.11_graduacion')
        @include('addons.plan_estudios.planes.show.12_recursos')
        @include('addons.plan_estudios.planes.show.13_coherencia')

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

        .break-before {
            page-break-before: always !important;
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


        /** ORIGINALES DEL OTRO PLAN **/
        .reducir {
            padding-right: 0px !important;
            padding-left: 0px !important;;
        }

        th.rotate {
            /* Something you can count on */
            height: 240px;

        }

        th.rotate > div {
            transform: /* Magic Numbers */ translate(0, 50px) /* 45 is really 360 - 45 */ rotate(-90deg);
            /* Safari */
            -webkit-transform: translate(0, 50px) rotate(-90deg);

            /* Firefox */
            -moz-transform: translate(0, 50px) rotate(-90deg);

            /* IE */
            -ms-transform: translate(0, 50px) rotate(-90deg);

            /* Opera */
            -o-transform: translate(0, 50px) rotate(-90deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
            width: 45px;
        }

        th.rotate > div > span {
            /* border-bottom: 1px solid #ccc;*/
            /*padding: 5px 10px;*/
        }

        /**
        TABLES
         */

        table {
            border-spacing: 0;
            border-collapse: collapse;
            border: 1px solid #222 !important;
        }
        td, th {
            border: 1px solid #666 !important;
        }
    </style>
@endsection


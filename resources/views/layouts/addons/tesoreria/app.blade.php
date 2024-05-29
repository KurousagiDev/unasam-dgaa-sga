<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="images/png" href="{{asset('images/icons/icon.png')}}">
    <meta name="author" content="Jorge Carbajulca">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pagetitle','SGA Unasam')</title>

    {{--CSS--}}

    <link href="{{asset('css/plan_estudios/bootstrap.css')}}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="{{asset('css/plan_estudios/nifty.css')}}">
    <link rel="stylesheet" href="{{asset('css/plan_estudios/addons.css')}}">
    <link rel="stylesheet" href="{{asset('icons/premium-line-icons.css')}}">
    <link rel="stylesheet" href="{{asset('icons/premium-solid-icons.css')}}">
    <link rel="stylesheet" href="{{asset('css/font/css/font-awesome.min.css')}}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="{{asset('css/plan_estudios/keen.css')}}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{asset('css/plan_estudios/extras.css')}}">

    <link rel="stylesheet" href="https://unpkg.com/vue-select@3.0.0/dist/vue-select.css">

    @yield('css')

    <link id="theme" href="{{asset('css/themes/type-b/theme-orange.min.css')}}" rel="stylesheet">
    {{--Pace--}}
    <link href="{{asset('css/pace.min.css')}}" rel="stylesheet">
    <script src="{{asset('js/pace.min.js')}}"></script>
    <style>
        body, #content-container {
            color: #444;
            background-color: #f1f1f1;
        }
    </style>
</head>
<body class="nifty-ready">
<div id="container" class="effect @yield('containerclass','') mainnav-lg">
    {{--Navegacion--}}
    @include('layouts.addons.tesoreria._header')

    <div class="boxed" id="main_app">
        <div id="content-container">
            {{--Titulo de la Pagina--}}
            <div id="page-head">
                <div id="page-title">
                    @yield('title')
                </div>
                <ol class="breadcrumb">
                    @yield('breadcrumb')
                </ol>
            </div>

            {{--Contenido Principal--}}
            <div id="page-content">
                @yield('content')
            </div>
        </div>

        {{--Sidebar--}}
        @include('layouts.addons.tesoreria._sidebar')
        {{--Aside--}}
        @include('layouts.addons.tesoreria._aside')
    </div>

    {{--Footer--}}
    @include('layouts.addons.tesoreria._footer')
    {{--Boton Arriba--}}
    <button id="scroll-top" class="btn"><i class="fa fa-chevron-up"></i></button>
</div>

{{--Scripts--}}
<script src="{{asset('js/jquery.min.js')}}"></script>
<script src="{{asset('js/bootstrap.min.js')}}"></script>
<script src="{{asset('js/plan_estudios/nifty.js')}}"></script>
<script src="{{asset('js/plan_estudios/vue.js')}}"></script>
<script src="{{asset('js/plan_estudios/vue-resource.js')}}"></script>
<script>
    Vue.http.headers.common['X-CSRF-TOKEN'] = document.head.querySelector('meta[name="csrf-token"]').content;
</script>
<script src="{{asset('js/plan_estudios/keen.js')}}"></script>
<!--script src="{{asset('js/plan_estudios/quasar-es.js')}}"></script-->
<script src="https://unpkg.com/vue-select@3.0.0"></script>

<!--script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/quasar.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/lang/es.umd.min.js"></script-->
<script>
    (function (i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function () {
                (i[r].q = i[r].q || []).push(arguments)
            }, i[r].l = 1 * new Date();
        a = s.createElement(o),
            m = s.getElementsByTagName(o)[0];
        a.async = 1;
        a.src = g;
        m.parentNode.insertBefore(a, m)
    })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

    ga('create', 'UA-87942645-1', 'auto');
    ga('send', 'pageview');

    Vue.config.devtools = true;

    $(document).ready(function(){
        $("#plataforma_tesoreria").addClass('active')
    });
</script>
@yield('js')
</body>
</html>
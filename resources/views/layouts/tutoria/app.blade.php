<!DOCTYPE html>
<html class="no-js css-menubar" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="bootstrap material admin template">
    <meta name="author" content="Jorge Carbajulca">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}">

    <!-- Stylesheets -->
    <link href="{{ asset('css/tutoria/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/tutoria/skins/blue.min.css') }}" rel="stylesheet">
    <!--link href="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/quasar.min.css" rel="stylesheet" type="text/css"-->

    <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('fonts/material-design/material-design.min.css')}}">
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>

    <!-- Scripts -->
    <script src="{{asset('js/tutoria/vendor/breakpoints/breakpoints.js')}}"></script>
    <script>
        Breakpoints();
    </script>

</head>
<body class="animsition">

<!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade
    your browser</a> to improve your experience.</p>
<![endif]-->
@include('layouts.tutoria._header')
@include('layouts.tutoria._menubar')
<div class="page">
    <div class="page-header">
        @yield('title')
    </div>
    <div class="page-content container-fluid">
        @yield('content')
    </div>
</div>
@include('layouts.tutoria._footer')

<!-- Core  -->
<script src="{{ asset('js/tutoria/app.js') }}"></script>
<!-- Scripts -->
<script src="{{ asset('js/tutoria/core.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@latest/dist/vue.js"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
    let token = document.head.querySelector('meta[name="csrf-token"]');

    if (token) {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    } else {
        console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
    }
</script>
<!--script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/quasar.umd.min.js"></script-->

<!-- Page -->

<script>
    (function (document, window, $) {
        'use strict';

        var Site = window.Site;
        $(document).ready(function () {
            Site.run();
        });
    })(document, window, jQuery);
</script>
@yield('js')
</body>
</html>

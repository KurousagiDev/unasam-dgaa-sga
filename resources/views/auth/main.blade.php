<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','SIGA Unasam')</title>
    {{--CSS--}}
    <link href="{{elixir('css/main.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    @yield('css')
</head>
<body class="nifty-ready" style="font-size: 14px">
<div id="container" class="cls-container">
    {{--Imagen de fondo--}}
    <div id="bg-overlay" class="bg-img" style="background-image: url('images/bg/bg-2.jpg');"></div>
    {{--Cabecera--}}
    <div class="cls-header cls-header-lg">
        <div class="cls-brand">
            <a class="box-inline" href="{{url("/")}}">
                <img alt="Nifty Admin" src='{{asset("images/logo.png")}}' class="brand-icon">
                <span class="brand-title" style="color: rgba(212, 212, 212, 0.8)">UNASAM <span class="text-thin">SIGA</span></span>
            </a>
        </div>
    </div>
    @yield('form')
</div>
{{--JS--}}
<script src="{{elixir('js/main.js')}}"></script>
@yield('js')
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','SIGA Unasam')</title>
    {{--CSS--}}
    <link href="http://104.196.49.12/build/css/main-a788f8fffc.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    @yield('css')
</head>
<body class="nifty-ready">
<div id="container" class="cls-container">
    {{--Imagen de fondo--}}
    <div id="bg-overlay" class="bg-img"></div>
    {{--Cabecera--}}
    <div class="cls-header cls-header-lg">
        <div class="cls-brand">
            <a class="box-inline" href="{{url("/")}}">
                <img alt="Nifty Admin" src='http://104.196.49.12/images/logo.png' class="brand-icon">
                <span class="brand-title">UNASAM <span class="text-thin">SIGA</span></span>
            </a>
        </div>
    </div>
    @yield('form')
</div>
{{--JS--}}
</body>
</html>
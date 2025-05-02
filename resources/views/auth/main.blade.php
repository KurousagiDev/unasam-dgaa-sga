<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title','SGA Unasam')</title>
    {{--CSS--}}

    @yield('css')
</head>
<body class="nifty-ready" style="font-size: 14px">
<div id="container" class="cls-container">
    {{--Imagen de fondo--}}
    <!--div id="bg-overlay" class="bg-img" style="background-image: url('images/bg/bg-2.jpg');"></div-->
    {{--Cabecera--}}
    <div class="cls-header cls-header-lg">
        <div class="cls-brand">
            <a class="box-inline" href="{{url("/")}}">
                <img alt="Nifty Admin" src='{{asset("images/logo.png")}}' class="brand-icon">
                <span class="brand-title" style="color: rgba(212, 212, 212, 0.8)">UNASAM <span class="text-thin">SGA</span></span>
            </a>
        </div>
    </div>
    @yield('form')
</div>
{{--JS--}}
<script src="{{elixir('js/main.js')}}"></script>
@yield('js')
<script>
    <?php if (!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Speed Insights') === false): ?>

        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
            m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
    })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

    ga('create', 'UA-87942645-1', 'auto');
    ga('send', 'pageview');

    <?php endif; ?>

</script>
</body>
</html>
<link rel="stylesheet" href="{{elixir('css/main.css')}}" >
<link rel="stylesheet" href="{{asset('css/font/css/font-awesome.min.css')}}">
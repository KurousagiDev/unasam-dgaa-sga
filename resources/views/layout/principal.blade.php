<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta id="token" name="token" value="{{csrf_token()}}">
    <title>@yield('pagetitle','SIGA Unasam')</title>

    {{--CSS--}}
    <link href="{{elixir('css/main.css')}}" rel="stylesheet">
    @yield('css')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <link id="theme" href="{{asset('css/themes/type-a/theme-ocean.min.css')}}" rel="stylesheet">
    {{--Pace--}}
    <link href="{{asset('css/pace.min.css')}}" rel="stylesheet">
    <script src="{{asset('js/pace.min.js')}}"></script>
</head>
<body class="nifty-ready">
<div id="container" class="effect @yield('containerclass','') mainnav-lg">
    {{--Navegacion--}}
    @include('layout.header')

    <div class="boxed">
        <div id="content-container">
            {{--Titulo de la Pagina--}}
            <div id="page-title">
                @yield('title')
            </div>
            <ol class="breadcrumb">
                @yield('breadcrumb')
            </ol>
            {{--Contenido Principal--}}
            <div id="page-content">
                @yield('content')
            </div>
        </div>

        {{--Sidebar--}}
        @include('layout.sidebar')
        {{--Aside--}}
        @include('layout.aside')
    </div>

    {{--Footer--}}
    @include('layout.footer')
    {{--Boton Arriba--}}
    <button id="scroll-top" class="btn"><i class="fa fa-chevron-up"></i></button>
</div>

{{--Scripts--}}
<script src="{{elixir('js/main.js')}}"></script>
<script src="{{asset('js/plugins/jszip.min.js')}}"></script>
@yield('js')
<script>
    @if(Notifynder::entity(get_class(user()))->countNotRead(user()->getId())>0)
    @foreach (notifications(2) as $noti)
    $.niftyNoty({
        type: '{{$noti->extra->type}}',
        container: "page",
        title: '{{$noti->extra->title}}',
        message: '{{$noti->extra->message}}',
        closeBtn: true,
        timer: 30000
    });
    @endforeach
    @endif
</script>
</body>
</html>
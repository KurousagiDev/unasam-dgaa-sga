<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta id="token" name="token" value="{{csrf_token()}}">

    <title>@yield('title','Impresión')</title>
    {{--<link href="{{public_path() . '/css/main.css'}}" rel="stylesheet">--}}
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.css');?>
        thead {display: table-header-group}
        tfoot {display: table-row-group}
        td, th, tr {
            page-break-inside: avoid !important;
        }
        body {
            margin: 0;
            font-family: 'Titillium Web', sans-serif;
        }
    </style>
    @yield('css')

</head>
<body style="background-color: #FFFFFF; color: #000000">
@yield('content')
@yield('js')
</body>
</html>
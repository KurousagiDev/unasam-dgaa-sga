<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Impresión')</title>
    {{--<link href="{{public_path() . '/css/main.css'}}" rel="stylesheet">--}}
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.min.css');?>
        thead {display: table-header-group}
        tfoot {display: table-row-group}
    </style>

</head>
<body>
@yield('content')
@yield('js')
</body>
</html>
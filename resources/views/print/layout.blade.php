<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta id="token" name="token" value="{{csrf_token()}}">

    <title>@yield('title','Impresión')</title>
    {{--<link href="{{public_path() . '/css/main.css'}}" rel="stylesheet">--}}
    <link rel="stylesheet" href="{{public_path()}}/css/font/css/font-awesome.min.css">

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
            font-family: 'Lato', sans-serif;
        }

        .mar-lft {
            padding-left: 10px !important;
        }
        .mar-2-lft {
            padding-left: 20px !important;
        }
        .mar-3-lft {
            padding-left: 30px !important;
        }
        .pad-lft {
            padding-left: 10px !important;
        }
        .pad-lft-2 {
            padding-left: 20px !important;
        }
        .pad-lft-3 {
            padding-left: 30px !important;
        }
    </style>
    @yield('css')

</head>
<body style="background-color: #FFFFFF; color: #000000">
@yield('content')
@yield('js')
</body>
</html>
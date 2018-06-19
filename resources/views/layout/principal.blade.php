<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="images/png" href="{{asset('images/icons/icon.png')}}">
    <meta id="token" name="token" value="{{csrf_token()}}">
    <title>@yield('pagetitle','SGA Unasam')</title>

    {{--CSS--}}
    <link rel="stylesheet" href="{{elixir('css/main.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
    <link rel="stylesheet" href="{{asset('icons/themify/themify-icons.css')}}">
    <link rel="stylesheet" href="{{asset('icons/premium-line-icons.css')}}">
    <link rel="stylesheet" href="{{asset('icons/premium-solid-icons.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/sweetalert.css')}}">
    @yield('css')
    <link rel="stylesheet" href="{{asset('css/font/css/font-awesome.min.css')}}">
    <link id="theme" href="{{asset('css/themes/type-d/theme-ocean.min.css')}}" rel="stylesheet">
    {{--Pace--}}
    <link href="{{asset('css/pace.min.css')}}" rel="stylesheet">
    <script src="{{asset('js/pace.min.js')}}"></script>
    <style>
        #mainnav-menu a {
            padding: 8px 15px !important;
            color: #3c3c3c;
        }

        .menu-popover .sub-menu ul li > a {
            padding: 6px 17px;
        }

        .btn-hover-danger {
            background-color: #fff;
            border-color: #ef5350 !important;
            color: #ee4a47;
        }

        .btn-bordered-primary {
            background-color: #fff;
            border-color: #42a5f5 !important;
            color: #38a0f4;
        }

        .btn-bordered-mint {
            background-color: #fff;
            border-color: #1f897f !important;
            color: #1d8177;
        }

        .modal-dialog{
            z-index: 10000 !important;
            display: inline-block;
            vertical-align: middle;
            text-align: left;
            margin-top: -1%;
            min-width: 90%;
        }
    </style>
</head>
<body class="nifty-ready">
<div id="container" class="effect @yield('containerclass','') mainnav-lg">
    {{--Navegacion--}}
    @include('layout.header')

    <div class="boxed">
        <div id="content-container">
            {{--Titulo de la Pagina--}}
            <div id="page-head">
                <div id="page-title">
                    @yield('title')
                </div>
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
<!--script src="{{asset('js/plugins/pdfmake.min.js')}}"></script-->
<!--script src="{{asset('js/plugins/vfs_fonts.js')}}"></script-->
<script src="{{asset('js/plugins/jszip.min.js')}}"></script>
<script src="{{asset('js/plugins/datatables.js')}}"></script>
<script src="{{asset('js/plugins/sweetalert.js')}}"></script>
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

</script>
<script>

    $.extend(true, $.fn.dataTable.defaults, {
        dom: 'lBfrtip',
        pageLength: 25,
        buttons: [
            {
                extend: 'print',
                text: 'Imprimir',
                className: 'btn btn-default btn-labeled fa fa-print pad-all',
                customize: function (win) {
                    $(win.document.body)
                            .css('font-size', '8pt !important')
                            .prepend(
                                    '<img src="/images/logo_fras_lg.png" />'
                            );

                    $(win.document.body).find('table')
                            .addClass('compact')
                            .addClass('table-condensed')
                            .css('font-size', '7pt');
                    $(win.document.body).find('tr')
                            .addClass('pad-no')
                },
                exportOptions: {
                    columns: ':visible',
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-default btn-labeled fa fa-file-pdf-o pad-all',
                customize: function (win) {
                    $(win.document.body)
                            .css('font-size', '8pt !important')
                            .prepend(
                                    '<img src="/images/logo_fras_lg.png" />'
                            );

                    $(win.document.body).find('table')
                            .addClass('compact')
                            .addClass('table-condensed')
                            .css('font-size', '7pt');
                },
                exportOptions: {
                    columns: ':visible',
                }
            },
            {
                extend: 'excelHtml5',
                text: 'Excel',
                className: 'btn btn-default btn-labeled fa fa-file-excel-o pad-all'
            }, {
                extend: 'copyHtml5',
                text: 'Copiar',
                className: 'btn btn-default btn-labeled fa fa-copy pad-all'
            },
            {
                extend: 'colvis',
                text: 'Columnas',
                className: 'btn btn-default btn-labeled fa fa-eye pad-all'
            }
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
        }
    });
</script>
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
<!--Start of Tawk.to Script-->
<script type="text/javascript">
    /* var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
     (function(){
     var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
     s1.async=true;
     s1.src='https://embed.tawk.to/594ae6a1e9c6d324a4736aae/default';
     s1.charset='UTF-8';
     s1.setAttribute('crossorigin','*');
     s0.parentNode.insertBefore(s1,s0);
     })();
     */
</script>
<!--End of Tawk.to Script-->
</body>
</html>
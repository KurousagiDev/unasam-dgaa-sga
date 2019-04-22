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
    <link rel="stylesheet" href="{{asset('css/font/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/sweetalert.css')}}">
    <!--script src="https://use.fontawesome.com/f7df602bce.js"></script-->

    @yield('css')

    <link id="theme" href="{{asset('css/themes/type-e/theme-navy.min.css')}}" rel="stylesheet">
    {{--Pace--}}
    <link href="{{asset('css/pace.min.css')}}" rel="stylesheet">
    <script src="{{asset('js/pace.min.js')}}"></script>
    <style>
        body, #content-container {
            color: #444;
        }
    </style>
    <!--style>
        .chatbot {
            position: fixed;
            z-index: 5;
            margin-left: calc(100% - 350px);
        }

        .chatbot .chat {
            margin-top: calc(100vh - 430px);
        }

        .chatbot .control {
            margin-top: 30px;
            position: absolute;
            padding-left: calc(100% - 60px);
        }

        .chatbot .panel {
            width: 350px;
            height: 100px;
            margin-top: calc(100vh - 100px);
        }
    </style-->
</head>
<body class="nifty-ready">
@if(guard() == 'alumno' && user()->getId() == '141.2502.126')
    <!--div class="chatbot pull-right" id="chatbot">
        <div class="chat">
            <div class="control" v-if="mostrando" @click="mostrando = !mostrando">
                <button class="btn btn-icon btn-md">
                    <i class="pli-list-view icon-2x"></i>
                </button>
            </div>
            <iframe allow="microphone;" v-if="mostrando"
                    width="350"
                    height="430"
                    src="https://console.dialogflow.com/api-client/demo/embedded/OgeBot1Unasam">
            </iframe>
        </div>

         <div class="panel panel-heading bg-primary" v-if="!mostrando" @click="mostrando = !mostrando">
                <div class="panel-control">
                    <button class="btn btn-icon btn-md">
                        <i class="pli-list-view icon-2x"></i>
                    </button>
                </div>
                <h3 class="panel-title bg-primary">Consultas</h3>
            </div>
    </div-->
@endif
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
<!--script>
    new Vue({
        el: "#chatbot",
        data: {
            mostrando: false
        }
    })
</script-->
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
            },
            {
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
</body>
</html>
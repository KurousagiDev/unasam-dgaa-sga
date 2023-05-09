<!DOCTYPE html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="images/png" href="{{ asset('images/icons/icon.png') }}">
    <meta id="token" name="token" value="{{ csrf_token() }}">
    <title>@yield('pagetitle', 'SGA Unasam')</title>

    {{-- CSS --}}

    <link rel="stylesheet" href="{{ asset('css/all.css') }}?{{rand(1,100)}}">
    <link rel="stylesheet" href="{{ asset('css/extras.css') }}?{{rand(1,100)}}">
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('icons/themify/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('icons/premium-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('icons/premium-solid-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/plugins/sweetalert.css') }}">
    <!--script src="https://use.fontawesome.com/f7df602bce.js"></script-->

    @yield('css')

    <link id="theme" href="{{ asset('css/themes/' . user()->tema_aplicado['url_old'] . '.min.css') }}" rel="stylesheet">
    {{-- Pace --}}
    <link href="{{ asset('css/pace.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/pace.min.js') }}"></script>
    <style>
       /* body,
        #content-container {
            color: #444;
        }
*/
        .text-white-forced {
            color: #fff !important;
        }
    </style>
</head>

<body class="nifty-ready">
    <div id="container" class="effect @yield('containerclass', '') mainnav-lg">
        {{-- Navegacion --}}
        @include('layout.header')

        <div class="boxed">
            <div id="content-container">
                {{-- Titulo de la Pagina --}}
                <div id="page-head">
                    <div id="page-title">
                        @yield('title')
                    </div>
                    <ol class="breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </div>

                {{-- Contenido Principal --}}
                <div id="page-content">
                    @yield('content')
                </div>
            </div>

            {{-- Sidebar --}}
            @include('layout.sidebar')
            {{-- Aside --}}
            @include('layout.aside')
        </div>

        {{-- Footer --}}
        @include('layout.footer')
        {{-- Boton Arriba --}}
        <button id="scroll-top" class="btn"><i class="fa fa-chevron-up"></i></button>
    </div>

    {{-- Scripts --}}
    <script src="{{ elixir('js/main.js') }}"></script>
    <!--script src="{{ asset('js/plugins/pdfmake.min.js') }}"></script-->
    <!--script src="{{ asset('js/plugins/vfs_fonts.js') }}"></script-->
    <script src="{{ asset('js/plugins/jszip.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables.js') }}"></script>
    <script src="{{ asset('js/plugins/sweetalert.js') }}"></script>
    <script>
        (function(i, s, o, g, r, a, m) {
            i['GoogleAnalyticsObject'] = r;
            i[r] = i[r] || function() {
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
            buttons: [{
                    extend: 'print',
                    text: 'Imprimir',
                    className: 'btn btn-default btn-labeled fa fa-print pad-all',
                    customize: function(win) {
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
                    customize: function(win) {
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
        @if (guard() == 'docente')
            {{ user()->notificaciones_incumplimiento()->pendientes()->recientes()->count() }}
            @if (user()->notificaciones_incumplimiento()->pendientes()->recientes()->count() > 0)
                $.niftyNoty({
                    type: 'warning',
                    container: "page",
                    html: '<h4 class="alert-title">Notificaciones pendientes</h4><p class="alert-message">Tiene {{ user()->notificaciones_incumplimiento()->pendientes()->recientes()->count() }} {{ user()->notificaciones_incumplimiento()->pendientes()->recientes()->count() === 1? ' notificación pendiente.': 'notificaciones pendientes.' }} <br><a href="/trabajador/{{ user()->getId() }}/notificaciones" class="alert-link text-bold">Ver notificaciones</a></p>',
                    message: '',
                    closeBtn: true,
                    timer: 30000
                });
            @endif
        @endif
    </script>
    
<!--Scripts Layout-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript" src="js/scriptmodelbot.js"></script>
<script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<!--Fin Scripts Layout-->
 <!-- Chatbot -->
     
<style>
    df-messenger {
        --df-messenger-button-titlebar-color: linear-gradient(135deg, rgb(42, 39, 218) 0%, rgb(0, 204, 255) 100%);
        /*--df-messenger-chat-background-color: rgb(255, 255, 255);*/
        --df-messenger-send-icon: white;
        --df-messenger-chip-color-text: red;
        } 
</style>
<df-messenger 
chat-icon="https://firebasestorage.googleapis.com/v0/b/chatbotoge.appspot.com/o/ogechatbot.png?alt=media&token=d3846f07-18d8-49f6-a29b-0a84ba64674d"
intent="WELCOME"
chat-title="OGEBOT"
agent-id="62a4fdec-25f9-4f21-a860-6ba96e4ae614"
language-code="es"
></df-messenger>

</body>

</html>

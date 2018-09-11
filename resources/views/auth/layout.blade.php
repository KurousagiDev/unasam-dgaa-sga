<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <title>SGA UNASAM</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1">

    <link rel="icon" type="images/png" href="{{asset('images/icons/icon.png')}}">
</head>
<body>


<div class="app signin v2 usersession">
    <div class="session-wrapper">
        <div class="session-carousel slide" data-ride="carousel" data-interval="3000">
            <div class="carousel-inner" role="listbox">
                <div class="item active"
                     style="background-image:url(/images/bg/bg_cap_1.png);
                       background-size: contain;background-repeat:no-repeat;background-position: 50% 50%;">
                </div>
                <div class="item"
                     style="background-image:url(/images/bg/bg_cap_2.png);
                       background-size: contain;background-repeat:no-repeat;background-position: 50% 50%;">
                </div>
                <a href="/res/formato_inscripcion.docx" class="item"
                   style="background-size: contain;background-image:url(/images/bg/bg_invitacion_1.png);background-repeat: no-repeat;background-position: 50% 50%;">
                </a>
                <div class="item"
                     style="background-image:url(/images/bg/bg_invitacion_2.png);
                       background-repeat:no-repeat;background-position: 50% 50%;">
                </div>
                {{--   <div class="item" style="background-image:url(/images/bg/bg-comunicado-matricula-2018-1.png);background-size:cover;background-repeat: no-repeat;background-position: 50% 50%;">
                        </div>
                    <div class="item" style="background-image:url(http://lorempixel.com/1200/800?3);background-size:cover;background-repeat: no-repeat;background-position: 50% 50%;">
                    </div>--}}
            </div>
        </div>
        <div class="card bg-white no-border">
            <div class="card-block" style="padding-top: 10px">
                @yield('form')
            </div>
        </div>
        <div class="push"></div>
    </div>
</div>
<script>
    <?php if (!isset($_SERVER['HTTP_USER_AGENT']) || stripos($_SERVER['HTTP_USER_AGENT'], 'Speed Insights') === false): ?>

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

    <?php endif; ?>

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
<script src="{{asset('js/vue.min.js')}}"></script>
<script src="/js/login_layout.js"></script>
@yield('js')
</body>
</html>
<link rel="stylesheet" href="{{asset('css/login_layout.css')}}">
<link rel="stylesheet" href="{{asset('css/plugins/sweetalert.css')}}">
<script src="{{asset('js/plugins/sweetalert.js')}}"></script>

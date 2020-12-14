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
                     style="background-image:url(/images/bg/bg_post_oge.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </div>
                <div class="item"
                     style="background-image:url(/images/bg/bg_elecciones_2020_1.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </div>
                <div class="item"
                     style="background-image:url(/images/bg/bg_elecciones_2020_2.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </div>
                <div class="item"
                     style="background-image:url(/images/bg/bg_elecciones_2020_3.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </div>
                <!--a class="item active" href="https://bit.ly/31tp0GG"
                     style="background-image:url(/images/bg/bg_capacitacion_tutoria.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </a>
                <a href="https://drive.google.com/open?id=16CSEg6Pr0nrtHaPpfbPgisxQ6jDATq45" class="item"
                     style="background-image:url(/images/bg/bg_guia_capacitacion_20201.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </a>

                <div class="item"
                     style="background-image:url(/images/bg/bg_post_oge.png);
                background-size:contain;background-repeat: no-repeat;background-position: 50% 50%;">
                </div-->
            </div>
            {{--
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
<script src="{{asset('js/vue.min.js')}}"></script>
<script src="/js/login_layout.js"></script>
@yield('js')
</body>
</html>
<link rel="stylesheet" href="{{asset('css/login_layout.css')}}">
<link rel="stylesheet" href="{{asset('css/plugins/sweetalert.css')}}">
<script src="{{asset('js/plugins/sweetalert.js')}}"></script>

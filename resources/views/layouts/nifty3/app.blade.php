<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">
    <link rel="icon" type="images/png" href="{{ asset('images/icons/icon.png') }}">
    <meta id="token" name="token" value="{{ csrf_token() }}">

    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <meta name="description" content="Sistema de gestión académica SGA UNASAM">
    <meta name="author" content="Jorge Luis Carbajulca Salvador, jorgecarbajulca@gmail.com">
    <title>@yield('pagetitle', 'SGA UNASAM')</title>

    <!-- STYLESHEETS -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~--- -->

    <!-- Fonts [ OPTIONAL ] -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet"
          id="fontcss">

    <!-- Bootstrap CSS [ REQUIRED ] -->
    <link rel="stylesheet" href="/vendor/nifty3/css/color-schemes/{{ user()->tema_aplicado['url'] }}/bootstrap.css" id="bootstrapCss">

    <!-- Nifty CSS [ REQUIRED ] -->
    <link rel="stylesheet" href="/vendor/nifty3/css/color-schemes/{{ user()->tema_aplicado['url'] }}/nifty.min.css" id="niftyCss">

    <!-- Nifty Demo Icons [ OPTIONAL ] -->
    <link rel="stylesheet" href="/vendor/nifty3/css/icons/line-icons/premium-line-icons.min.css">
    <link rel="stylesheet" href="/vendor/nifty3/css/icons/solid-icons/premium-solid-icons.min.css">
    <style>
        td,
        th {
            vertical-align: middle;
        }

        /*
        .content {
            background-color: #edf1f6;
            color: #5b5e62;
            display: flex;
            flex-direction: column;
            grid-area: 2/2/3/3;
            width: 100%;
            min-width: 0;
            max-width: 100vw
        }
        */
        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .mainnav .nav-link.standout {
            background: linear-gradient(135deg, #4b0082, #50c878, #1c1c1c);
            background-size: 300% 300%;
            animation: gradientAnimation 10s ease infinite;
            color: #fff !important;
            font-weight: 600;
            margin: 0 5px;
            padding-left: 13px;
            padding-right: 13px;
            border-radius: 6px;
        }
    </style>
    @yield('css')

</head>

<body class="rubber">

    <!-- PAGE CONTAINER -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <div id="root" class="root mn--max {{ user()->tema_aplicado['tags'] }}">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div id="content_header" class="content__header content__boxed overlapping">
                <div class="content__wrap">

                    <!-- Breadcrumb -->
                    @yield('breadcrumb')
                    <!--nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="./index.html">Home</a></li>
                            <li class="breadcrumb-item"><a href="./other-pages.html">Other Pages</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Blank Page</li>
                        </ol>
                    </nav-->
                    <!-- END : Breadcrumb -->
                    @yield('title')
                    <!--h1 class="page-title mb-0 mt-2">Blank Page</h1>

                    <p-- class="lead">
                        Add your own content to this blank page.
                    </p-->

                </div>

            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    @yield('content')
                </div>
            </div>

            @include('layouts.nifty3._footer')

        </section>

        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - CONTENTS -->

        @include('layouts.nifty3._header')
        @include('layouts.nifty3._navigation')

        @yield('sidebar')
        {{-- @include('layouts.nifty3._sidebar') --}}





    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - PAGE CONTAINER -->

    <!-- SCROLL TO TOP BUTTON -->
    <div class="scroll-container">
        <a href="#root" class="scroll-page rounded-circle ratio ratio-1x1" aria-label="Scroll button"></a>
    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - SCROLL TO TOP BUTTON -->

    <!-- JAVASCRIPTS -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

    <!-- Popper JS [ OPTIONAL ] -->
    <script src="/vendor/nifty3/vendors/popperjs/popper.min.js" defer></script>

    <!-- Bootstrap JS [ OPTIONAL ] -->
    <!--script src="/vendor/nifty3/vendors/bootstrap/bootstrap.min.js" defer></!script-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Nifty JS [ OPTIONAL ] -->
    <script src="/vendor/nifty3/js/nifty.js" defer></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/vue@3/dist/{{ !config('app.debug') ? 'vue.global.prod.js' : 'vue.global.js' }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        window.addEventListener('load', function() {
            const tooltipTriggerList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')];
            const tooltipList = tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

            const forms = document.querySelectorAll(".needs-validation");

            forms.forEach(form => {
                form.addEventListener("submit", e => {
                    if (!form.checkValidity()) {
                        e.preventDefault()
                        e.stopPropagation()
                    }

                    form.classList.add("was-validated")
                }, false)
            });

        });
    </script>
    @if (user()->tema_aplicado['auto'])
        <script>
            function setTheme(theme) {
                if (theme === 'light') {
                    theme = '{{ user()->tema_aplicado['url_default'] }}';
                }

                document.getElementById('niftyCss').remove();
                document.getElementById('bootstrapCss').remove();

                let niftyCss = document.createElement("link");
                niftyCss.setAttribute("href", '/vendor/nifty3/css/color-schemes/' + theme + '/nifty.css');
                niftyCss.setAttribute("rel", "stylesheet");
                niftyCss.setAttribute("id", "niftyCss");
                niftyCss.setAttribute("async", true);

                let bootstrapCss = document.createElement("link");
                bootstrapCss.setAttribute("href", '/vendor/nifty3/css/color-schemes/' + theme + '/bootstrap.css');
                bootstrapCss.setAttribute("rel", "stylesheet");
                bootstrapCss.setAttribute("id", "bootstrapCss");
                bootstrapCss.setAttribute("async", true);


                let element = document.getElementById('fontcss');

                element.parentNode.insertBefore(niftyCss, element.nextSibling);
                element.parentNode.insertBefore(bootstrapCss, element.nextSibling);

            }




            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
                let theme = event.matches ? "dark" : "light";
                axios.patch('/preferencias/tema', {
                    theme: theme
                }).then(function() {
                    setTheme(theme);
                });
            });
        </script>
    @endif
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>    
    @yield('js')


    <!--Fin Scripts Layout-->
    <!-- Chatbot -->
    <style>
        df-messenger {
            --df-messenger-button-titlebar-color: linear-gradient(135deg, rgb(28, 68, 100) 0%, rgb(38, 78, 110) 100%) 0% 0% / 200% 200%;
            --df-messenger-send-icon: white;
            --df-messenger-chip-color-text: red;
            position: absolute;
            z-index: 10002;
        }  
    </style>

    <!-- Sección de importación de scripts -->
    <!-- Se importa la biblioteca de jQuery -->
</body>

</html>

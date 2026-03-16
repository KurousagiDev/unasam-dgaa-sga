<!DOCTYPE html>
<html lang="es" data-bs-theme="light" data-scheme="teal">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <title>SGA UNASAM</title>
    <meta name="author" content="Jorge Carbajulca">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <!-- Fonts [ OPTIONAL ] -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/vendor/nifty4/css/bootstrap.css">
    <link rel="stylesheet" href="/vendor/nifty4/css/nifty.min.css">
    <link rel="stylesheet" href="/vendor/nifty4/premium/icon-sets/solid-icons/premium-solid-icons.min.css">
    <link rel="stylesheet" href="/vendor/nifty4/premium/icon-sets/line-icons/premium-line-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        th, td {
            vertical-align: middle !important;
        }
    </style>
</head>

<body>

    <div id="root" class="root mn--max tm--expanded-hd">

        @include('layouts.nifty4._header')
        @include('layouts.nifty4._navigation')
        <section id="content" class="content">
            <div class="content__header content__boxed overlapping">
                @yield('header')
            </div>


            <div class="content__boxed">
                <div class="content__wrap">
                    @yield('content')
                </div>
            </div>



        </section>
    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - PAGE CONTAINER -->
    <script src="/vendor/nifty4/vendors/popperjs/popper.min.js"></script>
    <script src="/vendor/nifty4/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="/vendor/nifty4/js/nifty.min.js"></script>
    <script src="https://unpkg.com/vue@3/dist/{{ !config('app.debug') ? 'vue.global.prod.js' : 'vue.global.js' }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- DATATABLES -->
    <link
          href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.css"
          rel="stylesheet">
    <script
            src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @yield('js')
</body>

</html>
</body>

</html>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark" data-scheme="pear">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <title>SGA UNASAM - Plan de Estudios</title>
    <meta name="author" content="Jorge Carbajulca">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <!-- Fonts [ OPTIONAL ] -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/vendor/nifty4/css/bootstrap.css">
    <link rel="stylesheet" href="/vendor/nifty4/css/nifty.min.css">
    <link rel="stylesheet" href="/vendor/nifty4/premium/icon-sets/solid-icons/premium-solid-icons.min.css">
    <link rel="stylesheet" href="/vendor/nifty4/premium/icon-sets/line-icons/premium-line-icons.min.css">

    <link href="{{asset('css/plan_estudios/keen.css')}}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://unpkg.com/vue-select@3.0.0/dist/vue-select.css">
    @yield('css')
</head>

<body>

    <div id="main_app" class="root mn--max sb--pinned tm--primary-mn sb--unite">

        @include('plan_estudios::layouts._header')
        @include('plan_estudios::layouts._navigation')
        <section id="content" class="content">
            <div class="content__header content__boxed overlapping">
                <div class="content__wrap py-3">
                    @yield('header')
                </div>
            </div>


            <div class="content__boxed">
                <div class="content__wrap">
                    @yield('content')
                </div>
            </div>

        </section>
        @include('plan_estudios::layouts._sidebar')
    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - PAGE CONTAINER -->

    {{-- Scripts --}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>


    <script src="/vendor/nifty4/vendors/popperjs/popper.min.js"></script>
    <script src="/vendor/nifty4/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="/vendor/nifty4/js/nifty.min.js"></script>

    <script src="{{ asset('js/plan_estudios/vue.js') }}"></script>
    <script src="{{ asset('js/plan_estudios/vue-resource.js') }}"></script>
    <script>
        Vue.http.headers.common['X-CSRF-TOKEN'] = document.head.querySelector('meta[name="csrf-token"]').content;
    </script>
    <script src="{{ asset('js/plan_estudios/keen.js') }}"></script>
    <!--script src="{{ asset('js/plan_estudios/quasar-es.js') }}"></script-->
    <script src="https://unpkg.com/vue-select@3.0.0"></script>

    @yield('js')
</body>

</html>
</body>

</html>

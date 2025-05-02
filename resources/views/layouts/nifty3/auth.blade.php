<!DOCTYPE html>
<html lang="es" data-bs-theme="light" data-scheme="navy">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <title>SGA UNASAM - Iniciar sesión</title>
    
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <!-- Fonts [ OPTIONAL ] -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/vendor/nifty4/css/bootstrap.css">
    <link rel="stylesheet" href="/vendor/nifty4/css/nifty.min.css">
    <link rel="stylesheet" href="/vendor/nifty4/premium/icon-sets/solid-icons/premium-solid-icons.min.css">

</head>

<body class="" style="background-image: url('/images/bg/bg-img-8.jpg?asd=1');">


    <!-- PAGE CONTAINER -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <div id="root" class="root front-container">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__boxed w-100 min-vh-100 d-flex flex-column align-items-center justify-content-center">
                <div class="content__wrap">

                    <!-- Login card -->
                    <div class="card shadow-lg">
                        <div class="card-body p-4">

                            <div class="text-center">
                                <img src="/images/logo_frase.png" style="width: 100%; max-width: 350px;" alt="">
                                <h4 class="">Bienvenido al <br>Sistema de Gestión Académica <br><b>SGA UNASAM</b></h4>

                                <p>Por favor ingrese sus credenciales</p>
                            </div>
                            @yield('content')

                        </div>
                    </div>


                </div>
            </div>


        </section>

        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - CONTENTS -->
    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - PAGE CONTAINER -->
    <script src="/vendor/nifty4/vendors/popperjs/popper.min.js"></script>
    <script src="/vendor/nifty4/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="/vendor/nifty4/js/nifty.min.js"></script>
    @yield('js')
</body>

</html>
</body>

</html>

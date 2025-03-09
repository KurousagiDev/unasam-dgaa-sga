<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sistema de Gestión Académica - SGA UNASAM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de Gestión Académica">
    <meta name="author" content="Jorge Carbajulca">
    <meta name="email" content="jorgecarbajulca@gmail.com">
    <meta name="website" content="https://kurousagi.in/">
    <meta name="Version" content="v3.1.0">

    <!-- favicon -->
    <link rel="icon" type="images/png" href="{{ asset('images/icons/icon.png') }}">

    <!-- Css -->
    <link href="/landing/libs/tiny-slider/tiny-slider.css" rel="stylesheet">
    <link href="/landing/libs/tobii/css/tobii.min.css" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="/landing/css/bootstrap.min.css" id="bootstrap-style" class="theme-opt" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="/landing/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" type="text/css">
    <link href="/landing/libs/%40iconscout/unicons/css/line.css" type="text/css" rel="stylesheet">
    <!-- Style Css-->
    <link href="/landing/css/style.min.css" id="color-opt" class="theme-opt" rel="stylesheet" type="text/css">

</head>

<body>

    <header id="topnav" class="defaultscroll sticky">
        <div class="container">
            <!-- Logo container-->
            <a class="logo" href="/home">
                <span class="logo-light-mode">
                    <img src="/images/logo_frase.png?asd=123" class="l-dark" height="64" alt="">
                    <img src="/images/logo_frase-light.png?asd=123" class="l-light" height="64" alt="">
                </span>
                <img src="/images/logo_frase.png?asd=123" height="64" class="logo-dark-mode" alt="">
            </a>

            <!-- End Logo container-->
            <div class="menu-extras">
                <div class="menu-item">
                    <!-- Mobile menu toggle-->
                    <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </a>
                    <!-- End mobile menu toggle-->
                </div>
            </div>

            <!--Login button Start-->
            <ul class="buy-button list-inline mb-0">


                <li class="list-inline-item ps-1 mb-0">
                    <a href="/login" target="_blank">
                        <div class="login-btn-primary"><span class="btn btn-icon btn-pills btn-primary"><i class="uil uil-signin"></i></span></div>
                        <div class="login-btn-light"><span class="btn btn-icon btn-pills btn-light"><i class="uil uil-signin"></i></span>
                        </div>
                    </a>
                </li>
            </ul>
            <!--Login button End-->

            <div id="navigation">
                <!-- Navigation Menu-->
                <ul class="navigation-menu nav-light">
                    <li><a href="/home" class="sub-menu-item">Inicio</a></li>

                    <li class="has-submenu parent-parent-menu-item">
                        <a href="javascript:void(0)">Licenciamiento</a><span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li>
                                <ul>
                                    <li>
                                        <a href="/sobre-nosotros" class="sub-menu-item">
                                            <div class="text-lg-center">
                                                <span class="d-none d-lg-block">
                                                    <img src="/landing/images/about-us.svg"
                                                         class="img-fluid rounded size-4" alt=""></span>
                                                <span class="mt-lg-2 d-block">Nosotros</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <ul>
                                    <li>
                                        <a href="/licenciamiento-reportes" class="sub-menu-item">
                                            <div class="text-lg-center">
                                                <span class="d-none d-lg-block"><img src="/landing/images/reportes.svg"
                                                         class="img-fluid rounded size-4" alt=""></span>
                                                <span class="mt-lg-2 d-block">Reportes</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="has-submenu parent-parent-menu-item">
                        <a href="javascript:void(0)">Documentos</a><span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li>
                                <ul>
                                    <li>
                                        <a href="/normativa" class="sub-menu-item">
                                            <div class="text-lg-center">
                                                <span class="d-none d-lg-block"><img src="/landing/images/normativa.svg"
                                                         class="img-fluid rounded size-4" alt=""></span>
                                                <span class="mt-lg-2 d-block">Normativa</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <ul>
                                    <li>
                                        <a href="/manuales" class="sub-menu-item">
                                            <div class="text-lg-center">
                                                <span class="d-none d-lg-block"><img src="/landing/images/manuales.svg"
                                                         class="img-fluid rounded size-4" alt=""></span>
                                                <span class="mt-lg-2 d-block">Manuales</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li><a href="https://linktr.ee/ogeunasam" class="sub-menu-item">Contacto</a></li>
                </ul><!--end navigation menu-->
            </div><!--end navigation-->
        </div><!--end container-->
    </header>
    @yield('content')
    <script src="/landing/js/app.js"></script>
    @yield('js')
</body>

</html>

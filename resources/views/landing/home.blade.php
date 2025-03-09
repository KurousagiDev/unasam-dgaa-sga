@extends('layouts.landing')
@section('content')
    <section class="bg-half-170 bg-primary d-table w-100" style="background: url('/landing/images/bg-unasam.jpg') center center;">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row align-items-center position-relative mt-5" style="z-index: 1;">
                <div class="col-lg-6 col-md-12">
                    <div class="title-heading mt-4 text-center text-lg-start">
                        <h1 class="heading mb-3 title-dark text-white">Bienvenido al <br> SGA UNASAM</h1>
                        <p class="para-desc text-white-75">Sistema de Gestión Académica para la Universidad Nacional Santiago Antúnez de Mayolo</p>
                        <div class="mt-4">
                            <a href="/login" class="btn btn-light"> Ingresar al sistema <i class="uil uil-signin"></i></a>
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-lg-6 col-md-12 mt-4 pt-2">
                    <div class="position-relative">
                        <div class="software_hero">
                            <img src="/landing/images/pc-sga-dark.png" class="img-fluid d-block p-4" alt="">
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div><!--end container-->
    </section>
    <div class="position-relative">
        <div class="shape overflow-hidden text-color-white">
            <svg viewBox="0 0 2880 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M720 125L2160 0H2880V250H0V125H720Z" fill="currentColor"></path>
            </svg>
        </div>
    </div>

    <section class="section pt-md-4 pt-5">
        <!-- Start Features -->
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <div class="section-title mb-4 pb-2">
                        <h4 class="title mb-4">Gestión Académica</h4>
                        <p class="text-muted para-desc mx-auto mb-0">
                            El <span class="text-primary fw-bold">Sistema de Gestión Académica (SGA) de la UNASAM</span> transforma la administración universitaria con herramientas innovadoras. Desde la matrícula hasta el análisis de datos, su interfaz intuitiva y procesos automatizados mejoran la eficiencia y optimizan la experiencia de estudiantes, docentes y administrativos
                            
                    </div>
                </div><!--end col-->
            </div><!--end row-->

            <div class="row">
                <div class="col-md-4 col-12 mt-5 pt-4">
                    <div class="features feature-primary text-center">
                        <div class="image position-relative d-inline-block">
                            <i class="uil uil-edit-alt h2 text-primary"></i>
                        </div>

                        <div class="content mt-4">
                            <h5>Gestión Académica Integral</h5>
                            <p class="text-muted mb-0">Administración de matrículas, horarios, cursos y calificaciones para estudiantes y docentes.</p>
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-md-4 col-12 mt-5 pt-4">
                    <div class="features feature-primary text-center">
                        <div class="image position-relative d-inline-block">
                            <i class="uil uil-vector-square h2 text-primary"></i>
                        </div>

                        <div class="content mt-4">
                            <h5>Interfaz Moderna y Responsiva</h5>
                            <p class="text-muted mb-0">Diseño optimizado para una experiencia de usuario fluida en computadoras, tablets y dispositivos móviles.</p>
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-md-4 col-12 mt-5 pt-4">
                    <div class="features feature-primary text-center">
                        <div class="image position-relative d-inline-block">
                            <i class="uil uil-file-search-alt h2 text-primary"></i>
                        </div>

                        <div class="content mt-4">
                            <h5>Análisis de Datos</h5>
                            <p class="text-muted mb-0">Herramientas para la generación de reportes académicos y análisis estadístico, facilitando la toma de decisiones basadas en datos.</p>
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-md-4 col-12 mt-5 pt-4">
                    <div class="features feature-primary text-center">
                        <div class="image position-relative d-inline-block">
                            <i class="uil uil-user-arrows h2 text-primary"></i>
                        </div>

                        <div class="content mt-4">
                            <h5>Gestión de Usuarios y Accesos</h5>
                            <p class="text-muted mb-0">Sistema de autenticación seguro con roles y permisos personalizados para estudiantes, docentes y administrativos.</p>
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-md-4 col-12 mt-5 pt-4">
                    <div class="features feature-primary text-center">
                        <div class="image position-relative d-inline-block">
                            <i class="uil uil-calendar-alt h2 text-primary"></i>
                        </div>

                        <div class="content mt-4">
                            <h5>Automatización de Procesos</h5>
                            <p class="text-muted mb-0">Generación automática de reportes, consolidación de datos y validaciones de información en tiempo real.</p>
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-md-4 col-12 mt-5 pt-4">
                    <div class="features feature-primary text-center">
                        <div class="image position-relative d-inline-block">
                            <i class="uil uil-clock h2 text-primary"></i>
                        </div>

                        <div class="content mt-4">
                            <h5>Integración con APIs</h5>
                            <p class="text-muted mb-0">Comunicación con otros sistemas universitarios para mejorar la interoperabilidad y el flujo de datos.
                            </p>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div><!--end container-->
    </section>
@endsection

@extends('layouts.landing')
@section('content')
    <section class="bg-half-170 d-table w-100" style="background: url('/landing/images/bg-unasam-2.jpg');">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pages-heading title-heading">
                        <h2 class="text-white title-dark"> Sobre Nosotros </h2>
                        <p class="text-white-50 para-desc mb-0 mx-auto">La Oficina General de Estudios es la institución encargada de la gestión académica de la
                            universidad.</p>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div> <!--end container-->
    </section>
    <div class="position-relative">
        <div class="shape overflow-hidden text-color-white">
            <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
            </svg>
        </div>
    </div>
    <section class="section" style="padding-top: 30px;">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-7 col-md-7 mt-4 pt-2 mt-sm-0 pt-sm-0">
                    <div class="section-title ms-lg-4">
                        <h4 class="title mb-2">Misión</h4>
                        <p class="text-muted mb-4">Formar Profesionales líderes y emprendedores con valores éticos, comprometidos con el desarrollo sostenible de la región a través de la investigación con responsabilidad social.</p>
                        <h4 class="title mb-2">Visión</h4>
                        <p class="text-muted">Ser reconocidos nacional e internacionalmente por la calidad en la formación profesional científica, tecnológica y humanística.</p>
                    </div>
                </div><!--end col-->
                <div class="col-lg-5 col-md-5 mt-4 pt-2 mt-sm-0 pt-sm-0">
                    <div class="position-relative">
                        <img src="/images/unasam-logo2.png" style="width: 250px" class="rounded img-fluid mx-auto d-block" alt="">
                    </div>
                </div><!--end col-->

            </div><!--end row-->
        </div><!--end container-->
    </section>
@endsection

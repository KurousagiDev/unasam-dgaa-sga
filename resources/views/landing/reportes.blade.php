@extends('layouts.landing')
@section('content')
    <section class="bg-half-170 d-table w-100" style="background: url('/landing/images/bg-unasam-2.jpg');">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pages-heading title-heading">
                        <h2 class="text-white title-dark"> Reportes de Licenciamiento </h2>
                        <p class="text-white-50 para-desc mb-0 mx-auto">Reportes de licenciamiento de los programas de la UNASAM.</p>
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
        <div class="container" x-data="{semestre: '{{$semestres[0]->Semestre}}'}">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-12 text-center ">
                    <h4 class="pad-btm">Seleccione el semestre</h4>
                    <div class="d-flex justify-content-center w-100">
                        <select name="semestre" class="form-select sel-width" id="semestre" x-model="semestre">
                            @foreach ($semestres as $key => $semestre)
                                <option value="{{ $semestre->Semestre }}" {{ $key == 0 ? 'selected' : '' }}>{{ $semestre->Semestre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!--
                     <a target="_blank" class="list-group-item list-item-sm" :href="'/facultad?semestre='+semestre">
                            Estudiantes matriculados por facultad <i class="fa fa-external-link"></i></a>
                        <a target="_blank" :href="'/egresados?semestre='+semestre" class="list-group-item list-item-sm">
                            Estudiantes egresados por programa de estudio <i class="fa fa-external-link"></i></a>
                        <a target="_blank" class="list-group-item list-item-sm"
                           :href="'/egresados?semestre='+semestre+'&facultad=1'">
                            Estudiantes egresados por facultad <i class="fa fa-external-link"></i></a>
                        -->
                <div class="col-lg-5 col-md-6 col-12 mt-4 pt-2">
                    <a x-bind:href="'/escuela?semestre='+semestre" class="card features feature-primary feature-full-bg rounded p-4 bg-light position-relative overflow-hidden border-0">
                        <span class="h1 icon-color">
                            <i class="uil uil-file-graph"></i>
                        </span>
                        <div class="card-body p-0 content">
                            <h5>Alumnos por programa</h5>
                            <p class="para text-muted mb-0">
                                Número de estudiantes matriculados en un semestre por programa de estudios.
                            </p>
                        </div>
                    </a>
                </div>    
                <div class="col-lg-5 col-md-6 col-12 mt-4 pt-2">
                    <a x-bind:href="'/facultad?semestre='+semestre" class="card features feature-primary feature-full-bg rounded p-4 bg-light position-relative overflow-hidden border-0">
                        <span class="h1 icon-color">
                            <i class="uil uil-building"></i>
                        </span>
                        <div class="card-body p-0 content">
                            <h5>Alumnos por facultad</h5>
                            <p class="para text-muted mb-0">
                                Número de estudiantes matriculados en un semestre por facultad.
                            </p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-5 col-md-6 col-12 mt-4 pt-2">
                    <a x-bind:href="'/egresados?semestre='+semestre" class="card features feature-primary feature-full-bg rounded p-4 bg-light position-relative overflow-hidden border-0">
                        <span class="h1 icon-color">
                            <i class="uil uil-graduation-cap"></i>
                        </span>
                        <div class="card-body p-0 content"> 
                            <h5>Egresados por programa</h5>
                            <p class="para text-muted mb-0">
                                Número de estudiantes egresados en un semestre por programa de estudios.
                            </p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-5 col-md-6 col-12 mt-4 pt-2">
                    <a x-bind:href="'/egresados?semestre='+semestre+'&facultad=1'" class="card features feature-primary feature-full-bg rounded p-4 bg-light position-relative overflow-hidden border-0">
                        <span class="h1 icon-color">
                            <i class="uil uil-user"></i>
                        </span>
                        <div class="card-body p-0 content">
                            <h5>Egresados por facultad</h5>
                            <p class="para text-muted mb-0">
                                Número de estudiantes egresados en un semestre por facultad.
                            </p>
                        </div>
                    </a>
                </div>
            </div><!--end row-->
        </div><!--end container-->
    </section>
@endsection
@section('js')
    <script src="//unpkg.com/alpinejs" defer></script>
@endsection

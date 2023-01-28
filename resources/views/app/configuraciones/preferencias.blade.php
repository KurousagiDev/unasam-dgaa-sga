@extends('layouts.nifty3.app')
@section('pagetitle', 'Preferencias')
{{-- Titulo --}}
@section('title')
    <div class="d-md-flex mb-2">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Preferencias</li>
                </ol>
            </nav>
            <h1 class="page-title mb-0 mt-2">Preferencias</h1>
            <p class="lead">
                Configure como se ve y siente su Sistema de Gestión Académica SGA UNASAM
            </p>
        </div>
        <div class="align-self-center">
            <button class="btn btn-light hstack gap-2" onclick="document.getElementById('form_preferencias').submit();">
                <i class="pli-printer icon-2x fs-4"></i> 
                <span class="vr"></span>
                Guardar cambios
            </button>
        </div>
    </div>

@endsection
{{-- Contenido --}}
@section('content')
    <form action="/preferencias" id="form_preferencias" method="POST">
        {{ csrf_field() }}
        {{ method_field('PATCH') }}
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Diseño</h5>
                        <div class="row g-3 my-2">
                            <div class="col-4 text-center my-3">
                                <img src="vendor/nifty3/img/color-schemes/tall-header.png" alt="">
                            </div>
                            <div class="col-4 text-center my-3">
                                <img src="vendor/nifty3/img/color-schemes/brand.png" alt="">
                            </div>
                            <div class="col-4 text-center my-3">
                                <img src="vendor/nifty3/img/color-schemes/navigation.png" alt="">
                            </div>
                            <div class="col-4 text-center mb-3">
                                <input type="radio" class="btn-check" name="disenio" id="disenio1" value="all-headers"
                                       {{ $preferencia->disenio === 'all-headers' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="disenio1">Extendido</label>
                            </div>
                            <div class="col-4 text-center mb-3">
                                <input type="radio" class="btn-check" name="disenio" id="disenio2" value="brand"
                                       {{ $preferencia->disenio === 'brand' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="disenio2">Reducido</label>
                            </div>
                            <div class="col-4 text-center mb-3">
                                <input type="radio" class="btn-check" name="disenio" id="disenio3" value="primary-nav"
                                       {{ $preferencia->disenio === 'primary-nav' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="disenio3">Costado</label>
                            </div>
                            <div class="col-4 text-center my-3">
                                <img src="vendor/nifty3/img/color-schemes/full-header.png" alt="">
                            </div>
                            <div class="col-4 text-center my-3">
                                <img src="vendor/nifty3/img/color-schemes/fair-header.png" alt="">
                            </div>
                            <div class="col-4 text-center my-3">
                            </div>
                            <div class="col-4 text-center">
                                <input type="radio" class="btn-check" name="disenio" id="disenio4" value="full-header"
                                       {{ $preferencia->disenio === 'full-header' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="disenio4">Completo</label>
                            </div>
                            <div class="col-4 text-center">
                                <input type="radio" class="btn-check" name="disenio" id="disenio5" value="fair-header"
                                       {{ $preferencia->disenio === 'fair-header' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="disenio5">Ajustado</label>
                            </div>
                            <div class="col-4 text-center">
                                <input type="hidden" id="tema" name="tema">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Color</h5>
                        <div class="row">
                            <div class="usako-colorSchemesMode__colors">
                                <div class="d-flex flex-wrap justify-content-center align-items-center">
                                    <input class="usako-box usako-bg-gray" type="radio" name="color" id="color_gray" value="gray"
                                           {{ $preferencia->color === 'gray' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-navy" type="radio" name="color" id="color_navy" value="navy"
                                           {{ $preferencia->color === 'navy' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-ocean" type="radio" name="color" id="color_ocean" value="ocean"
                                           {{ $preferencia->color === 'ocean' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-lime" type="radio" name="color" id="color_lime" value="lime"
                                           {{ $preferencia->color === 'lime' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-violet" type="radio" name="color" id="color_violet" value="violet"
                                           {{ $preferencia->color === 'violet' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-orange" type="radio" name="color" id="color_orange" value="orange"
                                           {{ $preferencia->color === 'orange' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-teal" type="radio" name="color" id="color_teal" value="teal"
                                           {{ $preferencia->color === 'teal' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-corn" type="radio" name="color" id="color_corn" value="corn"
                                           {{ $preferencia->color === 'corn' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-cherry" type="radio" name="color" id="color_cherry" value="cherry"
                                           {{ $preferencia->color === 'cherry' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-coffee" type="radio" name="color" id="color_coffee" value="coffee"
                                           {{ $preferencia->color === 'coffee' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-pear" type="radio" name="color" id="color_pear" value="pear"
                                           {{ $preferencia->color === 'pear' ? 'checked' : '' }}>
                                    <input class="usako-box usako-bg-night" type="radio" name="color" id="color_night" value="night"
                                           {{ $preferencia->color === 'night' ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Modo oscuro</h5>
                        <div class="row">
                            <div class="col-12">
                                <div class="list-group list-group-borderless">
                                    <div class="list-group-item d-flex align-items-center mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="img-sm bg-primary ratio ratio-1x1 text-white rounded-circle m-1 me-4 p-4">
                                                <div class="d-flex align-items-center justify-content-center psi-halloween-halfmoon fs-2"></div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fs-4 d-block text-decoration-none">Configurar modo oscuro</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating mb-3">
                                    <select class="form-select" id="modos_oscuros" aria-label="Modo oscuro" name="modo_oscuro">
                                        <option value="0" {{ $preferencia->modo_oscuro === 0 ? 'selected' : '' }}>Deshabilitado</option>
                                        <option value="1" {{ $preferencia->modo_oscuro === 1 ? 'selected' : '' }}>Claro</option>
                                        <option value="2" {{ $preferencia->modo_oscuro === 2 ? 'selected' : '' }}>Oscuro</option>
                                        <option value="3" {{ $preferencia->modo_oscuro === 3 ? 'selected' : '' }}>Detectar automáticamente (Experimental)</option>
                                    </select>
                                    <label for="semestres">Tema: </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        .usako-box {
            appearance: none;
            border-radius: .5rem;
            border: 0;
            height: 50px;
            margin: 1rem;
            padding: 1rem;
            width: 50px;
            opacity: .9;
            cursor: pointer;
        }

        .usako-box:active,
        .usako-box:focus {
            appearance: none;
            height: 50px;
            width: 50px;
            box-shadow: 0 2px 1rem black;
            opacity: .5;
            transform-origin: center center;
            transform: scale(1.25);
        }


        .usako-box:checked {
            appearance: none;
            border-radius: .25rem;
            height: 50px;
            width: 50px;
            box-shadow: 0 0 1rem black;
            opacity: 1;
            transform-origin: center center;
            transform: scale(1.25);

        }

        .usako-bg-gray {
            background-color: #98a3b0;
        }

        .usako-bg-navy {
            background-color: #265689;
        }

        .usako-bg-ocean {
            background-color: #59b3f0;
        }

        .usako-bg-lime {
            background-color: #7abf1e;
        }

        .usako-bg-violet {
            background-color: #b788f0;
        }

        .usako-bg-orange {
            background-color: #f9ab24;
        }

        .usako-bg-teal {
            background-color: #35cabc;
        }

        .usako-bg-corn {
            background-color: #ffde2a;
        }

        .usako-bg-cherry {
            background-color: #ec4d6c;
        }

        .usako-bg-coffee {
            background-color: #ea916a;
        }

        .usako-bg-pear {
            background-color: #d2649d;
        }

        .usako-bg-night {
            background-color: #4b5158;
        }
    </style>
@endsection
@section('js')
    <script>
        document.getElementById('tema').value = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
    </script>
@endsection

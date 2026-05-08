@extends('layouts.nifty3.app')
@section('pagetitle', 'Alumno - ' . $alumno->codigo)
{{-- Titulo --}}
@section('title')
    <div class="d-md-flex align-items-start">
        <figure class="m-0">
            <div class="d-inline-flex align-items-center position-relative pt-xl-5 mb-3">
                <div class="flex-shrink-0">
                    <img class="img-xl rounded-circle" src="/res/fotos/{{ $alumno->alumno }}.jpg" alt="Profile Picture" loading="lazy"
                         onerror="{{ 'this.src="' . asset('images/av' . (!$alumno->Varon ? '8' : '1') . '.png' . '"') }}">
                </div>
                <div class="flex-grow-1 ms-4">
                    <h3>{{ $alumno->NombreCompleto }}</h3>
                    <p class="text-muted m-0">{{ $alumno->codigo }}</p>
                </div>
            </div>

            <blockquote class="blockquote">
                <p>{{ $alumno->escuela->nombre }}</p>
            </blockquote>
            <figcaption class="blockquote-footer mb-xl-0">
                Facultad de {{ ucwords(strtolower($alumno->escuela->facultad->nombre)) }}
            </figcaption>
        </figure>
        <div class="d-inline-flex justify-content-end pt-xl-5 gap-2 ms-auto">
            <a href="{{ route('alumno.show', $alumno) }}" class="btn btn-light text-nowrap">Ver perfil</a>
            {{-- }} <button class="btn btn-success text-nowrap">Activo</button> --}}
        </div>
    </div>
@endsection

{{-- Contenido --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Datos personales</h5>
                    <div class="alert alert-light">
                        Ingrese sus datos personales y de contacto. Asegúrese que todos sus datos sean correctos, también puede subir imágenes de su DNI en la parte
                        final para la validación final de sus datos.
                    </div>
                    <form action="{{ route('alumno.update', $alumno) }}" method="POST" class="needs-validation" novalidate>
                        {{ method_field('PATCH') }}
                        {{ csrf_field() }}
                        <div class="row g-3">
                            @if (user()->administrador())
                                <div class="col-12 col-sm-6">
                                    <label for="ApellidoPaterno" class="form-label">Apellido paterno: <span class="text-danger">*</span></label>
                                    <input class="form-control" id="ApellidoPaterno" name="ApellidoPaterno" value="{{ $alumno->ApellidoPaterno }}" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="ApellidoMaterno" class="form-label">Apellido materno: <span class="text-danger">*</span></label>
                                    <input class="form-control" id="ApellidoMaterno" name="ApellidoMaterno" value="{{ $alumno->ApellidoMaterno }}" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="Nombre" class="form-label">Nombre: <span class="text-danger">*</span></label>
                                    <input class="form-control" id="Nombre" name="Nombre" value="{{ $alumno->Nombre }}" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="dni" class="form-label">DNI: <span class="text-danger">*</span></label>
                                    <input class="form-control" id="dni" name="Dni" value="{{ $alumno->Dni }}" minlength="8" maxlength="8" required>
                                    <div class="invalid-feedback">El DNI debe tener 8 carácteres.</div>
                                </div>
                            @endif
                            <div class="col-12">
                                <label for="Direccion" class="form-label">Dirección <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Direccion" name="Direccion" value="{{ $alumno->Direccion }}" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="celular" class="form-label">Celular: <span class="text-danger">*</span></label>
                                <input class="form-control" id="celular" name="Celular" value="{{ trim($alumno->Celular) }}" required>
                                <div class="invalid-feedback">Proporcione un número de celular o teléfono de contacto.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="Telefono" class="form-label">Teléfono: </label>
                                <input class="form-control" id="Telefono" name="Telefono" value="{{ $alumno->Telefono }}">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="email" class="form-label">Correo personal: <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="Email" value="{{ $alumno->Email }}" required>
                                <div class="invalid-feedback">El correo personal es obligatorio.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="correo_institucional" class="form-label">Correo institucional: </label>
                                <input type="email" class="form-control" id="correo_institucional" name="correo_institucional"
                                       value="{{ $alumno->correo_institucional }}">
                                <div class="invalid-feedback">Debe ingresar un correo válido.</div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="sexo" class="form-label">Sexo</label>
                                <select class="form-select" id="Varon" name="Varon">
                                    <option value="1" {{ $alumno->Varon == '1' ? 'selected' : '' }}>Masculino</option>
                                    <option value="0" {{ $alumno->Varon == '0' ? 'selected' : '' }}>Femenino</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="FechaNacimiento" class="form-label">Fecha de nacimiento: <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="FechaNacimiento" name="FechaNacimiento" required
                                       value="{{ \Carbon\Carbon::parse($alumno->FechaNacimiento)->toDateString() }}">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="PaginaWeb" class="form-label">Pagina Web</label>
                                <input type="text" class="form-control" id="PaginaWeb" name="PaginaWeb" value="{{ $alumno->PaginaWeb }}">
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label for="ubigeo" class="form-label">Ubigeo</label>
                                    <input type="text" class="form-control" id="ubigeo" name="Ubigeo" value="{{ trim($alumno->Ubigeo) }}"
                                           minlength="6" maxlength="6" required>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button class="btn btn-primary">
                                    <i class="pli-save me-2"></i> Guardar datos
                                </button>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="row g-3">
                        <div class="col-12">
                            <h5 class="card-title">Imagénes de su DNI</h5>
                            <p>Puede subir hasta dos (2) imágenes de su DNI. Deben incluir la cara frontal y trasera de su documento.</p>
                            <form id="dni-dropzone" action="{{ route('alumno.dni.store', $alumno) }}"
                                  class="dropzone bg-light text-center rounded p-5 dz-clickable">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="dz-message m-0">
                                    <div class="p-3 text-muted text-opacity-25">
                                        <i class="psi-upload-to-cloud display-2"></i>
                                    </div>
                                    <h4>Arrastre el archivo para subir</h4>
                                    <p class="text-muted mb-0">o haga click para seleccionarlo manualmente</p>
                                </div>
                            </form>

                        </div>
                        <div class="col-12 text-center">
                            <form action="{{ route('alumno.dni.destroy', [$alumno, '1']) }}" method="POST" id="delete_fotos"
                                  onsubmit="event.preventDefault(); confirma_eliminar();">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                                <button type="submit" id="btn_submit" class="btn btn-labeled btn-danger fa fa-remove">Eliminar
                                    imagenes de DNI
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            @if (user()->can('modificar_password', $alumno))
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Cambio de contraseña</h5>
                        <div class="alert alert-light">
                            Ingrese primero su contraseña actual. <br> Luego ingrese y confirme su contraseña nueva.
                        </div>
                        <form action="{{ route('alumno.password.store', $alumno) }}" method="POST" class="needs-validation" novalidate>
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-12">
                                    <label for="currentPassword" class="form-label">Password actual</label>
                                    <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
                                </div>
                            </div>
                            <hr>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="password" class="form-label">Nuevo password</label>
                                    <input type="password" class="form-control" id="password" name="password" minlength="6" maxlength="30" required>
                                </div>
                                <div class="col-12">
                                    <label for="password_confirmation" class="form-label">Confirmar password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="6"
                                           maxlength="30" required>
                                </div>

                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="pli-save me-2"></i> Cambiar password
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            @endif
            @if (user()->administrador())
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="row">
                        
                            <h4>Dnis</h4>
                            @foreach ($alumno->dnis as $dni)
                                <a href="/res/dnis/{{ $dni->slug }}" data-caption="Recibos"
                                   data-toggle="lightbox">
                                    <div>
                                        @if (ends_with($dni->slug, 'pdf'))
                                            <iframe src="/res/dnis/{{ $dni->slug }}" width="100%" height="300"></iframe>
                                        @else
                                            <img src="/res/dnis/{{ $dni->slug }}" width="100%" height="300">
                                        @endif
                                    </div>
                                    Ampliar
                                </a>
                            @endforeach

                        </div>
                        <div class="row">
                            <h4>Otras imagenes</h4>
                            @foreach ($alumno->actualizaciones_perfil as $actualizacion)
                                <a href="/res/dnis_actualizados/{{ $actualizacion->imagen_dni }}" data-caption="Recibos"
                                   data-toggle="lightbox">
                                    <div>
                                        @if (ends_with($actualizacion->imagen_dni, 'pdf'))
                                            <iframe src="/res/dnis_actualizados/{{ $actualizacion->imagen_dni }}"
                                                    width="100%" height="300"></iframe>
                                        @else
                                            <img src="/res/dnis_actualizados/{{ $actualizacion->imagen_dni }}"
                                                 width="100%" height="300">
                                        @endif
                                    </div>
                                    Ampliar
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            @include('layouts.nifty3.common.form_errors')
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.2/dist/index.bundle.min.js"></script>

    <script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
    <script>
        document.getElementById("content_header").classList.add('class', 'rounded-0');
        document.getElementById("content_header").classList.remove('class', 'overlapping');
    </script>
    <script>
        Dropzone.options.dniDropzone = {
            autoProcessQueue: true,
            addRemoveLinks: false,
            headers: {
                'X-CSRF-Token': document.querySelector("meta[id='token']").getAttribute("value")
            },
            // The setting up of the dropzone
            init: function() {
                var myDropzone = this;
                @foreach ($alumno->dnis as $dni)
                    var mockFile{{ $dni->id }} = {
                        name: "{{ $dni->slug }}",
                        size: 12345
                    };
                    myDropzone.displayExistingFile(mockFile{{ $dni->id }}, '/res/dnis/{{ $dni->slug }}');
                @endforeach
            },
        }

        Dropzone.discover();

        let confirma_eliminar = function() {
            Swal.fire({
                title: "¿Eliminar imágenes de DNI?",
                text: "Esto eliminará las imágenes de DNI que subiste. Esta operación no es reversible.",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "No",
                closeOnConfirm: true,
                closeOnCancel: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete_fotos').submit();
                } else {
                    Swal.fire("Cancelado", "No se eliminaron las imágenes", "error");
                }
            });
        }
    </script>
@endsection

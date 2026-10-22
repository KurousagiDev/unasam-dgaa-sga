@extends('layout.principal')
@section('pagetitle', 'Firmantes de certificados')
@section('title')
    <h1 class="page-header text-overflow">Firmantes de certificados</h1>
    <p class="text-light">Nombres y cargos que aparecen en los certificados de estudios (pregrado y posgrado)</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mar-no">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Autoridades firmantes</h3>
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('configuraciones.certificado_firmantes.update') }}" class="form-horizontal">
                        {{ csrf_field() }}
                        {{ method_field('PATCH') }}

                        @foreach ($firmantes as $index => $firmante)
                            <fieldset class="mar-btm">
                                <legend class="text-main text-bold" style="font-size: 15px;">
                                    {{ $firmante->etiqueta }}
                                    <small class="text-muted">({{ $firmante->clave }})</small>
                                </legend>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="nombre_{{ $firmante->clave }}">Nombre</label>
                                    <div class="col-sm-8">
                                        <input type="text"
                                               id="nombre_{{ $firmante->clave }}"
                                               name="firmantes[{{ $firmante->clave }}][nombre]"
                                               class="form-control"
                                               value="{{ old('firmantes.'.$firmante->clave.'.nombre', $firmante->nombre) }}"
                                               maxlength="150"
                                               required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="cargo_{{ $firmante->clave }}">Cargo</label>
                                    <div class="col-sm-8">
                                        <input type="text"
                                               id="cargo_{{ $firmante->clave }}"
                                               name="firmantes[{{ $firmante->clave }}][cargo]"
                                               class="form-control"
                                               value="{{ old('firmantes.'.$firmante->clave.'.cargo', $firmante->cargo) }}"
                                               maxlength="255"
                                               required>
                                    </div>
                                </div>
                            </fieldset>
                            @if ($index < $firmantes->count() - 1)
                                <hr>
                            @endif
                        @endforeach

                        <div class="form-group mar-top">
                            <div class="col-sm-offset-2 col-sm-8">
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">
                                    Guardar cambios
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

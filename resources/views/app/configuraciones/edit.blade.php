@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Configuraciones</h1>
    <p class="text-light">Editar configuración del semestre {{ $configuracion->semestre }}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-body table-responsive">
                    <form action="{{ route('configuraciones.update', $configuracion->id) }}" method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        
                        <!-- Información del Semestre -->
                        <div class="row">
                            <div class="col-md-12">
                                <h4><i class="fa fa-calendar"></i> Información del Semestre</h4>
                                <hr>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="semestre" class="control-label">Semestre: </label>
                                    <input type="text" class="form-control" value="{{ $configuracion->semestre }}" readonly>
                                    <input type="hidden" name="semestre" value="{{ $configuracion->semestre }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="activo" class="control-label">Estado: </label>
                                <input type="hidden" name="activo" value="0">
                                <input type="checkbox" name="activo" id="activo" class="labelauty"
                                       data-labelauty="Inactivo|Activo" value="1" {{ $configuracion->activo ? 'checked' : '' }}>
                            </div>
                        </div>

                        <!-- Configuración de Matrícula -->
                        <div class="row">
                            <div class="col-md-12">
                                <h4><i class="fa fa-user-plus"></i> Configuración de Matrícula</h4>
                                <hr>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <label for="prematricula" class="control-label">Pre-matrícula: </label>
                                <input type="hidden" name="prematricula" value="0">
                                <input type="checkbox" name="prematricula" id="prematricula" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->prematricula ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="matricula" class="control-label">Matrícula: </label>
                                <input type="hidden" name="matricula" value="0">
                                <input type="checkbox" name="matricula" id="matricula" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->matricula ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="intencion_matricula" class="control-label">Intención de matrícula: </label>
                                <input type="hidden" name="intencion_matricula" value="0">
                                <input type="checkbox" name="intencion_matricula" id="intencion_matricula" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->intencion_matricula ? 'checked' : '' }}>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="monto_matricula" class="control-label">Monto de matrícula: </label>
                                    <input type="number" step="any" class="form-control" id="monto_matricula"
                                           name="monto_matricula" value="{{ $configuracion->monto_matricula }}"
                                           placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="numero_maximo_cursos" class="control-label">Cursos máximos permitidos: </label>
                                    <input type="number" step="1" class="form-control" id="numero_maximo_cursos"
                                           name="numero_maximo_cursos" value="{{ $configuracion->numero_maximo_cursos }}"
                                           placeholder="0" required min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="permitir_adelantar_cursos" class="control-label">Permitir adelantar cursos: </label>
                                <input type="hidden" name="permitir_adelantar_cursos" value="0">
                                <input type="checkbox" name="permitir_adelantar_cursos" id="permitir_adelantar_cursos" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->permitir_adelantar_cursos ? 'checked' : '' }}>
                            </div>
                        </div>

                        <!-- Configuración de Documentos -->
                        <div class="row">
                            <div class="col-md-12">
                                <h4><i class="fa fa-file-text"></i> Configuración de Documentos</h4>
                                <hr>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <label for="actas" class="control-label">Actas: </label>
                                <input type="hidden" name="actas" value="0">
                                <input type="checkbox" name="actas" id="actas" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->actas ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="actas_validables" class="control-label">Actas validables: </label>
                                <input type="hidden" name="actas_validables" value="0">
                                <input type="checkbox" name="actas_validables" id="actas_validables" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->actas_validables ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="pedir_ficha" class="control-label">Pedir ficha: </label>
                                <input type="hidden" name="pedir_ficha" value="0">
                                <input type="checkbox" name="pedir_ficha" id="pedir_ficha" class="labelauty"
                                       data-labelauty="No pedir|Pedir" value="1" {{ $configuracion->pedir_ficha ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="vouchers" class="control-label">Vouchers: </label>
                                <input type="hidden" name="vouchers" value="0">
                                <input type="checkbox" name="vouchers" id="vouchers" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->vouchers ? 'checked' : '' }}>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_acta" class="control-label">Fecha acta: </label>
                                    <input type="date" class="form-control" id="fecha_acta"
                                           name="fecha_acta" value="{{ $configuracion->fecha_acta }}"
                                           placeholder="Fecha del acta">
                                </div>
                            </div>
                        </div>

                        <!-- Configuración Académica -->
                        <div class="row">
                            <div class="col-md-12">
                                <h4><i class="fa fa-graduation-cap"></i> Configuración Académica</h4>
                                <hr>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <label for="evaluacion_academica" class="control-label">Evaluación académica: </label>
                                <input type="hidden" name="evaluacion_academica" value="0">
                                <input type="checkbox" name="evaluacion_academica" id="evaluacion_academica" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->evaluacion_academica ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="retiro_materias" class="control-label">Retiro de materias: </label>
                                <input type="hidden" name="retiro_materias" value="0">
                                <input type="checkbox" name="retiro_materias" id="retiro_materias" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->retiro_materias ? 'checked' : '' }}>
                            </div>
                            <div class="col-md-3">
                                <label for="retiro_materias_riesgo" class="control-label">Retiro materias en riesgo: </label>
                                <input type="hidden" name="retiro_materias_riesgo" value="0">
                                <input type="checkbox" name="retiro_materias_riesgo" id="retiro_materias_riesgo" class="labelauty"
                                       data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->retiro_materias_riesgo ? 'checked' : '' }}>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('configuraciones.index') }}" class="btn btn-default btn-labeled fa fa-arrow-left">Cancelar</a>
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Actualizar configuración</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
    </script>
@endsection

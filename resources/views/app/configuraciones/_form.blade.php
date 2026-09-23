{{-- Variables esperadas: $configuracion, $mode ('create'|'edit'), opcional $semestres en create --}}
@php
    $isEdit = isset($mode) && $mode === 'edit';
    $fechaActa = $configuracion->fecha_acta
        ? (\Carbon\Carbon::parse($configuracion->fecha_acta)->format('Y-m-d'))
        : '';
@endphp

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
            @if($isEdit)
                <input type="text" class="form-control" value="{{ $configuracion->semestre }}" readonly>
                <input type="hidden" name="semestre" value="{{ $configuracion->semestre }}">
            @else
                <select class="form-control" id="semestre" name="semestre" required>
                    @foreach($semestres as $semestre)
                        <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>
    <div class="col-md-3">
        <label for="activo" class="control-label">Estado: </label>
        <input type="hidden" name="activo" value="0">
        <input type="checkbox" name="activo" id="activo" class="labelauty"
               data-labelauty="Inactivo|Activo" value="1" {{ $configuracion->activo ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="anio" class="control-label">Año: </label>
            <input type="number" step="1" class="form-control" id="anio"
                   name="anio" value="{{ $configuracion->anio }}" placeholder="Año">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="semestre_inicial_kpis_id" class="control-label">Semestre inicial KPIs: </label>
            <input type="text" class="form-control" id="semestre_inicial_kpis_id"
                   name="semestre_inicial_kpis_id" value="{{ $configuracion->semestre_inicial_kpis_id }}"
                   placeholder="ej. 2015-1">
        </div>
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
        <label for="matricula_extemporanea" class="control-label">Matrícula extemporánea: </label>
        <input type="hidden" name="matricula_extemporanea" value="0">
        <input type="checkbox" name="matricula_extemporanea" id="matricula_extemporanea" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->matricula_extemporanea ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="intencion_matricula" class="control-label">Intención de matrícula: </label>
        <input type="hidden" name="intencion_matricula" value="0">
        <input type="checkbox" name="intencion_matricula" id="intencion_matricula" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->intencion_matricula ? 'checked' : '' }}>
    </div>
</div>
<div class="row" style="margin-top: 15px;">
    <div class="col-md-3">
        <label for="validacion_matricula" class="control-label">Validación de matrícula: </label>
        <input type="hidden" name="validacion_matricula" value="0">
        <input type="checkbox" name="validacion_matricula" id="validacion_matricula" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->validacion_matricula ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="matriculas_eliminables_sin_restriccion" class="control-label">Eliminables sin restricción: </label>
        <input type="hidden" name="matriculas_eliminables_sin_restriccion" value="0">
        <input type="checkbox" name="matriculas_eliminables_sin_restriccion" id="matriculas_eliminables_sin_restriccion" class="labelauty"
               data-labelauty="No|Sí" value="1" {{ $configuracion->matriculas_eliminables_sin_restriccion ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="permitir_adelantar_cursos" class="control-label">Permitir adelantar cursos: </label>
        <input type="hidden" name="permitir_adelantar_cursos" value="0">
        <input type="checkbox" name="permitir_adelantar_cursos" id="permitir_adelantar_cursos" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->permitir_adelantar_cursos ? 'checked' : '' }}>
    </div>
</div>
<div class="row" style="margin-top: 15px;">
    <div class="col-md-3">
        <div class="form-group">
            <label for="monto_matricula" class="control-label">Monto de matrícula: </label>
            <input type="number" step="any" class="form-control" id="monto_matricula"
                   name="monto_matricula" value="{{ $configuracion->monto_matricula }}"
                   placeholder="0.00" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="monto_creditos" class="control-label">Monto créditos: </label>
            <input type="number" step="1" class="form-control" id="monto_creditos"
                   name="monto_creditos" value="{{ $configuracion->monto_creditos }}"
                   placeholder="0" min="0">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="numero_maximo_cursos" class="control-label">Cursos máximos permitidos: </label>
            <input type="number" step="1" class="form-control" id="numero_maximo_cursos"
                   name="numero_maximo_cursos" value="{{ $configuracion->numero_maximo_cursos }}"
                   placeholder="0" required min="0">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="horas_maximas" class="control-label">Horas máximas: </label>
            <input type="number" step="1" class="form-control" id="horas_maximas"
                   name="horas_maximas" value="{{ $configuracion->horas_maximas }}"
                   placeholder="0" min="0">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="proceso_matricula_id" class="control-label">Proceso matrícula ID: </label>
            <input type="number" step="1" class="form-control" id="proceso_matricula_id"
                   name="proceso_matricula_id" value="{{ $configuracion->proceso_matricula_id }}"
                   placeholder="ID">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="semestre_adelanto" class="control-label">Semestre adelanto: </label>
            <input type="text" class="form-control" id="semestre_adelanto"
                   name="semestre_adelanto" value="{{ $configuracion->semestre_adelanto }}"
                   placeholder="ej. 2026-1">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="semestre_equivalente" class="control-label">Semestre equivalente: </label>
            <input type="text" class="form-control" id="semestre_equivalente"
                   name="semestre_equivalente" value="{{ $configuracion->semestre_equivalente }}"
                   placeholder="Semestre equivalente">
        </div>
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
<div class="row" style="margin-top: 15px;">
    <div class="col-md-3">
        <label for="subir_vouchers" class="control-label">Subir vouchers: </label>
        <input type="hidden" name="subir_vouchers" value="0">
        <input type="checkbox" name="subir_vouchers" id="subir_vouchers" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->subir_vouchers ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="permitir_llenado_docente" class="control-label">Llenado docente: </label>
        <input type="hidden" name="permitir_llenado_docente" value="0">
        <input type="checkbox" name="permitir_llenado_docente" id="permitir_llenado_docente" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->permitir_llenado_docente ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="fecha_acta" class="control-label">Fecha acta: </label>
            <input type="date" class="form-control" id="fecha_acta"
                   name="fecha_acta" value="{{ $fechaActa }}"
                   placeholder="Fecha del acta">
        </div>
    </div>
</div>

<!-- Oferta / virtuales -->
<div class="row">
    <div class="col-md-12">
        <h4><i class="fa fa-book"></i> Oferta y virtuales</h4>
        <hr>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <label for="curso_semestre" class="control-label">Curso semestre: </label>
        <input type="hidden" name="curso_semestre" value="0">
        <input type="checkbox" name="curso_semestre" id="curso_semestre" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->curso_semestre ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="requerimiento_materia" class="control-label">Requerimiento materia: </label>
        <input type="hidden" name="requerimiento_materia" value="0">
        <input type="checkbox" name="requerimiento_materia" id="requerimiento_materia" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->requerimiento_materia ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="cursos_virtuales" class="control-label">Cursos virtuales: </label>
        <input type="hidden" name="cursos_virtuales" value="0">
        <input type="checkbox" name="cursos_virtuales" id="cursos_virtuales" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->cursos_virtuales ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="criticos_virtuales" class="control-label">Críticos virtuales: </label>
        <input type="hidden" name="criticos_virtuales" value="0">
        <input type="checkbox" name="criticos_virtuales" id="criticos_virtuales" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->criticos_virtuales ? 'checked' : '' }}>
    </div>
</div>
<div class="row" style="margin-top: 15px;">
    <div class="col-md-3">
        <label for="ver_cargas" class="control-label">Ver cargas: </label>
        <input type="hidden" name="ver_cargas" value="0">
        <input type="checkbox" name="ver_cargas" id="ver_cargas" class="labelauty"
               data-labelauty="No|Sí" value="1" {{ $configuracion->ver_cargas ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="asistencias_regularizar" class="control-label">Regularizar asistencias: </label>
        <input type="hidden" name="asistencias_regularizar" value="0">
        <input type="checkbox" name="asistencias_regularizar" id="asistencias_regularizar" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->asistencias_regularizar ? 'checked' : '' }}>
    </div>
</div>

<!-- Configuración Académica / Trámites -->
<div class="row">
    <div class="col-md-12">
        <h4><i class="fa fa-graduation-cap"></i> Académico y trámites</h4>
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
    <div class="col-md-3">
        <label for="reincorporacion" class="control-label">Reincorporación: </label>
        <input type="hidden" name="reincorporacion" value="0">
        <input type="checkbox" name="reincorporacion" id="reincorporacion" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->reincorporacion ? 'checked' : '' }}>
    </div>
</div>
<div class="row" style="margin-top: 15px;">
    <div class="col-md-3">
        <label for="retiro" class="control-label">Retiro: </label>
        <input type="hidden" name="retiro" value="0">
        <input type="checkbox" name="retiro" id="retiro" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->retiro ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <label for="reserva" class="control-label">Reserva: </label>
        <input type="hidden" name="reserva" value="0">
        <input type="checkbox" name="reserva" id="reserva" class="labelauty"
               data-labelauty="No permitir|Permitir" value="1" {{ $configuracion->reserva ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="reincorporacion_estado_id" class="control-label">Estado reincorporación ID: </label>
            <input type="number" step="1" class="form-control" id="reincorporacion_estado_id"
                   name="reincorporacion_estado_id" value="{{ $configuracion->reincorporacion_estado_id }}"
                   placeholder="ID">
        </div>
    </div>
</div>

<!-- Convalidación -->
<div class="row">
    <div class="col-md-12">
        <h4><i class="fa fa-exchange"></i> Convalidación</h4>
        <hr>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <label for="convalidacion_forzar_proceso" class="control-label">Forzar proceso: </label>
        <input type="hidden" name="convalidacion_forzar_proceso" value="0">
        <input type="checkbox" name="convalidacion_forzar_proceso" id="convalidacion_forzar_proceso" class="labelauty"
               data-labelauty="No|Sí" value="1" {{ $configuracion->convalidacion_forzar_proceso ? 'checked' : '' }}>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="convalidacion_semestre" class="control-label">Semestre convalidación: </label>
            <input type="text" class="form-control" id="convalidacion_semestre"
                   name="convalidacion_semestre" value="{{ $configuracion->convalidacion_semestre }}"
                   placeholder="ej. 2026-1">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="convalidacion_curricula_grupo_desde" class="control-label">Grupo currícula desde: </label>
            <input type="number" step="1" class="form-control" id="convalidacion_curricula_grupo_desde"
                   name="convalidacion_curricula_grupo_desde" value="{{ $configuracion->convalidacion_curricula_grupo_desde }}"
                   placeholder="Desde">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="convalidacion_curricula_grupo_hasta" class="control-label">Grupo currícula hasta: </label>
            <input type="number" step="1" class="form-control" id="convalidacion_curricula_grupo_hasta"
                   name="convalidacion_curricula_grupo_hasta" value="{{ $configuracion->convalidacion_curricula_grupo_hasta }}"
                   placeholder="Hasta">
        </div>
    </div>
</div>

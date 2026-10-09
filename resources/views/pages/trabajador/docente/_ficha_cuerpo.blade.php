{{-- DATOS PERSONALES --}}
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table">
            <tbody>
            <tr class="bg-gray text-center">
                <td colspan="12" class="text-bold">DATOS PERSONALES</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">APELLIDO PATERNO</td>
                <td colspan="8">{{ $docente->apellido_paterno }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">APELLIDO MATERNO</td>
                <td colspan="8">{{ $docente->apellido_materno }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">NOMBRES</td>
                <td colspan="8">{{ $docente->nombres }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-bold">DNI</td>
                <td colspan="2">{{ $docente->dni }}</td>
                <td colspan="2" class="text-bold">ESTADO CIVIL</td>
                <td colspan="2">{{ $docente->estado_civil }}</td>
                <td colspan="2" class="text-bold">NACIONALIDAD</td>
                <td colspan="2">{{ $docente->nacionalidad }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-bold">FECHA NACIMIENTO</td>
                <td colspan="4">{{ $docente->fecha_nacimiento ? Carbon::parse($docente->fecha_nacimiento)->format('d/m/Y') : '' }}</td>
                <td colspan="2" class="text-bold">EMAIL</td>
                <td colspan="4">{{ $docente->email }}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-bold">TELÉFONO</td>
                <td colspan="4">{{ $docente->telefono }}</td>
                <td colspan="2" class="text-bold">CELULAR</td>
                <td colspan="4">{{ $docente->celular }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- INFORMACIÓN DE LA UNASAM --}}
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table">
            <tbody>
            <tr class="bg-gray text-center">
                <td colspan="12" class="text-bold">INFORMACIÓN DE LA UNASAM</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">FECHA INGRESO UNASAM</td>
                <td colspan="4">{{ $docente->fecha_ingreso_unasam ? Carbon::parse($docente->fecha_ingreso_unasam)->format('d/m/Y') : '' }}</td>
                <td colspan="2" class="text-bold">N° RESOLUCIÓN</td>
                <td colspan="2">{{ $docente->num_resolucion_ingreso }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">FECHA RESOLUCIÓN</td>
                <td colspan="4">{{ $docente->fecha_resolucion_ingreso ? Carbon::parse($docente->fecha_resolucion_ingreso)->format('d/m/Y') : '' }}</td>
                <td colspan="2" class="text-bold">CONDICIÓN</td>
                <td colspan="2">{{ $docente->tipo_contrato }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-bold">DEDICACIÓN</td>
                <td colspan="3">{{ $docente->dedicacion }}</td>
                <td colspan="3" class="text-bold">CATEGORÍA</td>
                <td colspan="3">{{ $docente->categoria }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">NIVELES DOCENCIA</td>
                <td colspan="8">
                    @if($docente->docencia_pregrado) Pregrado @endif
                    @if($docente->docencia_postgrado_maestria) | Postgrado-Maestría @endif
                    @if($docente->docencia_postgrado_doctorado) | Postgrado-Doctorado @endif
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- GRADOS Y TÍTULOS --}}
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table">
            <tr>
                <th colspan="12" class="bg-gray text-bold">GRADOS Y TÍTULOS</th>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">BACHILLER EN:</td>
                <td colspan="8">{{ $docente->bachiller }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">TÍTULO PROFESIONAL</td>
                <td colspan="8">{{ $docente->titulo_profesional }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">UNIVERSIDAD QUE LE OTORGÓ</td>
                <td colspan="8">{{ $docente->universidad_titulo }}</td>
            </tr>
            @foreach($docente->grados as $grado)
                <tr>
                    <td colspan="2" class="text-bold">{{ $grado->nivel }}</td>
                    <td colspan="4">{{ isset($grado->denominacion) ? $grado->denominacion : $grado->titulo }}</td>
                    <td colspan="4">{{ isset($grado->universidad) ? $grado->universidad : $grado->universidad_titulo }}</td>
                    <td colspan="2">{{ isset($grado->ano) ? $grado->ano : $grado->anio_graduacion }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</div>

{{-- IDIOMAS --}}
@if($docente->idiomas->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table">
            <tr>
                <th colspan="12" class="bg-gray text-bold">IDIOMAS</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="4" class="text-bold">IDIOMA</td>
                <td colspan="4" class="text-bold">NIVEL</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN</td>
            </tr>
            @foreach($docente->idiomas as $idioma)
                <tr>
                    <td colspan="4">{{ $idioma->idioma }}</td>
                    <td colspan="4">{{ $idioma->nivel }}</td>
                    <td colspan="4">{{ $idioma->lugar }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- EXPERIENCIA DOCENTE --}}
@if($docente->experienciasDocente->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">EXPERIENCIA DOCENTE</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="3" class="text-bold">INSTITUCIÓN</td>
                <td colspan="2" class="text-bold">CATEGORÍA</td>
                <td colspan="2" class="text-bold">RÉGIMEN</td>
                <td colspan="3" class="text-bold">CURSOS</td>
                <td colspan="2" class="text-bold">PERÍODO</td>
            </tr>
            @foreach($docente->experienciasDocente as $experiencia)
                <tr>
                    <td colspan="3">{{ $experiencia->institucion }}</td>
                    <td colspan="2">{{ $experiencia->categoria }}</td>
                    <td colspan="2">{{ $experiencia->regimen }}</td>
                    <td colspan="3">{{ $experiencia->cursos }}</td>
                    <td colspan="2">
                        {{ $experiencia->inicio ? Carbon::parse($experiencia->inicio)->format('d/m/Y') : '' }} -
                        {{ $experiencia->fin ? Carbon::parse($experiencia->fin)->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- EXPERIENCIA NO DOCENTE --}}
@if($docente->experienciasNoDocente->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">EXPERIENCIA NO DOCENTE</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="4" class="text-bold">CARGO</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN</td>
                <td colspan="4" class="text-bold">PERÍODO</td>
            </tr>
            @foreach($docente->experienciasNoDocente as $experiencia)
                <tr>
                    <td colspan="4">{{ $experiencia->cargo }}</td>
                    <td colspan="4">{{ $experiencia->institucion }}</td>
                    <td colspan="4">
                        {{ $experiencia->inicio ? Carbon::parse($experiencia->inicio)->format('d/m/Y') : '' }} -
                        {{ $experiencia->fin ? Carbon::parse($experiencia->fin)->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- PUBLICACIONES --}}
@if($docente->publicaciones->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">PUBLICACIONES</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="6" class="text-bold">DENOMINACIÓN</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN/REVISTA</td>
                <td colspan="2" class="text-bold">PERÍODO</td>
            </tr>
            @foreach($docente->publicaciones as $publicacion)
                <tr>
                    <td colspan="6">{{ $publicacion->denominacion }}</td>
                    <td colspan="4">{{ $publicacion->institucion }}</td>
                    <td colspan="2">
                        {{ $publicacion->inicio ? Carbon::parse($publicacion->inicio)->format('d/m/Y') : '' }} -
                        {{ $publicacion->fin ? Carbon::parse($publicacion->fin)->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- DESARROLLO PROFESIONAL --}}
@if($docente->desarrollosProfesionales->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">DESARROLLO PROFESIONAL</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="6" class="text-bold">DENOMINACIÓN</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN</td>
                <td colspan="2" class="text-bold">PERÍODO</td>
            </tr>
            @foreach($docente->desarrollosProfesionales as $desarrollo)
                <tr>
                    <td colspan="6">{{ $desarrollo->denominacion }}</td>
                    <td colspan="4">{{ $desarrollo->institucion }}</td>
                    <td colspan="2">
                        {{ $desarrollo->inicio ? Carbon::parse($desarrollo->inicio)->format('d/m/Y') : '' }} -
                        {{ $desarrollo->fin ? Carbon::parse($desarrollo->fin)->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- AFILIACIONES PROFESIONALES --}}
@if($docente->afiliaciones->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">AFILIACIONES PROFESIONALES</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="6" class="text-bold">DENOMINACIÓN</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN</td>
                <td colspan="2" class="text-bold">PERÍODO</td>
            </tr>
            @foreach($docente->afiliaciones as $afiliacion)
                <tr>
                    <td colspan="6">{{ $afiliacion->denominacion }}</td>
                    <td colspan="4">{{ $afiliacion->institucion }}</td>
                    <td colspan="2">
                        {{ $afiliacion->inicio ? Carbon::parse($afiliacion->inicio)->format('d/m/Y') : '' }} -
                        {{ $afiliacion->fin ? Carbon::parse($afiliacion->fin)->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- HONORES Y DISTINCIONES --}}
@if($docente->honores->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">HONORES Y DISTINCIONES</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="6" class="text-bold">DENOMINACIÓN</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN</td>
                <td colspan="2" class="text-bold">FECHA</td>
            </tr>
            @foreach($docente->honores as $honor)
                <tr>
                    <td colspan="6">{{ $honor->denominacion }}</td>
                    <td colspan="4">{{ $honor->institucion }}</td>
                    <td colspan="2">{{ $honor->fecha ? Carbon::parse($honor->fecha)->format('d/m/Y') : '' }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- RESPONSABILIDADES SOCIALES --}}
@if($docente->responsabilidadesSociales->count() > 0)
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table ficha-doc-table--sm">
            <tr>
                <th colspan="12" class="bg-gray text-bold">RESPONSABILIDADES SOCIALES</th>
            </tr>
            <tr class="bg-gray">
                <td colspan="6" class="text-bold">DENOMINACIÓN</td>
                <td colspan="4" class="text-bold">INSTITUCIÓN</td>
                <td colspan="2" class="text-bold">PERÍODO</td>
            </tr>
            @foreach($docente->responsabilidadesSociales as $responsabilidad)
                <tr>
                    <td colspan="6">{{ $responsabilidad->denominacion }}</td>
                    <td colspan="4">{{ $responsabilidad->institucion }}</td>
                    <td colspan="2">
                        {{ $responsabilidad->inicio ? Carbon::parse($responsabilidad->inicio)->format('d/m/Y') : '' }} -
                        {{ $responsabilidad->fin ? Carbon::parse($responsabilidad->fin)->format('d/m/Y') : '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endif

{{-- INFORMACIÓN ADICIONAL --}}
<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm ficha-doc-table">
            <tr>
                <th colspan="12" class="bg-gray text-bold">INFORMACIÓN ADICIONAL</th>
            </tr>
            <tr>
                <td colspan="6" class="text-bold">¿Es integrante de proyecto de investigación?</td>
                <td colspan="6">{{ $docente->tiene_proyecto ? 'Sí' : 'No' }}</td>
            </tr>
            @if($docente->tiene_proyecto)
            <tr>
                <td colspan="4" class="text-bold">Fuente de financiamiento:</td>
                <td colspan="8">{{ $docente->fuente_financiamiento }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">Título del proyecto:</td>
                <td colspan="8">{{ $docente->titulo_proyecto }}</td>
            </tr>
            @endif
            <tr>
                <td colspan="6" class="text-bold">¿Se encuentra inscrito en el DINA?</td>
                <td colspan="6">{{ $docente->dina ? 'Sí' : 'No' }}</td>
            </tr>
            <tr>
                <td colspan="6" class="text-bold">¿Ocupa cargo administrativo en la UNASAM?</td>
                <td colspan="6">{{ $docente->tiene_cargo_administrativo ? 'Sí' : 'No' }}</td>
            </tr>
            @if($docente->tiene_cargo_administrativo)
            <tr>
                <td colspan="4" class="text-bold">Cargo:</td>
                <td colspan="8">{{ $docente->cargo }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-bold">Dependencia:</td>
                <td colspan="8">{{ $docente->dependencia }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>

{{-- DECLARACIÓN Y FIRMA --}}
<div class="row ficha-doc-firma">
    <div class="col-12">
        <p><strong>Declaro bajo juramento que la información consignada en este documento es veraz.</strong></p>
    </div>
    <div class="col-6">
        <p>Huaraz, {{ Carbon::now()->format('d \d\e M \d\e Y') }}</p>
    </div>
    <div class="col-6 text-center">
        <div class="ficha-doc-firma__linea">
            Firma del Docente
            <br>
            <strong>{{ $docente->nombre_completo() }}</strong>
        </div>
    </div>
</div>

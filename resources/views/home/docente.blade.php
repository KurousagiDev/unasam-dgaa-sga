@if (config('settings')->permitir_llenado_docente)
    <div class="col-md-6 col-lg-6">
        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('trabajador.docente.create', user())}}">
				<span class="icon-wrap icon-wrap-sm icon-bar bg-purple">
					<i class="fa fa-edit fa-2x"></i>
				</span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">Registrar nueva ficha de datos</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-6">
        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('silabo.create')}}">
				<span class="icon-wrap icon-wrap-sm icon-bar bg-info">
					<i class="fa fa-file-pdf-o fa-2x"></i>
				</span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">Subir mis sílabos</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-6">
        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('formula.create')}}">
				<span class="icon-wrap icon-wrap-sm icon-bar bg-mint">
					<i class="fa fa-subscript fa-2x"></i>
				</span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">Ingresar mis fórmulas de evaluación</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-6">
        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('nota.index')}}">
                  <span class="icon-wrap icon-wrap-sm icon-bar bg-warning">
                      <i class="fa fa-sort-numeric-desc fa-2x"></i>
                  </span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">
                    Ingreso de notas
                </p>
            </div>
        </div>
    </div>
@endif
@if(user()->getId() == 'EFC432')
    <div class="col-md-6 col-lg-6">
        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('trabajador.actividad_semestral.create', user())}}">
                  <span class="icon-wrap icon-wrap-sm icon-bar bg-success">
                      <i class="fa fa-edit fa-2x"></i>
                  </span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">
                    Declaración de actividad Semestral
                </p>
            </div>
        </div>
    </div>
@endif
<div class="col-md-6 col-lg-6">
    <div class="panel media pad-all">
        <div class="media-left">
            <a href="{{route('trabajador.encuesta.index', [user(), config('settings')->semestre])}}">
                  <span class="icon-wrap icon-wrap-sm icon-bar bg-danger">
                      <i class="fa fa-list fa-2x"></i>
                  </span>
            </a>
        </div>
        <div class="media-body">
            <p class="text-2x mar-no text-thin">
                Resultados de mis encuestas
            </p>
        </div>
    </div>
</div>
{{--
@if(user()->Condicion=='01' || user()->contratado_ro == 1)
    <div class="col-md-6 col-lg-6">
        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('trabajador.precarga.show', [user(), '2017-1'])}}">
                  <span class="icon-wrap icon-wrap-sm icon-bar bg-success">
                      <i class="fa fa-table fa-2x"></i>
                  </span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">
                    Propuesta de precarga 2017-I
                </p>
            </div>
        </div>
    </div>
@endif
--}}
@if (user()->esPersonalBienestar())
    <div class="col-md-6 col-lg-6">

        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('ficha.index')}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-danger">
									<i class="fa fa-search fa-2x"></i>
									</span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">Ver las fichas registradas</p>

            </div>
        </div>

    </div>
@endif
@if (user()->esDirectorEscuela())
    @include('home.admin.director_escuela')
@endif
@if (user()->nivel == 2)
    <div class="col-md-6 col-lg-6">

        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('director_departamento.formula', user()->departamentos->first())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-info">
									<i class="fa fa-briefcase fa-2x"></i>
									</span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">Silabos y fórmulas docentes</p>

            </div>
        </div>
    </div>
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'warning', 'icon' => 'fa-cubes', 'text' => 'Proyección de matrícula', 'a' => route('escuela.matricula.proyeccion', user()->departamentos->first()->facultad()->first()->escuelas()->first())])

@endif
@if(user()->administrador())
    @include('home.admin.administrador')
@endif

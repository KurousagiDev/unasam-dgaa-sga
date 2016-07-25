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
@if (user()->nivel == 3)
    <div class="col-md-6 col-lg-6">

        <div class="panel media pad-all">
            <div class="media-left">
                <a href="{{route('report.terceravez')}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-info">
									<i class="fa fa-briefcase fa-2x"></i>
									</span>
                </a>
            </div>
            <div class="media-body">
                <p class="text-2x mar-no text-thin">Alumnos matriculados por tercera vez</p>

            </div>
        </div>
    </div>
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
@endif
@if(user()->administrador())
    @include('home.admin.administrador')
@endif

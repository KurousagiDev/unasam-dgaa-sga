<div class="row">
    <div class="panel">
        <div class="panel-body">
            <div class="jumbotron text-main">
                <h2>COMUNICADO OGE:</h2>

                <p>Según directiva N°001-2017-UNASAM-VRACD-OGE, NORMAS OPERATIVAS PARA LA IMPLEMENTACIÓN Y DESARROLLO
                    DEL CICLO DE RECUPERACIÓN 2017-0 EN LA UNASAM

                <p>

                <p>
                    NORMAS ESPECIFIAS, Cap.5, Inciso 5.1.12: <br>
                    Par autorizar el dictado de un curso es necesario que el grupo tenga un mínimo de 20 alumnos
                    matriculados. Excepcionalmente se podrá aprobar su ejecución con un número menor de alumnos siempre y
                    cuando cancelen el presupuesto total de 20 alumnos, hasta el viernes 17 de febrero.
                </p>

                <p class="text-danger">
                    Se hace esta aclaración, en vista de que se ha conservado un anuncio correspondiente al semestre 2016-0:
                    "El costo por crédito puede variar dependiendo del número de alumnos
                   matriculados a los cursos seleccionados",<b> punto que no se considera en la directiva 2017-0</b> .
                </p>
                <p>Hecho que amerita las disculpas del caso y medidas correctivas pertinentes.</p>
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="panel">
            <div class="panel-body text-center">
                <div class="row">
                    <a href="{{route('alumno.photo', user())}}" class="btn btn-primary btn-labeled fa fa-external-link">Subir
                        mi foto</a>
                </div>
                <br>

                <div class="row">
                    <div class="col-xs-12">
                        <img alt="Imagen de perfil" class="img-border-light mar-btm"
                             src="/res/fotos/{{user()->alumno}}.jpg"
                             onerror="{{'this.src="'.asset("images/av".(user()->Varon?'1':'6').".png".'"')}}"
                             width="100px" height="144px">

                        <p class="text-lg text-semibold mar-no text-main">{{user()->NombreCompleto}}</p>

                        <p class="text-muted">{{user()->escuela->nombre}}</p>
                    </div>

                </div>
                <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                    <li class="col-xs-4">
                        <span class="text-lg text-semibold text-main">{{user()->Curricula}}</span>

                        <p class="text-muted mar-no">Currícula</p>
                    </li>
                    <li class="col-xs-4">
                        <span class="text-lg text-semibold text-main">{{user()->Dni}}</span>

                        <p class="text-muted mar-no">Dni</p>
                    </li>
                    <li class="col-xs-4">
                        <span class="text-lg text-semibold text-main">{{user()->Celular}}</span>

                        <p class="text-muted mar-no">Celular</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="row">
            @include('home.widgets._widget_mainlink', ['size' => 12, 'bg' => 'purple', 'icon' => 'fa-edit',
            'text' => 'Matrícula ciclo de nivelación 2017-0',
            'a' => route('nivelacion.alumno.matricula.create', user())])
        </div>
        <div class="row">
            @include('home.widgets._widget_mainlink', ['size' => 12, 'bg' => 'mint', 'icon' => 'fa-file',
            'text' => 'Ficha socioeconómica', 'desc' => 'Para el comedor universitario', 'a' => route('alumno.ficha.create', user())])
        </div>
    </div>
</div>
<div class="row">

</div>

<div class="col-md-6 col-lg-6">
    <div class="panel media pad-all">
        <div class="media-left">
            <a href="{{route('alumno.ficha.create', user())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-success">
									<i class="fa fa-plus fa-2x"></i>
									</span>
            </a>
        </div>
        <div class="media-body">
            <p class="text-2x mar-no text-thin">Registrar nueva ficha socioeconómica</p>
        </div>
    </div>
</div>
<div class="col-md-6 col-lg-6">

    <div class="panel media pad-all">
        <div class="media-left">
            <a href="{{route('alumno.ficha.index', user())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-danger">
									<i class="fa fa-search fa-2x"></i>
									</span>
            </a>
        </div>
        <div class="media-body">
            <p class="text-2x mar-no text-thin">Ver mis fichas registradas</p>
        </div>
    </div>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Plataformas</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
		@if(!isset($sva) || $sva)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/sva', 'icon' => 'psi-tablet', 'text' => 'Campus virtual UNASAM'])
		@endif
		@if(!isset($sga) || $sga)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_sga', 'url' => '/', 'icon' => 'psi-tablet-2', 'text' => 'SGA UNASAM'])
		@endif
		@if(!isset($biblioteca) || $biblioteca)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_biblioteca', 'url' => 'https://biblioteca.unasam.edu.pe/', 'icon' => 'psi-book', 'text' => 'Biblioteca'])
		@endif
		@if(!isset($repositorio) || $repositorio)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_repositorio', 'url' => 'http://repositorio.unasam.edu.pe/', 'icon' => 'psi-cloud', 'text' => 'Repositorio'])
		@endif
		@if(!isset($correo) || $correo)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_correo', 'url' => 'https://office.com', 'icon' => 'psi-mail', 'text' => 'Correo institucional'])
		@endif
		@if(!isset($tutoria) || $tutoria)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria', 'icon' => 'psi-doctor', 'text' => 'Sistema de tutoría'])
		@endif
		@if(!isset($tesoreria) || $tesoreria)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios', 'url' => '/plan_estudios/plan', 'icon' => 'psi-books', 'text' => 'Planes curriculares'])
		@endif
		@if(!isset($palestra) || $palestra)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios', 'url' => '/auth/palestra/login', 'icon' => 'psi-full-view', 'text' => 'Palestra'])
		@endif
		@if(user()->administrador() || user()->esDirectorEscuela())
			@if(!isset($comunidades) || $comunidades)
				@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'comunidades_campesinas_plataforma', 'url' => route('comunidades-campesinas.dashboard'), 'icon' => 'psi-cow', 'text' => 'Comunidades campesinas'])
			@endif
			@if(!isset($seguimiento) || $seguimiento)
				@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'seguimiento_academico_plataforma', 'url' => route('seguimiento-academico.dashboard'), 'icon' => 'psi-eyebrow-2', 'text' => 'Seguimiento académico'])
			@endif
		@endif
		@if(user()->id == 49)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios', 'url' => '/calidad/modulos/resultados', 'icon' => 'psi-wacom-tablet', 'text' => 'Evaluación resultados'])
		@endif
		@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'sia_unasam', 'url' => 'https://sia.unasam.dev/dashboard', 'icon' => 'psi-plastic-cup-phone', 'text' => 'Acceso único'])

	</ul>
</div>
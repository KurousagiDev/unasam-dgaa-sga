<li class="list-header">Plataformas</li>
@if(!isset($sva) || $sva)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/sva', 'icon' => 'psi-tablet', 'text' => 'Campus virtual UNASAM', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($sga) || $sga)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sga', 'url' => '/', 'icon' => 'psi-tablet-2', 'text' => 'SGA UNASAM', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($biblioteca) || $biblioteca)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_biblioteca', 'url' => 'https://biblioteca.unasam.edu.pe/', 'icon' => 'psi-book', 'text' => 'Biblioteca', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($repositorio) || $repositorio)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_repositorio', 'url' => 'http://repositorio.unasam.edu.pe/', 'icon' => 'psi-cloud', 'text' => 'Repositorio', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($correo) || $correo)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_correo', 'url' => 'https://office.com', 'icon' => 'psi-mail', 'text' => 'Correo institucional', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($tutoria) || $tutoria)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria', 'icon' => 'psi-doctor', 'text' => 'Sistema de tutoría', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($tesoreria) || $tesoreria)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tesoreria', 'url' => '/tesoreria', 'icon' => 'psi-cash-register-2', 'text' => 'Tesorería', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($planes) || $planes)
	@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios', 'url' => '/plan_estudios/plan', 'icon' => 'psi-books', 'text' => 'Planes curriculares', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($palestra) || $palestra)
	@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios', 'url' => '/auth/palestra/login', 'icon' => 'psi-full-view', 'text' => 'Palestra', 'is_title' => true, 'class'=> ''])
@endif

@if(user()->administrador() || user()->esDirectorEscuela())
	@if(!isset($comunidades) || $comunidades)
		@include('layout.sidebar._sidebar_item', ['id' => 'comunidades_campesinas_plataforma', 'url' => route('comunidades-campesinas.dashboard'), 'icon' => 'psi-cow', 'text' => 'Comunidades campesinas', 'is_title' => true, 'class'=> ''])
	@endif
	@if(!isset($seguimiento) || $seguimiento)
		@include('layout.sidebar._sidebar_item', ['id' => 'seguimiento_academico_plataforma', 'url' => route('seguimiento-academico.dashboard'), 'icon' => 'psi-eyebrow-2', 'text' => 'Seguimiento académico', 'is_title' => true, 'class'=> ''])
	@endif
@endif
@if(user()->id == 49)
	@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios', 'url' => '/calidad/modulos/resultados', 'icon' => 'psi-wacom-tablet', 'text' => 'Evaluación resultados', 'is_title' => true, 'class'=> ''])
@endif	
@include('layout.sidebar._sidebar_item', ['id' => 'sia_unasam', 'url' => 'https://sia.unasam.dev/dashboard', 'icon' => 'psi-plastic-cup-phone', 'text' => 'Acceso único', 'is_title' => true, 'class'=> ''])

<li class="list-divider"></li>
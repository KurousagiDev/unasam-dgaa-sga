<li class="list-header">Plataformas</li>
@if(!isset($sva) || $sva)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/sva', 'icon' => 'pli-tablet', 'text' => 'Campus virtual UNASAM', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($sga) || $sga)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sga', 'url' => '/', 'icon' => 'pli-tablet-2', 'text' => 'SGA UNASAM', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($biblioteca) || $biblioteca)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_biblioteca', 'url' => 'https://biblioteca.unasam.edu.pe/', 'icon' => 'pli-book', 'text' => 'Biblioteca', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($repositorio) || $repositorio)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_repositorio', 'url' => 'http://repositorio.unasam.edu.pe/', 'icon' => 'pli-cloud', 'text' => 'Repositorio', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($correo) || $correo)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_correo', 'url' => 'https://office.com', 'icon' => 'pli-mail', 'text' => 'Correo institucional', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($tutoria) || $tutoria)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria', 'icon' => 'pli-doctor', 'text' => 'Sistema de tutoría', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($tesoreria) || $tesoreria)
	@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tesoreria', 'url' => '/tesoreria', 'icon' => 'pli-cash-register-2', 'text' => 'Tesorería', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($planes) || $planes)
	@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios', 'url' => '/plan_estudios/plan', 'icon' => 'pli-books', 'text' => 'Planes curriculares', 'is_title' => true, 'class'=> ''])
@endif
@if(!isset($palestra) || $palestra)
	@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios', 'url' => '/auth/palestra/login', 'icon' => 'pli-full-view', 'text' => 'Palestra', 'is_title' => true, 'class'=> ''])
@endif
<li class="list-divider"></li>
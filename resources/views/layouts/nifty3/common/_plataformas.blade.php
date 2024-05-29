<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Plataformas</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
		@if(!isset($sva) || $sva)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/sva', 'icon' => 'pli-tablet', 'text' => 'Campus virtual UNASAM'])
		@endif
		@if(!isset($sga) || $sga)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_sga', 'url' => '/', 'icon' => 'pli-tablet-2', 'text' => 'SGA UNASAM'])
		@endif
		@if(!isset($biblioteca) || $biblioteca)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_biblioteca', 'url' => 'https://biblioteca.unasam.edu.pe/', 'icon' => 'pli-book', 'text' => 'Biblioteca'])
		@endif
		@if(!isset($repositorio) || $repositorio)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_repositorio', 'url' => 'http://repositorio.unasam.edu.pe/', 'icon' => 'pli-cloud', 'text' => 'Repositorio'])
		@endif
		@if(!isset($correo) || $correo)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_correo', 'url' => 'https://office.com', 'icon' => 'pli-mail', 'text' => 'Correo institucional'])
		@endif
		@if(!isset($tutoria) || $tutoria)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria', 'icon' => 'pli-doctor', 'text' => 'Sistema de tutoría'])
		@endif
		@if(!isset($tesoreria) || $tesoreria)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios', 'url' => '/plan_estudios/plan', 'icon' => 'pli-books', 'text' => 'Planes curriculares'])
		@endif
		@if(!isset($palestra) || $palestra)
			@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios', 'url' => '/auth/palestra/login', 'icon' => 'pli-full-view', 'text' => 'Palestra'])
		@endif
	</ul>
</div>
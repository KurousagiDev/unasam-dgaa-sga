<q-item-label header>Procesos</q-item-label>

@include('layouts.tutoria.menubar._list_item', ['title' => 'Fichas registradas','icon' => 'list', 'route' => route('tutoria.alumno.ficha.index', [user()->alumno])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Registrar ficha','icon' => 'add', 'route' => route('tutoria.alumno.ficha.create', [user()->alumno])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Encuesta de satisfacción','icon' => 'edit', 'route' => route('tutoria.tutorado.satisfaccion.create', [$tutor = user()->tutores()->where('semestre', config('settings.semestre'))->first()?user()->tutores()->where('semestre', config('settings.semestre'))->first()->pivot->id:''])])
@if($tutor)
@include('layouts.tutoria.menubar._list_item', ['title' => 'Constancia','icon' => 'home', 'route' => route('tutoria.escuela.constancia.show', [user()->Escuela, $tutor])])
@endif

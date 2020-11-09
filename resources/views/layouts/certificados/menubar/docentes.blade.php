<q-item-label header>Mis tutorados</q-item-label>

@include('layouts.tutoria.menubar._list_item', ['title' => 'Tutorados','icon' => 'assignment_ind', 'route' => route('tutoria.trabajador.tutorados.index', [user()->getId()])])

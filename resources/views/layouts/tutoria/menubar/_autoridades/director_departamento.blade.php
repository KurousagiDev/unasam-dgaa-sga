<q-item-label header>Director de departamento</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Designación de tutores','icon' => 'mdi-karate', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'mdi-checkbox-multiple-marked-circle-outline', 'route' => route('tutoria.departamento.tutores.monitoreo', [user()->departamentos()->first()])])

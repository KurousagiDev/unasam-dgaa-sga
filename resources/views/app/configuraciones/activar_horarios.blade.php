@extends('layout.principal')
@section('pagetitle', 'Activar carga y horarios')
@section('title')
    <h1 class="page-header text-overflow">Activar carga y horarios</h1>
    <p class="text-light">Habilita o deshabilita el llenado de carga académica y programación de horarios por usuario</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Usuarios</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="nivel" class="control-label">Filtrar por nivel</label>
                                <select id="nivel" class="form-control" v-model="nivel">
                                    <option value="">Todos los niveles</option>
                                    @foreach ($niveles as $n)
                                        @if ($n !== null && $n !== '')
                                            <option value="{{ $n }}">{{ $n }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="busqueda" class="control-label">Buscar usuario</label>
                                <input type="text" id="busqueda" class="form-control" v-model="busqueda"
                                       placeholder="Usuario o nombre">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Toggle a todos (aplica el filtro de nivel)</label>
                            <div>
                                <button type="button" class="btn btn-success btn-sm"
                                        v-on:click="confirmarToggleTodos('puede_llenar_carga', 1)"
                                        v-bind:disabled="guardando">
                                    Activar carga
                                </button>
                                <button type="button" class="btn btn-danger btn-sm"
                                        v-on:click="confirmarToggleTodos('puede_llenar_carga', 0)"
                                        v-bind:disabled="guardando">
                                    Desactivar carga
                                </button>
                                <button type="button" class="btn btn-success btn-sm"
                                        v-on:click="confirmarToggleTodos('puede_llenar_horarios', 1)"
                                        v-bind:disabled="guardando">
                                    Activar horarios
                                </button>
                                <button type="button" class="btn btn-danger btn-sm"
                                        v-on:click="confirmarToggleTodos('puede_llenar_horarios', 0)"
                                        v-bind:disabled="guardando">
                                    Desactivar horarios
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <p class="text-muted">
                        Mostrando @{{ usuariosFiltrados.length }} de @{{ usuarios.length }} usuarios
                        <span v-if="nivel !== ''"> · nivel @{{ nivel }}</span>
                    </p>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-condensed">
                            <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Nombre</th>
                                <th class="text-center">Nivel</th>
                                <th class="text-center">Puede llenar carga</th>
                                <th class="text-center">Puede llenar horarios</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="usuario in usuariosFiltrados">
                                <td>@{{ usuario.username }}</td>
                                <td>@{{ usuario.NombreCompleto }}</td>
                                <td class="text-center">@{{ usuario.nivel }}</td>
                                <td class="text-center">
                                    <label class="form-checkbox form-icon form-success mar-no">
                                        <input type="checkbox"
                                               v-model="usuario.puede_llenar_carga"
                                               v-on:change="toggle(usuario, 'puede_llenar_carga')"
                                               v-bind:disabled="guardando">
                                        <span v-if="usuario.puede_llenar_carga">Sí</span>
                                        <span v-else>No</span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <label class="form-checkbox form-icon form-success mar-no">
                                        <input type="checkbox"
                                               v-model="usuario.puede_llenar_horarios"
                                               v-on:change="toggle(usuario, 'puede_llenar_horarios')"
                                               v-bind:disabled="guardando">
                                        <span v-if="usuario.puede_llenar_horarios">Sí</span>
                                        <span v-else>No</span>
                                    </label>
                                </td>
                            </tr>
                            <tr v-if="usuariosFiltrados.length === 0">
                                <td colspan="5" class="text-center text-muted">No hay usuarios para el filtro seleccionado</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                usuarios: {!! $usuarios->toJson() !!},
                nivel: '',
                busqueda: '',
                guardando: false
            },
            computed: {
                usuariosFiltrados: function () {
                    var self = this;
                    var q = (this.busqueda || '').toLowerCase();
                    return this.usuarios.filter(function (usuario) {
                        if (self.nivel !== '' && String(usuario.nivel) !== String(self.nivel)) {
                            return false;
                        }
                        if (!q) {
                            return true;
                        }
                        var username = (usuario.username || '').toLowerCase();
                        var nombre = (usuario.NombreCompleto || '').toLowerCase();
                        return username.indexOf(q) !== -1 || nombre.indexOf(q) !== -1;
                    });
                }
            },
            methods: {
                toggle: function (usuario, campo) {
                    var valor = usuario[campo] ? 1 : 0;
                    this.$http.patch('/configuraciones/activar/horarios/' + usuario.id, {
                        campo: campo,
                        valor: valor
                    }).then(function () {
                    }).catch(function () {
                        usuario[campo] = !valor;
                        swal('Error', 'No se pudo actualizar el permiso', 'error');
                    });
                },
                confirmarToggleTodos: function (campo, valor) {
                    var self = this;
                    var accion = valor ? 'activar' : 'desactivar';
                    var permiso = campo === 'puede_llenar_carga' ? 'llenar carga' : 'llenar horarios';
                    var alcance = this.nivel !== '' ? 'los usuarios de nivel ' + this.nivel : 'TODOS los usuarios';
                    swal({
                        title: '¿Confirmar?',
                        text: 'Se va a ' + accion + ' "' + permiso + '" para ' + alcance + '.',
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, continuar',
                        cancelButtonText: 'Cancelar'
                    }, function () {
                        self.toggleTodos(campo, valor);
                    });
                },
                toggleTodos: function (campo, valor) {
                    var self = this;
                    this.guardando = true;
                    this.$http.patch('{{ route('configuraciones.activar_horarios.toggle_todos') }}', {
                        campo: campo,
                        valor: valor,
                        nivel: this.nivel
                    }).then(function (response) {
                        self.usuarios.forEach(function (usuario) {
                            if (self.nivel === '' || String(usuario.nivel) === String(self.nivel)) {
                                usuario[campo] = !!valor;
                            }
                        });
                        self.guardando = false;
                        var n = response.data && response.data.actualizados ? response.data.actualizados : 0;
                        swal('Completado', 'Se actualizaron ' + n + ' usuarios', 'success');
                    }).catch(function () {
                        self.guardando = false;
                        swal('Error', 'No se pudo actualizar a todos los usuarios', 'error');
                    });
                }
            }
        });
    </script>
@endsection

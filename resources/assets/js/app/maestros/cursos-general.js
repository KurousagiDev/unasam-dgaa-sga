(function() {
    var token = document.head.querySelector('meta[name="token"]');
    if (token) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
    }
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

    Vue.createApp({
        data: function() {
            return {
                escuelas: [],
                escuelaSeleccionadaId: '',
                curriculaSeleccionadaId: '',
                cursos: [],
                ciclos: [],
                cursoOriginal: '',
                editModal: false,
                item: {
                    Curso: '',
                    Nombre: '',
                    Ciclo: '',
                    NumeroCreditos: '',
                    HorasTeoria: '',
                    HorasPractica: '',
                    HorasReales: ''
                }
            };
        },
        mounted: function() {
            var escuelasInput = document.getElementById('escuelas');
            if (escuelasInput && escuelasInput.value) {
                this.escuelas = JSON.parse(escuelasInput.value);
            }
        },
        watch: {
            escuelaSeleccionadaId: function() {
                this.curriculaSeleccionadaId = '';
                this.cursos = [];
            },
            editModal: function(abierto) {
                document.body.classList.toggle('modal-open', !!abierto);
            }
        },
        computed: {
            escuelaSeleccionada: function() {
                var id = this.escuelaSeleccionadaId;
                if (!id) {
                    return null;
                }
                for (var i = 0; i < this.escuelas.length; i++) {
                    if (String(this.escuelas[i].escuela_id) === String(id)) {
                        return this.escuelas[i];
                    }
                }
                return null;
            },
            curriculasDisponibles: function() {
                if (!this.escuelaSeleccionada || !this.escuelaSeleccionada.curriculas) {
                    return [];
                }
                return this.escuelaSeleccionada.curriculas;
            },
            puedeBuscar: function() {
                return !!this.escuelaSeleccionadaId && !!this.curriculaSeleccionadaId;
            }
        },
        methods: {
            mostrarError: function(titulo, mensaje) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire(titulo, mensaje, 'error');
                    return;
                }
                alert(mensaje);
            },
            mostrarOk: function(titulo, mensaje) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire(titulo, mensaje, 'success');
                    return;
                }
                alert(mensaje);
            },
            itemVacio: function() {
                return {
                    Curso: '',
                    Nombre: '',
                    Ciclo: '',
                    NumeroCreditos: '',
                    HorasTeoria: '',
                    HorasPractica: '',
                    HorasReales: ''
                };
            },
            buscarCursos: function() {
                var vm = this;
                if (!this.puedeBuscar) {
                    return;
                }

                axios.get('/api/cursos', {
                    params: {
                        escuela: this.escuelaSeleccionadaId,
                        curricula: this.curriculaSeleccionadaId
                    }
                }).then(function(response) {
                    vm.cursos = response.data.cursos || [];
                    vm.ciclos = response.data.ciclos || [];
                }).catch(function(error) {
                    var msg = (error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'No se pudo listar cursos';
                    vm.mostrarError('Error', msg);
                });
            },
            abrirModalEdicion: function(curso) {
                var vm = this;
                axios.get('/api/cursos/' + encodeURIComponent(curso.Curso), {
                    params: {
                        escuela: this.escuelaSeleccionadaId,
                        curricula: this.curriculaSeleccionadaId
                    }
                }).then(function(response) {
                    var item = response.data.item || {};
                    vm.item = {
                        Curso: item.Curso || '',
                        Nombre: item.Nombre || '',
                        Ciclo: item.Ciclo || '',
                        NumeroCreditos: item.NumeroCreditos,
                        HorasTeoria: item.HorasTeoria,
                        HorasPractica: item.HorasPractica,
                        HorasReales: item.HorasReales
                    };
                    if (response.data.ciclos) {
                        vm.ciclos = response.data.ciclos;
                    }
                    vm.cursoOriginal = curso.Curso;
                    vm.editModal = true;
                }).catch(function(error) {
                    var msg = (error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'No se pudo cargar el curso';
                    vm.mostrarError('Error', msg);
                });
            },
            cerrarModalEdicion: function() {
                this.editModal = false;
                this.cursoOriginal = '';
                this.item = this.itemVacio();
            },
            validarItem: function() {
                if (!this.item.Nombre) {
                    return 'Nombre es obligatorio';
                }
                if (!this.item.Ciclo) {
                    return 'Ciclo es obligatorio';
                }
                if (this.item.NumeroCreditos === '' || this.item.HorasTeoria === '' || this.item.HorasPractica === '' || this.item.HorasReales === '') {
                    return 'Debe completar Creditos y Horas';
                }
                return null;
            },
            guardarEdicion: function() {
                var vm = this;
                var error = this.validarItem();
                if (error) {
                    this.mostrarError('Validacion', error);
                    return;
                }

                axios.patch('/api/cursos/' + encodeURIComponent(this.cursoOriginal), {
                    escuela: this.escuelaSeleccionadaId,
                    curricula: this.curriculaSeleccionadaId,
                    item: this.item
                }).then(function(response) {
                    vm.cerrarModalEdicion();
                    vm.mostrarOk('Completado', response.data.message || 'Curso actualizado correctamente');
                    vm.buscarCursos();
                }).catch(function(error) {
                    var msg = (error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'No se pudo actualizar el curso';
                    vm.mostrarError('Error', msg);
                });
            }
        }
    }).mount('#app');
})();

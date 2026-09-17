(function() {
    var token = document.head.querySelector('meta[name="token"]');
    if (token) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
    }
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

    Vue.createApp({
        data: function() {
            return {
                cargando: false,
                nulos: [],
                inconsistentes: [],
                totales: {
                    nulos: 0,
                    inconsistentes: 0
                }
            };
        },
        mounted: function() {
            this.cargar();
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
            cargar: function() {
                var vm = this;
                this.cargando = true;
                axios.get('/api/cursos/horas-reales')
                    .then(function(response) {
                        vm.nulos = response.data.nulos || [];
                        vm.inconsistentes = response.data.inconsistentes || [];
                        vm.totales = response.data.totales || { nulos: 0, inconsistentes: 0 };
                    })
                    .catch(function(error) {
                        var msg = (error.response && error.response.data && error.response.data.message)
                            ? error.response.data.message
                            : 'No se pudo cargar el listado';
                        vm.mostrarError('Error', msg);
                    })
                    .then(function() {
                        vm.cargando = false;
                    });
            },
            corregirNulos: function() {
                var vm = this;
                if (this.totales.nulos === 0) {
                    return;
                }

                var confirmar = function() {
                    vm.cargando = true;
                    axios.post('/api/cursos/horas-reales/corregir-nulos')
                        .then(function(response) {
                            vm.mostrarOk('Completado', response.data.message || 'Actualización realizada');
                            vm.cargar();
                        })
                        .catch(function(error) {
                            vm.cargando = false;
                            var msg = (error.response && error.response.data && error.response.data.message)
                                ? error.response.data.message
                                : 'No se pudo actualizar en bloque';
                            vm.mostrarError('Error', msg);
                        });
                };

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: '¿Corregir HorasReales nulas?',
                        text: 'Se actualizarán ' + this.totales.nulos + ' cursos con HorasReales = HorasTeoria + HorasPractica.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, corregir',
                        cancelButtonText: 'Cancelar'
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            confirmar();
                        }
                    });
                    return;
                }

                if (confirm('¿Corregir ' + this.totales.nulos + ' cursos con HorasReales nulas?')) {
                    confirmar();
                }
            }
        }
    }).mount('#app');
})();

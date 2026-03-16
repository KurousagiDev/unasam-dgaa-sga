/**
 * Módulo de programación de horarios (escuela).
 * Vue 3 + axios. Standalone, sin compilación.
 * Dependencias globales: Vue, axios. Opcional: jQuery ($) para labelauty/tooltip/popover.
 */
(function (global) {
    'use strict';

    var Vue = global.Vue;
    var axios = global.axios;
    var $ = global.jQuery;
    if (!Vue || !axios) return;

    function groupBy(arr, key) {
        if (!arr || !Array.isArray(arr)) return {};
        var g = {};
        arr.forEach(function (x) {
            var k = x[key];
            if (g[k] === undefined) g[k] = [];
            g[k].push(x);
        });
        return g;
    }

    function isEmptyObj(o) {
        return !o || typeof o !== 'object' || Object.keys(o).length === 0;
    }

    // ----- Componente horario (celda de la grilla) -----
    var HorarioCelda = {
        template: [
            '<div v-if="indice == 0 && (horario.disponible || (!horario.disponible && mostrar))" class="btn-group">',
            '  <button class="btn btn-bordered-info btn-hover-warning btn-xs mar-5-all btn-labeled" data-trigger="hover" data-bs-toggle="popover" :data-bs-content="texto_cruces" data-bs-html="true" v-if="!estaOcupado() && !cargando && horario.alumnos" @click="agregarHorario()"><i class="pli-add"></i> {{ horario.alumnos }} cruce(s)</button>',
            '  <button class="btn btn-info btn-xs btn-icon mar-5-all" data-trigger="hover" data-bs-toggle="popover" :data-bs-content="texto_cruces" data-bs-html="true" v-if="!estaOcupado() && !cargando && !horario.alumnos" @click="agregarHorario()"><i class="pli-add"></i></button>',
            '  <button class="btn btn-danger btn-bordered-danger btn-xs btn-labeled alineado-medio btn-hover-danger" data-trigger="hover" :id="\'btn_ocupado_\'+horario.hora" data-bs-toggle="popover" title="Ocupado en:" :data-bs-content="datosOcupado()" style="font-size: 10px" v-if="estaOcupado() && !cargando" @click="eliminarHorario()" data-bs-html="true"><i class="pli-remove"></i> Ocupado</button>',
            '  <button class="btn btn-bordered-info btn-hover-info btn-xs alineado-medio" data-trigger="hover" data-bs-toggle="popover" :data-bs-content="texto_cruces" data-bs-html="true" style="font-size: 10px" v-if="estaOcupado() && !cargando && admin" @click="agregarHorario()"><i class="pli-add"></i></button>',
            '  <i v-if="cargando" class="pli-refresh pli-spin alineado-medio text-muted" style="font-size: 1.5rem;"></i>',
            '</div>',
            '<div v-if="indice != 0 && (horario.disponible || (!horario.disponible && mostrar))" class="btn-group">',
            '  <button class="btn btn-danger btn-bordered-danger btn-xs btn-icon alineado-medio btn-hover-danger" data-trigger="hover" :id="\'btn_ocupado_\'+horario.hora" data-bs-toggle="popover" title="Ocupado en:" :data-bs-content="datosOcupado()" style="font-size: 10px" v-if="estaOcupado() && !cargando" @click="eliminarHorario()" data-bs-html="true"><i class="pli-remove"></i></button>',
            '  <i v-if="cargando" class="pli-refresh pli-spin alineado-medio text-muted" style="font-size: 1.5rem;"></i>',
            '</div>'
        ].join(''),
        inject: ['onUpdateHoras'],
        data: function () {
            return { cargando: false };
        },
        props: {
            horario: { type: Object, default: function () { return {}; } },
            seccion: { type: Object, default: function () { return {}; } },
            ambiente: { type: [Object, String], default: null },
            indice: { type: [Number, String], default: 0 },
            escuela: { type: [Number, String], default: null },
            mostrar: { type: Boolean, default: false },
            admin: { type: Boolean, default: false }
        },
        computed: {
            texto_cruces: function () {
                var texto = this.horario.alumnos ? (this.horario.alumnos + ' alumnos tiene(n) cruces de horario en esta hora') : 'Sin cruces de horarios con los alumnos';
                return '<span class="badge bg-info">' + texto + '</span>';
            }
        },
        methods: {
            estaOcupado: function () {
                if (this.horario)
                    return this.horario.ciclo.ocupado || this.horario.docente.ocupado || this.horario.ambiente.ocupado;
            },
            ocupado: function (tipo) {
                if (this.horario) return this.horario[tipo].ocupado;
            },
            datosCiclo: function () {
                if (this.ocupado('ciclo'))
                    return '<span class="badge bg-primary">' + this.horario.ciclo.curso.curso + ' - ' + this.horario.ciclo.curso.escuela + ' - ' + this.horario.ciclo.curso.ambiente + '</span>';
                return '<span class="badge bg-secondary">Libre</span>';
            },
            datosDocente: function () {
                if (this.ocupado('docente'))
                    return '<span class="badge bg-danger">' + this.horario.docente.curso.curso + ' - ' + this.horario.docente.curso.escuela + '</span>';
                return '<span class="badge bg-secondary">Libre</span>';
            },
            datosAmbiente: function () {
                if (this.ocupado('ambiente'))
                    return '<span class="badge bg-success">' + this.horario.ambiente.curso.curso + ' - ' + this.horario.ambiente.curso.escuela + '</span>';
                return '<span class="badge bg-secondary">Libre</span>';
            },
            datosOcupado: function () {
                return '<h5>Ciclo: </h5>' + this.datosCiclo() + ' <hr> <h5>Docente: </h5> ' + this.datosDocente() + '<hr> <h5>Ambiente: </h5> ' + this.datosAmbiente();
            },
            notify: function (tipo, msg, titulo) {
                if (global.Swal && global.Swal.fire) global.Swal.fire(titulo || (tipo === 'danger' ? 'Error' : 'Info'), msg || '', tipo === 'danger' ? 'error' : 'info');
                else if (msg) alert(msg);
            },
            agregarHorario: function () {
                var self = this;
                if (this.cargando) return alert('No se puede completar la acción');
                this.cargando = true;
                axios.post('/api/escuela/' + this.escuela + '/horario', { seccion: this.seccion, horario: this.horario, ambiente: this.ambiente })
                    .then(function (response) {
                        self.cargando = false;
                        if (self.onUpdateHoras) self.onUpdateHoras(response.data.horarios);
                        self.notify('info', '', response.data.mensaje);
                        if ($ && $.fn) { $('.popover').remove(); }
                        self.$nextTick(function () {
                            if ($ && $.fn.popover) document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function (el) { new global.bootstrap.Popover(el); });
                        });
                    })
                    .catch(function (err) {
                        self.cargando = false;
                        self.notify('info', (err.response && err.response.data && err.response.data.mensaje) || 'Error');
                    });
            },
            eliminarHorario: function () {
                var self = this;
                if (this.cargando) return alert('No se puede completar la acción');
                this.cargando = true;
                axios.delete('/api/escuela/' + this.escuela + '/horario/1', {
                    data: { seccion: this.seccion, horario: this.horario, ambiente: this.ambiente, cargas: this.horario.cargas }
                }).then(function (response) {
                    self.cargando = false;
                    if (self.onUpdateHoras) self.onUpdateHoras(response.data.horarios);
                    self.notify('info', '', response.data.mensaje);
                    if ($ && $.fn) $('.popover').remove();
                    self.$nextTick(function () {
                        if ($ && global.bootstrap && global.bootstrap.Popover) document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function (el) { new global.bootstrap.Popover(el); });
                    });
                }).catch(function (err) {
                    self.cargando = false;
                    self.notify('danger', (err.response && err.response.data && err.response.data.mensaje) || 'Error');
                });
            }
        },
        mounted: function () {
            var self = this;
            this.$nextTick(function () {
                if (global.bootstrap && global.bootstrap.Popover) document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function (el) { try { new global.bootstrap.Popover(el); } catch (e) {} });
            });
        }
    };

    // ----- App principal -----
    var escuelaEl = document.getElementById('escuela_datos');
    if (!escuelaEl || !escuelaEl.value) return;

    var escuela = {};
    try { escuela = JSON.parse(escuelaEl.value); } catch (e) {}

    var mostrarTodoEl = document.getElementById('mostrar_todo');
    var mostrar_todo = mostrarTodoEl && mostrarTodoEl.value === '1';

    var app = Vue.createApp({
        provide: function () {
            var vm = this;
            return {
                onUpdateHoras: function (horarios) {
                    vm.handleUpdateHoras(horarios);
                }
            };
        },
        data: function () {
            return {
                semestre: '2021-2',
                horarios: {},
                is_admin: false,
                horario_curso: [],
                cursos: [],
                curso: {},
                ambientes: [],
                filtro: { cursos: '', ambientes: '' },
                selecciones: { ambiente: {}, curso: {}, seccion: {} },
                lista_horas_visible: false,
                hora_12: false,
                escuela: escuela,
                mostrar_todo: mostrar_todo
            };
        },
        created: function () {
            var token = document.head.querySelector('meta[name="csrf-token"]');
            if (token && token.getAttribute('content')) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('content');
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        },
        mounted: function () {
            var vm = this;
            axios.get('/api/semestres')
                .then(function (response) {
                    vm.semestre = response.data.semestre_activo;
                    vm.fetchAmbientes(response.data.semestre_activo);
                    vm.fetchCursos(response.data.semestre_activo);
                })
                .catch(function () {
                    if (global.Swal && global.Swal.fire) global.Swal.fire('Error', '', 'error');
                    else alert('Error al cargar');
                });
        },
        methods: {
            toggleListaHoras: function () { this.lista_horas_visible = !this.lista_horas_visible; },
            convertirEntero: function (numero) { return parseInt(numero, 10); },
            fetchCursos: function (semestre) {
                var vm = this;
                axios.get('/api/escuela/' + this.escuela.id + '/horario', { params: { semestre: semestre } })
                    .then(function (response) {
                        vm.cursos = response.data.cursos || [];
                    });
            },
            fetchAmbientes: function (semestre) {
                var vm = this;
                axios.get('/api/escuela/' + this.escuela.id + '/ambientes', { params: { semestre: semestre } })
                    .then(function (response) {
                        vm.ambientes = response.data || [];
                    });
            },
            seleccionarCurso: function (curso) {
                var vm = this;
                axios.get('/api/horario/curso/' + curso?.codigo, { params: { curricula: curso.curricula, semestre: this.semestre, escuela: curso.escuela_id } })
                    .then(function (response) {
                        vm.curso = response.data.curso;
                        vm.selecciones.seccion = vm.curso.secciones[0];
                        vm.cursos.forEach(function (c) { c.seleccionado = false; });
                        curso.seleccionado = true;
                        vm.$nextTick(function () {
                            if ($ && $.fn.labelauty) $('.labelauty').labelauty();
                            if (global.bootstrap && global.bootstrap.Tooltip) document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) { try { new global.bootstrap.Tooltip(el); } catch (e) {} });
                        });
                    })
                    .catch(function (err) {
                        var msg = (err.response && err.response.data && err.response.data.msg) ? err.response.data.msg : 'Error';
                        if (global.Swal && global.Swal.fire) global.Swal.fire('Error', msg, 'error');
                        else alert(msg);
                    });
            },
            seleccionaAmbiente: function (ambiente) {
                this.ambientes.forEach(function (a) { a.seleccionado = false; });
                ambiente.seleccionado = true;
                this.selecciones.ambiente = ambiente;
            },
            fetchHorarios: function () {
                var vm = this;
                axios.post('/api/escuela/' + this.escuela.id + '/horario/' + this.semestre + '/all', {
                    seccion: this.selecciones.seccion,
                    ambiente: this.selecciones.ambiente
                }).then(function (response) {
                    vm.horarios = response.data.horarios || {};
                    vm.horario_curso = response.data.horario_programado || [];
                    vm.lista_horas_visible = true;
                    vm.$nextTick(function () {
                        if (global.bootstrap && global.bootstrap.Popover) document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function (el) { try { new global.bootstrap.Popover(el); } catch (e) {} });
                    });
                }).catch(function () {});
            },
            handleUpdateHoras: function (horarios) {
                this.horarios = horarios;
                var vm = this;
                axios.post('/api/escuela/' + this.escuela.id + '/horario/' + this.semestre + '/obten_hora_programadas', {
                    seccion: this.selecciones.seccion
                }).then(function (response) {
                    vm.horario_curso = response.data.horarios || [];
                }).catch(function (err) {
                    if (global.Swal && global.Swal.fire) global.Swal.fire('Error', (err.response && err.response.data && err.response.data.msg) || 'Error', 'error');
                });
            }
        },
        computed: {
            secciones: function () {
                if (!this.curso.secciones) return {};
                return groupBy(this.curso.secciones, 'seccion');
            },
            horariosInicializados: function () {
                return Object.keys(this.horarios).length > 0;
            },
            curso_iniciado: function () {
                return !isEmptyObj(this.curso);
            },
            cursosFiltrados: function () {
                var list = this.cursos || [];
                var search = (this.filtro.cursos || '').toLowerCase();
                if (!search) return list;
                return list.filter(function (item) {
                    var a = (item.nombre || '').toString().toLowerCase();
                    var b = (item?.codigo || '').toString().toLowerCase();
                    return a.indexOf(search) !== -1 || b.indexOf(search) !== -1;
                });
            },
            ambientesFiltrados: function () {
                var list = this.ambientes || [];
                var search = (this.filtro.ambientes || '').toLowerCase();
                if (!search) return list;
                return list.filter(function (item) {
                    var a = (item.nombre || '').toString().toLowerCase();
                    var b = (item?.codigo || '').toString().toLowerCase();
                    return a.indexOf(search) !== -1 || b.indexOf(search) !== -1;
                });
            }
        },
        watch: {
            secciones: function () { this.selecciones.curso = this.curso; },
            selecciones: {
                handler: function (newVal) {
                    if (isEmptyObj(newVal.ambiente) || isEmptyObj(newVal.seccion)) return;
                    this.fetchHorarios();
                },
                deep: true
            }
        }
    });

    app.component('horario', HorarioCelda);
    app.mount('#app');
})(typeof window !== 'undefined' ? window : this);

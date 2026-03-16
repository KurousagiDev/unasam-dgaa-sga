import horario from '../escuela/hora.vue';

new Vue({
    el: '#app',
    data: {
        semestre: '2021-2',
        horarios: {},
        is_admin: false,
        horario_curso: [],
        cursos: [],
        curso: {},
        ambientes: [],
        filtro: {
            cursos: '',
            ambientes: ''
        },
        selecciones: {
            ambiente: {},
            curso: {},
            seccion: {}
        },
        lista_horas_visible: false,
        hora_12: false,
        escuela: {},
        semestre: '',
        mostrar_todo: false
    },
    components: { horario },
    created: function() {
        this.$nextTick(function() {
            // niftyOverlay no disponible en la nueva versión; comentado
            // $("#lista_cursos").niftyOverlay();
            // $("#panel_horario_curso").niftyOverlay();
            // $("#lista_ambientes").niftyOverlay();
            this.mostrar_todo = $("#mostrar_todo").val() == 1;
            // $("#tabla_horarios").niftyOverlay();
        });
        this.escuela = JSON.parse($("#escuela_datos").val());
        this.$http.get('/api/semestres').then(function(response) {
            this.semestre = response.data.semestre_activo;
            this.fetchAmbientes(response.data.semestre_activo);
            this.fetchCursos(response.data.semestre_activo);
        }).catch(function(response) {
            swal('Error', '', 'error');
            //      window.location = '';
        });
    },
    ready: function() {


    },
    methods: {
        toggleListaHoras: function() {
            this.lista_horas_visible = !this.lista_horas_visible;
        },
        convertirEntero: function(numero) {
            return parseInt(numero);
        },
        fetchCursos: function(semestre) {
            this.$http.get('/api/escuela/' + this.escuela.id + '/horario', {
                semestre: semestre
            }).then(function(response) {
                this.cursos = response.data.cursos;
                Vue.nextTick(function() {
                    // nanoScroller no disponible; se usa overflow-auto en el contenedor
                    // $('.nano').nanoScroller();
                });
            });
        },
        fetchAmbientes: function(semestre) {
            this.$http.get('/api/escuela/' + this.escuela.id + '/ambientes', {
                semestre: semestre
            }).then(function(response) {
                this.ambientes = response.data;
                Vue.nextTick(function() {
                    // nanoScroller no disponible; se usa overflow-auto en el contenedor
                    // $('.nano').nanoScroller();
                });
            });
        },
        seleccionarCurso: function(curso) {
            // niftyOverlay no disponible; opcional: mostrar spinner con estado loading
            // $("#lista_cursos").niftyOverlay('show');
            this.$http.get('/api/horario/curso/' + curso.codigo, {
                curricula: curso.curricula,
                semestre: this.semestre,
                escuela: curso.escuela_id
            }).then(function(response) {
                this.curso = response.data.curso;
                this.selecciones.seccion = this.curso.secciones[0];
                _.forEach(this.cursos, function(c) {
                    c.seleccionado = false;
                });
                curso.seleccionado = true;
                Vue.nextTick(function() {
                    $(".labelauty").labelauty();
                    $('[data-toggle="tooltip"]').tooltip();
                });
                // $("#lista_cursos").niftyOverlay('hide');
            }).catch(function(response) {
                swal('Error', response.data.msg, 'error');
                // $("#lista_cursos").niftyOverlay('hide');
            });
        },
        seleccionaAmbiente: function(ambiente) {
            _.forEach(this.ambientes, function(a) {
                a.seleccionado = false;
            });
            ambiente.seleccionado = true;
            this.selecciones.ambiente = ambiente;
        },
        fetchHorarios: function() {
            // niftyOverlay no disponible
            // $("#tabla_horarios").niftyOverlay('show');
            this.$http.post('/api/escuela/' + this.escuela.id + '/horario/' + this.semestre + '/all', {
                seccion: this.selecciones.seccion,
                ambiente: this.selecciones.ambiente
            }).then(function(response) {
                this.horarios = response.data.horarios;
                this.horario_curso = response.data.horario_programado;
                this.lista_horas_visible = true;
                // $("#tabla_horarios").niftyOverlay('hide');
                this.$nextTick(function() {
                    $('[data-toggle="popover"]').popover();
                });
            }).catch(function() {
                // $("#tabla_horarios").niftyOverlay('hide');
                // $("#lista_cursos").niftyOverlay('hide');
            });
        },
    },
    computed: {
        secciones: function() {
            return _.groupBy(this.curso.secciones, 'seccion');
        },
        horariosInicializados: function() {
            return !$.isEmptyObject(this.horarios);
        },
        curso_iniciado: function() {
            return !_.isEmpty(this.curso);
        }
    },
    watch: {
        'secciones': function(new_value, old_value) {
            this.selecciones.curso = this.curso;
        },
        'selecciones': {
            handler: function(new_value, old_value) {
                let ambiente = $.isEmptyObject(new_value.ambiente);
                let seccion = $.isEmptyObject(new_value.seccion);

                if (ambiente || seccion) {
                    return;
                }
                this.fetchHorarios();
            },
            deep: true
        }
    },
    events: {
        updateHoras: function(horarios) {
            this.horarios = horarios;
            this.$http.post('/api/escuela/' + this.escuela.id + '/horario/' + this.semestre + '/obten_hora_programadas', {
                seccion: this.selecciones.seccion
            }).then(function(response) {
                this.horario_curso = response.data.horarios;
            }).catch(function(response) {
                swal('Error', response.data.msg, 'error');
            });
        }
    }
});
import horario from '../escuela/hora.vue';

new Vue({
    el: '#app',
    data: {
        semestre: '2016-1',
        horarios: {},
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
    },
    components: {horario},
    created: function () {
        //this.fetchHorarios();
        this.fetchCursos();
        this.fetchAmbientes();
    },
    ready: function () {
        Vue.nextTick(function(){
            $("#lista_cursos").niftyOverlay();
            $("#panel_horario_curso").niftyOverlay();
            $("#lista_ambientes").niftyOverlay();
            $("#tabla_horarios").niftyOverlay();
        });
    },
    methods: {
        toggleListaHoras: function () {
            this.lista_horas_visible = !this.lista_horas_visible;
        },
        convertirEntero: function (numero) {
            return parseInt(numero);
        },
        fetchCursos: function () {
            this.$http.get('/api/escuela/25/horario', {
                semestre: this.semestre
            }).then(function (response) {
                this.cursos = response.data.cursos;
                Vue.nextTick(function () {
                    $('.nano').nanoScroller();
                });
            });
        },
        fetchAmbientes: function () {
            this.$http.get('/api/escuela/25/ambientes', {
                semestre: '2016-1'
            }).then(function (response) {
                this.ambientes = response.data;
                Vue.nextTick(function () {
                    $('.nano').nanoScroller();
                });
            });
        },
        seleccionarCurso: function (curso) {
            $("#lista_cursos").niftyOverlay('show');
            this.$http.get('/api/horario/curso/' + curso.codigo, {
                curricula: curso.curricula,
                semestre: this.semestre,
                escuela: curso.escuela_id
            }).then(function (response) {
                this.curso = response.data.curso;
                this.selecciones.seccion = this.curso.secciones[0];
                _.forEach(this.cursos, function (c) {
                    c.seleccionado = false;
                });
                curso.seleccionado = true;
                Vue.nextTick(function () {
                    $(".labelauty").labelauty();
                });
                $("#lista_cursos").niftyOverlay('hide');
            }).catch(function (response) {
                swal('Error', response.data.msg, 'error');
                $("#lista_cursos").niftyOverlay('hide');
            });
        },
        seleccionaAmbiente: function (ambiente) {
            _.forEach(this.ambientes, function (a) {
                a.seleccionado = false;
            });
            ambiente.seleccionado = true;
            this.selecciones.ambiente = ambiente;
        },
        fetchHorarios: function () {
            $("#tabla_horarios").niftyOverlay('show');

            this.$http.get('/api/escuela/25/horario/' + this.semestre, {
                seccion: this.selecciones.seccion,
                ambiente: this.selecciones.ambiente
            }).then(function (response) {
                this.horarios = response.data.horarios;
                this.horario_curso = response.data.horario_programado;
                this.lista_horas_visible = true;

                $("#tabla_horarios").niftyOverlay('hide');
                Vue.nextTick(function () {
                    $('[data-toggle="popover"]').popover();
                });
            });
        },

    },
    computed: {
        secciones: function () {
            return _.groupBy(this.curso.secciones, 'seccion');
        },
        horariosInicializados: function () {
            return !$.isEmptyObject(this.horarios);
        }
    },
    watch: {
        'secciones': function (new_value, old_value) {
            this.selecciones.curso = this.curso;
        },
        'selecciones': {
            handler: function (new_value, old_value) {
                var ambiente = $.isEmptyObject(new_value.ambiente);
                var seccion = $.isEmptyObject(new_value.seccion);

                if (ambiente || seccion) {
                    console.log('vacio');
                    return;
                }
                this.fetchHorarios();
            },
            deep: true
        }
    },
    events: {
        updateHoras: function () {
            $("#panel_horario_curso").niftyOverlay('show');

            this.$http.get('/api/escuela/25/horario/' + this.semestre + '/edit', {
                seccion: this.selecciones.seccion
            }).then(function (response) {
                this.horario_curso = response.data.horarios;
                $("#panel_horario_curso").niftyOverlay('hide');
            }).catch(function (response) {
                swal('Error', response.data.msg, 'error');
                $("#panel_horario_curso").niftyOverlay('hide');
            });
        }
    }
});
import horario from '../escuela/hora.vue';

new Vue({
    el: '#app',
    data: {
        horarios: {},
        cursos: [],
        ambientes: [],
        filtro_cursos: ''
    },
    components: {horario},
    created: function () {
        this.fetchHorarios();
        this.fetchCursos();
        this.fetchAmbientes();
    },
    ready: function () {
        $("#lista_cursos").niftyOverlay();
    },
    methods: {
        convertirEntero: function (numero) {
            return parseInt(numero);
        },
        fetchHorarios: function () {
            this.$http.get('/horarios.json').then(function (response) {
                this.horarios = response.data;
                Vue.nextTick(function () {
                    $('[data-toggle="popover"]').popover();
                });
            });
        },
        fetchCursos: function () {
            this.$http.get('/api/escuela/25/horario', {
                semestre: '2017-1'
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

            var self = this;
            setTimeout(function () {
                _.forEach(self.cursos, function (c) {
                    c.seleccionado = false;
                });
                curso.seleccionado = true;
                $("#lista_cursos").niftyOverlay('hide');
            }, 1000);

        }
    }
});
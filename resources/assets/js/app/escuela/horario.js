import horario from '../escuela/hora.vue';

new Vue({
    el: '#app',
    data: {
        semestre: '2017-1',
        horarios: {},
        cursos: [],
        curso: {},
        ambientes: [],
        filtro_cursos: '',
        filtro_ambientes: ''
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
                _.forEach(this.cursos, function (c) {
                    c.seleccionado = false;
                });
                curso.seleccionado = true;
                $("#lista_cursos").niftyOverlay('hide');
            }).catch(function (response) {
                swal('Error', response.data.msg, 'error');
                $("#lista_cursos").niftyOverlay('hide');
            });
        }
    }
});
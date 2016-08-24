import MatriculaCursos from '../components/matriculacursos.vue';
import datosgeneralesalumno from '../components/datosgenerales.vue';

Vue.http.headers.common['X-CSRF-TOKEN'] = $('#token').attr('value');
Vue.config.debug = true;

new Vue({
    el: '#app',
    components: {datosgeneralesalumno, MatriculaCursos},
    data: {
        cursos: [],
        promedios: '',
        semestre: '2016-2',
        tipoMatricula: 'P',
        alumno: '',
        mensaje: '',
        tipoMensaje: ''
    },
    ready: function () {
        var alumno = $("#alumno");
        var cursos = $("#cursos");
        var promedios = $("#promedios");
        this.alumno = JSON.parse(alumno.val());
        this.cursos = JSON.parse(cursos.val());
        this.promedios = JSON.parse(promedios.val());
        alumno.remove();
        cursos.remove();
        promedios.remove();
    },
    filters: {
        pluckSum: function (list, key1, key2) {
            return list.reduce(function (total, item) {
                return total + item[key1][key2]
            }, 0)
        }
    },
    methods: {
        notify: function (type, title, text) {
            $.niftyNoty({
                type: type,
                container: "floating",
                icon: 'fa fa-bolt fa-2x',
                title: title,
                message: text,
                closeBtn: true,
                timer: 3000
            });
        },
        cursoDisponible: function (curso) {
            return curso.grupos[0] && curso.estoyMatriculado == '0' && curso.ciclo - curso.cicloreal <= 2;
        },
        change: function () {
            $('#matricula').DataTable().clear();
            $('#matricula').DataTable().destroy();
            this.fetchCursos(this.alumno.id);
        },
        verificar: function (alumno) {
            this.$http.patch('/alumno/' + alumno.id, {pago: !alumno.pago}).then(function () {
                this.notify('success', 'Guardado', 'Estado de la matrícula cambiada');
                alumno.pago = !alumno.pago;
            }).catch(function () {
                this.notify('danger', 'Error', 'No se pudo realizar esta accion');
            });
        }
    },
    computed: {
        creditosMatriculados: function () {
            return this.cursos.reduce(function (total, item) {
                if (item['estoyMatriculado'] == 1) {
                    return total + parseInt(item['numerocreditos']);
                }
                else {
                    return total;
                }
            }, 0)
        }
        ,
        cicloMinimo: function () {
            var min = 0;
            for (var curso in this.cursos) {
                if (this.cursoDisponible(this.cursos[curso]) && this.cursos[curso].tipocurso == 'O') {
                    if (min == 0) {
                        min = this.cursos[curso].ciclo;
                    }
                    if (this.cursos[curso].ciclo < min) {
                        min = this.cursos[curso].ciclo;
                    }
                }
            }
            return min;
        }
        ,
        vecesMaximas: function () {
            var max = 1;
            for (var curso in this.cursos) {
                //&& this.cursos[curso].ciclo == this.cicloMinimo
                if (this.cursoDisponible(this.cursos[curso])) {
                    if (max == 0) {
                        max = this.cursos[curso].vez;
                    }
                    if (this.cursos[curso].vez > max) {
                        max = this.cursos[curso].vez;
                    }
                }
            }
            return max;
        }
    }
})
;


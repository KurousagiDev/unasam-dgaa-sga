import curso from '../components/matricula/curso.vue';

new Vue({
    el: '#app',
    data: {
        cursos_actuales: [],
        cursos_pendientes: [],
        aviso: true
    },
    components: {curso},
    ready: function () {
        this.cursos_actuales = JSON.parse($("#cursos_actuales").val());
        this.cursos_pendientes = JSON.parse($("#cursos_pendientes").val());

        $("#cursos_actuales").remove();
        $("#cursos_pendientes").remove();
    },
    methods: {
        countCreditos: function () {
            var creditos = 0;
            for (var i in this.cursos_pendientes) {
                var curso = this.cursos_pendientes[i];
                if (curso.seleccionado) {
                    creditos = creditos + curso.NumeroCreditos;
                }
            }

            return creditos;
        },
        guardarCursos: function () {
            var self = this;
            bootbox.confirm("¿Confirma que desea guardar su prematrícula?", function (result) {
                if (result) {
                    self.$http.post('./', self.$data).then(function (response) {
                        self.notify('success', 'Notas guardadas');
                        //window.location = "/nota";
                    }).catch(function () {
                        self.notify('danger', 'Error', '');
                    });
                }
                else {
                    self.notify('warning', 'No guardado', 'Cancelado');
                }
            });
        },
        aceptarAviso: function () {
            this.aviso = false;
        }
    }
});
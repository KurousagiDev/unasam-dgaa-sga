import notas from '../components/nota/notas.vue';

new Vue({
    el: '#app',
    data: {
        notas: [],
        variables: [],
        aprobados: 0,
        correcto: 5
    },
    ready: function () {
        this.notas = JSON.parse($('#notas').val());
        this.variables = JSON.parse($('#variables').val());
        var self = this;
        setTimeout(function () {
            self.finalizarActa();
        }, 2000);
    },
    components: {notas},
    methods: {
        countAprobados: function () {
            var cont = 0;
            for (var i in this.notas) {
                for (var j in this.notas[i]) {
                    if (this.notas[i][j].p_final >= 11) {
                        cont++;
                    }
                }
            }
            this.aprobados = cont;
            return cont;
        },
        finalizarActa: function () {
       //     $('#submitButton').niftyOverlay('show');
            var self = this;
            self.$http.patch('/acta/' + self.variables[0].curso_programado_id + '/corregir', self.$data).then(function (response) {
                self.notify('success', 'Notas guardadas');
                window.location = "/nota/" + response.data.redirect + '/show2?correcto=' + response.data.correcto;
                //   $('#submitButton').niftyOverlay('hide');
            }).catch(function (response) {
                self.notify('danger', 'Error', '');
                $('#submitButton').niftyOverlay('hide');
                self.notify('danger', 'No se pudieron guardar los sustitorios');
            });
        }
    }
});
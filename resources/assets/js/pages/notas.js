import notas from '../components/nota/notas.vue';

new Vue({
    el: '#app',
    data: {
        notas: [],
        variables: [],
        aprobados: 0,
        cargando: false
    },
    ready: function () {
        this.notas = JSON.parse($('#notas').val());
        this.variables = JSON.parse($('#variables').val());
    },
    components: {notas},
    methods: {
        countAprobados: function () {
            var cont = 0;
            for (var i in this.notas) {
                for (var j in this.notas[i]) {
                    if (this.notas[i][j].promedio_calculado_final >= 11) {
                        cont++;
                    }
                }
            }
            this.aprobados = cont;
            return cont;
        },
        validarPreActa: function () {
            //this.cargando = true;
            var self = this;
            swal({
                    title: "Validar preacta",
                    text: "¿Está seguro de que desea validar esta preacta? Usted no podrá modificar notas y autoriza la impresión oficial de su acta final.",
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    cancelButtonText: 'Cancelar',
                    confirmButtonText: 'Sí, validar',
                    showLoaderOnConfirm: true
                }, function () {
                    self.$http.patch('.', self.$data).then(function () {
                        swal('Correcto', 'Acta validada', 'success');
                        location.reload;
                    }).catch(function (response) {
                        swal('Error', response.data.message, 'error');
                    //    self.cargando = false;
                    });
                }
            );


        }
    }
});
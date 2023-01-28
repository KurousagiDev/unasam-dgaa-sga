new Vue({
    el: '#app',
    data: {
        validados: 0,
        revisados: 0,
        busqueda: '',
        voucher: {
            id: 0,
            numero: '',
            monto: '',
            fecha: '',
            tipo: ''
        },
        exonerados: 0
    },
    created: function() {
        $("#tesoreria_vouchers_index").addClass('active-link');
        this.revisados = $("#revisados_value").val();
        this.validados = $("#validos_value").val();
        this.busqueda = $("#busqueda").val();
        this.exonerados = parseInt($("#exonerados_value").val());
    },
    methods: {
        edit: function(id) {
            $("#voucher" + id).niftyOverlay();
            $("#voucher" + id).niftyOverlay('show');
            this.$http.get('/tesoreria/vouchers/' + id).then(function(response) {
                $("#voucher" + id).niftyOverlay('hide');
                this.voucher = response.data;
                $("#modal_edit").modal('show');
            });
        }
    }
});
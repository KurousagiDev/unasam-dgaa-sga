new Vue({
    el: '#app',
    data: {
        validados: 0,
        revisados: 0,
        busqueda: '',
    },
    created: function(){
        $("#tesoreria_vouchers_index").addClass('active-link');
        this.revisados = $("#revisados_value").val();
        this.validados = $("#validos_value").val();
        this.busqueda = $("#busqueda").val();
    }
});
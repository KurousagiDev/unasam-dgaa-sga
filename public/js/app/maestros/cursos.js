new Vue({
    el: '#app',
    data: {
        escuelas: [],
        escuela: 0
    },
    ready: function () {
        var escuelas = $("#escuelas");
        this.escuelas = JSON.parse(escuelas.val());
        escuelas.remove();
    },
    methods: {
        seleccionarCurricula: function (curricula) {
            curricula.seleccionado = !curricula.seleccionado;
        }
    }
});
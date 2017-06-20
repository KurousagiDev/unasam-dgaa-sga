new Vue({
    el: '#app',
    data: {
        password: '',
        password_confirmation: '',
        currentPassword: '',
    },
    ready: function () {
    },
    computed: {
        validPassword: function () {
            return (this.password == this.password_confirmation && this.password != '');
        },
        validLength: function () {
            return this.password.length >= 4;
        },
        valid: function () {
            return this.validPassword && this.validLength
        }
    },
    methods: {
        submit: function () {
            return true;
        },
        reset: function () {
            
        },
        error: function () {

        }
    }

});
new Vue({
    el: '#app_datos',
    data: {
        trabajador: {}
    },
    ready: function () {
        var trabajador = $("#trabajador");
        this.trabajador = JSON.parse(trabajador.val());
        trabajador.remove();

        $('#FechaNacimiento').datepicker();
    },
    computed: {},
    methods: {
        submit: function () {

        }
    }

});
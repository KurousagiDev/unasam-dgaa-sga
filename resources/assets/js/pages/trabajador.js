new Vue({
    el: '#app',
    data: {
        password: '',
        password_confirmation: '',
        currentPassword: ''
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

        }
    }

});
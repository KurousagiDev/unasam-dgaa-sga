new Vue({
    el: '#ficha_index',
    ready: function () {
        $.niftyNav('collapse');
    },
    data: {},
    methods: {
        aprobar: function (ficha) {
            this.$http.patch('ficha/' + ficha, {
                estado: 'Aprobado'
            }).then(function () {
                this.notify('success', 'Completado', 'La ficha fue aprobada.');
                $("#ficha" + ficha).attr('class', 'success');
            }).catch(function (response) {
                this.notify('danger', 'Error', response.data.message);
            });
        },
        denegar: function (ficha) {
            this.$http.patch('ficha/' + ficha, {
                estado: 'Denegado'
            }).then(function () {
                this.notify('success', 'Completado', 'La ficha fue denegada.');
                $("#ficha" + ficha).attr('class', 'danger');
            }).catch(function (response) {
                this.notify('danger', 'Error', response.data.message);
            });
        }
    }
});
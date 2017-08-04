new Vue({
    el: "#app",
    data: {
        semestres: [],
        semestre: ''
    },
    created: function () {
        $('#alumno_reportes').attr('class', 'active');
        $('#app').niftyOverlay();
        $('#app').niftyOverlay('show');
        this.$http.get('/api/semestres').then(function (response) {
            this.semestres = response.data.semestres;
            this.semestre = response.data.semestre_activo;
            $('#app').niftyOverlay('hide');
        }).catch(function (response) {
            $('#app').niftyOverlay('hide');
        });
    }
});

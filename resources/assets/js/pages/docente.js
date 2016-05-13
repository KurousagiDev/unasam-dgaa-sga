import grados from '../components/docente/grados_titulos.vue';
new Vue({
    el: '#app',
    ready: function () {
        $('#docente_fechanacimiento').datepicker();
        $('#informacion_fecha_ingreso').datepicker();
        $('#informacion_fecha_resolucion').datepicker();
    },
    data: {
        docente: {
            fecha_nacimiento: '',
            celular: '',
            telefono: '',
            dedicacion: 'Tiempo completo',
            categoria: 'Auxiliar',
            nacionalidad: '',
            email: '',
            dni: '',
            nombres: '',
            apellido_materno: '',
            apellido_paterno: '',
            titulo_profesional: '',
            bachiller: '',
            fecha_ingreso_unasam: '',
            num_resolucion_ingreso: '',
            docencia_postgrado_maestria: false,
            docencia_postgrado_doctorado: false,
            docencia_pregrado: false,
            fecha_resolucion_ingreso: ''
        },
        grados: [],
        nivel: ''
    },
    components: {grados},
    methods: {
        reset: function () {
            window.location = "/docente";
        },
        submit: function () {
        },
        error: function () {
        }
    }
});
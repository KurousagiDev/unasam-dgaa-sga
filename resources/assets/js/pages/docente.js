import grados from '../components/docente/grados_titulos.vue';
new Vue({
    el: '#app',
    ready: function () {
        $('#docente_fechanacimiento').datepicker();
        $('#informacion_fecha_ingreso').datepicker();
        $('#informacion_fecha_resolucion').datepicker();
        $('.fecha-picker').datepicker();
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
            fecha_resolucion_ingreso: '',
            tiene_cargo_administrativo: false,
            tiene_proyecto: false
        },
        grados: [],
        idiomas: [],
        experienciasDocente: [],
        experienciasNoDocente: [],
        afiliaciones: [],
        honores: [],
        responsabilidadesSociales: [],
        publicaciones: [],
        desarrollosProfesionales: [],
        nivel: ''
    },
    components: {grados},
    methods: {
        guardarFicha: function () {
            this.$http.post('../docente', this.$data).then(function () {
                swal('Completado', 'Guardado', 'success');
            });
        },
        addIdioma: function () {
            this.idiomas.push({});
        },
        addExperienciaDocente: function () {
            this.experienciasDocente.push({});
        },
        addExperienciaNoDocente: function () {
            this.experienciasNoDocente.push({});
        },
        addAfiliacion: function () {
            this.afiliaciones.push({});
        },
        addHonor: function () {
            this.honores.push({});
        },
        addResponsabilidadSocial: function () {
            this.responsabilidadesSociales.push({});
        },
        addPublicacion: function () {
            this.publicaciones.push({});
        },
        addDesarrolloProfesional: function () {
            this.desarrollosProfesionales.push({});
        },
        reset: function () {
            window.location = "./";
        },
        submit: function () {
        },
        error: function () {
        }
    }
});

new Vue({
    el: '#edit',
    ready: function () {
        $('#docente_fechanacimiento').datepicker();
       $('#informacion_fecha_ingreso').datepicker();
        $('#informacion_fecha_resolucion').datepicker();
        $('.fecha-picker').datepicker();
        this.docente = JSON.parse($('#docente').val());
        this.grados = JSON.parse($('#grados').val());
        this.idiomas = JSON.parse($('#idiomas').val());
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
            fecha_resolucion_ingreso: '',
            tiene_cargo_administrativo: false,
            tiene_proyecto: false
        },
        grados: [],
        idiomas: [],
        experienciasDocente: [],
        experienciasNoDocente: [],
        afiliaciones: [],
        honores: [],
        responsabilidadesSociales: [],
        publicaciones: [],
        desarrollosProfesionales: [],
        nivel: ''
    },
    components: {grados},
    methods: {
        guardarFicha: function () {
            this.$http.patch('.', this.$data).then(function () {
                swal('Completado', 'Guardado', 'success');
            });
        },
        addIdioma: function () {
            this.idiomas.push({});
        },
        addExperienciaDocente: function () {
            this.experienciasDocente.push({});
        },
        addExperienciaNoDocente: function () {
            this.experienciasNoDocente.push({});
        },
        addAfiliacion: function () {
            this.afiliaciones.push({});
        },
        addHonor: function () {
            this.honores.push({});
        },
        addResponsabilidadSocial: function () {
            this.responsabilidadesSociales.push({});
        },
        addPublicacion: function () {
            this.publicaciones.push({});
        },
        addDesarrolloProfesional: function () {
            this.desarrollosProfesionales.push({});
        },
        reset: function () {
            window.location = "./";
        },
        submit: function () {
        },
        error: function () {
        }
    }
});
new Vue({
    el: '#copy',
    ready: function () {
        $('#docente_fechanacimiento').datepicker();
        $('#informacion_fecha_ingreso').datepicker();
        $('#informacion_fecha_resolucion').datepicker();
        $('.fecha-picker').datepicker();
        this.docente = JSON.parse($('#docente').val());
        this.grados = JSON.parse($('#grados').val());
        this.idiomas = JSON.parse($('#idiomas').val());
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
            fecha_resolucion_ingreso: '',
            tiene_cargo_administrativo: false,
            tiene_proyecto: false
        },
        grados: [],
        idiomas: [],
        experienciasDocente: [],
        experienciasNoDocente: [],
        afiliaciones: [],
        honores: [],
        responsabilidadesSociales: [],
        publicaciones: [],
        desarrollosProfesionales: [],
        nivel: ''
    },
    components: {grados},
    methods: {
        guardarFicha: function () {
            this.$http.post($("#ruta_store").val(), this.$data).then(function () {
                swal('Completado', 'Guardado', 'success');
            });
        },
        addIdioma: function () {
            this.idiomas.push({});
        },
        addExperienciaDocente: function () {
            this.experienciasDocente.push({});
        },
        addExperienciaNoDocente: function () {
            this.experienciasNoDocente.push({});
        },
        addAfiliacion: function () {
            this.afiliaciones.push({});
        },
        addHonor: function () {
            this.honores.push({});
        },
        addResponsabilidadSocial: function () {
            this.responsabilidadesSociales.push({});
        },
        addPublicacion: function () {
            this.publicaciones.push({});
        },
        addDesarrolloProfesional: function () {
            this.desarrollosProfesionales.push({});
        },
        reset: function () {
            window.location = "./";
        },
        submit: function () {
        },
        error: function () {
        }
    }
});
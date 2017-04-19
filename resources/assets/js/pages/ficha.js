$('#ficha-wizard').bootstrapWizard({
    tabClass: 'wz-steps',
    nextSelector: '.next',
    previousSelector: '.previous',
    onTabClick: function (tab, navigation, index) {
        return false;
    },
    onInit: function () {
        $('#ficha-wizard').find('.finish').hide().prop('disabled', true);
    },
    onTabShow: function (tab, navigation, index) {
        var $total = navigation.find('li').length;
        var $current = index + 1;
        var $percent = (index / $total) * 100;
        var margin = (100 / $total) / 2;
        $('#ficha-wizard').find('.progress-bar').css({width: $percent + '%', 'margin': 0 + 'px ' + margin + '%'});

        navigation.find('li:eq(' + index + ') a').trigger('focus');


        // If it's the last tab then hide the last button and show the finish instead
        if ($current >= $total) {
            $('#ficha-wizard').find('.next').hide();
            $('#ficha-wizard').find('.finish').show();
            $('#ficha-wizard').find('.finish').prop('disabled', false);
        } else {
            $('#ficha-wizard').find('.next').show();
            $('#ficha-wizard').find('.finish').hide().prop('disabled', true);
        }
    },
    onNext: function () {
        /* isValid = null;
         $('#ficha-wizard-form').bootstrapValidator('validate');
         if(isValid === false)return false;*/
    }
});

import familiares from '../components/composicionFamiliar.vue';
import ingresofamiliar from '../components/ingresoFamiliar.vue';
import saludfamiliar from '../components/saludFamiliar.vue';

new Vue({
    el: '#ficha',
    components: {familiares, saludfamiliar, ingresofamiliar},
    ready: function () {
        $.niftyNav('collapse');
        this.datepicker('#fecha_ingreso_comedor');
        this.datepicker('#fecha_ingreso_universidad');
        this.datepicker('#fecha_nacimiento');
    },
    data: {
        situacion_orfandad: 4,
        alumno: {
            Dni: '',
            Varon: '',
            FechaNacimiento: '',
            Email: ''
        },
        datos_socioeconomicos: {
            departamento_id: 2,
            distrito_id: 19,
            colegio_procedencia: '',
            egreso_secundaria: '',
            ubicacion_colegio: '',
            fecha_ingreso_universidad: '',
            modalidad_id: 1,
            fecha_ingreso_comedor: '',
            estado_civil: 'Soltero',
            otros_estudios: '',
            observacion: '',
            problemas_hogar: '',
            hermanos_dependientes: 0,
            hermanos_independientes: 0,
            hermanos_unasam: 0,
            observaciones_familia: '',
            domicilio_origen: '',
            referencia_origen: '',
            telefono_origen: '',
            domicilio_huaraz: '',
            referencia_huaraz: '',
            telefono_huaraz: '',
            domicilio_padres: '',
            referencia_padres: '',
            telefono_padres: '',
            lugar_nacimiento_caserio: ''
        },
        familiares_directos: [{
            nombre_completo: '',
            parentesco: '',
            lugar_nacimiento: '',
            edad: '',
            estado_civil: 'Soltero',
            grado_instruccion: 'Secundaria',
            ocupacion: '',
            centro_trabajo: '',
            ingresos: '',
            tipo: 1
        }],
        familiares_estudiante: [{
            nombre_completo: '',
            parentesco: '',
            lugar_nacimiento: '',
            edad: '',
            estado_civil: 'Soltero',
            grado_instruccion: 'Secundaria',
            ocupacion: '',
            centro_trabajo: '',
            ingresos: '',
            tipo: 2
        }],
        situacion_economica: {
            dependencia_economica: [{
                parentesco: 'Padre',
                ocupacion: '',
                ingreso: ''
            }, {
                parentesco: 'Madre',
                ocupacion: '',
                ingreso: ''
            }],
            observaciones: '',
            trabajo_estable: 1,
            trabajo_eventual: 0,
            trabajo: '',
            lugar_trabajo: '',
            ingreso: 0,
            observacion_trabajo: '',
            lugar_alimentos: '',
            pension: 0,
            gasto_alquiler: 0,
            gasto_alimentacion: 0,
            gasto_agua_luz: 0,
            gasto_pasajes: 0,
            gasto_estudio: 0,
            gasto_otro: 0
        },
        situacion_vivienda: {
            tipo_vivienda_familiar: '',
            tenencia: '',
            material: '',
            ubicacion: '',
            ubicacion_ref: '',
            piezas_dormitorio: 0,
            piezas_sala: 0,
            piezas_comedor: 0,
            piezas_bano: 0,
            piezas_cocina: 0,
            pisos: 1,
            habitantes: 1,
            agua: '',
            desague: '',
            alumbrado: '',
            forma_ocupacion: '',
            tipo_vivienda_estudiante: '',
            observaciones: '',
            piezas_otros: ''
        },
        situacion_salud: {
            enfermedades: '',
            accidentes: '',
            observaciones: '',
            salud_familiar: [{
                enfermedad: '',
                parentesco: 'Padre',
                lugar_atencion: '',
                gastos_tratamiento: ''
            }]
        },
        ficha: {}
    },
    methods: {
        datepicker: function (field) {
            $(field).datepicker({
                language: "es"
            });
        },
        reset: function () {
            window.location = "/";
        },
        submit: function () {
            this.$http.post($("#ficha-wizard-form").attr('action'), this.$data)
                .then(function () {
                    swal('Correcto', 'Ficha guardada', 'success');
                })
                .catch(
                    function (response) {
                        for (var firsterror in response.data) break;
                        swal('Error', response.data[firsterror], 'error');
                    }
                );
        },
        error: function () {

        }
    },
    computed: {
        tieneTrabajo: function () {
            return this.situacion_economica.trabajo_eventual == 0 && this.situacion_economica.trabajo_estable == 0;
        }

    }
});
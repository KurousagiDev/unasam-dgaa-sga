<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class StoreFichaRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'alumno.Dni' => 'size:8|required',
            'alumno.Varon' => 'in:0,1|required',
            'alumno.FechaNacimiento' => 'required',
            'alumno.Email' => 'required',
            'situacion_orfandad' => 'required',
            'datos_socioeconomicos.colegio_procedencia' => 'required',
            'datos_socioeconomicos.egreso_secundaria' => 'required',
            'datos_socioeconomicos.ubicacion_colegio' => 'required',
            'datos_socioeconomicos.fecha_ingreso_universidad' => 'required',
            'datos_socioeconomicos.modalidad_id' => 'required',
            'datos_socioeconomicos.estado_civil' => 'required',
            'datos_socioeconomicos.hermanos_dependientes' => 'required|integer',
            'datos_socioeconomicos.hermanos_independientes' => 'required|integer',
            'datos_socioeconomicos.hermanos_unasam' => 'required|integer',
            'datos_socioeconomicos.domicilio_origen' => 'required',
            'datos_socioeconomicos.referencia_origen' => 'required',
            'datos_socioeconomicos.telefono_origen' => 'required',
            'datos_socioeconomicos.distrito_id' => 'required',
            'datos_socioeconomicos.departamento_id' => 'required',
            'familiares_directos.*.nombre_completo' => 'required',
            'familiares_directos.*.parentesco' => 'required',
            'familiares_directos.*.lugar_nacimiento' => 'required',
            'familiares_directos.*.estado_civil' => 'required',
            'familiares_directos.*.grado_instruccion' => 'required',
            'familiares_directos.*.ocupacion' => 'required',
            'familiares_directos.*.centro_trabajo' => 'required',
            'familiares_directos.*.ingresos' => 'required|numeric',
            'familiares_estudiante.*.nombre_completo' => 'required',
            'familiares_estudiante.*.parentesco' => 'required',
            'familiares_estudiante.*.lugar_nacimiento' => 'required',
            'familiares_estudiante.*.estado_civil' => 'required',
            'familiares_estudiante.*.grado_instruccion' => 'required',
            'familiares_estudiante.*.ocupacion' => 'required',
            'familiares_estudiante.*.centro_trabajo' => 'required',
            'familiares_estudiante.*.ingresos' => 'required|numeric',
            'situacion_economica.dependencia_economica.*.parentesco' => 'required',
            'situacion_economica.dependencia_economica.*.ocupacion' => 'required',
            'situacion_economica.dependencia_economica.*.ingreso' => 'required'
        ];
    }

    /**
     * Persist the form.
     */
    public function persist()
    {
        var_dump($this->all());
    }
}

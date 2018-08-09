<?php

namespace App\Http\Requests;

use App\Alumno;
use App\Http\Requests\Request;
use App\Rendimiento;

class EncuestaRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $alumno = $this->route('alumno');
        if (is_string($alumno)) {
            $alumno = Alumno::findOrFail($alumno);
        }
        if (guard() == 'admin') {
            return user()->escuelas->contains('id', intval($alumno->Escuela));
        }
        if (guard() == 'alumno') {
            return user()->getId() == $alumno->getId();
        }

        if ($this->request->has('curso')) {
            $rendimiento = Rendimiento::findOrFail($this->request->get('curso'));
            if (!$rendimiento->Encuesta) {
                return $rendimiento->Alumno == $alumno->alumno;
            }
            return false;
        }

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
            //
        ];
    }
}

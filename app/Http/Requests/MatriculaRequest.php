<?php

namespace App\Http\Requests;

use App\Alumno;
use App\Http\Requests\Request;

class MatriculaRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {

        if (user()->administrador()) {
            return true;
        }
        $alumno = $this->route('alumno');

        if (!isset($alumno)) {
            return true;
        }

        if (is_string($alumno)) {
            $alumno = Alumno::findOrFail($alumno);
        }

        if (guard() == 'admin') {
            return user()->escuelas->contains('id', intval($alumno->Escuela));
        }
        if (guard() == 'alumno') {
            return user()->getId() == $alumno->getId();
        }

        return false;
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

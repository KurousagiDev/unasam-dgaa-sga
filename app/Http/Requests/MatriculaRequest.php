<?php

namespace App\Http\Requests;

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
        //JIC
        /*
        if (!in_array($alumno->escuela->facultad->id, [1,6,5])) {
            return false;
        }
        */
        if (guard() == 'admin') {
            return user()->escuelas->contains('id', intval($alumno->Escuela));
        }
        if (!in_array($alumno->escuela->facultad->id, [2,11])) {
            return false;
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

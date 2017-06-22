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

        if (guard() == 'admin') {
            return user()->escuelas->contains('id', intval($alumno->Escuela));
        }
        if (guard() == 'alumno') {
            dd(user()->getId() . ' - ' . $alumno->getId());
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

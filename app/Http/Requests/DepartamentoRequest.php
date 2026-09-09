<?php

namespace App\Http\Requests;

use App\DepartamentoAcademico;
use App\Http\Requests\Request;

class DepartamentoRequest extends Request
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

        $departamento = $this->route('departamento');
        if (is_string($departamento)) {
            $departamento = DepartamentoAcademico::findOrFail($departamento);
        }
        if (user()->departamentos->contains('id', $departamento->id)) {
            return true;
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

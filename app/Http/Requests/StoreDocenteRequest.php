<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class StoreDocenteRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $docente = $this->route('docente');
        if (is_null($docente)) {
            return true;
        }
        if (guard() == 'docente') {
            return trim(user()->Trabajador) == trim($docente->trabajador);
        }
        if (guard() == 'admin') {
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

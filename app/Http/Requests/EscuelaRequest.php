<?php

namespace App\Http\Requests;

use App\Escuela;
use App\Http\Requests\Request;

class EscuelaRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if (user()->administrador() || user()->esDirectorEscuela()) {
            return true;
        }



        $escuela = $this->route('escuela');
        if (is_null($escuela)) {
            return true;
        }
        if (is_string($escuela)) {
            $escuela = Escuela::findOrFail($escuela);
        }

        if (guard() == 'admin') {
            return user()->escuelas->contains('id', $escuela->id);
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

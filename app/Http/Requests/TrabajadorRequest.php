<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;
use App\Trabajador;

class TrabajadorRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {

        if (guard() == 'alumno') {
            abort(403);
        }

        if (user()->administrador() || user()->esDirectorEscuela()) {
            return true;
        }


        $trabajador = $this->route('trabajador');
        if (is_null($trabajador)) {
            return true;
        }
        if (is_string($trabajador)) {
            $trabajador = Trabajador::findOrFail($trabajador);
        }
        if (guard() == 'admin') {
            return user()->departamentos->contains('id', $trabajador->DepartamentoAcademico);
        }

        return $trabajador->Trabajador == user()->Trabajador;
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

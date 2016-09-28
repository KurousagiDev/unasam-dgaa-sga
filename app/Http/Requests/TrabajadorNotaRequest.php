<?php

namespace App\Http\Requests;

use App\CursoProgramado;
use App\Http\Requests\Request;

class TrabajadorNotaRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {

        if (guard() == 'alumno') {
            return false;
        }
        if (user()->administrador()) {
            return true;
        }
        $curso = CursoProgramado::findOrFail($this->route('nota'));
        $trabajador = $this->route('trabajador');
        //dd($curso);
        if ($curso->TrabajadorTeoria != $trabajador->Trabajador) {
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

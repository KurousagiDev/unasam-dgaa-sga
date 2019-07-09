<?php

namespace App\Http\Requests\Alumno;

use App\Alumno;
use App\Http\Requests\Request;

class AlumnoRequest extends Request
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

        if (user()->can('manage', [$alumno, guard()])) {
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

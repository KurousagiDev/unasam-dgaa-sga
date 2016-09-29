<?php

namespace App\Http\Controllers;

use App\Escuela;
use Illuminate\Http\Request;

use App\Http\Requests;

class EscuelaAlumnoController extends Controller
{


    public function passwordIndex(Escuela $escuela)
    {

        return view('pages.escuela.alumno.password.index');
    }
}

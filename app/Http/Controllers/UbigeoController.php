<?php

namespace App\Http\Controllers;

use App\Departamento;
use App\Provincia;
use Illuminate\Http\Request;

use App\Http\Requests;

class UbigeoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin,alumno');
    }

    public function departamento()
    {
        return Departamento::all();
    }

    public function provincia(Departamento $departamento)
    {
        return $departamento->provincias;
    }

    public function distrito (Provincia $provincia)
    {
        return $provincia->distritos;
    }
}

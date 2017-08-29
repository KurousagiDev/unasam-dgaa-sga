<?php

namespace App\Http\Controllers\Api\Resolucion;

use Illuminate\Http\Request;

use App\Http\Requests;

class ResolucionController extends Controller
{
    public function index()
    {
        return view('pages.resolucion.index');
    }
}

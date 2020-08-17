<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AdaptacionNoPresencialController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index(Escuela $escuela, Request $request)
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $curricula = $escuela->curriculas()->where('Vigente', 1)->firstOrFail();
        $curriculas = $escuela->curriculas()->orderBy('Vigente', 'desc')->orderBy('Curricula')->get();
        $this->authorizeForUser(user(), 'manage', $escuela);
        return view('app.escuela.adaptacion_no_presencial.index', compact('escuela', 'curricula', 'escuelas', 'curriculas'));
    }

}

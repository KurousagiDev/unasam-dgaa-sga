<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Semestre;
class PagesController extends Controller
{
    /**
     * Página pública de comunicado (sin login) con acceso al formulario de ingreso.
     */
    public function comunicado(\Illuminate\Http\Request $request)
    {
        if ($request->cookie('laravel_device_new')) {
            return view('pages.comunicado');
        }
        return response(view('pages.comunicado'))
            ->withCookie(cookie()->forever('laravel_device_new', \Faker\Provider\Uuid::uuid()));
    }

    public function reportes()
    {
        $semestres = Semestre::orderBy('Semestre', 'desc')->get();
        return view('landing.reportes', compact('semestres'));
    }
}

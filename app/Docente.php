<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{

    protected $guarded = [
        'id', 'created_at', 'updated_at', 'grados'
    ];

    protected $casts = [
        'docencia_pregrado' => 'boolean',
        'docencia_postgrado_maestria' => 'boolean',
        'tiene_proyecto' => 'boolean',
        'tiene_cargo_administrativo' => 'boolean',
        'docencia_postgrado_doctorado' => 'boolean'
    ];

    /**
     * Formatea fechas para su ingreso a la BD
     */
  

    public function titulos()
    {
        return $this->hasMany(\App\Titulo::class);
    }
    public function idiomas()
    {
        return $this->hasMany(\App\DocenteIdioma::class);
    }

    public function grados()
    {
        return $this->hasMany(\App\Titulo::class);
    }

    public function experienciasDocente()
    {
        return $this->hasMany(\App\DocenteExperienciaDocente::class);
    }

    public function experienciasNoDocente()
    {
        return $this->hasMany(\App\DocenteExperienciaNoDocente::class);
    }

    public function afiliaciones()
    {
        return $this->hasMany(\App\DocenteAfiliacion::class);
    }

    public function honores()
    {
        return $this->hasMany(\App\DocenteHonor::class);
    }

    public function responsabilidadesSociales()
    {
        return $this->hasMany(\App\DocenteResponsabilidadSocial::class);
    }

    public function publicaciones()
    {
        return $this->hasMany(\App\DocentePublicacion::class);
    }

    public function desarrollosProfesionales()
    {
        return $this->hasMany(\App\DocenteDesarrolloProfesional::class);
    }

    public function departamento()
    {
        return $this->belongsTo(\App\DepartamentoAcademico::class, 'departamento_academico', 'id');
    }

    public function scopeTieneficha($query, $trabajador)
    {
        return $query->where('trabajador', $trabajador->Trabajador)->where('semestre', config('settings')->semestre);
    }

    public function nombre_completo()
    {
        return $this->apellido_paterno . ' ' . $this->apellido_materno . ' ' . $this->nombres;
    }

}

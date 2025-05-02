<?php

namespace ComunidadesCampesinas\Models;

use App\Alumno;
use Illuminate\Database\Eloquent\Model;


class ComunidadCampesina extends Model
{
   protected $table = 'sga.comunidades_campesinas';
   protected $connection = 'sqlsrv';
   protected $fillable = ['nombre', 'distrito', 'provincia', 'region', 'codigo_inei', 'activo'];


   public function estudianteComunidad()
   {
      return $this->hasMany(EstudianteComunidad::class);
   }

   public function alumnos()
   {
      return $this->hasManyThrough(Alumno::class, EstudianteComunidad::class);
   }
}

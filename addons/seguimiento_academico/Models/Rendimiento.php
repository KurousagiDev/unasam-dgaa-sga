<?php

namespace SeguimientoAcademico\Models;

use Illuminate\Database\Eloquent\Model;

class Rendimiento extends Model
{
   protected $connection = 'sqlsrv';
   protected $table = 'Rendimiento';

   public function estudiante()
   {
      return $this->belongsTo(Estudiante::class, 'Alumno', 'Alumno');
   }
}

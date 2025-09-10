<?php

namespace SeguimientoAcademico\Models;

use Illuminate\Database\Eloquent\Model;

class Escuela extends Model
{
   protected $connection = 'sqlsrv';
   protected $table = 'Escuela';
   protected $primaryKey = 'Escuela';

   public function estudiantes()
   {
      return $this->hasMany(Estudiante::class, 'Escuela', 'Escuela');
   }
}

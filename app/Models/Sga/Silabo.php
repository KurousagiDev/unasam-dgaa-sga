<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Silabo extends Model
{
    protected $table = 'sga.silabos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'CursoProgramado', 'investigacion', 'responsabilidad', 'consejeria', 'duracion_id', 'sumilla_id'
    ];

    protected $hidden=[
        'created_at','updated_at'
    ];

    public function sumilla(){
        return $this->belongsTo(Sumilla::class);
    }

    public function unidades(){
        return $this->hasMany(Unidad::class);
    }

    public function bibliografias(){
        return $this->hasMany(Bibliografia::class);
    }

    public function libros(){
        return $this->hasMany(Bibliografia::class)->where('tipoReferencia','libro');
    }
    public function paginas(){
        return $this->hasMany(Bibliografia::class)->where('tipoReferencia','paginaweb');
    }

}

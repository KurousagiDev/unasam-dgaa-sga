<?php

namespace App\Models\Calidad;

use App\Traits\AsignaVariables;
use DB;
use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    use AsignaVariables;
    protected $connection = 'sqlsrv';
    protected $table = 'calidad.indicadores';

    protected $fillable = [
        'minimo', 'satisfactorio', 'sobresaliente', 'objetivo'
    ];
    protected $casts = [
        'calculable' => 'boolean'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function variables ()
    {
        return $this->hasMany(Variable::class);
    }
    public function periodos ()
    {
        return $this->hasMany(Periodo::class);
    }

    public function obtenerValores ($escuela = null)
    {
        if(is_null($escuela)){
            $escuela = user()->escuelas()->first();
        }

        $v = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('EXEC calidad.kw_indicador_valores ?,?', [$this->id, $escuela->id]));
        $valores = collect();
        foreach ($this->periodos as $periodo) {
            foreach ($this->variables as $variable) {
                $valor_encontrado = $v->whereLoose('periodo_id', $periodo->id)->whereLoose('variable_id', $variable->id)->first();
                $valores[$periodo->id.'-'.$variable->id] = [
                    'periodo_id' => $periodo->id,
                    'variable_id' => $variable->id,
                    'escuela_id' => $escuela->id,
                    'numerador' => $variable->numerador,
                    'valor' => $valor_encontrado?$valor_encontrado->valor:'',
                ];
            }
        }
        return $valores;
    }
}

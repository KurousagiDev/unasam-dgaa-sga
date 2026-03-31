<?php

namespace Tesoreria\Models;

use Illuminate\Database\Eloquent\Model;

class PagaloPe extends Model
{
    protected $table = 'pagalo_pagos_consolidados';

    protected $connection = 'tesoreria';

    public $timestamps = false;

    protected $fillable = [
        'pagalo_importacion_id',
        'persona_id',
        'numero_linea',
        'estado',
        'accion',
        'codigo_recibo',
        'codigo_oper',
        'tipo_doc',
        'numero_doc',
        'cod_juzgado',
        'cantidad_doc',
        'importe_centimos',
        'importe_soles',
        'fecha',
        'numero_secuencia',
        'hora',
        'digito_chequeo',
        'codigo_oficina',
        'codigo_cajero',
        'filler',
        'fecha_hora',
        'detalle_created_at',
        'detalle_updated_at',
        'importacion_archivo_nombre',
        'importacion_estado',
        'importacion_created_at',
        'importacion_user_id',
        'persona_nombre_completo',
        'persona_numero_documento',
        'persona_codigo',
        'concepto_id',
        'concepto_id_operacion',
        'concepto_name',
        'concepto_id_txn',
    ];

    protected $casts = [
        'pagalo_importacion_id' => 'integer',
        'persona_id' => 'integer',
        'numero_linea' => 'integer',
        'tipo_doc' => 'integer',
        'digito_chequeo' => 'integer',
        'importacion_user_id' => 'integer',
        'concepto_id' => 'integer',
        'importe_soles' => 'float',
        'fecha_hora' => 'datetime',
        'detalle_created_at' => 'datetime',
        'detalle_updated_at' => 'datetime',
        'importacion_created_at' => 'datetime',
    ];
}

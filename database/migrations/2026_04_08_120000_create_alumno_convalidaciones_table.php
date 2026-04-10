<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAlumnoConvalidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $sql = <<<'SQL'
IF NOT EXISTS (SELECT * FROM sys.tables t
               INNER JOIN sys.schemas s ON t.schema_id = s.schema_id
               WHERE s.name = 'sga' AND t.name = 'alumno_convalidaciones')
BEGIN
    CREATE TABLE sga.alumno_convalidaciones (
        id BIGINT IDENTITY(1,1) PRIMARY KEY,
        alumno VARCHAR(20) NOT NULL,
        semestre VARCHAR(10) NOT NULL,
        tipo_equivalencia CHAR(1) NOT NULL,
        escuela_hasta VARCHAR(10) NOT NULL,
        curricula_hasta VARCHAR(10) NOT NULL,
        curso_hasta VARCHAR(20) NOT NULL,
        escuela_desde_1 VARCHAR(10) NULL,
        curricula_desde_1 VARCHAR(10) NULL,
        curso_desde_1 VARCHAR(20) NULL,
        escuela_desde_2 VARCHAR(10) NULL,
        curricula_desde_2 VARCHAR(10) NULL,
        curso_desde_2 VARCHAR(20) NULL,
        resolucion VARCHAR(100) NOT NULL,
        tipo_resolucion VARCHAR(50) NOT NULL,
        observaciones VARCHAR(500) NULL,
        usuario_registro VARCHAR(50) NOT NULL,
        estacion_registro VARCHAR(100) NOT NULL,
        fecha_registro DATETIME2 NOT NULL DEFAULT SYSDATETIME(),
        rendimiento_id INT NULL,
        created_at DATETIME2 NULL,
        updated_at DATETIME2 NULL,
        CONSTRAINT CK_alumno_convalidaciones_tipo_equivalencia
            CHECK (tipo_equivalencia IN ('I', 'X'))
    );

    CREATE UNIQUE INDEX UQ_alumno_convalidaciones_unica
        ON sga.alumno_convalidaciones (
            alumno,
            semestre,
            tipo_equivalencia,
            escuela_hasta,
            curricula_hasta,
            curso_hasta,
            ISNULL(escuela_desde_1, ''),
            ISNULL(curricula_desde_1, ''),
            ISNULL(curso_desde_1, ''),
            ISNULL(escuela_desde_2, ''),
            ISNULL(curricula_desde_2, ''),
            ISNULL(curso_desde_2, ''),
            resolucion
        );
END
SQL;

        DB::connection('sqlsrv')->statement($sql);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $sql = "IF EXISTS (SELECT * FROM sys.tables t INNER JOIN sys.schemas s ON t.schema_id = s.schema_id WHERE s.name = 'sga' AND t.name = 'alumno_convalidaciones') DROP TABLE sga.alumno_convalidaciones";
        DB::connection('sqlsrv')->statement($sql);
    }
}

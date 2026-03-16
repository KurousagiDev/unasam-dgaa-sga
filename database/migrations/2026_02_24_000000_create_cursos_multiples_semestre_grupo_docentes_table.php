<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCursosMultiplesSemestreGrupoDocentesTable extends Migration
{
    /**
     * Run the migrations.
     * Tabla pivot: varios docentes por grupo (sin docente principal).
     *
     * @return void
     */
    public function up()
    {
        $sql = <<<'SQL'
IF NOT EXISTS (SELECT * FROM sys.tables t
               INNER JOIN sys.schemas s ON t.schema_id = s.schema_id
               WHERE s.name = 'sga' AND t.name = 'cursos_multiples_semestre_grupo_docentes')
BEGIN
    CREATE TABLE sga.cursos_multiples_semestre_grupo_docentes (
        id BIGINT IDENTITY(1,1) PRIMARY KEY,
        cursos_multiples_semestre_grupo_id BIGINT NOT NULL,
        docente_id INT NOT NULL,
        created_at DATETIME2 NULL,
        updated_at DATETIME2 NULL,
        CONSTRAINT FK_cmsgd_cmsg
            FOREIGN KEY (cursos_multiples_semestre_grupo_id)
            REFERENCES sga.cursos_multiples_semestre_grupos(id),
        CONSTRAINT UQ_cmsgd UNIQUE (cursos_multiples_semestre_grupo_id, docente_id)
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
        $sql = "IF EXISTS (SELECT * FROM sys.tables t INNER JOIN sys.schemas s ON t.schema_id = s.schema_id WHERE s.name = 'sga' AND t.name = 'cursos_multiples_semestre_grupo_docentes') DROP TABLE sga.cursos_multiples_semestre_grupo_docentes";
        DB::connection('sqlsrv')->statement($sql);
    }
}

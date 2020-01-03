CREATE TABLE [plan_curricular].[estudio_demanda] (
  [id] int IDENTITY NOT NULL,
  [plan_estudios_id] int NOT NULL,
  [demanda_ocupacional] varchar(255) NULL,
  [oferta_formativa] varchar(255) NULL,
  [balance] varchar(255) NULL,
  [demanda_social] varchar(255) NULL,
  [evaluacion_objetivos] varchar(255) NULL,
  [created_at] datetime NULL,
  [updated_at] datetime NULL,
  [deleted_at] datetime NULL,
  PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON),
  FOREIGN KEY ([plan_estudios_id]) REFERENCES [plan_curricular].[planes_estudios] ([id]) ON DELETE NO ACTION ON UPDATE NO ACTION
)

ALTER TABLE [plan_curricular].[planes_estudios] ADD [curricula] varchar(255) NULL
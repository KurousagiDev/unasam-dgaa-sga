CREATE TABLE sga.comunidades_campesinas (
    id INT IDENTITY(1,1) PRIMARY KEY,
    nombre NVARCHAR(255) NOT NULL,
    distrito NVARCHAR(100) NOT NULL,
    provincia NVARCHAR(100) NOT NULL,
    region NVARCHAR(100) NOT NULL,
    codigo_inei NVARCHAR(20),
    activo BIT DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);



CREATE TABLE sga.estudiante_comunidad (
    id INT IDENTITY(1,1) PRIMARY KEY,
    alumno_id INT NOT NULL,
    comunidad_id INT NOT NULL,
    cohorte VARCHAR(255) NOT NULL, -- asume año como número
    observaciones NVARCHAR(MAX),
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (comunidad_id) REFERENCES sga.comunidades_campesinas(id)
);

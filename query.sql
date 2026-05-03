CREATE TABLE IF NOT EXISTS mascotas (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    tipo ENUM('perro', 'gato') NOT NULL,
    genero ENUM('Macho', 'Hembra') NOT NULL,
    edad INT DEFAULT NULL,
    dueno VARCHAR(100) DEFAULT NULL,
    detalle VARCHAR(100) DEFAULT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
    
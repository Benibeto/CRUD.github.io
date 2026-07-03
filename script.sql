

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO usuarios (nombre, email, telefono) VALUES
('Juan Pérez', 'juan.perez@example.com', '5512345678'),
('María López', 'maria.lopez@example.com', '5587654321'),
('Carlos Sánchez', 'carlos.sanchez@example.com', '5511223344');


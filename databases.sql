CREATE DATABASE opiniones CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE opiniones;

CREATE TABLE usuarios (
    id_usu INT AUTO_INCREMENT PRIMARY KEY,
    usu VARCHAR(20) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    pass VARCHAR(255) NOT NULL,
    status TINYINT NOT NULL DEFAULT 1
);

/*Aqui la kge con los 2 usuarios porque se me paso agregarlos al principio, pero con esto se arregla ;)*/
INSERT IGNORE INTO usuarios (usu, correo, pass) VALUES
    ('JEAB', 'jeab@gmail.com', 'Jeab2026'),
    ('Fulanito', 'fulanito@gmail.com', 'Fulanito2026');

CREATE USER IF NOT EXISTS 'opiniones_app'@'localhost' IDENTIFIED BY 'cambia_esta_clave';
GRANT SELECT, INSERT ON opiniones.* TO 'opiniones_app'@'localhost';
FLUSH PRIVILEGES;

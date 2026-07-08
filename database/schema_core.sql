CREATE DATABASE IF NOT EXISTS kiosko_core CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kiosko_core;

-- Empresas (tenants)
CREATE TABLE empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Catálogo maestro de las apps disponibles en la plataforma
CREATE TABLE apps_catalogo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(60) NOT NULL UNIQUE,   -- ej: 'tienda', 'restaurante', 'discoteca'...
    nombre VARCHAR(120) NOT NULL,
    activa TINYINT(1) DEFAULT 1         -- permite despublicar una app sin borrarla
);

-- Qué apps ha contratado cada empresa
CREATE TABLE empresas_apps (
    empresa_id INT NOT NULL,
    app_id INT NOT NULL,
    PRIMARY KEY (empresa_id, app_id),
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (app_id) REFERENCES apps_catalogo(id) ON DELETE CASCADE
);

-- Kioskos (dispositivos físicos) de cada empresa
CREATE TABLE kioskos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    app_activa_id INT NULL,             -- qué app está sirviendo este kiosko ahora mismo
    token VARCHAR(64) NOT NULL UNIQUE,   -- token de activación del dispositivo
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (app_activa_id) REFERENCES apps_catalogo(id) ON DELETE SET NULL
);

-- Usuarios del panel de administración (3 roles, igual que ISIK)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('superadmin', 'empresa', 'local') NOT NULL,
    empresa_id INT NULL,                 -- NULL para superadmin
    kiosko_id INT NULL,                  -- solo relevante para rol 'local'
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE SET NULL,
    FOREIGN KEY (kiosko_id) REFERENCES kioskos(id) ON DELETE SET NULL
);

-- Datos de prueba
INSERT INTO apps_catalogo (slug, nombre) VALUES
    ('aventuras', 'Aventuras'),
    ('turnos', 'Turnos'),
    ('veterinaria', 'Veterinaria'),
    ('tienda', 'Tienda'),
    ('restaurante', 'Restaurante'),
    ('discoteca', 'Discoteca'),
    ('videollamada', 'Videollamada / Incidencias');

INSERT INTO empresas (nombre) VALUES ('Empresa Demo');

-- IMPORTANTE: genera tu propio hash real antes de insertar el usuario.
-- No copies hashes de ejemplo de internet/otras fuentes: cada hash de password_hash()
-- lleva una sal aleatoria distinta cada vez que se genera, así que solo tu propio hash,
-- generado en tu máquina, verificará correctamente tu contraseña.
--
-- Ejecuta esto una vez (en un script PHP suelto o con `php -a`):
--   php -r "echo password_hash('TU_CONTRASEÑA_AQUI', PASSWORD_DEFAULT), PHP_EOL;"
--
-- Copia el resultado (empieza por $2y$10$...) y pégalo aquí:
INSERT INTO usuarios (usuario, password_hash, rol, empresa_id) VALUES
    ('superadmin', 'PEGA_AQUI_TU_HASH_GENERADO', 'superadmin', NULL);

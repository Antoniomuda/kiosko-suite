CREATE DATABASE IF NOT EXISTS kiosko_tienda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kiosko_tienda;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    emoji VARCHAR(10) DEFAULT NULL,
    orden INT DEFAULT 0
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    disponible TINYINT(1) DEFAULT 1,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
);

-- Un pedido pertenece a un kiosko concreto (referenciado por su id en kiosko_core,
-- sin FK real porque son bases de datos distintas)
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kiosko_id INT NOT NULL,
    estado ENUM('abierto', 'pagado', 'cancelado') DEFAULT 'abierto',
    total DECIMAL(8,2) DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- El precio se guarda AQUÍ, en el momento de la compra.
-- Así si mañana cambias el precio de un producto, los pedidos antiguos no se alteran.
CREATE TABLE pedido_lineas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Datos de prueba
INSERT INTO categorias (nombre, emoji, orden) VALUES
    ('Bebidas', '🥤', 1),
    ('Snacks', '🍿', 2),
    ('Dulces', '🍫', 3);

INSERT INTO productos (categoria_id, nombre, precio) VALUES
    (1, 'Agua 500ml', 1.20),
    (1, 'Refresco cola', 1.80),
    (2, 'Patatas fritas', 2.00),
    (2, 'Frutos secos', 2.50),
    (3, 'Chocolatina', 1.50);

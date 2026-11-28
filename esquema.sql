-- ============================================================
-- Estilo León — esquema completo y datos de ejemplo
-- Importar en phpMyAdmin o con:
--   mysql --default-character-set=utf8mb4 -u root < C:\xampp\htdocs\tienda_ropa\database\esquema.sql
-- (XAMPP: root sin contraseña)
-- ============================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS tienda_ropa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_ropa;
ALTER DATABASE tienda_ropa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detalle_pedido;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS producto_tallas;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- 1) Usuarios (rol cliente / admin)
CREATE TABLE usuarios (
  id INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) Categorías
CREATE TABLE categorias (
  id INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Productos
CREATE TABLE productos (
  id INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT NULL,
  precio DECIMAL(10,2) NOT NULL,
  precio_anterior DECIMAL(10,2) NULL DEFAULT NULL,
  imagen VARCHAR(255) NULL DEFAULT 'producto-generico.svg',
  id_categoria INT NULL,
  PRIMARY KEY (id),
  KEY idx_productos_categoria (id_categoria),
  CONSTRAINT fk_productos_categoria FOREIGN KEY (id_categoria)
    REFERENCES categorias (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) Tallas, colores y stock de cada producto
CREATE TABLE producto_tallas (
  id INT NOT NULL AUTO_INCREMENT,
  id_producto INT NOT NULL,
  talla VARCHAR(10) NOT NULL,
  color VARCHAR(30) NULL,
  stock INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_producto_talla (id_producto, talla),
  KEY idx_tallas_producto (id_producto),
  CONSTRAINT fk_tallas_producto FOREIGN KEY (id_producto)
    REFERENCES productos (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) Pedidos (cabecera)
CREATE TABLE pedidos (
  id INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estado VARCHAR(20) NOT NULL DEFAULT 'pendiente',
  PRIMARY KEY (id),
  KEY idx_pedidos_usuario (id_usuario),
  CONSTRAINT fk_pedidos_usuario FOREIGN KEY (id_usuario)
    REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) Detalle de pedidos (líneas de compra)
CREATE TABLE detalle_pedido (
  id INT NOT NULL AUTO_INCREMENT,
  id_pedido INT NOT NULL,
  id_producto INT NOT NULL,
  talla VARCHAR(10) NULL,
  cantidad INT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_detalle_pedido (id_pedido),
  KEY idx_detalle_producto (id_producto),
  CONSTRAINT fk_detalle_pedido FOREIGN KEY (id_pedido)
    REFERENCES pedidos (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detalle_producto FOREIGN KEY (id_producto)
    REFERENCES productos (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATOS DE EJEMPLO
-- Contraseñas cifradas con password_hash(): admin123 / cliente123
-- ============================================================

INSERT INTO usuarios (id, nombre, correo, password_hash, rol) VALUES
(1, 'Administrador', 'admin@estiloleon.com', '$2y$10$DmsX/ribH3uo2sZUwwhKZ.12k9DKFCyBsOh8cQiLKxVF.Xtu0iTJG', 'admin'),
(2, 'Simone', 'cliente@estiloleon.com', '$2y$10$4MoggX2XKqNLD2I.gpkF4eVHOAHx4HzFRcnFdaRbSyfZmSZhj3C.u', 'cliente');

INSERT INTO categorias (id, nombre) VALUES
(1, 'Playeras'),
(2, 'Hoodies'),
(3, 'Sudaderas');

-- Las tres playeras originales de la portada + otras prendas para las otras páginas.
INSERT INTO productos (id, nombre, descripcion, precio, precio_anterior, imagen, id_categoria) VALUES
(1, 'Playera negra', 'Playera de algodón, corte clásico y acabado suave.', 299.00, 399.00, 'playera-negra.jpeg', 1),
(2, 'Playera blanca', 'Playera blanca básica, ligera y cómoda para todos los días.', 299.00, 399.00, 'playera-blanca.jpeg', 1),
(3, 'Playera vino', 'Playera color vino con tintura de larga duración.', 329.00, 429.00, 'playera-vino.jpeg', 1),
(4, 'Hoodie gris', 'Hoodie de felpa con capucha y bolsillo frontal.', 599.00, 799.00, 'hoodies-gris.jpeg', 2),
(5, 'Hoodie negro', 'Hoodie negro con cordones contrastantes y puños elásticos.', 649.00, 849.00, 'hoodies-negra.jpeg', 2),
(6, 'Sudadera azul', 'Sudadera de algodón con estampado LEÓN.', 549.00, 699.00, 'sudaderas-azul.jpeg', 3),
(7, 'Sudadera rosa', 'Sudadera rosa de manga larga, suave y abrigadora.', 579.00, 729.00, 'sudaderas-rosa.jpeg', 3);

INSERT INTO producto_tallas (id_producto, talla, color, stock) VALUES
(1, 'CH', 'Negro', 6), (1, 'M', 'Negro', 8), (1, 'G', 'Negro', 5), (1, 'XG', 'Negro', 3),
(2, 'CH', 'Blanco', 7), (2, 'M', 'Blanco', 9), (2, 'G', 'Blanco', 4), (2, 'XG', 'Blanco', 2),
(3, 'CH', 'Vino', 4), (3, 'M', 'Vino', 6), (3, 'G', 'Vino', 5), (3, 'XG', 'Vino', 0),
(4, 'CH', 'Gris', 3), (4, 'M', 'Gris', 5), (4, 'G', 'Gris', 4), (4, 'XG', 'Gris', 2),
(5, 'CH', 'Negro', 2), (5, 'M', 'Negro', 4), (5, 'G', 'Negro', 3), (5, 'XG', 'Negro', 1),
(6, 'CH', 'Azul', 5), (6, 'M', 'Azul', 6), (6, 'G', 'Azul', 4), (6, 'XG', 'Azul', 2),
(7, 'CH', 'Rosa', 3), (7, 'M', 'Rosa', 4), (7, 'G', 'Rosa', 3), (7, 'XG', 'Rosa', 0);

-- Pedido de ejemplo para probar el historial y el panel.
INSERT INTO pedidos (id, id_usuario, fecha, total, estado) VALUES
(1, 2, '2026-11-20 18:35:00', 598.00, 'entregado');

INSERT INTO detalle_pedido (id_pedido, id_producto, talla, cantidad, precio) VALUES
(1, 1, 'CH', 2, 299.00);

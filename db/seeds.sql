-- Orbloop System - Seed Data
-- Version: 1.0.0
-- Description: Datos de demostración para pruebas y desarrollo.
-- ATENCIÓN: Ejecutar SOLO en entornos de desarrollo.

USE `orbloop_sys`;

-- 1. Especialidades
INSERT INTO `especialidades` (`nombre`) VALUES
('Corte de Cabello'),
('Colorimetría'),
('Barbería Clásica'),
('Manicura y Pedicura'),
('Maquillaje Profesional'),
('Tratamientos Capilares'),
('Depilación y Cejas');

-- 2. Colaboradores
INSERT INTO `colaboradores` (`nombre`, `especialidad`, `genero`) VALUES
('Carlos Mendoza', 'Barbería Clásica', 'Hombre'),
('Ana Sofía Ríos', 'Colorimetría', 'Mujer'),
('David López', 'Corte de Cabello', 'Hombre'),
('Elena Torres', 'Manicura y Pedicura', 'Mujer'),
('Valeria Gómez', 'Maquillaje Profesional', 'Mujer'),
('Javier Ruiz', 'Tratamientos Capilares', 'Hombre'),
('Camila Fernández', 'Depilación y Cejas', 'Mujer');

-- 3. Servicios
INSERT INTO `servicios` (`nombre`, `icono`, `duracion`, `precio`) VALUES
('Corte Clásico', 'fas fa-cut', 30, 250.00),
('Corte y Barba', 'fas fa-cut', 45, 350.00),
('Tinte Completo', 'fas fa-paint-brush', 120, 850.00),
('Manicura Spa', 'fas fa-hand-sparkles', 60, 300.00),
('Keratina', 'fas fa-magic', 150, 1200.00),
('Mechas Balayage', 'fas fa-palette', 180, 1500.00),
('Diseño de Cejas', 'fas fa-eye', 30, 180.00),
('Maquillaje de Noche', 'fas fa-gem', 60, 600.00),
('Masaje Capilar Relax', 'fas fa-spa', 40, 450.00),
('Corte Infantil', 'fas fa-child', 30, 200.00);

-- 4. Clientes
INSERT INTO `clientes` (`nombre`, `telefono`, `email`, `tipo_tarjeta`, `puntos_acumulados`) VALUES
('Juan Pérez', '5512345678', 'juan.perez@example.com', 'puntos', 150),
('María González', '5587654321', 'maria.gonzalez@example.com', 'sellos', 2),
('Roberto Silva', '5533445566', 'roberto.s@example.com', 'puntos', 420),
('Laura Martínez', '5599887766', 'laura.m@example.com', 'sellos', 8),
('Luis Ángel Castro', '6641122334', 'luis.c@example.com', 'puntos', 50),
('Diana Ortega', '6649988776', 'diana.ortega@example.com', 'sellos', 5),
('Fernando Navarro', '6645544332', 'fer.nav@example.com', 'puntos', 800),
('Sofía Álvarez', '6647778899', 'sofi.alv@example.com', 'puntos', 0),
('Diego Medina', '6643332211', 'dmedina@example.com', 'sellos', 1),
('Patricia Blanco', '6641110000', 'paty.b@example.com', 'puntos', 250);

-- 5. Premios
INSERT INTO `premios` (`nombre`, `descripcion`, `puntos_requeridos`) VALUES
('Corte Gratis', 'Disfruta de un corte de cabello clásico totalmente gratis.', 500),
('Descuento 50% en Barba', 'Obtén la mitad de precio en tu próximo arreglo de barba.', 250),
('Producto de Styling', 'Llévate una cera o gel de la marca oficial del salón.', 800),
('Tratamiento de Hidratación', 'Sesión de hidratación profunda gratis.', 600),
('Diseño de Cejas Gratis', 'Marco perfecto para tu mirada sin costo adicional.', 300);

-- 6. Citas (Generando algunas dinámicamente: Pasadas y Futuras)
INSERT INTO `citas` (`cliente_id`, `colaborador_id`, `servicio`, `fecha`, `hora`, `estado`, `notas`) VALUES
(1, 1, 'Corte Clásico', CURDATE(), '10:00:00', 'Pendiente', 'Cliente primera vez.'),
(2, 2, 'Tinte Completo', CURDATE() + INTERVAL 1 DAY, '12:30:00', 'Confirmada', 'Llevará foto de referencia.'),
(3, 1, 'Corte y Barba', CURDATE() - INTERVAL 2 DAY, '16:00:00', 'Completada', 'Le gustó el desvanecido.'),
(4, 4, 'Manicura Spa', CURDATE() + INTERVAL 3 DAY, '11:00:00', 'Pendiente', ''),
(5, 7, 'Diseño de Cejas', CURDATE() - INTERVAL 1 DAY, '15:30:00', 'Completada', 'Prefiere ceja poblada.'),
(6, 6, 'Masaje Capilar Relax', CURDATE() + INTERVAL 2 DAY, '09:00:00', 'Confirmada', 'Avisar 15 mins antes.'),
(7, 3, 'Corte Clásico', CURDATE() - INTERVAL 5 DAY, '18:00:00', 'Completada', 'Es cliente regular.'),
(8, 5, 'Maquillaje de Noche', CURDATE() + INTERVAL 5 DAY, '17:00:00', 'Confirmada', 'Tiene una boda.'),
(9, 1, 'Corte Infantil', CURDATE() + INTERVAL 4 DAY, '13:00:00', 'Pendiente', 'Viene con su hijo de 5 años.'),
(10, 2, 'Mechas Balayage', CURDATE() - INTERVAL 3 DAY, '10:00:00', 'Cancelada', 'Canceló por emergencia médica.');

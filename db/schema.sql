-- Orbloop System Database Schema
-- Version: 1.0.0
-- Last Update: 2024-04-24
-- Description: Base de datos inicial para el sistema de Citas y Lealtad

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `orbloop_sys`
--
CREATE DATABASE IF NOT EXISTS `orbloop_sys` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `orbloop_sys`;

-- --------------------------------------------------------
-- Limpiar tablas existentes para reinicio total
-- --------------------------------------------------------
DROP TABLE IF EXISTS `canjes`;
DROP TABLE IF EXISTS `citas`;
DROP TABLE IF EXISTS `historial_eventos`;
DROP TABLE IF EXISTS `notificaciones`;
DROP TABLE IF EXISTS `premios`;
DROP TABLE IF EXISTS `servicios`;
DROP TABLE IF EXISTS `colaboradores`;
DROP TABLE IF EXISTS `especialidades`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `clientes`;
DROP TABLE IF EXISTS `configuracion`;

-- --------------------------------------------------------

--
-- Estructura para la tabla `canjes`
--
CREATE TABLE `canjes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `puntos_canjeados` int(11) NOT NULL,
  `premio_id` int(11) DEFAULT NULL,
  `nombre_premio` varchar(100) DEFAULT NULL,
  `tipo_tarjeta` varchar(20) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `citas`
--
CREATE TABLE `citas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `servicio` varchar(100) NOT NULL,
  `colaborador_id` int(11) DEFAULT NULL,
  `estado` enum('Pendiente','Confirmada','Completada','Cancelada') DEFAULT 'Pendiente',
  `notas` text DEFAULT NULL,
  `puntos_generados` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `canceled_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `clientes`
--
CREATE TABLE `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `tipo_tarjeta` enum('puntos','sellos') DEFAULT 'puntos',
  `lada` varchar(5) DEFAULT '+52',
  `telefono` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `acepta_publicidad` tinyint(1) DEFAULT 0,
  `puntos_acumulados` int(11) DEFAULT 0,
  `ultima_visita` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `colaboradores`
--
CREATE TABLE `colaboradores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `foto_url` varchar(255) DEFAULT NULL,
  `genero` enum('Hombre','Mujer','Otro') DEFAULT 'Otro',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `configuracion`
--
CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  -- Identidad y Marca
  `nombre_negocio` varchar(100) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `icono` varchar(255) DEFAULT NULL,
  `color_primario` varchar(20) DEFAULT '#4f46e5',
  `color_secundario` varchar(20) DEFAULT '#7c3aed',
  `color_acento` varchar(20) DEFAULT '#f59e0b',
  
  -- Contacto y Redes
  `direccion` text DEFAULT NULL,
  `whatsapp_phone` varchar(20) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  
  -- Presencia Web y Comunicación
  `dominio_web` varchar(255) DEFAULT NULL,
  `email_principal` varchar(255) DEFAULT NULL,
  `email_info` varchar(255) DEFAULT NULL,
  `email_legal` varchar(255) DEFAULT NULL,
  `email_contacto` varchar(255) DEFAULT NULL,
  `acepta_correos` tinyint(1) DEFAULT 1,
  
  -- Reglas de Negocio y Lealtad
  `moneda` varchar(5) DEFAULT '$',
  `timezone` varchar(100) DEFAULT 'America/Mexico_City',
  `format_time` enum('12h','24h') DEFAULT '24h',
  `format_date` varchar(20) DEFAULT 'd/m/Y',
  `modo_lealtad` enum('puntos','sellos') DEFAULT 'puntos',
  `puntos_por_cita` int(11) DEFAULT 100,
  `puntos_propaganda` int(11) DEFAULT 100,
  `max_sellos` int(11) DEFAULT 10,
  `valor_sello_puntos` int(11) DEFAULT 100,
  `valor_punto` decimal(10,2) DEFAULT 1.00,
  
  -- Agenda y Horarios
  `hora_inicio` time DEFAULT '09:00:00',
  `hora_fin` time DEFAULT '18:00:00',
  `almuerzo_inicio` time DEFAULT '13:00:00',
  `almuerzo_fin` time DEFAULT '14:00:00',
  `dias_laborales` varchar(50) DEFAULT '1,2,3,4,5',
  `intervalo_citas` int(11) DEFAULT 30,
  `limite_cancelacion_horas` int(11) DEFAULT 2,
  `unidad_cancelacion` enum('minutos','horas') DEFAULT 'horas',
  
  -- Sistema
  `app_env` enum('development','production') DEFAULT 'production',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `configuracion` (`id`, `nombre_negocio`, `modo_lealtad`, `timezone`, `moneda`) VALUES
(1, NULL, 'puntos', 'America/Mexico_City', '$');

-- --------------------------------------------------------

--
-- Estructura para la tabla `especialidades`
--
CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `historial_eventos`
--
CREATE TABLE `historial_eventos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `tipo_evento` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `notificaciones`
--
CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo` varchar(50) NOT NULL,
  `mensaje` text NOT NULL,
  `leida` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `premios`
--
CREATE TABLE `premios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `puntos_requeridos` int(11) NOT NULL,
  `tipo_premio` enum('puntos','sellos') DEFAULT 'puntos',
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `servicios`
--
CREATE TABLE `servicios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `icono` varchar(50) DEFAULT 'fas fa-cut',
  `duracion` int(11) DEFAULT 30,
  `precio` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura para la tabla `usuarios`
--
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices de Rendimiento (Performance)
--
ALTER TABLE `clientes` ADD INDEX `idx_telefono` (`telefono`);
ALTER TABLE `clientes` ADD INDEX `idx_email` (`email`);
ALTER TABLE `citas` ADD INDEX `idx_fecha` (`fecha`);
ALTER TABLE `citas` ADD INDEX `idx_estado` (`estado`);
ALTER TABLE `citas` ADD INDEX `idx_fecha_estado` (`fecha`, `estado`);
ALTER TABLE `historial_eventos` ADD INDEX `idx_tipo_evento` (`tipo_evento`);

--
-- Relaciones (Foreign Keys)
--
ALTER TABLE `canjes` 
  ADD CONSTRAINT `canjes_fk_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `canjes_fk_premio` FOREIGN KEY (`premio_id`) REFERENCES `premios` (`id`) ON DELETE SET NULL;

ALTER TABLE `citas` 
  ADD CONSTRAINT `citas_fk_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_fk_colaborador` FOREIGN KEY (`colaborador_id`) REFERENCES `colaboradores` (`id`) ON DELETE SET NULL;

ALTER TABLE `historial_eventos` 
  ADD CONSTRAINT `historial_fk_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

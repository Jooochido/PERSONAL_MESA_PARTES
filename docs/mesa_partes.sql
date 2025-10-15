-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-10-2025 a las 01:44:42
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `mesa_partes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_area_detalle`
--

CREATE TABLE `td_area_detalle` (
  `aread_id` int(11) NOT NULL,
  `usu_id` int(11) NOT NULL,
  `area_id` int(11) NOT NULL,
  `aread_permi` varchar(2) NOT NULL DEFAULT 'No',
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `td_area_detalle`
--

INSERT INTO `td_area_detalle` (`aread_id`, `usu_id`, `area_id`, `aread_permi`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(15, 5, 1, 'No', '2025-10-09 18:12:11', '2025-10-09 18:12:37', NULL, 1),
(16, 5, 2, 'No', '2025-10-09 18:12:11', '2025-10-09 18:12:34', NULL, 1),
(17, 5, 3, 'No', '2025-10-09 18:12:11', '2025-10-09 18:12:36', NULL, 1),
(18, 5, 4, 'No', '2025-10-09 18:12:11', '2025-10-09 18:12:36', NULL, 1),
(19, 5, 5, 'No', '2025-10-09 18:12:11', '2025-10-09 18:12:39', NULL, 1),
(20, 5, 6, 'Si', '2025-10-09 18:12:11', '2025-10-14 15:55:19', NULL, 1),
(21, 5, 7, 'Si', '2025-10-09 18:12:11', '2025-10-14 15:55:17', NULL, 1),
(22, 3, 1, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:50', NULL, 1),
(23, 3, 2, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:44', NULL, 1),
(24, 3, 3, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:48', NULL, 1),
(25, 3, 4, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:49', NULL, 1),
(26, 3, 5, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:53', NULL, 1),
(27, 3, 6, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:51', NULL, 1),
(28, 3, 7, 'Si', '2025-10-09 18:12:19', '2025-10-09 18:12:52', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_documento_detalle`
--

CREATE TABLE `td_documento_detalle` (
  `det_id` int(11) NOT NULL,
  `doc_id` int(11) NOT NULL,
  `det_nom` varchar(255) NOT NULL,
  `usu_id` int(11) NOT NULL,
  `det_tipo` varchar(50) NOT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `td_documento_detalle`
--

INSERT INTO `td_documento_detalle` (`det_id`, `doc_id`, `det_nom`, `usu_id`, `det_tipo`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(3, 3, 'ejemplo1.pdf', 2, 'Pendiente', '2025-10-07 17:15:59', NULL, NULL, 1),
(4, 3, 'ejemplo2.pdf', 2, 'Pendiente', '2025-10-07 17:15:59', NULL, NULL, 1),
(5, 3, 'respuesta1.pdf', 5, 'Terminado', '2025-10-15 13:18:43', NULL, NULL, 1),
(6, 3, 'respuesta2.pdf', 5, 'Terminado', '2025-10-15 13:18:43', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_menu_detalle`
--

CREATE TABLE `td_menu_detalle` (
  `mend_id` int(11) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `men_id` int(11) NOT NULL,
  `mend_permi` varchar(2) NOT NULL DEFAULT 'No',
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `td_menu_detalle`
--

INSERT INTO `td_menu_detalle` (`mend_id`, `rol_id`, `men_id`, `mend_permi`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 3, 1, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:56', NULL, 1),
(2, 3, 2, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:58:02', NULL, 1),
(3, 3, 3, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:54', NULL, 1),
(4, 3, 4, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:57', NULL, 1),
(5, 3, 5, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:55', NULL, 1),
(6, 3, 6, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:54', NULL, 1),
(7, 3, 7, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:58', NULL, 1),
(8, 3, 8, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:58', NULL, 1),
(9, 3, 9, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:58:01', NULL, 1),
(10, 3, 10, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:58:00', NULL, 1),
(11, 3, 11, 'Si', '2025-10-14 11:56:28', '2025-10-14 11:57:59', NULL, 1),
(16, 2, 1, 'Si', '2025-10-14 11:58:05', '2025-10-14 16:01:34', NULL, 1),
(17, 2, 2, 'Si', '2025-10-14 11:58:05', '2025-10-14 11:58:20', NULL, 1),
(18, 2, 3, 'Si', '2025-10-14 11:58:05', '2025-10-14 11:58:12', NULL, 1),
(19, 2, 4, 'Si', '2025-10-14 11:58:05', '2025-10-14 11:58:17', NULL, 1),
(20, 2, 5, 'Si', '2025-10-14 11:58:05', '2025-10-14 11:58:14', NULL, 1),
(21, 2, 6, 'Si', '2025-10-14 11:58:05', '2025-10-14 11:58:11', NULL, 1),
(22, 2, 7, 'No', '2025-10-14 11:58:05', NULL, NULL, 1),
(23, 2, 8, 'No', '2025-10-14 11:58:05', NULL, NULL, 1),
(24, 2, 9, 'No', '2025-10-14 11:58:05', NULL, NULL, 1),
(25, 2, 10, 'No', '2025-10-14 11:58:05', NULL, NULL, 1),
(26, 2, 11, 'No', '2025-10-14 11:58:05', NULL, NULL, 1),
(31, 1, 1, 'Si', '2025-10-14 11:58:23', '2025-10-14 11:58:26', NULL, 1),
(32, 1, 2, 'Si', '2025-10-14 11:58:23', '2025-10-14 11:58:29', NULL, 1),
(33, 1, 3, 'Si', '2025-10-14 11:58:23', '2025-10-14 11:59:59', NULL, 1),
(34, 1, 4, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(35, 1, 5, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(36, 1, 6, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(37, 1, 7, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(38, 1, 8, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(39, 1, 9, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(40, 1, 10, 'No', '2025-10-14 11:58:23', NULL, NULL, 1),
(41, 1, 11, 'No', '2025-10-14 11:58:23', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_area`
--

CREATE TABLE `tm_area` (
  `area_id` int(11) NOT NULL,
  `area_nom` varchar(50) NOT NULL,
  `area_correo` varchar(100) NOT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_area`
--

INSERT INTO `tm_area` (`area_id`, `area_nom`, `area_correo`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'Recursos Humanos', 'rrhh@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(2, 'Finanzas', 'finanzas@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(3, 'Marketing', 'marketing@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(4, 'Producción', 'produccion@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(5, 'Ventas', 'ventas@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(6, 'Servicio al cliente', 'soporte@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(7, 'Tecnología de la Información', 'ti@mesapartes.com', '2025-10-01 16:57:24', NULL, NULL, 1),
(8, 'test1', 'test@test.com', '2025-10-09 12:52:27', '2025-10-09 12:52:35', '2025-10-09 12:53:22', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_documento`
--

CREATE TABLE `tm_documento` (
  `doc_id` int(11) NOT NULL,
  `area_id` int(11) NOT NULL,
  `tra_id` int(11) NOT NULL,
  `doc_externo` varchar(50) DEFAULT NULL,
  `tip_id` int(11) NOT NULL,
  `doc_rfc` varchar(50) NOT NULL,
  `doc_nom` varchar(250) NOT NULL,
  `doc_descrip` mediumtext NOT NULL,
  `usu_id` int(11) NOT NULL,
  `doc_estado` varchar(50) NOT NULL DEFAULT 'Pendiente',
  `doc_respuesta` mediumtext DEFAULT NULL,
  `doc_usu_terminado` int(11) DEFAULT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `fech_terminado` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_documento`
--

INSERT INTO `tm_documento` (`doc_id`, `area_id`, `tra_id`, `doc_externo`, `tip_id`, `doc_rfc`, `doc_nom`, `doc_descrip`, `usu_id`, `doc_estado`, `doc_respuesta`, `doc_usu_terminado`, `fech_crea`, `fech_modi`, `fech_elim`, `fech_terminado`, `est`) VALUES
(3, 7, 14, '1', 1, 'RAAJ', 'JONATHAN RAMIREZ', 'Prueba', 2, 'Terminado', 'Respuesta', 5, '2025-10-07 17:15:59', NULL, NULL, '2025-10-15 13:18:43', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_menu`
--

CREATE TABLE `tm_menu` (
  `men_id` int(11) NOT NULL,
  `men_nom` varchar(200) NOT NULL,
  `men_nom_vista` varchar(200) NOT NULL,
  `men_icon` varchar(200) NOT NULL,
  `men_ruta` varchar(200) NOT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_menu`
--

INSERT INTO `tm_menu` (`men_id`, `men_nom`, `men_nom_vista`, `men_icon`, `men_ruta`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'home', 'Inicio', 'home', '../Home/', '2025-10-14 11:38:36', NULL, NULL, 1),
(2, 'nuevotramite', 'Nuevo Tramite', 'grid', '../NuevoTramite/', '2025-10-14 11:38:36', NULL, NULL, 1),
(3, 'consultartramite', 'Consultar Tramite', 'users', '../ConsultarTramite/', '2025-10-14 11:38:36', NULL, NULL, 1),
(4, 'iniciocolaborador', 'Inicio Colaborador', 'home', '../HomeColaborador/', '2025-10-14 11:38:36', NULL, NULL, 1),
(5, 'gestionartramite', 'Gestionar Tramite', 'grid', '../GestionarTramite/', '2025-10-14 11:38:36', NULL, NULL, 1),
(6, 'buscartramite', 'Buscar Tramite', 'users', '../BuscarTramite/', '2025-10-14 11:38:36', NULL, NULL, 1),
(7, 'mntcolaborador', 'Mnt. Colaborador', 'users', '../MntColaborador/', '2025-10-14 11:38:36', NULL, NULL, 1),
(8, 'mntarea', 'Mnt. Area', 'users', '../MntArea/', '2025-10-14 11:38:36', NULL, NULL, 1),
(9, 'mnttramite', 'Mnt. Tramite', 'users', '../MntTramite/', '2025-10-14 11:38:36', NULL, NULL, 1),
(10, 'mnttipo', 'Mnt. Tipo', 'users', '../MntTipo/', '2025-10-14 11:38:36', NULL, NULL, 1),
(11, 'mntrol', 'Mnt. Rol', 'users', '../MntRol/', '2025-10-14 11:38:36', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_rol`
--

CREATE TABLE `tm_rol` (
  `rol_id` int(11) NOT NULL,
  `rol_nom` varchar(50) NOT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_rol`
--

INSERT INTO `tm_rol` (`rol_id`, `rol_nom`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'Usuario', '2025-10-08 11:44:46', NULL, NULL, 1),
(2, 'Colaborador', '2025-10-08 11:44:46', NULL, NULL, 1),
(3, 'Administrador', '2025-10-08 11:45:02', NULL, NULL, 1),
(4, 'Test', '2025-10-14 11:27:39', '2025-10-14 11:27:56', '2025-10-14 11:29:36', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_tipo`
--

CREATE TABLE `tm_tipo` (
  `tip_id` int(11) NOT NULL,
  `tip_nom` varchar(50) NOT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_tipo`
--

INSERT INTO `tm_tipo` (`tip_id`, `tip_nom`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'Natural', '2025-10-07 00:21:42', NULL, NULL, 1),
(2, 'Juridico', '2025-10-07 00:21:42', NULL, NULL, 1),
(3, 'Otro', '2025-10-07 00:24:16', NULL, NULL, 1),
(4, 'Test1', '2025-10-09 12:44:23', '2025-10-09 12:44:29', '2025-10-09 12:44:49', 0),
(5, 'Prueba', '2025-10-09 12:44:39', NULL, '2025-10-09 12:44:45', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_tramite`
--

CREATE TABLE `tm_tramite` (
  `tra_id` int(11) NOT NULL,
  `tra_nom` varchar(150) NOT NULL,
  `tra_descrip` varchar(300) NOT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_tramite`
--

INSERT INTO `tm_tramite` (`tra_id`, `tra_nom`, `tra_descrip`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'Recepción de Correspondencia Externa', 'Registro y distribución de la correspondencia enviada por clientes, proveedores u otras entidades externas.', '2025-10-01 17:11:47', NULL, NULL, 1),
(2, 'Registro de Quejas o Reclamos de Clientes', 'Proceso para gestionar y dar respuesta a las quejas o reclamos de los clientes.', '2025-10-01 17:11:47', NULL, NULL, 1),
(3, 'Solicitud de Información Pública', 'Gestión de solicitudes de información pública por parte de entidades gubernamentales u otros solicitantes externos.', '2025-10-01 17:11:47', NULL, NULL, 1),
(4, 'Registro de Contratos y Acuerdos', 'Archivo y seguimiento de los contratos y acuerdos firmados con clientes, proveedores u otras partes externas.', '2025-10-01 17:11:47', NULL, NULL, 1),
(5, 'Solicitud de Autorización para Eventos', 'Trámite para obtener permisos y autorizaciones necesarias para la realización de eventos.', '2025-10-01 17:11:47', NULL, NULL, 1),
(6, 'Solicitud de Registro de Proveedores', 'Proceso para incorporar nuevos proveedores al sistema de la empresa.', '2025-10-01 17:11:47', NULL, NULL, 1),
(7, 'Solicitud de Certificaciones o Documentos Oficiales', 'Obtención de certificaciones y documentos oficiales emitidos por la empresa.', '2025-10-01 17:11:47', NULL, NULL, 1),
(8, 'Registro de Visitantes', 'Proceso para registrar la entrada y salida de visitantes a las instalaciones de la empresa.', '2025-10-01 17:11:47', NULL, NULL, 1),
(9, 'Solicitud de Facturas o Documentación Financiera', 'Petición de facturas, recibos u otra documentación financiera por parte de clientes u otras entidades.', '2025-10-01 17:11:47', NULL, NULL, 1),
(10, 'Solicitud de Autorización para Viajes de Negocios', 'Trámite para obtener autorización y coordinar detalles relacionados con los viajes de negocios de los empleados.', '2025-10-01 17:11:47', NULL, NULL, 1),
(11, 'Solicitud de Material de Oficina', 'Pedido de suministros y material necesario para el funcionamiento de las distintas áreas.', '2025-10-01 17:11:47', NULL, NULL, 1),
(12, 'Solicitud de Permiso o Licencia', 'Gestión de permisos y licencias para ausencias programadas de los empleados.', '2025-10-01 17:11:47', NULL, NULL, 1),
(13, 'Reclamo de Gastos', 'Presentación y revisión de gastos realizados por empleados en nombre de la empresa.', '2025-10-01 17:11:47', NULL, NULL, 1),
(14, 'Solicitud de Equipamiento o Tecnología', 'Pedido de nuevas herramientas, equipos o tecnologías para mejorar las operaciones internas.', '2025-10-01 17:11:47', NULL, NULL, 1),
(15, 'Solicitud de Mantenimiento', 'Reporte y seguimiento de solicitudes de mantenimiento para equipos o instalaciones.', '2025-10-01 17:11:47', NULL, NULL, 1),
(16, 'Solicitud de Capacitación', 'Registro para participar en programas de formación y capacitación.', '2025-10-01 17:11:47', NULL, NULL, 1),
(17, 'Solicitud de Cambio de Turno o Horario', 'Gestión de cambios en los horarios laborales de los empleados.', '2025-10-01 17:11:47', NULL, NULL, 1),
(18, 'Solicitud de Vacaciones', 'Proceso para solicitar y coordinar períodos de vacaciones.', '2025-10-01 17:11:47', NULL, NULL, 1),
(19, 'Reclamo de Incidentes Laborales', 'Informe y seguimiento de incidentes laborales, como accidentes o problemas de seguridad.', '2025-10-01 17:11:47', NULL, NULL, 1),
(20, 'Solicitud de Compra de Insumos', 'Registro de solicitudes para adquirir insumos necesarios para las operaciones.', '2025-10-01 17:11:47', NULL, NULL, 1),
(21, 'Otro', 'Otro', '2025-10-01 17:11:47', NULL, NULL, 1),
(22, 'Test2', 'Test', '2025-10-09 12:57:09', '2025-10-09 12:57:22', '2025-10-09 12:57:30', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_usuario`
--

CREATE TABLE `tm_usuario` (
  `usu_id` int(11) NOT NULL,
  `usu_nomape` varchar(100) NOT NULL,
  `usu_correo` varchar(50) NOT NULL,
  `usu_pass` varchar(255) NOT NULL,
  `usu_img` mediumtext NOT NULL,
  `rol_id` int(11) DEFAULT NULL,
  `fech_crea` datetime NOT NULL DEFAULT current_timestamp(),
  `fech_acti` datetime DEFAULT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_usuario`
--

INSERT INTO `tm_usuario` (`usu_id`, `usu_nomape`, `usu_correo`, `usu_pass`, `usu_img`, `rol_id`, `fech_crea`, `fech_acti`, `fech_modi`, `fech_elim`, `est`) VALUES
(2, 'Jonathan Ramirez', 'jooorami2608@gmail.com', 'vZzPk5JSsQwQhNwP7G4rNW+LlbOG/2ptDPN4uPWUAoQ=', '../../public/picture/avatar.png', 1, '2025-10-01 11:34:09', '2025-10-01 11:34:37', NULL, NULL, 1),
(3, 'Desarrollo', 'correo.desarrollopr@gmail.com', 'zA+Q1a4mJu0SgBSL6W+Jjx8w7O2EWNK/ug76BRB9wVA=', 'https://lh3.googleusercontent.com/a/ACg8ocLS63YdJcJqBjaIDGjAn4J1L0pAcPxcT9fM8V4ghtb1BJ_Trg=s96-c', 3, '2025-10-01 12:04:39', NULL, NULL, NULL, 1),
(5, 'Alejandro Altamirano', 'jooo2608@gmail.com', 'mFc5bukF41NlD8I1kC0P++aubZq1uX8knbX5Wrer77o=', '../../public/picture/avatar.png', 2, '2025-10-09 17:19:06', NULL, NULL, NULL, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `td_area_detalle`
--
ALTER TABLE `td_area_detalle`
  ADD PRIMARY KEY (`aread_id`);

--
-- Indices de la tabla `td_documento_detalle`
--
ALTER TABLE `td_documento_detalle`
  ADD PRIMARY KEY (`det_id`);

--
-- Indices de la tabla `td_menu_detalle`
--
ALTER TABLE `td_menu_detalle`
  ADD PRIMARY KEY (`mend_id`);

--
-- Indices de la tabla `tm_area`
--
ALTER TABLE `tm_area`
  ADD PRIMARY KEY (`area_id`);

--
-- Indices de la tabla `tm_documento`
--
ALTER TABLE `tm_documento`
  ADD PRIMARY KEY (`doc_id`);

--
-- Indices de la tabla `tm_menu`
--
ALTER TABLE `tm_menu`
  ADD PRIMARY KEY (`men_id`);

--
-- Indices de la tabla `tm_rol`
--
ALTER TABLE `tm_rol`
  ADD PRIMARY KEY (`rol_id`);

--
-- Indices de la tabla `tm_tipo`
--
ALTER TABLE `tm_tipo`
  ADD PRIMARY KEY (`tip_id`);

--
-- Indices de la tabla `tm_tramite`
--
ALTER TABLE `tm_tramite`
  ADD PRIMARY KEY (`tra_id`);

--
-- Indices de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  ADD PRIMARY KEY (`usu_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `td_area_detalle`
--
ALTER TABLE `td_area_detalle`
  MODIFY `aread_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `td_documento_detalle`
--
ALTER TABLE `td_documento_detalle`
  MODIFY `det_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `td_menu_detalle`
--
ALTER TABLE `td_menu_detalle`
  MODIFY `mend_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT de la tabla `tm_area`
--
ALTER TABLE `tm_area`
  MODIFY `area_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `tm_documento`
--
ALTER TABLE `tm_documento`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tm_menu`
--
ALTER TABLE `tm_menu`
  MODIFY `men_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `tm_rol`
--
ALTER TABLE `tm_rol`
  MODIFY `rol_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tm_tipo`
--
ALTER TABLE `tm_tipo`
  MODIFY `tip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tm_tramite`
--
ALTER TABLE `tm_tramite`
  MODIFY `tra_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

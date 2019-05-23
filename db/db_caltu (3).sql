-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-05-2019 a las 13:19:49
-- Versión del servidor: 10.1.40-MariaDB
-- Versión de PHP: 7.3.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `db_caltu`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `idcliente` int(11) NOT NULL,
  `cedula_cliente` varchar(20) CHARACTER SET utf8 DEFAULT NULL,
  `codigo_cliente` varchar(30) CHARACTER SET utf8 DEFAULT NULL,
  `nombre_cliente` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `telefono_cliente` varchar(15) CHARACTER SET utf8 DEFAULT NULL,
  `ciudad_cliente` varchar(70) CHARACTER SET utf8 DEFAULT NULL,
  `direccion_cliente` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `cargo_cliente` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `email_cliente` varchar(70) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`idcliente`, `cedula_cliente`, `codigo_cliente`, `nombre_cliente`, `telefono_cliente`, `ciudad_cliente`, `direccion_cliente`, `cargo_cliente`, `email_cliente`, `estado`) VALUES
(2, '1805195540', '1805195540', 'AMANDA ARCOS', '032830732', 'PELILEO', 'OLMEDO', 'GERENTE', 'amanditaarcos@gmail.com', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `delagar_solicitud`
--

CREATE TABLE `delagar_solicitud` (
  `iddelagar_solicitud` int(11) NOT NULL,
  `solicitud_idsolicitud` int(11) DEFAULT NULL,
  `usuario_idusuario` int(11) NOT NULL,
  `solicitud_empresa_idsolicitud_empresa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `idempresa` int(11) NOT NULL,
  `ruc_empresa` varchar(20) CHARACTER SET utf8 DEFAULT NULL,
  `codigo_empresa` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `nombre_empresa` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `ciudad_empresa` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `direccion_empresa` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `telefono_empresa` varchar(20) CHARACTER SET utf8 DEFAULT NULL,
  `email_empresa` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `empresa`
--

INSERT INTO `empresa` (`idempresa`, `ruc_empresa`, `codigo_empresa`, `nombre_empresa`, `ciudad_empresa`, `direccion_empresa`, `telefono_empresa`, `email_empresa`, `estado`) VALUES
(1, '00023423482', 'CALU', 'CALTU', 'AMABTO', 'VIA AL QUISHPE', '09898787688', 'caltuaaaa@gmail.com', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio`
--

CREATE TABLE `laboratorio` (
  `idlaboratorio` int(11) NOT NULL,
  `nombre_laboratorio` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `codigo_laboratorio` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `laboratorio`
--

INSERT INTO `laboratorio` (`idlaboratorio`, `nombre_laboratorio`, `codigo_laboratorio`, `estado`) VALUES
(2, 'HY-751', 'HY-751', 1),
(3, 'HY-932CS', 'HY-932CS', 1),
(4, 'HY-762CD', 'HY-762CD', 1),
(6, 'HY-767A', 'HY-767A', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodo_ensayo`
--

CREATE TABLE `metodo_ensayo` (
  `idmetodo_ensayo` int(11) NOT NULL,
  `metodo` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `descripcion_ensayo` varchar(500) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `metodo_ensayo`
--

INSERT INTO `metodo_ensayo` (`idmetodo_ensayo`, `metodo`, `descripcion_ensayo`, `estado`) VALUES
(2, 'NTE INEN ISO 5402-1:2011', 'Cueros. Determinacion de la resistencia a la flexion. Parte 1: metodo de flexometro', 1),
(3, 'NTE INEN ISO 3376:2011', 'Cueros. Ensayos físicos y mecánicos. Determinacion de la resistencia a la traccion y del porcentaje de alargamiento.', 1),
(4, 'INEN ISO 5403-1:2014', 'Cuero. Determinacion de la resistencia al agua del cuero flexible. Parte 1: compresión lineal repetida (penetrómetro).', 1),
(5, 'NTE INEN ISO 3377-2:2014', 'Cuero. Ensayos físicos y mecánicos. Determinación al desgarrp. Parte 2', 1),
(6, 'NTE INEN ISO 20344:2014', 'Equipos de protección personal. Métodos de ensayo para calzado', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `norma_requisito`
--

CREATE TABLE `norma_requisito` (
  `idnorma_requisito` int(11) NOT NULL,
  `norma` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `descripcion_requisito` varchar(500) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `norma_requisito`
--

INSERT INTO `norma_requisito` (`idnorma_requisito`, `norma`, `descripcion_requisito`, `estado`) VALUES
(2, 'NTE INEN 1926:1992', 'Calzado de trabajo y seguridad. Requisitos', 1),
(9, 'NTE INEN ISO 20345:2014', 'Equipo de protección individual. Calzado de seguridad', 1),
(10, 'NTE INEN ISO 20346:2014', 'Equipo de protección personal. Calzado de protección', 1),
(11, 'NTE INEN ISO 20347:2014', 'Equipo de protección personal. Calzado de trabajo', 1),
(12, 'IUP 10:2011', 'Determinacion de la resistencia al agua del cuero flexible.', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `idpermiso` int(11) NOT NULL,
  `nombre` varchar(45) CHARACTER SET utf8 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`idpermiso`, `nombre`) VALUES
(1, 'Escritorio'),
(2, 'Servicios'),
(3, 'Clientes'),
(4, 'Solicitudes'),
(5, 'Configuracion'),
(6, 'Ensayos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `precio_muestra`
--

CREATE TABLE `precio_muestra` (
  `idprecio_muestra` int(11) NOT NULL,
  `precio` varchar(20) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `precio_muestra`
--

INSERT INTO `precio_muestra` (`idprecio_muestra`, `precio`, `estado`) VALUES
(2, '16.88', 1),
(3, '22', 1),
(4, '22.37', 1),
(5, '15', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `idservicios` int(11) NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `laboratorio_idlaboratorio` int(11) NOT NULL,
  `unidad_idunidad` int(11) NOT NULL,
  `tiempo_entrega_idtiempo_entrega` int(11) NOT NULL,
  `precio_muestra_idprecio_muestra` int(11) NOT NULL,
  `tipo_muestra_idtipo_muestra` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`idservicios`, `nombre`, `laboratorio_idlaboratorio`, `unidad_idunidad`, `tiempo_entrega_idtiempo_entrega`, `precio_muestra_idprecio_muestra`, `tipo_muestra_idtipo_muestra`, `estado`) VALUES
(9, 'Resistencia a la flexión del cuero', 2, 2, 2, 2, 2, 1),
(10, 'Resistencia a la tracción y elongación del cuero', 3, 3, 2, 3, 2, 1),
(11, 'Resistencia a la penetración del agua en cuero', 4, 4, 2, 4, 2, 1),
(12, 'Resistencia al desgarre del cuero', 3, 5, 2, 3, 2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_metodo_ensayo`
--

CREATE TABLE `servicios_metodo_ensayo` (
  `idservicios_metodo_ensayo` int(11) NOT NULL,
  `servicios_idservicios` int(11) NOT NULL,
  `metodo_ensayo_idmetodo_ensayo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `servicios_metodo_ensayo`
--

INSERT INTO `servicios_metodo_ensayo` (`idservicios_metodo_ensayo`, `servicios_idservicios`, `metodo_ensayo_idmetodo_ensayo`) VALUES
(2, 9, 2),
(3, 10, 3),
(4, 11, 4),
(5, 12, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_norma_requisito`
--

CREATE TABLE `servicios_norma_requisito` (
  `idservicios_norma_requisito` int(11) NOT NULL,
  `norma_requisito_idnorma_requisito` int(11) NOT NULL,
  `servicios_idservicios` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `servicios_norma_requisito`
--

INSERT INTO `servicios_norma_requisito` (`idservicios_norma_requisito`, `norma_requisito_idnorma_requisito`, `servicios_idservicios`) VALUES
(2, 2, 9),
(3, 2, 10),
(4, 9, 10),
(5, 10, 10),
(6, 11, 10),
(7, 12, 11),
(8, 2, 12),
(9, 9, 12),
(10, 10, 12),
(11, 11, 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud`
--

CREATE TABLE `solicitud` (
  `idsolicitud` int(11) NOT NULL,
  `numero_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `numero_orden_trabajo_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `tipo_cliente_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `observaciones` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `observaciones_cliente` varchar(300) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `forma_de_pago` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `fecha_estimada_solicitud` date DEFAULT NULL,
  `usuario_idusuario` int(11) NOT NULL,
  `cliente_idcliente` int(11) NOT NULL,
  `total_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `subtotal` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `iva` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `solicitud`
--

INSERT INTO `solicitud` (`idsolicitud`, `numero_solicitud`, `numero_orden_trabajo_solicitud`, `fecha_solicitud`, `tipo_cliente_solicitud`, `observaciones`, `observaciones_cliente`, `forma_de_pago`, `fecha_estimada_solicitud`, `usuario_idusuario`, `cliente_idcliente`, `total_solicitud`, `subtotal`, `iva`, `estado`) VALUES
(8, '435', '345', '2019-03-13', 'Activo', 'Copra para aa a a a a a a a a a frff4f', NULL, 'Efectivo', '2019-04-13', 2, 2, '49.69', '44.37', '5.32', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_empresa`
--

CREATE TABLE `solicitud_empresa` (
  `idsolicitud_empresa` int(11) NOT NULL,
  `numero_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `numero_orden_trabajo_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `tipo_cliente_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `observaciones` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `observaciones_cliente` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  `forma_de_pago` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `fecha_estimada_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `usuario_idusuario` int(11) NOT NULL,
  `empresa_idempresa` int(11) NOT NULL,
  `total_solicitud` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `subtotal` varchar(45) COLLATE utf8_spanish2_ci NOT NULL,
  `iva` varchar(45) COLLATE utf8_spanish2_ci NOT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `solicitud_empresa`
--

INSERT INTO `solicitud_empresa` (`idsolicitud_empresa`, `numero_solicitud`, `numero_orden_trabajo_solicitud`, `fecha_solicitud`, `tipo_cliente_solicitud`, `observaciones`, `observaciones_cliente`, `forma_de_pago`, `fecha_estimada_solicitud`, `usuario_idusuario`, `empresa_idempresa`, `total_solicitud`, `subtotal`, `iva`, `estado`) VALUES
(1, '4345345', '352345', '2019-03-22', 'Activo', 'PRUEBA DE EMPRESA', '', 'EFECTIVO', '2019-03-24', 2, 1, '', '678', '74.82', 0),
(2, '234234', '234234', '2019-03-22', 'ACTIVO', 'SEGUNDA PRUEBA DE EMPRESA', '', 'Efectivo', '2019-03-24', 2, 1, '1085.88', '969.54', '116.34', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_ensayo`
--

CREATE TABLE `solicitud_ensayo` (
  `idsolicitud_ensayo` int(11) NOT NULL,
  `descripcion_solicitud_ensayo` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `marca_solicitud_ensayo` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `cantidad_muestra` int(11) DEFAULT NULL,
  `precio` varchar(45) COLLATE utf8_spanish2_ci NOT NULL,
  `solicitud_idsolicitud` int(11) NOT NULL,
  `servicios_idservicios` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `solicitud_ensayo`
--

INSERT INTO `solicitud_ensayo` (`idsolicitud_ensayo`, `descripcion_solicitud_ensayo`, `marca_solicitud_ensayo`, `cantidad`, `cantidad_muestra`, `precio`, `solicitud_idsolicitud`, `servicios_idservicios`) VALUES
(9, '', '', 1, 30, '22', 8, 12),
(10, '', '', 1, 10, '22.37', 8, 11);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_ensayo_empresa`
--

CREATE TABLE `solicitud_ensayo_empresa` (
  `idsolicitud_ensayo_empresa` int(11) NOT NULL,
  `descripcion_solicitud_ensayo` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `marca_solicitud_ensayo` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `cantidad` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `cantidad_muestra` int(11) DEFAULT NULL,
  `precio` varchar(45) COLLATE utf8_spanish2_ci NOT NULL,
  `servicios_idservicios` int(11) NOT NULL,
  `solicitud_empresa_idsolicitud` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `solicitud_ensayo_empresa`
--

INSERT INTO `solicitud_ensayo_empresa` (`idsolicitud_ensayo_empresa`, `descripcion_solicitud_ensayo`, `marca_solicitud_ensayo`, `cantidad`, `cantidad_muestra`, `precio`, `servicios_idservicios`, `solicitud_empresa_idsolicitud`) VALUES
(1, 'PRIMERO', 'ACME', '12', 2, '16.88', 9, 1),
(2, 'SEGUNDO', 'ACME', '5', 3, '22', 10, 1),
(3, 'TERCERO', 'ACME', '6', 4, '22', 12, 1),
(4, 'CUARTO', 'ACME', '8', 5, '22.37', 11, 1),
(5, '1', 'A', '1', 6, '16.88', 9, 2),
(6, '2', 'B', '13', 7, '22', 10, 2),
(7, '3', 'C', '12', 8, '22', 12, 2),
(8, '4', 'D', '18', 9, '22.37', 11, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiempo_entrega`
--

CREATE TABLE `tiempo_entrega` (
  `idtiempo_entrega` int(11) NOT NULL,
  `tiempo` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tiempo_entrega`
--

INSERT INTO `tiempo_entrega` (`idtiempo_entrega`, `tiempo`, `estado`) VALUES
(2, '2 días', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_ensayo`
--

CREATE TABLE `tipo_ensayo` (
  `idtipo_ensayo` int(11) NOT NULL,
  `nombre_tipo_ensayo` varchar(245) COLLATE utf8_spanish2_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tipo_ensayo`
--

INSERT INTO `tipo_ensayo` (`idtipo_ensayo`, `nombre_tipo_ensayo`) VALUES
(1, 'RESISTENCIA A LA ABRASION');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_ensayo_resp`
--

CREATE TABLE `tipo_ensayo_resp` (
  `idtipo_ensayo_resp` int(11) NOT NULL,
  `rep_variable` varchar(500) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `tipo_ensayo_solicitd_idtipo_ensayo_solicitd` int(11) NOT NULL,
  `variables_ensayo_idvariables_ensayo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tipo_ensayo_resp`
--

INSERT INTO `tipo_ensayo_resp` (`idtipo_ensayo_resp`, `rep_variable`, `tipo_ensayo_solicitd_idtipo_ensayo_solicitd`, `variables_ensayo_idvariables_ensayo`) VALUES
(1, 'ANTECEDENTES', 1, 1),
(2, 'A-1', 1, 2),
(3, 'A-2', 1, 3),
(4, 'A-3', 1, 4),
(5, '23°C', 1, 5),
(6, '45', 1, 6),
(7, 'SELA POLIRETANO', 1, 7),
(8, 'A-1', 1, 8),
(9, '1', 1, 9),
(10, '2', 1, 10),
(11, 'A-2', 1, 11),
(12, '3', 1, 12),
(13, '4', 1, 13),
(14, 'A-3', 1, 14),
(15, '5', 1, 15),
(16, '6', 1, 16),
(17, 'A-1', 1, 17),
(18, '1', 1, 18),
(19, '6', 1, 19),
(20, '7', 1, 20),
(21, '8', 1, 21),
(22, '9', 1, 22),
(23, 'A-2', 1, 23),
(24, '3', 1, 24),
(25, '9', 1, 25),
(26, '0', 1, 26),
(27, 'A-3', 1, 27),
(28, '5', 1, 28),
(29, '0', 1, 29),
(30, '9', 1, 30),
(31, 'A-1', 1, 31),
(32, '7', 1, 32),
(33, '7', 1, 33),
(34, 'A-2', 1, 34),
(35, '7', 1, 35),
(36, '7', 1, 36),
(37, 'A-3', 1, 37),
(38, '7', 1, 38),
(39, '9', 1, 39),
(40, '8', 1, 40),
(41, '9', 1, 41),
(42, '678', 1, 42),
(43, '876', 1, 43),
(44, '6876', 1, 44),
(45, 'DESCRIPCION', 1, 45),
(46, 'CONCLCION', 1, 46);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_ensayo_solicitd`
--

CREATE TABLE `tipo_ensayo_solicitd` (
  `idtipo_ensayo_solicitd` int(11) NOT NULL,
  `tipo_cliente` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `solicitud_empresa_idsolicitud_empresa` int(11) DEFAULT NULL,
  `solicitud_idsolicitud` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `tipo_ensayo_idtipo_ensayo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tipo_ensayo_solicitd`
--

INSERT INTO `tipo_ensayo_solicitd` (`idtipo_ensayo_solicitd`, `tipo_cliente`, `solicitud_empresa_idsolicitud_empresa`, `solicitud_idsolicitud`, `fecha`, `tipo_ensayo_idtipo_ensayo`) VALUES
(1, 'Empresa', 2, NULL, '0000-00-00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_muestra`
--

CREATE TABLE `tipo_muestra` (
  `idtipo_muestra` int(11) NOT NULL,
  `tipo` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tipo_muestra`
--

INSERT INTO `tipo_muestra` (`idtipo_muestra`, `tipo`, `estado`) VALUES
(2, '1 Formato A4', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad`
--

CREATE TABLE `unidad` (
  `idunidad` int(11) NOT NULL,
  `nombre_unidad` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `unidad`
--

INSERT INTO `unidad` (`idunidad`, `nombre_unidad`, `estado`) VALUES
(2, 'Ciclos', 1),
(3, 'MPa', 1),
(4, 'g , %', 1),
(5, 'N , mm', 1),
(6, 'Cualitativo', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `idusuario` int(11) NOT NULL,
  `nombre_usuario` varchar(150) CHARACTER SET utf8 DEFAULT NULL,
  `cedula_usuario` varchar(13) CHARACTER SET utf8 DEFAULT NULL,
  `telefono_usuario` varchar(20) CHARACTER SET utf8 DEFAULT NULL,
  `celular_usuario` varchar(30) CHARACTER SET utf8 NOT NULL,
  `direccion_usuario` varchar(500) CHARACTER SET utf8 DEFAULT NULL,
  `email_usuario` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `login_usuario` varchar(45) CHARACTER SET utf8 NOT NULL,
  `cargo_usuario` varchar(45) CHARACTER SET utf8 DEFAULT NULL,
  `clave_usuario` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `imagen_usuario` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`idusuario`, `nombre_usuario`, `cedula_usuario`, `telefono_usuario`, `celular_usuario`, `direccion_usuario`, `email_usuario`, `login_usuario`, `cargo_usuario`, `clave_usuario`, `imagen_usuario`, `estado`) VALUES
(2, 'Amanda', '0000000000', '0000000000', '0000000000', 'Pelileo', 'amanda@gmail.com', 'amanda', 'Administrador', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 'default.png', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_permiso`
--

CREATE TABLE `usuario_permiso` (
  `idusuario_permiso` int(11) NOT NULL,
  `usuario_idusuario` int(11) NOT NULL,
  `permiso_idpermiso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario_permiso`
--

INSERT INTO `usuario_permiso` (`idusuario_permiso`, `usuario_idusuario`, `permiso_idpermiso`) VALUES
(11, 2, 1),
(12, 2, 2),
(13, 2, 3),
(14, 2, 4),
(15, 2, 5),
(16, 2, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `variables_ensayo`
--

CREATE TABLE `variables_ensayo` (
  `idvariables_ensayo` int(11) NOT NULL,
  `variable_ensayo` varchar(245) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `tipo_ensayo_idtipo_ensayo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `variables_ensayo`
--

INSERT INTO `variables_ensayo` (`idvariables_ensayo`, `variable_ensayo`, `tipo_ensayo_idtipo_ensayo`) VALUES
(1, 'v0', 1),
(2, 'v1', 1),
(3, 'v2', 1),
(4, 'v3', 1),
(5, 'v4', 1),
(6, 'v5', 1),
(7, 'v6', 1),
(8, 'v7', 1),
(9, 'v8', 1),
(10, 'v9', 1),
(11, 'v10', 1),
(12, 'v11', 1),
(13, 'v12', 1),
(14, 'v13', 1),
(15, 'v14', 1),
(16, 'v15', 1),
(17, 'v16', 1),
(18, 'v17', 1),
(19, 'v18', 1),
(20, 'v19', 1),
(21, 'v20', 1),
(22, 'v21', 1),
(23, 'v22', 1),
(24, 'v23', 1),
(25, 'v24', 1),
(26, 'v25', 1),
(27, 'v26', 1),
(28, 'v27', 1),
(29, 'v28', 1),
(30, 'v29', 1),
(31, 'v30', 1),
(32, 'v31', 1),
(33, 'v32', 1),
(34, 'v33', 1),
(35, 'v34', 1),
(36, 'v35', 1),
(37, 'v36', 1),
(38, 'v37', 1),
(39, 'v38', 1),
(40, 'v39', 1),
(41, 'v40', 1),
(42, 'v41', 1),
(43, 'v42', 1),
(44, 'v43', 1),
(45, 'v44', 1),
(46, 'v45', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`idcliente`);

--
-- Indices de la tabla `delagar_solicitud`
--
ALTER TABLE `delagar_solicitud`
  ADD PRIMARY KEY (`iddelagar_solicitud`),
  ADD KEY `fk_delagar_solicitud_solicitud1_idx` (`solicitud_idsolicitud`),
  ADD KEY `fk_delagar_solicitud_usuario1_idx` (`usuario_idusuario`),
  ADD KEY `fk_delagar_solicitud_solicitud_empresa1_idx` (`solicitud_empresa_idsolicitud_empresa`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`idempresa`);

--
-- Indices de la tabla `laboratorio`
--
ALTER TABLE `laboratorio`
  ADD PRIMARY KEY (`idlaboratorio`),
  ADD UNIQUE KEY `codigo_laboratorio` (`codigo_laboratorio`);

--
-- Indices de la tabla `metodo_ensayo`
--
ALTER TABLE `metodo_ensayo`
  ADD PRIMARY KEY (`idmetodo_ensayo`),
  ADD UNIQUE KEY `metodo` (`metodo`);

--
-- Indices de la tabla `norma_requisito`
--
ALTER TABLE `norma_requisito`
  ADD PRIMARY KEY (`idnorma_requisito`),
  ADD UNIQUE KEY `norma` (`norma`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`idpermiso`);

--
-- Indices de la tabla `precio_muestra`
--
ALTER TABLE `precio_muestra`
  ADD PRIMARY KEY (`idprecio_muestra`),
  ADD UNIQUE KEY `precio` (`precio`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`idservicios`),
  ADD KEY `fk_servicios_laboratorio_idx` (`laboratorio_idlaboratorio`),
  ADD KEY `fk_servicios_unidad1_idx` (`unidad_idunidad`),
  ADD KEY `fk_servicios_tiempo_entrega1_idx` (`tiempo_entrega_idtiempo_entrega`),
  ADD KEY `fk_servicios_precio_muestra1_idx` (`precio_muestra_idprecio_muestra`),
  ADD KEY `fk_servicios_tipo_muestra1_idx` (`tipo_muestra_idtipo_muestra`);

--
-- Indices de la tabla `servicios_metodo_ensayo`
--
ALTER TABLE `servicios_metodo_ensayo`
  ADD PRIMARY KEY (`idservicios_metodo_ensayo`),
  ADD KEY `fk_servicios_metodo_ensayo_servicios1_idx` (`servicios_idservicios`),
  ADD KEY `fk_servicios_metodo_ensayo_metodo_ensayo1_idx` (`metodo_ensayo_idmetodo_ensayo`);

--
-- Indices de la tabla `servicios_norma_requisito`
--
ALTER TABLE `servicios_norma_requisito`
  ADD PRIMARY KEY (`idservicios_norma_requisito`),
  ADD KEY `fk_servicios_norma_requisito_norma_requisito1_idx` (`norma_requisito_idnorma_requisito`),
  ADD KEY `fk_servicios_norma_requisito_servicios1_idx` (`servicios_idservicios`);

--
-- Indices de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  ADD PRIMARY KEY (`idsolicitud`),
  ADD KEY `fk_solicitud_usuario2_idx` (`usuario_idusuario`),
  ADD KEY `fk_solicitud_cliente1_idx` (`cliente_idcliente`);

--
-- Indices de la tabla `solicitud_empresa`
--
ALTER TABLE `solicitud_empresa`
  ADD PRIMARY KEY (`idsolicitud_empresa`),
  ADD KEY `fk_solicitud_usuario2_idx` (`usuario_idusuario`),
  ADD KEY `fk_solicitud_empresa_empresa1_idx` (`empresa_idempresa`);

--
-- Indices de la tabla `solicitud_ensayo`
--
ALTER TABLE `solicitud_ensayo`
  ADD PRIMARY KEY (`idsolicitud_ensayo`),
  ADD KEY `fk_solicitud_ensayo_solicitud1_idx` (`solicitud_idsolicitud`),
  ADD KEY `fk_solicitud_ensayo_servicios1_idx` (`servicios_idservicios`);

--
-- Indices de la tabla `solicitud_ensayo_empresa`
--
ALTER TABLE `solicitud_ensayo_empresa`
  ADD PRIMARY KEY (`idsolicitud_ensayo_empresa`),
  ADD KEY `fk_solicitud_ensayo_servicios1_idx` (`servicios_idservicios`),
  ADD KEY `fk_solicitud_ensayo_empresa_solicitud_empresa1_idx` (`solicitud_empresa_idsolicitud`);

--
-- Indices de la tabla `tiempo_entrega`
--
ALTER TABLE `tiempo_entrega`
  ADD PRIMARY KEY (`idtiempo_entrega`),
  ADD UNIQUE KEY `tiempo` (`tiempo`);

--
-- Indices de la tabla `tipo_ensayo`
--
ALTER TABLE `tipo_ensayo`
  ADD PRIMARY KEY (`idtipo_ensayo`);

--
-- Indices de la tabla `tipo_ensayo_resp`
--
ALTER TABLE `tipo_ensayo_resp`
  ADD PRIMARY KEY (`idtipo_ensayo_resp`),
  ADD KEY `fk_tipo_ensayo_resp_tipo_ensayo_solicitd1_idx` (`tipo_ensayo_solicitd_idtipo_ensayo_solicitd`),
  ADD KEY `fk_tipo_ensayo_resp_variables_ensayo1_idx` (`variables_ensayo_idvariables_ensayo`);

--
-- Indices de la tabla `tipo_ensayo_solicitd`
--
ALTER TABLE `tipo_ensayo_solicitd`
  ADD PRIMARY KEY (`idtipo_ensayo_solicitd`),
  ADD KEY `fk_tipo_ensayo_solicitd_solicitud_empresa1_idx` (`solicitud_empresa_idsolicitud_empresa`),
  ADD KEY `fk_tipo_ensayo_solicitd_solicitud1_idx` (`solicitud_idsolicitud`),
  ADD KEY `fk_tipo_ensayo_solicitd_tipo_ensayo1_idx` (`tipo_ensayo_idtipo_ensayo`);

--
-- Indices de la tabla `tipo_muestra`
--
ALTER TABLE `tipo_muestra`
  ADD PRIMARY KEY (`idtipo_muestra`),
  ADD UNIQUE KEY `tipo` (`tipo`);

--
-- Indices de la tabla `unidad`
--
ALTER TABLE `unidad`
  ADD PRIMARY KEY (`idunidad`),
  ADD UNIQUE KEY `nombre_unidad` (`nombre_unidad`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idusuario`);

--
-- Indices de la tabla `usuario_permiso`
--
ALTER TABLE `usuario_permiso`
  ADD PRIMARY KEY (`idusuario_permiso`),
  ADD KEY `fk_usuario_permiso_usuario1_idx` (`usuario_idusuario`),
  ADD KEY `fk_usuario_permiso_permiso1_idx` (`permiso_idpermiso`);

--
-- Indices de la tabla `variables_ensayo`
--
ALTER TABLE `variables_ensayo`
  ADD PRIMARY KEY (`idvariables_ensayo`),
  ADD KEY `fk_variables_ensayo_tipo_ensayo1_idx` (`tipo_ensayo_idtipo_ensayo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `idcliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `delagar_solicitud`
--
ALTER TABLE `delagar_solicitud`
  MODIFY `iddelagar_solicitud` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `idempresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `laboratorio`
--
ALTER TABLE `laboratorio`
  MODIFY `idlaboratorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `metodo_ensayo`
--
ALTER TABLE `metodo_ensayo`
  MODIFY `idmetodo_ensayo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `norma_requisito`
--
ALTER TABLE `norma_requisito`
  MODIFY `idnorma_requisito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `permiso`
--
ALTER TABLE `permiso`
  MODIFY `idpermiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `precio_muestra`
--
ALTER TABLE `precio_muestra`
  MODIFY `idprecio_muestra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `idservicios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `servicios_metodo_ensayo`
--
ALTER TABLE `servicios_metodo_ensayo`
  MODIFY `idservicios_metodo_ensayo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `servicios_norma_requisito`
--
ALTER TABLE `servicios_norma_requisito`
  MODIFY `idservicios_norma_requisito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  MODIFY `idsolicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `solicitud_empresa`
--
ALTER TABLE `solicitud_empresa`
  MODIFY `idsolicitud_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `solicitud_ensayo`
--
ALTER TABLE `solicitud_ensayo`
  MODIFY `idsolicitud_ensayo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `solicitud_ensayo_empresa`
--
ALTER TABLE `solicitud_ensayo_empresa`
  MODIFY `idsolicitud_ensayo_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `tiempo_entrega`
--
ALTER TABLE `tiempo_entrega`
  MODIFY `idtiempo_entrega` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipo_ensayo`
--
ALTER TABLE `tipo_ensayo`
  MODIFY `idtipo_ensayo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipo_ensayo_resp`
--
ALTER TABLE `tipo_ensayo_resp`
  MODIFY `idtipo_ensayo_resp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de la tabla `tipo_ensayo_solicitd`
--
ALTER TABLE `tipo_ensayo_solicitd`
  MODIFY `idtipo_ensayo_solicitd` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipo_muestra`
--
ALTER TABLE `tipo_muestra`
  MODIFY `idtipo_muestra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `unidad`
--
ALTER TABLE `unidad`
  MODIFY `idunidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idusuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario_permiso`
--
ALTER TABLE `usuario_permiso`
  MODIFY `idusuario_permiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `variables_ensayo`
--
ALTER TABLE `variables_ensayo`
  MODIFY `idvariables_ensayo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `delagar_solicitud`
--
ALTER TABLE `delagar_solicitud`
  ADD CONSTRAINT `fk_delagar_solicitud_solicitud1` FOREIGN KEY (`solicitud_idsolicitud`) REFERENCES `solicitud` (`idsolicitud`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_delagar_solicitud_solicitud_empresa1` FOREIGN KEY (`solicitud_empresa_idsolicitud_empresa`) REFERENCES `solicitud_empresa` (`idsolicitud_empresa`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_delagar_solicitud_usuario1` FOREIGN KEY (`usuario_idusuario`) REFERENCES `usuario` (`idusuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD CONSTRAINT `fk_servicios_laboratorio` FOREIGN KEY (`laboratorio_idlaboratorio`) REFERENCES `laboratorio` (`idlaboratorio`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_servicios_precio_muestra1` FOREIGN KEY (`precio_muestra_idprecio_muestra`) REFERENCES `precio_muestra` (`idprecio_muestra`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_servicios_tiempo_entrega1` FOREIGN KEY (`tiempo_entrega_idtiempo_entrega`) REFERENCES `tiempo_entrega` (`idtiempo_entrega`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_servicios_tipo_muestra1` FOREIGN KEY (`tipo_muestra_idtipo_muestra`) REFERENCES `tipo_muestra` (`idtipo_muestra`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_servicios_unidad1` FOREIGN KEY (`unidad_idunidad`) REFERENCES `unidad` (`idunidad`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `servicios_metodo_ensayo`
--
ALTER TABLE `servicios_metodo_ensayo`
  ADD CONSTRAINT `fk_servicios_metodo_ensayo_metodo_ensayo1` FOREIGN KEY (`metodo_ensayo_idmetodo_ensayo`) REFERENCES `metodo_ensayo` (`idmetodo_ensayo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_servicios_metodo_ensayo_servicios1` FOREIGN KEY (`servicios_idservicios`) REFERENCES `servicios` (`idservicios`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `servicios_norma_requisito`
--
ALTER TABLE `servicios_norma_requisito`
  ADD CONSTRAINT `fk_servicios_norma_requisito_norma_requisito1` FOREIGN KEY (`norma_requisito_idnorma_requisito`) REFERENCES `norma_requisito` (`idnorma_requisito`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_servicios_norma_requisito_servicios1` FOREIGN KEY (`servicios_idservicios`) REFERENCES `servicios` (`idservicios`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitud`
--
ALTER TABLE `solicitud`
  ADD CONSTRAINT `fk_solicitud_cliente1` FOREIGN KEY (`cliente_idcliente`) REFERENCES `cliente` (`idcliente`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_solicitud_usuario2` FOREIGN KEY (`usuario_idusuario`) REFERENCES `usuario` (`idusuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitud_empresa`
--
ALTER TABLE `solicitud_empresa`
  ADD CONSTRAINT `fk_solicitud_empresa_empresa1` FOREIGN KEY (`empresa_idempresa`) REFERENCES `empresa` (`idempresa`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_solicitud_usuario20` FOREIGN KEY (`usuario_idusuario`) REFERENCES `usuario` (`idusuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitud_ensayo`
--
ALTER TABLE `solicitud_ensayo`
  ADD CONSTRAINT `fk_solicitud_ensayo_servicios1` FOREIGN KEY (`servicios_idservicios`) REFERENCES `servicios` (`idservicios`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_solicitud_ensayo_solicitud1` FOREIGN KEY (`solicitud_idsolicitud`) REFERENCES `solicitud` (`idsolicitud`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitud_ensayo_empresa`
--
ALTER TABLE `solicitud_ensayo_empresa`
  ADD CONSTRAINT `fk_solicitud_ensayo_empresa_solicitud_empresa1` FOREIGN KEY (`solicitud_empresa_idsolicitud`) REFERENCES `solicitud_empresa` (`idsolicitud_empresa`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_solicitud_ensayo_servicios10` FOREIGN KEY (`servicios_idservicios`) REFERENCES `servicios` (`idservicios`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tipo_ensayo_resp`
--
ALTER TABLE `tipo_ensayo_resp`
  ADD CONSTRAINT `fk_tipo_ensayo_resp_tipo_ensayo_solicitd1` FOREIGN KEY (`tipo_ensayo_solicitd_idtipo_ensayo_solicitd`) REFERENCES `tipo_ensayo_solicitd` (`idtipo_ensayo_solicitd`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tipo_ensayo_resp_variables_ensayo1` FOREIGN KEY (`variables_ensayo_idvariables_ensayo`) REFERENCES `variables_ensayo` (`idvariables_ensayo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tipo_ensayo_solicitd`
--
ALTER TABLE `tipo_ensayo_solicitd`
  ADD CONSTRAINT `fk_tipo_ensayo_solicitd_solicitud1` FOREIGN KEY (`solicitud_idsolicitud`) REFERENCES `solicitud` (`idsolicitud`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tipo_ensayo_solicitd_solicitud_empresa1` FOREIGN KEY (`solicitud_empresa_idsolicitud_empresa`) REFERENCES `solicitud_empresa` (`idsolicitud_empresa`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tipo_ensayo_solicitd_tipo_ensayo1` FOREIGN KEY (`tipo_ensayo_idtipo_ensayo`) REFERENCES `tipo_ensayo` (`idtipo_ensayo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuario_permiso`
--
ALTER TABLE `usuario_permiso`
  ADD CONSTRAINT `fk_usuario_permiso_permiso1` FOREIGN KEY (`permiso_idpermiso`) REFERENCES `permiso` (`idpermiso`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_usuario_permiso_usuario1` FOREIGN KEY (`usuario_idusuario`) REFERENCES `usuario` (`idusuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `variables_ensayo`
--
ALTER TABLE `variables_ensayo`
  ADD CONSTRAINT `fk_variables_ensayo_tipo_ensayo1` FOREIGN KEY (`tipo_ensayo_idtipo_ensayo`) REFERENCES `tipo_ensayo` (`idtipo_ensayo`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

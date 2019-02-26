-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 26-02-2019 a las 18:39:10
-- Versión del servidor: 10.1.37-MariaDB
-- Versión de PHP: 7.3.1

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
  `cedula_cliente` varchar(20) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `codigo_cliente` varchar(30) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `nombre_cliente` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `telefono_cliente` varchar(15) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `ciudad_cliente` varchar(70) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `direccion_cliente` varchar(200) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `cargo_cliente` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `email_cliente` varchar(70) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`idcliente`, `cedula_cliente`, `codigo_cliente`, `nombre_cliente`, `telefono_cliente`, `ciudad_cliente`, `direccion_cliente`, `cargo_cliente`, `email_cliente`, `estado`) VALUES
(1, '0504353210', 'DANN567', 'DANNY GUSTAVO GARCIA GALARZA', '0996269762', 'LATACUNGA', 'VERTIENTES DEL COTOPAXI', 'EMPLEADO', 'dannyggg23@gmail.com', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `delagar_solicitud`
--

CREATE TABLE `delagar_solicitud` (
  `iddelagar_solicitud` int(11) NOT NULL,
  `solicitud_idsolicitud` int(11) NOT NULL,
  `usuario_idusuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `idempresa` int(11) NOT NULL,
  `ruc_empresa` varchar(20) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `codigo_empresa` varchar(50) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `nombre_empresa` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `ciudad_empresa` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `direccion_empresa` varchar(200) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `telefono_empresa` varchar(20) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `email_empresa` varchar(50) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `empresa`
--

INSERT INTO `empresa` (`idempresa`, `ruc_empresa`, `codigo_empresa`, `nombre_empresa`, `ciudad_empresa`, `direccion_empresa`, `telefono_empresa`, `email_empresa`, `estado`) VALUES
(1, '9889987899', '987898789', 'vcvgv', 'gv', 'gvbjh', 'vhvjbh', 'vjhbjh', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio`
--

CREATE TABLE `laboratorio` (
  `idlaboratorio` int(11) NOT NULL,
  `nombre_laboratorio` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `codigo_laboratorio` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `laboratorio`
--

INSERT INTO `laboratorio` (`idlaboratorio`, `nombre_laboratorio`, `codigo_laboratorio`, `estado`) VALUES
(1, 'LABA1', 'LAB000367', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodo_ensayo`
--

CREATE TABLE `metodo_ensayo` (
  `idmetodo_ensayo` int(11) NOT NULL,
  `metodo` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `descripcion_ensayo` varchar(500) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `metodo_ensayo`
--

INSERT INTO `metodo_ensayo` (`idmetodo_ensayo`, `metodo`, `descripcion_ensayo`, `estado`) VALUES
(1, 'ID DJEDJK', 'KJUGJYBFGHU NGYUN IMHMY MMY YYMHKJ JNJN JNJKN JBJBHB HJJH', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `norma_requisito`
--

CREATE TABLE `norma_requisito` (
  `idnorma_requisito` int(11) NOT NULL,
  `norma` varchar(200) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `descripcion_requisito` varchar(500) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `norma_requisito`
--

INSERT INTO `norma_requisito` (`idnorma_requisito`, `norma`, `descripcion_requisito`, `estado`) VALUES
(1, 'INEN 67', 'JHGIUGJBNJW WEUHDUWE UYNYU YUNGUY GUNG NUGNTU GTT GNTB T GN TGN TN GT T N TF TN G GUNGUNG NTYFBBFYG', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `precio_muestra`
--

CREATE TABLE `precio_muestra` (
  `idprecio_muestra` int(11) NOT NULL,
  `precio` varchar(20) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `precio_muestra`
--

INSERT INTO `precio_muestra` (`idprecio_muestra`, `precio`, `estado`) VALUES
(1, '20.50', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `nombre` varchar(100) COLLATE utf8_spanish2_ci NOT NULL,
  `idservicios` int(11) NOT NULL,
  `laboratorio_idlaboratorio` int(11) NOT NULL,
  `unidad_idunidad` int(11) NOT NULL,
  `tiempo_entrega_idtiempo_entrega` int(11) NOT NULL,
  `precio_muestra_idprecio_muestra` int(11) NOT NULL,
  `tipo_muestra_idtipo_muestra` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_metodo_ensayo`
--

CREATE TABLE `servicios_metodo_ensayo` (
  `idservicios_metodo_ensayo` int(11) NOT NULL,
  `servicios_idservicios` int(11) NOT NULL,
  `metodo_ensayo_idmetodo_ensayo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_norma_requisito`
--

CREATE TABLE `servicios_norma_requisito` (
  `idservicios_norma_requisito` int(11) NOT NULL,
  `norma_requisito_idnorma_requisito` int(11) NOT NULL,
  `servicios_idservicios` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud`
--

CREATE TABLE `solicitud` (
  `idsolicitud` int(11) NOT NULL,
  `numero_solicitud` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `numero_orden_trabajo_solicitud` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `fecha_solicitud` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `tipo_cliente_solicitud` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `observaciones` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `forma_de_pago` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `fecha_estimada_solicitud` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `total_solicitud` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `usuario_idusuario` int(11) NOT NULL,
  `tipo_cliente` varchar(45) COLLATE utf8_spanish2_ci NOT NULL,
  `empresa_idempresa` int(11) DEFAULT NULL,
  `cliente_idcliente` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_ensayo`
--

CREATE TABLE `solicitud_ensayo` (
  `idsolicitud_ensayo` int(11) NOT NULL,
  `descripcion_solicitud_ensayo` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `marca_solicitud_ensayo` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `cantidad` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `solicitud_idsolicitud` int(11) NOT NULL,
  `servicios_idservicios` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiempo_entrega`
--

CREATE TABLE `tiempo_entrega` (
  `idtiempo_entrega` int(11) NOT NULL,
  `tiempo` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tiempo_entrega`
--

INSERT INTO `tiempo_entrega` (`idtiempo_entrega`, `tiempo`, `estado`) VALUES
(1, '2 DIAS', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_muestra`
--

CREATE TABLE `tipo_muestra` (
  `idtipo_muestra` int(11) NOT NULL,
  `tipo` varchar(200) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tipo_muestra`
--

INSERT INTO `tipo_muestra` (`idtipo_muestra`, `tipo`, `estado`) VALUES
(1, 'MMMMM', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad`
--

CREATE TABLE `unidad` (
  `idunidad` int(11) NOT NULL,
  `nombre_unidad` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `idusuario` int(11) NOT NULL,
  `nombre_usuario` varchar(150) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `cedula_usuario` varchar(13) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `telefono_usuario` varchar(20) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `ciudad_usuario` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `direccion_usuario` varchar(500) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `email_usuario` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `tipo_usuario` varchar(45) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `clave_usuario` varchar(100) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `imagen` varchar(50) COLLATE utf8_spanish2_ci DEFAULT NULL,
  `estado` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`idusuario`, `nombre_usuario`, `cedula_usuario`, `telefono_usuario`, `ciudad_usuario`, `direccion_usuario`, `email_usuario`, `tipo_usuario`, `clave_usuario`, `imagen`, `estado`) VALUES
(1, 'DAJNJKNJ HUHNH MHIHI HUHMMUH', '987678987', '87678987', 'GNYJGYMYHYH', 'YGNYNGMY HLJHIUB HBLBSDUFIF FJIWEJFWEI WEFWEU WEFWEFWEFWEFWE', 'JNUJWENFUWENUFIWEFWEF', 'JNWEIVNEVWEV', '12345', '1551194154.png', 1);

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
  ADD KEY `fk_delagar_solicitud_usuario1_idx` (`usuario_idusuario`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`idempresa`);

--
-- Indices de la tabla `laboratorio`
--
ALTER TABLE `laboratorio`
  ADD PRIMARY KEY (`idlaboratorio`);

--
-- Indices de la tabla `metodo_ensayo`
--
ALTER TABLE `metodo_ensayo`
  ADD PRIMARY KEY (`idmetodo_ensayo`);

--
-- Indices de la tabla `norma_requisito`
--
ALTER TABLE `norma_requisito`
  ADD PRIMARY KEY (`idnorma_requisito`);

--
-- Indices de la tabla `precio_muestra`
--
ALTER TABLE `precio_muestra`
  ADD PRIMARY KEY (`idprecio_muestra`);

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
  ADD KEY `fk_solicitud_empresa1_idx` (`empresa_idempresa`),
  ADD KEY `fk_solicitud_cliente1_idx` (`cliente_idcliente`);

--
-- Indices de la tabla `solicitud_ensayo`
--
ALTER TABLE `solicitud_ensayo`
  ADD PRIMARY KEY (`idsolicitud_ensayo`),
  ADD KEY `fk_solicitud_ensayo_solicitud1_idx` (`solicitud_idsolicitud`),
  ADD KEY `fk_solicitud_ensayo_servicios1_idx` (`servicios_idservicios`);

--
-- Indices de la tabla `tiempo_entrega`
--
ALTER TABLE `tiempo_entrega`
  ADD PRIMARY KEY (`idtiempo_entrega`);

--
-- Indices de la tabla `tipo_muestra`
--
ALTER TABLE `tipo_muestra`
  ADD PRIMARY KEY (`idtipo_muestra`);

--
-- Indices de la tabla `unidad`
--
ALTER TABLE `unidad`
  ADD PRIMARY KEY (`idunidad`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idusuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `idcliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `idlaboratorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `metodo_ensayo`
--
ALTER TABLE `metodo_ensayo`
  MODIFY `idmetodo_ensayo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `norma_requisito`
--
ALTER TABLE `norma_requisito`
  MODIFY `idnorma_requisito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `precio_muestra`
--
ALTER TABLE `precio_muestra`
  MODIFY `idprecio_muestra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `idservicios` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios_metodo_ensayo`
--
ALTER TABLE `servicios_metodo_ensayo`
  MODIFY `idservicios_metodo_ensayo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios_norma_requisito`
--
ALTER TABLE `servicios_norma_requisito`
  MODIFY `idservicios_norma_requisito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  MODIFY `idsolicitud` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitud_ensayo`
--
ALTER TABLE `solicitud_ensayo`
  MODIFY `idsolicitud_ensayo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tiempo_entrega`
--
ALTER TABLE `tiempo_entrega`
  MODIFY `idtiempo_entrega` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipo_muestra`
--
ALTER TABLE `tipo_muestra`
  MODIFY `idtipo_muestra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `unidad`
--
ALTER TABLE `unidad`
  MODIFY `idunidad` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idusuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `delagar_solicitud`
--
ALTER TABLE `delagar_solicitud`
  ADD CONSTRAINT `fk_delagar_solicitud_solicitud1` FOREIGN KEY (`solicitud_idsolicitud`) REFERENCES `solicitud` (`idsolicitud`) ON DELETE NO ACTION ON UPDATE NO ACTION,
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
  ADD CONSTRAINT `fk_solicitud_empresa1` FOREIGN KEY (`empresa_idempresa`) REFERENCES `empresa` (`idempresa`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_solicitud_usuario2` FOREIGN KEY (`usuario_idusuario`) REFERENCES `usuario` (`idusuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitud_ensayo`
--
ALTER TABLE `solicitud_ensayo`
  ADD CONSTRAINT `fk_solicitud_ensayo_servicios1` FOREIGN KEY (`servicios_idservicios`) REFERENCES `servicios` (`idservicios`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_solicitud_ensayo_solicitud1` FOREIGN KEY (`solicitud_idsolicitud`) REFERENCES `solicitud` (`idsolicitud`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-12-2019 a las 12:12:10
-- Versión del servidor: 10.1.35-MariaDB
-- Versión de PHP: 7.2.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dbpac`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `abogados`
--

CREATE TABLE `abogados` (
  `id_abogado` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `telefono` text NOT NULL,
  `notas` text,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `afiliados`
--

CREATE TABLE `afiliados` (
  `id_afiliado` int(11) NOT NULL,
  `idInt` int(11) NOT NULL,
  `tipoAlta` text NOT NULL,
  `fechaAlta` date NOT NULL,
  `mieDes` text,
  `nombre` text NOT NULL,
  `apPat` text NOT NULL,
  `apMat` text NOT NULL,
  `identificacion` text NOT NULL,
  `numId` text NOT NULL,
  `sexo` text NOT NULL,
  `edoCivil` text NOT NULL,
  `circulo` int(11) NOT NULL,
  `empadronado` text NOT NULL,
  `escolaridad` text NOT NULL,
  `estudiante` text NOT NULL,
  `telefono` text NOT NULL,
  `celular` text NOT NULL,
  `mail` text NOT NULL,
  `situacion` text NOT NULL,
  `indoSit` text,
  `saldo` int(11) NOT NULL,
  `calle` text NOT NULL,
  `escalera` text NOT NULL,
  `piso` text NOT NULL,
  `puerta` text NOT NULL,
  `poblacion` text NOT NULL,
  `cpostal` text NOT NULL,
  `reside` text NOT NULL,
  `condiciones` text NOT NULL,
  `posesion` text NOT NULL,
  `apoderado` text NOT NULL,
  `desahucio` text NOT NULL,
  `abogado` text NOT NULL,
  `servicios` text NOT NULL,
  `mesas` text NOT NULL,
  `empleo` text NOT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `apoyos`
--

CREATE TABLE `apoyos` (
  `id_apoyo` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `frec` text NOT NULL,
  `mon` int(11) NOT NULL,
  `monAnu` int(11) NOT NULL,
  `apoyo` text NOT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(45) NOT NULL,
  `telefono` varchar(45) NOT NULL,
  `id_promotor` int(11) NOT NULL,
  `condicion` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuotas`
--

CREATE TABLE `cuotas` (
  `id_cuota` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `fecha` text NOT NULL,
  `ano` text NOT NULL,
  `monto` int(11) NOT NULL,
  `tipo` text NOT NULL,
  `fecPag` datetime DEFAULT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `desahucio`
--

CREATE TABLE `desahucio` (
  `id_desahucio` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `notas` text NOT NULL,
  `status` text NOT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `egresos`
--

CREATE TABLE `egresos` (
  `id_egreso` int(11) NOT NULL,
  `id_orden` int(11) DEFAULT NULL,
  `monto` int(11) NOT NULL,
  `tipo` text NOT NULL,
  `fecha` datetime NOT NULL,
  `notas` text,
  `condicion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos`
--

CREATE TABLE `ingresos` (
  `id_ingreso` int(11) NOT NULL,
  `id_cuota` int(11) DEFAULT NULL,
  `monto` int(11) NOT NULL,
  `tipo` text NOT NULL,
  `fecha` datetime NOT NULL,
  `notas` text,
  `condicion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE `mesas` (
  `id_mesas` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `telefono` text NOT NULL,
  `notas` text NOT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes`
--

CREATE TABLE `ordenes` (
  `id_orden` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `descripcion` text NOT NULL,
  `monto` int(11) NOT NULL,
  `notas` text NOT NULL,
  `saldo` int(11) NOT NULL,
  `pagada` text NOT NULL,
  `condicion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `id_permiso` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`id_permiso`, `nombre`) VALUES
(1, 'Afiliados'),
(2, 'Egresos'),
(3, 'Ingresos'),
(4, 'Cuotas'),
(5, 'Promotores'),
(6, 'Clientes'),
(7, 'Rsociales'),
(8, 'usuario'),
(9, 'permiso'),
(10, 'Escritorio'),
(11, 'Consultat'),
(12, 'Consultae'),
(13, 'Consultai'),
(14, 'Ordenes'),
(15, 'Desahucios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `problemas`
--

CREATE TABLE `problemas` (
  `id_problemas` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `problema` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id_reportes` int(11) NOT NULL,
  `id_tipo_transaccion` int(11) NOT NULL,
  `id_rsocial` int(11) NOT NULL,
  `id_promotor` int(11) NOT NULL,
  `rfc` varchar(13) NOT NULL,
  `concepto` varchar(45) NOT NULL,
  `subtotal` float NOT NULL,
  `monto` float NOT NULL,
  `numFactura` text NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_cliente` int(11) NOT NULL,
  `efectivo` float NOT NULL,
  `transferencia` float NOT NULL,
  `acumuladoIngresos` float DEFAULT NULL,
  `saldoIngresos` float DEFAULT NULL,
  `saldoPuebla` float DEFAULT NULL,
  `acumuladoEgresos` float DEFAULT NULL,
  `saldoEgresos` float DEFAULT NULL,
  `saldoComision` float DEFAULT NULL,
  `comisionInterna` float DEFAULT NULL,
  `saldoUtilidad` float DEFAULT NULL,
  `condicion` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='	';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `saldo`
--

CREATE TABLE `saldo` (
  `id_saldo` int(11) NOT NULL,
  `dMov` text,
  `fecha` datetime NOT NULL,
  `monto` int(11) NOT NULL,
  `condicion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicios` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `telefono` text NOT NULL,
  `notas` text NOT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solvencia`
--

CREATE TABLE `solvencia` (
  `id_ingresos` int(11) NOT NULL,
  `id_afiliado` int(11) NOT NULL,
  `ingMens` int(11) NOT NULL,
  `cobros` int(11) NOT NULL,
  `ingAnual` int(11) NOT NULL,
  `ingTotal` int(11) NOT NULL,
  `condicion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_transacciones`
--

CREATE TABLE `tipo_transacciones` (
  `id_tipo_transaccion` int(11) NOT NULL,
  `concepto` varchar(45) NOT NULL,
  `comisionI` float DEFAULT NULL,
  `comision` float DEFAULT NULL COMMENT 'La suma de comisionI + utilidad',
  `utilidad` float DEFAULT NULL,
  `fondeo` float NOT NULL COMMENT 'se va a la bolsa de Disponible',
  `puebla` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `direccion` varchar(70) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `cargo` varchar(20) DEFAULT NULL,
  `login` varchar(20) NOT NULL,
  `clave` varchar(64) NOT NULL,
  `condicion` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='	';

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `direccion`, `telefono`, `email`, `cargo`, `login`, `clave`, `condicion`) VALUES
(43, 'admin8', '', '', '', '', 'admin8', 'd52092671b4141fd5d9281d0b03d3644128b185b4243c3733fd04705a6ffe1c5', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_permiso`
--

CREATE TABLE `usuario_permiso` (
  `id_usuario_permiso` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='	';

--
-- Volcado de datos para la tabla `usuario_permiso`
--

INSERT INTO `usuario_permiso` (`id_usuario_permiso`, `id_usuario`, `id_permiso`) VALUES
(97, 43, 1),
(98, 43, 2),
(99, 43, 3),
(100, 43, 4),
(101, 43, 5),
(102, 43, 6),
(103, 43, 7),
(104, 43, 8),
(105, 43, 9),
(106, 43, 10),
(107, 43, 11),
(108, 43, 12),
(109, 43, 13),
(110, 43, 14),
(111, 43, 15);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `abogados`
--
ALTER TABLE `abogados`
  ADD PRIMARY KEY (`id_abogado`);

--
-- Indices de la tabla `afiliados`
--
ALTER TABLE `afiliados`
  ADD PRIMARY KEY (`id_afiliado`),
  ADD UNIQUE KEY `idInt` (`idInt`);

--
-- Indices de la tabla `apoyos`
--
ALTER TABLE `apoyos`
  ADD PRIMARY KEY (`id_apoyo`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `cuotas`
--
ALTER TABLE `cuotas`
  ADD PRIMARY KEY (`id_cuota`);

--
-- Indices de la tabla `desahucio`
--
ALTER TABLE `desahucio`
  ADD PRIMARY KEY (`id_desahucio`);

--
-- Indices de la tabla `egresos`
--
ALTER TABLE `egresos`
  ADD PRIMARY KEY (`id_egreso`);

--
-- Indices de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id_ingreso`);

--
-- Indices de la tabla `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id_mesas`);

--
-- Indices de la tabla `ordenes`
--
ALTER TABLE `ordenes`
  ADD PRIMARY KEY (`id_orden`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`id_permiso`);

--
-- Indices de la tabla `problemas`
--
ALTER TABLE `problemas`
  ADD PRIMARY KEY (`id_problemas`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id_reportes`) USING BTREE,
  ADD KEY `fk_transacciones_usuario` (`id_usuario`) USING BTREE,
  ADD KEY `fk_transacciones_tipotransaccion` (`id_tipo_transaccion`) USING BTREE,
  ADD KEY `fk_transacciones_cliente` (`id_cliente`) USING BTREE,
  ADD KEY `fk_transacciones_rsocial` (`id_rsocial`) USING BTREE,
  ADD KEY `fk_transacciones_promotor` (`id_promotor`) USING BTREE;

--
-- Indices de la tabla `saldo`
--
ALTER TABLE `saldo`
  ADD PRIMARY KEY (`id_saldo`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicios`);

--
-- Indices de la tabla `solvencia`
--
ALTER TABLE `solvencia`
  ADD PRIMARY KEY (`id_ingresos`);

--
-- Indices de la tabla `tipo_transacciones`
--
ALTER TABLE `tipo_transacciones`
  ADD PRIMARY KEY (`id_tipo_transaccion`) USING BTREE;

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `fk_usuario_login` (`id_usuario`);

--
-- Indices de la tabla `usuario_permiso`
--
ALTER TABLE `usuario_permiso`
  ADD PRIMARY KEY (`id_usuario_permiso`),
  ADD KEY `fk_usuariopermiso_usuario` (`id_usuario`),
  ADD KEY `fk_usuariopermiso_permiso` (`id_permiso`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `abogados`
--
ALTER TABLE `abogados`
  MODIFY `id_abogado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `afiliados`
--
ALTER TABLE `afiliados`
  MODIFY `id_afiliado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `apoyos`
--
ALTER TABLE `apoyos`
  MODIFY `id_apoyo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cuotas`
--
ALTER TABLE `cuotas`
  MODIFY `id_cuota` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `desahucio`
--
ALTER TABLE `desahucio`
  MODIFY `id_desahucio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `egresos`
--
ALTER TABLE `egresos`
  MODIFY `id_egreso` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id_ingreso` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id_mesas` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ordenes`
--
ALTER TABLE `ordenes`
  MODIFY `id_orden` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `permiso`
--
ALTER TABLE `permiso`
  MODIFY `id_permiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `problemas`
--
ALTER TABLE `problemas`
  MODIFY `id_problemas` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id_reportes` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `saldo`
--
ALTER TABLE `saldo`
  MODIFY `id_saldo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicios` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solvencia`
--
ALTER TABLE `solvencia`
  MODIFY `id_ingresos` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipo_transacciones`
--
ALTER TABLE `tipo_transacciones`
  MODIFY `id_tipo_transaccion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `usuario_permiso`
--
ALTER TABLE `usuario_permiso`
  MODIFY `id_usuario_permiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

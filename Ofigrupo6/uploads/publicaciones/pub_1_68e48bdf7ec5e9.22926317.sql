-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-09-2025 a las 20:03:06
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
-- Base de datos: `bd_vicmac`
--
-- Crear base de datos si no existe
CREATE DATABASE IF NOT EXISTS `bd_vicmac` 
  DEFAULT CHARACTER SET utf8 
  COLLATE utf8_general_ci;

-- Seleccionar la base de datos
USE `bd_vicmac`;
-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clases`
--

CREATE TABLE `clases` (
  `idclases` int(11) NOT NULL,
  `nom_clase` varchar(45) DEFAULT NULL,
  `codel` varchar(45) DEFAULT NULL,
  `cuenta_iduser` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `clases`
--

INSERT INTO `clases` (`idclases`, `nom_clase`, `codel`, `cuenta_iduser`) VALUES
(1, '', '852e4a0d', 2147483647),
(2, 'jyjjygjgyjygjyg', 'd7842c7a', 2147483647),
(3, 'dsaddsad', '0cc0300c', 2147483647),
(4, 'weawa', '72ecbdfe', 2147483647),
(5, 'ewewqe', '2b969cef', 2147483647),
(6, 'Matematicas', '6ab700d1', 1252413),
(9, 'Lenguaje5toSec', 'b0763486', 1252413);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuenta`
--

CREATE TABLE `cuenta` (
  `iduser` int(11) NOT NULL,
  `contra` varchar(45) DEFAULT NULL,
  `rol` varchar(45) DEFAULT NULL,
  `bloqueado` binary(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `cuenta`
--

INSERT INTO `cuenta` (`iduser`, `contra`, `rol`, `bloqueado`) VALUES
(1001, 'admin123', 'administrador', 0x30),
(1252413, '1441', 'profesor', 0x30),
(1252417, 'wazaxd', 'estudiante', 0x30),
(9692834, 'tomas12', 'estudiante', 0x30),
(31321312, '', 'profesor', 0x30),
(125241734, 'wazaxd', 'estudiante', 0x30),
(2147483647, '101010', 'profesor', 0x30);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuenta_has_clases`
--

CREATE TABLE `cuenta_has_clases` (
  `cuenta_iduser` int(11) NOT NULL,
  `clases_idclases` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrega`
--

CREATE TABLE `entrega` (
  `tarea_idtarea` int(11) NOT NULL,
  `cuenta_iduser` int(11) NOT NULL,
  `nota` varchar(45) DEFAULT NULL,
  `f_entrega` varchar(45) DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info`
--

CREATE TABLE `info` (
  `ci` int(11) NOT NULL,
  `nom` varchar(45) DEFAULT NULL,
  `paterno` varchar(45) DEFAULT NULL,
  `materno` varchar(45) DEFAULT NULL,
  `fecha_n` date DEFAULT NULL,
  `direc` varchar(45) DEFAULT NULL,
  `rude` int(11) DEFAULT NULL,
  `curso` varchar(45) DEFAULT NULL,
  `telefono` varchar(45) DEFAULT NULL,
  `cuenta_iduser` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `info`
--

INSERT INTO `info` (`ci`, `nom`, `paterno`, `materno`, `fecha_n`, `direc`, `rude`, `curso`, `telefono`, `cuenta_iduser`) VALUES
(1252413, 'Pakito', 'xd', 'Cambiado', '2003-08-21', 'Av. Siempre Viva', 1254, '6to Secc', '12345821', 1252413),
(1252417, 'pako', 'Estudiante', 'dos', '2025-08-21', 'lol', 1235, NULL, '1234588', 1252417),
(9692834, 'Tomas', 'Zapata', 'Ortiz', '2003-12-01', 'Av Enrique Segoviano', 75473, NULL, '75472635', 9692834),
(31321312, '', '', '', '0000-00-00', '', 2147483647, NULL, '', 31321312),
(125241734, 'pako', 'xd', 'Estudiante', '2025-08-21', 'lol', 1235454, NULL, '1234588', 125241734),
(2147483647, 'dsadsad', 'jajjajaa', 'jeejjeje', '2016-05-31', '2da Circunvalacion', 2147483647, NULL, '55454535', 2147483647);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicaciones`
--

CREATE TABLE `publicaciones` (
  `idpublicaciones` int(11) NOT NULL,
  `contenido` text NOT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `f_crea` datetime NOT NULL,
  `f_edit` datetime DEFAULT NULL,
  `autor_id` int(11) NOT NULL,
  `clases_idclases` int(11) NOT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarea`
--

CREATE TABLE `tarea` (
  `idtarea` int(11) NOT NULL,
  `titulo` varchar(45) DEFAULT NULL,
  `desc` varchar(45) DEFAULT NULL,
  `tema` varchar(45) DEFAULT NULL,
  `nota` varchar(45) DEFAULT NULL,
  `clases_idclases` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clases`
--
ALTER TABLE `clases`
  ADD PRIMARY KEY (`idclases`),
  ADD KEY `fk_clases_cuenta1_idx` (`cuenta_iduser`);

--
-- Indices de la tabla `cuenta`
--
ALTER TABLE `cuenta`
  ADD PRIMARY KEY (`iduser`);

--
-- Indices de la tabla `cuenta_has_clases`
--
ALTER TABLE `cuenta_has_clases`
  ADD PRIMARY KEY (`cuenta_iduser`,`clases_idclases`),
  ADD KEY `fk_cuenta_has_clases_clases1_idx` (`clases_idclases`),
  ADD KEY `fk_cuenta_has_clases_cuenta1_idx` (`cuenta_iduser`);

--
-- Indices de la tabla `entrega`
--
ALTER TABLE `entrega`
  ADD PRIMARY KEY (`tarea_idtarea`,`cuenta_iduser`),
  ADD KEY `fk_tarea_has_cuenta_cuenta1_idx` (`cuenta_iduser`),
  ADD KEY `fk_tarea_has_cuenta_tarea1_idx` (`tarea_idtarea`);

--
-- Indices de la tabla `info`
--
ALTER TABLE `info`
  ADD PRIMARY KEY (`ci`,`cuenta_iduser`),
  ADD KEY `fk_info_cuenta_idx` (`cuenta_iduser`);

--
-- Indices de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD PRIMARY KEY (`idpublicaciones`),
  ADD KEY `fk_publicaciones_clases1_idx` (`clases_idclases`),
  ADD KEY `fk_publicaciones_autor_idx` (`autor_id`);

--
-- Indices de la tabla `tarea`
--
ALTER TABLE `tarea`
  ADD PRIMARY KEY (`idtarea`),
  ADD KEY `fk_tarea_clases1_idx` (`clases_idclases`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clases`
--
ALTER TABLE `clases`
  MODIFY `idclases` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  MODIFY `idpublicaciones` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `tarea`
--
ALTER TABLE `tarea`
  MODIFY `idtarea` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clases`
--
ALTER TABLE `clases`
  ADD CONSTRAINT `fk_clases_cuenta1` FOREIGN KEY (`cuenta_iduser`) REFERENCES `cuenta` (`iduser`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `cuenta_has_clases`
--
ALTER TABLE `cuenta_has_clases`
  ADD CONSTRAINT `fk_cuenta_has_clases_clases1` FOREIGN KEY (`clases_idclases`) REFERENCES `clases` (`idclases`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_cuenta_has_clases_cuenta1` FOREIGN KEY (`cuenta_iduser`) REFERENCES `cuenta` (`iduser`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `entrega`
--
ALTER TABLE `entrega`
  ADD CONSTRAINT `fk_tarea_has_cuenta_cuenta1` FOREIGN KEY (`cuenta_iduser`) REFERENCES `cuenta` (`iduser`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tarea_has_cuenta_tarea1` FOREIGN KEY (`tarea_idtarea`) REFERENCES `tarea` (`idtarea`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `info`
--
ALTER TABLE `info`
  ADD CONSTRAINT `fk_info_cuenta` FOREIGN KEY (`cuenta_iduser`) REFERENCES `cuenta` (`iduser`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD CONSTRAINT `fk_publicaciones_autor` FOREIGN KEY (`autor_id`) REFERENCES `cuenta` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_publicaciones_clases1` FOREIGN KEY (`clases_idclases`) REFERENCES `clases` (`idclases`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tarea`
--
ALTER TABLE `tarea`
  ADD CONSTRAINT `fk_tarea_clases1` FOREIGN KEY (`clases_idclases`) REFERENCES `clases` (`idclases`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

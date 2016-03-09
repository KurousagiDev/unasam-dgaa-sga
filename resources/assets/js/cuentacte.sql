-- phpMyAdmin SQL Dump
-- version 4.0.10.7
-- http://www.phpmyadmin.net
--
-- Servidor: localhost
-- Tiempo de generación: 07-03-2016 a las 00:30:08
-- Versión del servidor: 5.6.26-cll-lve
-- Versión de PHP: 5.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `killpu_llaxta`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentacte`
--

CREATE TABLE IF NOT EXISTS `cuentacte` (
  `idcuentacte` int(11) NOT NULL,
  `idproveedor` int(11) NOT NULL,
  `idbanco` int(11) NOT NULL,
  `cuentacte` varchar(80) DEFAULT NULL,
  `idmoneda` int(11) DEFAULT NULL,
  `estado` char(1) DEFAULT NULL,
  PRIMARY KEY (`idcuentacte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `cuentacte`
--

INSERT INTO `cuentacte` (`idcuentacte`, `idproveedor`, `idbanco`, `cuentacte`, `idmoneda`, `estado`) VALUES
(1, 3, 1, '192-2235974-0-94', 1, 'A'),
(2, 19, 1, '002-191-001958832080-54', 1, 'A');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

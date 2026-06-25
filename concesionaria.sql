-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-09-2025 a las 21:54:08
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `concesionaria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `apellido`, `email`, `telefono`, `direccion`) VALUES
(1, 'Carlos Eduardo', 'Aranda', 'eduardoaranda74@gmail.com', '01123981186', 'El gorrion 1663'),
(2, 'Macarena', 'Zarza', 'macazarzaar.macarena@gmail.com', '1123871375', 'El gorrion 1663'),
(3, 'Benicio', 'Aranda', 'Beniaranda@gmail.com', '1123981188', 'El gorrion 1663');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos_y_compras`
--

CREATE TABLE `pedidos_y_compras` (
  `id_compra` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_vehiculo` int(11) DEFAULT NULL,
  `fecha_compra` date NOT NULL,
  `monto_final` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sugerencias_y_preguntas`
--

CREATE TABLE `sugerencias_y_preguntas` (
  `id_mensaje` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `tipo_mensaje` enum('sugerencia','pregunta') NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_recibido` datetime NOT NULL,
  `estado` enum('pendiente','respondido') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id_vehiculo` int(11) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `anio` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('disponible','vendido','reservado') NOT NULL DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id_vehiculo`, `marca`, `modelo`, `anio`, `precio`, `descripcion`, `estado`) VALUES
(19, 'fiat', 'jeep', 2025, 1200000.00, 'Exelente SUV de ciudad', 'disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculo_imagenes`
--

CREATE TABLE `vehiculo_imagenes` (
  `id_imagen` int(11) NOT NULL,
  `id_vehiculo` int(11) NOT NULL,
  `ruta_imagen` varchar(255) NOT NULL,
  `orden` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vehiculo_imagenes`
--

INSERT INTO `vehiculo_imagenes` (`id_imagen`, `id_vehiculo`, `ruta_imagen`, `orden`) VALUES
(1, 19, 'imagenes/vehiculos_uploads/vehiculo_68d2f55bb137e.webp', 0),
(2, 19, 'imagenes/vehiculos_uploads/vehiculo_68d2f55bb2f2d.webp', 0),
(3, 19, 'imagenes/vehiculos_uploads/vehiculo_68d2f55bb49ee.webp', 0),
(4, 19, 'imagenes/vehiculos_uploads/vehiculo_68d2f55bb7e14.webp', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `pedidos_y_compras`
--
ALTER TABLE `pedidos_y_compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_vehiculo` (`id_vehiculo`);

--
-- Indices de la tabla `sugerencias_y_preguntas`
--
ALTER TABLE `sugerencias_y_preguntas`
  ADD PRIMARY KEY (`id_mensaje`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id_vehiculo`);

--
-- Indices de la tabla `vehiculo_imagenes`
--
ALTER TABLE `vehiculo_imagenes`
  ADD PRIMARY KEY (`id_imagen`),
  ADD KEY `id_vehiculo` (`id_vehiculo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pedidos_y_compras`
--
ALTER TABLE `pedidos_y_compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `sugerencias_y_preguntas`
--
ALTER TABLE `sugerencias_y_preguntas`
  MODIFY `id_mensaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `vehiculo_imagenes`
--
ALTER TABLE `vehiculo_imagenes`
  MODIFY `id_imagen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pedidos_y_compras`
--
ALTER TABLE `pedidos_y_compras`
  ADD CONSTRAINT `pedidos_y_compras_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `pedidos_y_compras_ibfk_2` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculos` (`id_vehiculo`);

--
-- Filtros para la tabla `sugerencias_y_preguntas`
--
ALTER TABLE `sugerencias_y_preguntas`
  ADD CONSTRAINT `sugerencias_y_preguntas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `vehiculo_imagenes`
--
ALTER TABLE `vehiculo_imagenes`
  ADD CONSTRAINT `vehiculo_imagenes_ibfk_1` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculos` (`id_vehiculo`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

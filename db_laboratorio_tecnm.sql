-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
<<<<<<< HEAD
-- Tiempo de generación: 07-12-2026 a las 18:41:01
=======
-- Tiempo de generación: 29-11-2026 a las 04:14:11
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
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
-- Base de datos: `db_laboratorio_tecnm`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id_equipo` int(11) NOT NULL,
  `codigo_inventario` varchar(30) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `estado` enum('disponible','prestado','mantenimiento') DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`id_equipo`, `codigo_inventario`, `nombre_equipo`, `categoria`, `estado`) VALUES
(1, 'LAB-LAP-001', 'Laptop Dell Latitude 5420', 'Laptop', 'mantenimiento');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id_prestamo` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `no_control` varchar(20) NOT NULL,
  `nombre_solicitante` varchar(120) NOT NULL,
  `fecha_prestamo` datetime NOT NULL,
  `fecha_devolucion_estimada` datetime NOT NULL,
  `fecha_devolucion_real` datetime DEFAULT NULL,
  `estatus_prestamo` enum('activo','devuelto','retrasado') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id_prestamo`, `id_equipo`, `no_control`, `nombre_solicitante`, `fecha_prestamo`, `fecha_devolucion_estimada`, `fecha_devolucion_real`, `estatus_prestamo`) VALUES
(1, 1, 'C221250223', 'Pamela', '2026-11-29 04:03:00', '2026-11-30 13:00:00', '2026-11-29 04:09:39', 'devuelto');

<<<<<<< HEAD
-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','encargado') NOT NULL DEFAULT 'encargado',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `correo`, `password`, `rol`, `activo`, `creado_en`) VALUES
(1, 'AdminGG', 'admin', 'admin@tecnm.mx', '$2y$10$cveSdAJrKr8RQPDbnJtnr.O3njvQbnE7EsWHFM3xB5vEhUvzmNYsO', 'admin', 1, '2026-12-07 09:51:52'),
(3, 'Pamela Vicario', 'pam', 'pam@gmail.com', '$2y$10$BJa6g47Zb2PNUkYNDp1T4.kGAMIclNb/ZN7tzcVJwP49ZII1xdvJS', 'encargado', 1, '2026-12-07 09:54:48'),
(4, 'kasi', 'merito', 'kasimerito@gmail.com', '$2y$10$flEicCuAVRG4.XLPnfqre.9fcfWNAJ64jGO.4vjPtvndb1hGG0gnO', 'encargado', 1, '2026-12-07 10:23:24');

=======
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id_equipo`),
  ADD UNIQUE KEY `codigo_inventario` (`codigo_inventario`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id_prestamo`),
  ADD KEY `id_equipo` (`id_equipo`);

--
<<<<<<< HEAD
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
=======
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `equipos`
--
ALTER TABLE `equipos`
  MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
<<<<<<< HEAD
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
=======
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id_equipo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

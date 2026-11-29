-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-11-2026 a las 22:45:24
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
-- Base de datos: `sae_egf`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id_alumno` int(11) NOT NULL,
  `matricula` varchar(15) NOT NULL,
  `nombre_alum` varchar(15) NOT NULL,
  `A_paterno_alum` varchar(15) NOT NULL,
  `A_materno_alum` varchar(15) NOT NULL,
  `domicilio` varchar(80) NOT NULL,
  `mail_alum` varchar(50) NOT NULL,
  `telefono` varchar(35) NOT NULL,
  `estatus` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id_alumno`, `matricula`, `nombre_alum`, `A_paterno_alum`, `A_materno_alum`, `domicilio`, `mail_alum`, `telefono`, `estatus`) VALUES
(1, '0202020', 'Erick', 'Gonzalez', 'fuentes', 'c santiago Jarillo', 'pascualfuentes103@gmail.com', '5548435562', 'ALTA'),
(2, '0101010', 'Alan', 'Martinez', 'Linares', 'GAM', 'AlanML@gmail.com', '55 2200 6677', 'ALTA'),
(4, '0000003', 'Patricia ', 'González', 'Muñoz', 'GAM', 'patricia@gmiail.com', '55 0011 2233', 'BAJA'),
(5, '1000001', 'Alan', 'Temascoelchango', 'Abarca', 'cdmx', 'abarcaralan@gmail.com', '55 4433 2211', 'ALTA'),
(6, '393930', 'Israel', 'Rios', 'Linares', 'cdmx', 'isra_lin@gmail.com', '55 0033 5567', 'ALTA'),
(7, '0202020', 'Erick', 'González', 'fuentes', 'GAM', 'pascualfuentes103@gmail.com', '55 2200 6677', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignat`
--

CREATE TABLE `asignat` (
  `Id_asigmat` int(11) NOT NULL,
  `Id_mat` int(15) NOT NULL,
  `Id_alumno` int(15) NOT NULL,
  `Id_profesor` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignat`
--

INSERT INTO `asignat` (`Id_asigmat`, `Id_mat`, `Id_alumno`, `Id_profesor`) VALUES
(1, 1, 2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `capcal`
--

CREATE TABLE `capcal` (
  `Id_capcalf` int(11) NOT NULL,
  `Id_alumno` int(15) NOT NULL,
  `Cal` decimal(5,2) NOT NULL,
  `Id_Unidad` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `capcal`
--

INSERT INTO `capcal` (`Id_capcalf`, `Id_alumno`, `Cal`, `Id_Unidad`) VALUES
(4, 2, 80.00, 0),
(5, 4, 90.00, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupo`
--

CREATE TABLE `grupo` (
  `id_grupo` int(11) NOT NULL,
  `descripcion_grupo` varchar(15) NOT NULL DEFAULT 'ALTA',
  `estatus_grupo` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grupo`
--

INSERT INTO `grupo` (`id_grupo`, `descripcion_grupo`, `estatus_grupo`) VALUES
(1, '4T1', 'ALTA'),
(2, '5T1', 'ALTA'),
(3, '8T1', 'BAJA'),
(4, '2T1', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insgrup`
--

CREATE TABLE `insgrup` (
  `Id_in` int(11) NOT NULL,
  `Id_grupo` int(15) NOT NULL,
  `Id_alumno` int(15) NOT NULL,
  `Estatus_ins` varchar(20) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `insgrup`
--

INSERT INTO `insgrup` (`Id_in`, `Id_grupo`, `Id_alumno`, `Estatus_ins`) VALUES
(1, 3, 4, 'ALTA'),
(2, 1, 2, 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id_materia` int(11) NOT NULL,
  `descripcion_materia` varchar(150) NOT NULL,
  `estatus_materia` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id_materia`, `descripcion_materia`, `estatus_materia`) VALUES
(1, 'Programacion II', 'ALTA'),
(2, 'Ingeneria de software', 'ALTA'),
(3, 'Ciberseguridad', 'BAJA'),
(4, 'Fundamentos de Bases de Datos', 'ALTA'),
(5, 'Matemáticas Discretas 2', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `id_profesor` int(11) NOT NULL,
  `N_control_profesor` varchar(15) NOT NULL,
  `nombre_profesor` varchar(15) NOT NULL,
  `A_paterno_profesor` text NOT NULL,
  `A_materno_profesor` varchar(15) NOT NULL,
  `Domicilio_profesor` varchar(80) NOT NULL,
  `mail_profesor` varchar(50) NOT NULL,
  `telefono_profesor` varchar(35) NOT NULL,
  `estatus_profesor` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`id_profesor`, `N_control_profesor`, `nombre_profesor`, `A_paterno_profesor`, `A_materno_profesor`, `Domicilio_profesor`, `mail_profesor`, `telefono_profesor`, `estatus_profesor`) VALUES
(1, '0000001', 'Cesar', 'Hernandez', 'Gonzalez', 'CMDX', 'Cesarhernandezgonzalez@gmail.com', '1234567890', 'ALTA'),
(6, '0000002', 'Juan Carlos', 'Carmona', 'Sanchez', 'CDMX', 'JuanCarlosC@gmail.com', '55 9099 8441', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puesto`
--

CREATE TABLE `puesto` (
  `id_puesto` int(11) NOT NULL,
  `descripcion_puesto` varchar(100) NOT NULL,
  `status_puesto` varchar(20) DEFAULT 'Alta'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `puesto`
--

INSERT INTO `puesto` (`id_puesto`, `descripcion_puesto`, `status_puesto`) VALUES
(1, 'Administrador', 'Alta'),
(2, 'Docente', 'Alta'),
(3, 'Alumno', 'Alta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad`
--

CREATE TABLE `unidad` (
  `Id_Unidad` int(11) NOT NULL,
  `Descripcion` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_user` int(11) NOT NULL,
  `nombre_user` varchar(100) NOT NULL,
  `pw_user` varchar(40) NOT NULL,
  `id_puesto` int(11) NOT NULL,
  `id_alumno` int(11) DEFAULT NULL,
  `id_profesor` int(11) DEFAULT NULL,
  `status_user` varchar(20) DEFAULT 'Alta'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_user`, `nombre_user`, `pw_user`, `id_puesto`, `id_alumno`, `id_profesor`, `status_user`) VALUES
(1, 'admin', '8cb2237d0679ca88db6464eac60da96345513964', 1, NULL, NULL, 'Alta'),
(3, 'Juan Carlos', '41ec7b9cb10e27cd14164307185dcf03c9ff2128', 2, NULL, 6, 'Alta'),
(4, 'Cesar', '82c27eaf3472b30a873d39f4342f5e54de9532b9', 2, NULL, 1, 'Alta'),
(5, 'Erick', '4e2dbfe152cb8e77f49110f14fc8a739c41ba2f8', 3, 1, NULL, 'Alta');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id_alumno`);

--
-- Indices de la tabla `asignat`
--
ALTER TABLE `asignat`
  ADD PRIMARY KEY (`Id_asigmat`);

--
-- Indices de la tabla `capcal`
--
ALTER TABLE `capcal`
  ADD PRIMARY KEY (`Id_capcalf`);

--
-- Indices de la tabla `grupo`
--
ALTER TABLE `grupo`
  ADD PRIMARY KEY (`id_grupo`);

--
-- Indices de la tabla `insgrup`
--
ALTER TABLE `insgrup`
  ADD PRIMARY KEY (`Id_in`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id_materia`);

--
-- Indices de la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD PRIMARY KEY (`id_profesor`);

--
-- Indices de la tabla `puesto`
--
ALTER TABLE `puesto`
  ADD PRIMARY KEY (`id_puesto`);

--
-- Indices de la tabla `unidad`
--
ALTER TABLE `unidad`
  ADD PRIMARY KEY (`Id_Unidad`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `fk_usuarios_puesto` (`id_puesto`),
  ADD KEY `idx_usuarios_id_alumno` (`id_alumno`),
  ADD KEY `idx_usuarios_id_profesor` (`id_profesor`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id_alumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `asignat`
--
ALTER TABLE `asignat`
  MODIFY `Id_asigmat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `capcal`
--
ALTER TABLE `capcal`
  MODIFY `Id_capcalf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `grupo`
--
ALTER TABLE `grupo`
  MODIFY `id_grupo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `insgrup`
--
ALTER TABLE `insgrup`
  MODIFY `Id_in` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id_materia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `profesor`
--
ALTER TABLE `profesor`
  MODIFY `id_profesor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `puesto`
--
ALTER TABLE `puesto`
  MODIFY `id_puesto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `unidad`
--
ALTER TABLE `unidad`
  MODIFY `Id_Unidad` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_puesto` FOREIGN KEY (`id_puesto`) REFERENCES `puesto` (`id_puesto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-06-2026 a las 14:37:49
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
-- Base de datos: `gestion_activos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actas`
--

CREATE TABLE `actas` (
  `id` int(11) NOT NULL,
  `codigo` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` enum('BAJA','GARANTIA','DESPACHO') NOT NULL,
  `proveedor` varchar(150) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `pdf_generado` varchar(255) DEFAULT NULL,
  `pdf_firmado` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acta_detalle`
--

CREATE TABLE `acta_detalle` (
  `id` int(11) NOT NULL,
  `acta_id` int(11) NOT NULL,
  `activo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `activos`
--

CREATE TABLE `activos` (
  `id` int(11) NOT NULL,
  `serial` varchar(100) NOT NULL,
  `placa` varchar(50) DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `numero_parte` varchar(100) DEFAULT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `procesador` varchar(100) DEFAULT NULL,
  `memoria` varchar(50) DEFAULT NULL,
  `almacenamiento` varchar(100) DEFAULT NULL,
  `sistema_operativo` varchar(100) DEFAULT NULL,
  `estado_so` varchar(100) DEFAULT NULL,
  `estado` varchar(100) DEFAULT NULL,
  `ubicacion` varchar(150) DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `pdf_bitlocker` varchar(255) DEFAULT NULL,
  `responsable_id` int(11) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `eliminado` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_perfil`
--

CREATE TABLE `auditoria_perfil` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `accion` varchar(100) NOT NULL,
  `detalle` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `checklist_alistamiento`
--

CREATE TABLE `checklist_alistamiento` (
  `id` int(11) NOT NULL,
  `activo_id` int(11) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `sede` varchar(100) DEFAULT NULL,
  `pdf_generado` varchar(255) DEFAULT NULL,
  `estado` enum('PENDIENTE','COMPLETADO') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `checklist_detalle`
--

CREATE TABLE `checklist_detalle` (
  `id` int(11) NOT NULL,
  `checklist_id` int(11) DEFAULT NULL,
  `paso` int(11) DEFAULT NULL,
  `completado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `checklist_parametros`
--

CREATE TABLE `checklist_parametros` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `orden` int(11) DEFAULT 1,
  `estado` tinyint(1) DEFAULT 1,
  `obligatorio` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evidencias_diagnostico`
--

CREATE TABLE `evidencias_diagnostico` (
  `id` int(11) NOT NULL,
  `diagnostico_id` int(11) DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_asignaciones`
--

CREATE TABLE `historial_asignaciones` (
  `id` int(11) NOT NULL,
  `activo_id` int(11) NOT NULL,
  `responsable_id` int(11) NOT NULL,
  `fecha_asignacion` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_desasignacion` datetime DEFAULT NULL,
  `estado_activo` varchar(100) DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `usuario_movimiento_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hoja_vida_diagnostico`
--

CREATE TABLE `hoja_vida_diagnostico` (
  `id` int(11) NOT NULL,
  `activo_id` int(11) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `procesador` varchar(150) DEFAULT NULL,
  `memoria` varchar(50) DEFAULT NULL,
  `almacenamiento` varchar(50) DEFAULT NULL,
  `pantalla` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `carcasa` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `teclado` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `touchpad` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `cpu_estado` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `ram_estado` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `disco_estado` enum('Bueno','Aceptable','Malo') DEFAULT NULL,
  `uso_cpu` int(11) DEFAULT NULL,
  `uso_ram` int(11) DEFAULT NULL,
  `uso_disco` int(11) DEFAULT NULL,
  `temp_cpu` int(11) DEFAULT NULL,
  `resultado` enum('OK','FALLA') DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `tecnico` varchar(100) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_suministros`
--

CREATE TABLE `movimientos_suministros` (
  `id` int(11) NOT NULL,
  `suministro_id` int(11) NOT NULL,
  `tipo_movimiento` enum('ENTRADA','SALIDA','AJUSTE') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `cantidad_anterior` int(11) NOT NULL,
  `cantidad_nueva` int(11) NOT NULL,
  `observacion` text DEFAULT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_movimiento` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) DEFAULT NULL,
  `contenido` text DEFAULT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT NULL,
  `color` varchar(20) DEFAULT 'default'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pdf_bitlocker`
--

CREATE TABLE `pdf_bitlocker` (
  `id` int(11) NOT NULL,
  `activo_id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `fecha_subida` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pendientes`
--

CREATE TABLE `pendientes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_limite` datetime NOT NULL,
  `estado` enum('PENDIENTE','EN_PROCESO','COMPLETADO','VENCIDO') DEFAULT 'PENDIENTE',
  `prioridad` enum('BAJA','MEDIA','ALTA') DEFAULT 'MEDIA',
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recordatorios`
--

CREATE TABLE `recordatorios` (
  `id` int(11) NOT NULL,
  `nota_id` int(11) DEFAULT NULL,
  `pendiente_id` int(11) DEFAULT NULL,
  `fecha_recordatorio` datetime NOT NULL,
  `notificado` tinyint(1) DEFAULT 0,
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsables`
--

CREATE TABLE `responsables` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `AREA` varchar(100) DEFAULT NULL,
  `CARGO` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suministros`
--

CREATE TABLE `suministros` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) DEFAULT 0,
  `ubicacion` varchar(150) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nombre_completo` varchar(150) DEFAULT NULL,
  `rol` enum('ROOT','ADMIN','BASICO') NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actas`
--
ALTER TABLE `actas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `fk_acta_usuario` (`usuario_id`),
  ADD KEY `idx_actas_codigo` (`codigo`);

--
-- Indices de la tabla `acta_detalle`
--
ALTER TABLE `acta_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_acta_detalle_acta` (`acta_id`),
  ADD KEY `idx_acta_detalle_activo` (`activo_id`);

--
-- Indices de la tabla `activos`
--
ALTER TABLE `activos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial` (`serial`),
  ADD KEY `fk_activo_responsable` (`responsable_id`),
  ADD KEY `idx_activo_serial` (`serial`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_categoria` (`categoria`),
  ADD KEY `idx_ubicacion` (`ubicacion`),
  ADD KEY `idx_marca` (`marca`),
  ADD KEY `idx_fecha` (`fecha_registro`);

--
-- Indices de la tabla `auditoria_perfil`
--
ALTER TABLE `auditoria_perfil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_auditoria_usuario` (`usuario_id`);

--
-- Indices de la tabla `checklist_alistamiento`
--
ALTER TABLE `checklist_alistamiento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activo_id` (`activo_id`);

--
-- Indices de la tabla `checklist_detalle`
--
ALTER TABLE `checklist_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `checklist_id` (`checklist_id`);

--
-- Indices de la tabla `checklist_parametros`
--
ALTER TABLE `checklist_parametros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `evidencias_diagnostico`
--
ALTER TABLE `evidencias_diagnostico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diagnostico_id` (`diagnostico_id`);

--
-- Indices de la tabla `historial_asignaciones`
--
ALTER TABLE `historial_asignaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hist_responsable` (`responsable_id`),
  ADD KEY `fk_hist_usuario` (`usuario_movimiento_id`),
  ADD KEY `idx_hist_activo` (`activo_id`);

--
-- Indices de la tabla `hoja_vida_diagnostico`
--
ALTER TABLE `hoja_vida_diagnostico`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos_suministros`
--
ALTER TABLE `movimientos_suministros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mov_usuario` (`usuario_id`),
  ADD KEY `idx_mov_suministro` (`suministro_id`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `pdf_bitlocker`
--
ALTER TABLE `pdf_bitlocker`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pdf_activo` (`activo_id`);

--
-- Indices de la tabla `pendientes`
--
ALTER TABLE `pendientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nota_id` (`nota_id`),
  ADD KEY `pendiente_id` (`pendiente_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `responsables`
--
ALTER TABLE `responsables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `suministros`
--
ALTER TABLE `suministros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `idx_usuarios_cedula` (`cedula`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actas`
--
ALTER TABLE `actas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `acta_detalle`
--
ALTER TABLE `acta_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `activos`
--
ALTER TABLE `activos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `auditoria_perfil`
--
ALTER TABLE `auditoria_perfil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `checklist_alistamiento`
--
ALTER TABLE `checklist_alistamiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `checklist_detalle`
--
ALTER TABLE `checklist_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `checklist_parametros`
--
ALTER TABLE `checklist_parametros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evidencias_diagnostico`
--
ALTER TABLE `evidencias_diagnostico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historial_asignaciones`
--
ALTER TABLE `historial_asignaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hoja_vida_diagnostico`
--
ALTER TABLE `hoja_vida_diagnostico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos_suministros`
--
ALTER TABLE `movimientos_suministros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pdf_bitlocker`
--
ALTER TABLE `pdf_bitlocker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pendientes`
--
ALTER TABLE `pendientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `responsables`
--
ALTER TABLE `responsables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `suministros`
--
ALTER TABLE `suministros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actas`
--
ALTER TABLE `actas`
  ADD CONSTRAINT `fk_acta_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `acta_detalle`
--
ALTER TABLE `acta_detalle`
  ADD CONSTRAINT `fk_det_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_det_activo` FOREIGN KEY (`activo_id`) REFERENCES `activos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `activos`
--
ALTER TABLE `activos`
  ADD CONSTRAINT `fk_activo_responsable` FOREIGN KEY (`responsable_id`) REFERENCES `responsables` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `auditoria_perfil`
--
ALTER TABLE `auditoria_perfil`
  ADD CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `checklist_alistamiento`
--
ALTER TABLE `checklist_alistamiento`
  ADD CONSTRAINT `checklist_alistamiento_ibfk_1` FOREIGN KEY (`activo_id`) REFERENCES `activos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `checklist_detalle`
--
ALTER TABLE `checklist_detalle`
  ADD CONSTRAINT `checklist_detalle_ibfk_1` FOREIGN KEY (`checklist_id`) REFERENCES `checklist_alistamiento` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `evidencias_diagnostico`
--
ALTER TABLE `evidencias_diagnostico`
  ADD CONSTRAINT `evidencias_diagnostico_ibfk_1` FOREIGN KEY (`diagnostico_id`) REFERENCES `hoja_vida_diagnostico` (`id`);

--
-- Filtros para la tabla `historial_asignaciones`
--
ALTER TABLE `historial_asignaciones`
  ADD CONSTRAINT `fk_hist_activo` FOREIGN KEY (`activo_id`) REFERENCES `activos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hist_responsable` FOREIGN KEY (`responsable_id`) REFERENCES `responsables` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hist_usuario` FOREIGN KEY (`usuario_movimiento_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `movimientos_suministros`
--
ALTER TABLE `movimientos_suministros`
  ADD CONSTRAINT `fk_mov_suministro` FOREIGN KEY (`suministro_id`) REFERENCES `suministros` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mov_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `notas`
--
ALTER TABLE `notas`
  ADD CONSTRAINT `notas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `pdf_bitlocker`
--
ALTER TABLE `pdf_bitlocker`
  ADD CONSTRAINT `fk_pdf_activo` FOREIGN KEY (`activo_id`) REFERENCES `activos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pendientes`
--
ALTER TABLE `pendientes`
  ADD CONSTRAINT `pendientes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  ADD CONSTRAINT `recordatorios_ibfk_1` FOREIGN KEY (`nota_id`) REFERENCES `notas` (`id`),
  ADD CONSTRAINT `recordatorios_ibfk_2` FOREIGN KEY (`pendiente_id`) REFERENCES `pendientes` (`id`),
  ADD CONSTRAINT `recordatorios_ibfk_3` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

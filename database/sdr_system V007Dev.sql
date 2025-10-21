-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-10-2025 a las 16:00:08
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
-- Base de datos: `sdr_system`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Canchas', 'Canchas de distintos tipos', '2025-10-20 10:00:00'),
(2, 'Gimnasios', 'Gimnasios para entrenamiento', '2025-10-20 10:10:00'),
(3, 'Piscinas', 'Piscinas cubiertas y al aire libre', '2025-10-20 10:20:00'),
(4, 'Salas de eventos', 'Espacios para eventos y reuniones', '2025-10-20 10:30:00'),
(5, 'Canchas de tenis', 'Canchas de tenis profesionales', '2025-10-20 10:40:00'),
(6, 'Canchas de fútbol', 'Canchas de fútbol 5 y 7', '2025-10-20 10:50:00'),
(7, 'Spa', 'Centros de relajación y masajes', '2025-10-20 11:00:00'),
(8, 'Salas de yoga', 'Salas para yoga y pilates', '2025-10-20 11:10:00'),
(9, 'Canchas de paddle', 'Canchas de paddle techadas', '2025-10-20 11:20:00'),
(10, 'Auditorios', 'Auditorios para conferencias', '2025-10-20 11:30:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extra_services`
--

CREATE TABLE `extra_services` (
  `id` int(11) NOT NULL,
  `space_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `extra_services`
--

INSERT INTO `extra_services` (`id`, `space_id`, `name`, `price`, `created_at`) VALUES
(1, 1, 'Arbitro', 500.00, '2025-10-20 16:00:00'),
(2, 1, 'Balones', 200.00, '2025-10-20 16:10:00'),
(3, 2, 'Iluminación', 300.00, '2025-10-20 16:20:00'),
(4, 2, 'Agua', 100.00, '2025-10-20 16:30:00'),
(5, 3, 'Toallas', 50.00, '2025-10-20 16:40:00'),
(6, 4, 'Pesas Extra', 200.00, '2025-10-20 16:50:00'),
(7, 5, 'Sauna', 400.00, '2025-10-20 17:00:00'),
(8, 6, 'Flotadores', 100.00, '2025-10-20 17:10:00'),
(9, 7, 'Proyector', 300.00, '2025-10-20 17:20:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `space_id` int(11) NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `full_day` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pendiente','confirmada','cancelada','completada') DEFAULT 'pendiente',
  `fixed_shift` tinyint(1) DEFAULT 0,
  `total_price` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservations`
--

INSERT INTO `reservations` (`id`, `space_id`, `customer_name`, `customer_phone`, `start_date`, `end_date`, `start_time`, `end_time`, `full_day`, `status`, `fixed_shift`, `total_price`, `created_at`) VALUES
(1, 1, 'Juan Perez', '1111111', '2025-10-21', '2025-10-21', '08:00:00', '08:30:00', 0, 'pendiente', 0, 500.00, '2025-10-20 20:00:00'),
(2, 1, 'Maria Lopez', '2222222', '2025-10-21', '2025-10-21', '08:30:00', '09:00:00', 0, 'confirmada', 0, 500.00, '2025-10-20 20:10:00'),
(3, 2, 'Carlos Gomez', '3333333', '2025-10-21', '2025-10-21', '10:00:00', '10:30:00', 0, 'pendiente', 0, 600.00, '2025-10-20 20:20:00'),
(4, 2, 'Ana Torres', '4444444', '2025-10-21', '2025-10-21', '10:30:00', '11:00:00', 0, 'confirmada', 0, 600.00, '2025-10-20 20:30:00'),
(5, 3, 'Luis Martinez', '5555555', '2025-10-21', '2025-10-21', '06:00:00', '06:30:00', 0, 'pendiente', 0, 400.00, '2025-10-20 20:40:00'),
(6, 3, 'Laura Sanchez', '6666666', '2025-10-21', '2025-10-21', '06:30:00', '07:00:00', 0, 'confirmada', 0, 400.00, '2025-10-20 20:50:00'),
(7, 4, 'Diego Rojas', '7777777', '2025-10-21', '2025-10-21', '09:00:00', '09:30:00', 0, 'pendiente', 0, 450.00, '2025-10-20 21:00:00'),
(8, 4, 'Sofia Castro', '8888888', '2025-10-21', '2025-10-21', '09:30:00', '10:00:00', 0, 'completada', 0, 450.00, '2025-10-20 21:10:00'),
(9, 5, 'Pablo Diaz', '9999999', '2025-10-21', '2025-10-21', '07:00:00', '07:30:00', 0, 'pendiente', 0, 700.00, '2025-10-20 21:20:00'),
(10, 5, 'Carla Vega', '10101010', '2025-10-21', '2025-10-21', '07:30:00', '08:00:00', 0, 'confirmada', 0, 700.00, '2025-10-20 21:30:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservation_services`
--

CREATE TABLE `reservation_services` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservation_services`
--

INSERT INTO `reservation_services` (`id`, `reservation_id`, `service_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 4),
(5, 5, 5),
(6, 6, 6),
(7, 7, 7),
(8, 8, 8),
(9, 9, 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `sale_date` datetime DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('efectivo','transferencia','otro') DEFAULT 'efectivo',
  `created_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sales`
--

INSERT INTO `sales` (`id`, `reservation_id`, `sale_date`, `amount`, `payment_method`, `created_by`, `notes`) VALUES
(1, 1, '2025-10-20 22:00:00', 500.00, 'efectivo', 1, 'Seña inicial'),
(2, 2, '2025-10-20 22:10:00', 500.00, 'transferencia', 1, 'Pago completo'),
(3, 3, '2025-10-20 22:20:00', 600.00, 'efectivo', 2, 'Seña inicial'),
(4, 4, '2025-10-20 22:30:00', 600.00, 'efectivo', 2, 'Pago completo'),
(5, 5, '2025-10-20 22:40:00', 400.00, 'transferencia', 3, 'Seña inicial'),
(6, 6, '2025-10-20 22:50:00', 400.00, 'efectivo', 3, 'Pago completo'),
(7, 7, '2025-10-20 23:00:00', 450.00, 'efectivo', 4, 'Seña inicial'),
(8, 8, '2025-10-20 23:10:00', 450.00, 'transferencia', 4, 'Pago completo'),
(9, 9, '2025-10-20 23:20:00', 700.00, 'efectivo', 5, 'Seña inicial'),
(10, 10, '2025-10-20 23:30:00', 700.00, 'transferencia', 5, 'Pago completo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `spaces`
--

CREATE TABLE `spaces` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `base_price` decimal(10,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `attendant_phone` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `spaces`
--

INSERT INTO `spaces` (`id`, `category_id`, `subcategory_id`, `name`, `base_price`, `image`, `is_active`, `attendant_phone`, `created_at`) VALUES
(1, 1, 1, 'Cancha A', 2000.00, 'uploads/spaces/1.jpg', 1, NULL, '2025-10-20 12:00:00'),
(2, 1, 2, 'Cancha B', 2500.00, 'uploads/spaces/2.jpg', 1, NULL, '2025-10-20 12:10:00'),
(3, 2, 3, 'Gimnasio Cardio 1', 1500.00, 'uploads/spaces/3.jpg', 1, NULL, '2025-10-20 12:20:00'),
(4, 2, 4, 'Gimnasio Pesas 1', 1800.00, 'uploads/spaces/4.jpg', 1, NULL, '2025-10-20 12:30:00'),
(5, 3, 5, 'Piscina Olímpica 1', 3000.00, 'uploads/spaces/5.jpg', 1, NULL, '2025-10-20 12:40:00'),
(6, 3, 6, 'Piscina Recreativa 1', 2000.00, 'uploads/spaces/6.jpg', 1, NULL, '2025-10-20 12:50:00'),
(7, 4, 7, 'Sala Reuniones 1', 1000.00, 'uploads/spaces/7.jpg', 1, '2312321', '2025-10-20 13:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `space_availability`
--

CREATE TABLE `space_availability` (
  `id` int(11) NOT NULL,
  `space_id` int(11) NOT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `full_day` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `space_availability`
--

INSERT INTO `space_availability` (`id`, `space_id`, `day_of_week`, `start_time`, `end_time`, `full_day`, `created_at`) VALUES
(1, 1, 'monday', '08:00:00', '11:00:00', 0, '2025-10-20 14:00:00'),
(2, 1, 'tuesday', '08:00:00', '12:00:00', 0, '2025-10-20 14:10:00'),
(3, 2, 'wednesday', '10:00:00', '14:00:00', 0, '2025-10-20 14:20:00'),
(4, 2, 'thursday', '10:00:00', '14:00:00', 0, '2025-10-20 14:30:00'),
(5, 3, 'friday', '06:00:00', '10:00:00', 0, '2025-10-20 14:40:00'),
(6, 3, 'saturday', '08:00:00', '12:00:00', 0, '2025-10-20 14:50:00'),
(7, 4, 'sunday', '09:00:00', '13:00:00', 0, '2025-10-20 15:00:00'),
(8, 5, 'monday', '07:00:00', '11:00:00', 0, '2025-10-20 15:10:00'),
(9, 6, 'tuesday', '08:00:00', '12:00:00', 0, '2025-10-20 15:20:00'),
(10, 7, 'wednesday', '09:00:00', '13:00:00', 0, '2025-10-20 15:30:00'),
(11, 1, 'monday', '15:00:00', '20:00:00', 0, '2025-10-20 21:44:44'),
(12, 7, 'monday', '07:30:00', '11:40:00', 1, '2025-10-21 10:58:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `description`, `parent_id`) VALUES
(1, 1, 'Canchas Fútbol 5', 'Canchas para fútbol 5', NULL),
(2, 1, 'Canchas Fútbol 7', 'Canchas para fútbol 7', NULL),
(3, 2, 'Gimnasio Cardio', 'Entrenamiento cardiovascular', NULL),
(4, 2, 'Gimnasio Pesas', 'Entrenamiento con pesas', NULL),
(5, 3, 'Piscina Olímpica', 'Piscina de 50 metros', NULL),
(6, 3, 'Piscina Recreativa', 'Piscina para recreación', NULL),
(7, 4, 'Sala Reuniones', 'Salas para reuniones pequeñas', NULL),
(8, 4, 'Sala Eventos', 'Salas grandes para eventos', NULL),
(9, 5, 'Tenis Profesional', 'Cancha de tenis profesional', NULL),
(10, 5, 'Tenis Recreativo', 'Cancha de tenis para amateurs', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','usuario') DEFAULT 'usuario',
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin@example.com', '$2y$10$examplehash', 'admin', 1, '2025-10-20 18:00:00'),
(2, 'Usuario1', 'user1@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 18:10:00'),
(3, 'Usuario2', 'user2@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 18:20:00'),
(4, 'Usuario3', 'user3@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 18:30:00'),
(5, 'Usuario4', 'user4@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 18:40:00'),
(6, 'Usuario5', 'user5@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 18:50:00'),
(7, 'Usuario6', 'user6@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 19:00:00'),
(8, 'Usuario7', 'user7@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 19:10:00'),
(9, 'Usuario8', 'user8@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 19:20:00'),
(10, 'Usuario9', 'user9@example.com', '$2y$10$examplehash', 'usuario', 1, '2025-10-20 19:30:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `extra_services`
--
ALTER TABLE `extra_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `space_id` (`space_id`);

--
-- Indices de la tabla `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `space_id` (`space_id`);

--
-- Indices de la tabla `reservation_services`
--
ALTER TABLE `reservation_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indices de la tabla `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `fk_sales_user` (`created_by`);

--
-- Indices de la tabla `spaces`
--
ALTER TABLE `spaces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `subcategory_id` (`subcategory_id`);

--
-- Indices de la tabla `space_availability`
--
ALTER TABLE `space_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `space_id` (`space_id`);

--
-- Indices de la tabla `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `fk_subcategory_parent` (`parent_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `extra_services`
--
ALTER TABLE `extra_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `reservation_services`
--
ALTER TABLE `reservation_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `spaces`
--
ALTER TABLE `spaces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `space_availability`
--
ALTER TABLE `space_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `extra_services`
--
ALTER TABLE `extra_services`
  ADD CONSTRAINT `extra_services_ibfk_1` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `reservation_services`
--
ALTER TABLE `reservation_services`
  ADD CONSTRAINT `reservation_services_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reservation_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `extra_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `spaces`
--
ALTER TABLE `spaces`
  ADD CONSTRAINT `spaces_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `spaces_ibfk_2` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `space_availability`
--
ALTER TABLE `space_availability`
  ADD CONSTRAINT `space_availability_ibfk_1` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `fk_subcategory_parent` FOREIGN KEY (`parent_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

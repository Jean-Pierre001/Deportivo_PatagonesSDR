-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-11-2025 a las 17:40:42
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
(1, 'Futbol sintético', '', '2025-11-14 11:10:58'),
(2, 'Eventos', '', '2025-11-14 11:11:11'),
(3, 'Otro', '', '2025-11-14 11:11:38'),
(6, 'Futbol natural', '', '2025-11-14 12:53:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `is_member` tinyint(1) DEFAULT 0,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `password`, `phone`, `email`, `is_member`, `profile_photo`, `created_at`) VALUES
(2, 'Jean Pierre Lobos', '$2y$10$kGJ5R9pLHoHL/SHdL3eXi.DGLrRpTN4.ZecJoApM5BQPtJouzbIsy', '02920541084', 'Agustin500cm@gmail.com', 0, NULL, '2025-10-22 17:29:57'),
(3, 'Jean Pierre Lobosssss', '$2y$10$HdWfODS1gnw7v30GukyHtO6tRE0dUvTD/Ni1EL1NiiKQqlCjqW00i', '029241084', 'Agustin500@gmail.com', 1, 'uploads/customers/68f941265f452.png', '2025-10-22 17:40:06'),
(4, 'Epul', '$2y$10$cNU9KbwhhQU4JRSMj84tSerTKbfhbC1S2rzxBLh7v47ECdU84C5ku', '2920541084', NULL, 0, NULL, '2025-10-22 17:48:20'),
(5, 'juanin lopèz', '$2y$10$3ZzsT.6UDgkjNgO6rgINeOldXntvTLG3SQu.FdsOsmmaHFdmI7ksO', '02920699796', 'benjaminnahuelepul@gmail.com', 0, '../admin/uploads/customers/690111ff85284_miamorrrrr.png', '2025-10-28 15:57:03'),
(6, 'pichu pichulenque', '$2y$10$MfgsGZ6IsxQDo/tu0TQJ0u2KMMwEy5b2og9krvd5.7MOCXFO0l2Fi', '123', 'pichu@gmail.com', 0, NULL, '2025-11-03 16:32:33');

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `space_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `customer_name` varchar(120) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `full_day` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pendiente','confirmada','cancelada','completada') DEFAULT 'pendiente',
  `fixed_shift` tinyint(1) DEFAULT 0,
  `total_price` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `reservation_group_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservation_services`
--

CREATE TABLE `reservation_services` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `attendant_phone` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `spaces`
--

INSERT INTO `spaces` (`id`, `category_id`, `subcategory_id`, `name`, `base_price`, `image`, `description`, `is_active`, `attendant_phone`, `created_at`) VALUES
(1, 3, NULL, 'Albergue', 25000.00, 'uploads/spaces/691751829a1f0.webp', NULL, 1, '542920541084', '2025-10-21 20:13:49'),
(2, 1, NULL, 'Cancha F11 sintética', 15000.00, 'uploads/spaces/6917530c27db7.jpg', NULL, 1, '542920541084', '2025-10-21 20:16:47'),
(3, 1, NULL, 'Cancha F5 sintética', 10000.00, 'uploads/spaces/69174f915c11e.webp', NULL, 1, '542920541084', '2025-10-21 20:17:32'),
(4, 2, NULL, 'Salón Multiespacio', 25000.00, 'uploads/spaces/69174ef5cf036.jpg', NULL, 1, '542920699796', '2025-11-14 11:37:20'),
(5, 6, NULL, 'Cancha F11 natural', 15000.00, 'uploads/spaces/691752d901489.jpg', NULL, 1, '542920699796', '2025-11-14 13:03:37');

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
(26, 2, 'monday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(27, 3, 'monday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(28, 4, 'monday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(29, 5, 'monday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(30, 2, 'tuesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(31, 3, 'tuesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(32, 4, 'tuesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(33, 5, 'tuesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(34, 2, 'wednesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(35, 3, 'wednesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(36, 4, 'wednesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(37, 5, 'wednesday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(38, 2, 'thursday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(39, 3, 'thursday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(40, 4, 'thursday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(41, 5, 'thursday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(42, 2, 'friday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(43, 3, 'friday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(44, 4, 'friday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(45, 5, 'friday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(46, 2, 'saturday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(47, 3, 'saturday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(48, 4, 'saturday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(49, 5, 'saturday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(50, 2, 'sunday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(51, 3, 'sunday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(52, 4, 'sunday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(53, 5, 'sunday', '07:00:00', '23:00:00', 0, '2025-11-14 13:22:47'),
(57, 1, 'monday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47'),
(58, 1, 'tuesday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47'),
(59, 1, 'wednesday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47'),
(60, 1, 'thursday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47'),
(61, 1, 'friday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47'),
(62, 1, 'saturday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47'),
(63, 1, 'sunday', '00:00:00', '23:59:59', 1, '2025-11-14 13:22:47');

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
(1, 'Administrador', 'admin@admin.com', '$2y$10$oo0vzC3vcoabG/QG7Y.1fO0RLVkeHL7/udaF1fEwEi.dWxCeBLIYW', 'admin', 1, '2025-10-21 20:03:25'),
(2, 'Jean Pierre Lobos', 'agustin500cm@gmail.com', '$2y$10$SvS8KXlgj9gycfI3EkO/teoEhxd2hriElHUcT519K0Lnoz9foxeLe', 'usuario', 1, '2025-10-21 20:34:06'),
(3, 'wachinanga', 'benjaminnahuelepul@gmail.com', '$2y$10$3z8uWYckDqiLC61NP6l7/eEMNGOtr5FQCm1Pff3a6kUilsM.D4mqi', 'usuario', 1, '2025-10-28 16:01:58');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `customers`
--
ALTER TABLE `customers`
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
  ADD KEY `space_id` (`space_id`),
  ADD KEY `customer_id` (`customer_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `extra_services`
--
ALTER TABLE `extra_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reservation_services`
--
ALTER TABLE `reservation_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `spaces`
--
ALTER TABLE `spaces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `space_availability`
--
ALTER TABLE `space_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de la tabla `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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

DELIMITER $$
--
-- Eventos
--
CREATE DEFINER=`root`@`localhost` EVENT `delete_old_pending_reservations` ON SCHEDULE EVERY 1 DAY STARTS '2025-11-10 17:19:23' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    DELETE FROM reservations
    WHERE status = 'pendiente'
      AND start_date < CURDATE();
END$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

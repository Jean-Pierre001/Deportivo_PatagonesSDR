-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-10-2025 a las 01:42:37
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
(1, 'Canchas', '', '2025-10-21 20:03:35'),
(2, 'Salones', '', '2025-10-21 20:04:52'),
(3, 'Otros', '', '2025-10-21 20:05:01');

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
(1, 1, 'Servicio de Guarda VIdas', 30000.00, '2025-10-21 20:27:38');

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
(1, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:34:25'),
(2, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:34:25'),
(3, 3, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:34:25'),
(4, 3, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:34:25'),
(5, 3, 'Cliente', '00000000', '2025-10-04', '2025-10-04', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:34:25'),
(6, 3, 'Cliente', '00000000', '2025-10-04', '2025-10-04', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:34:25'),
(7, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(8, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(9, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '10:00:00', '11:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(10, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '11:00:00', '12:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(11, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '12:00:00', '13:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(12, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '13:00:00', '14:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(13, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '14:00:00', '15:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(14, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '15:00:00', '16:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(15, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '19:00:00', '20:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(16, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '18:00:00', '19:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(17, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '17:00:00', '18:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(18, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '16:00:00', '17:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(19, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '20:00:00', '21:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(20, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '21:00:00', '22:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(21, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '22:00:00', '23:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(22, 3, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '23:00:00', '24:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(23, 3, 'Cliente', '00000000', '2025-10-03', '2025-10-03', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(24, 3, 'Cliente', '00000000', '2025-10-03', '2025-10-03', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(25, 3, 'Cliente', '00000000', '2025-10-30', '2025-10-30', '10:00:00', '11:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(26, 3, 'Cliente', '00000000', '2025-10-30', '2025-10-30', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(27, 3, 'Cliente', '00000000', '2025-10-30', '2025-10-30', '11:00:00', '12:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:35:53'),
(28, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(29, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(30, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '10:00:00', '11:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(31, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '11:00:00', '12:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(32, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '15:00:00', '16:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(33, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '14:00:00', '15:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(34, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '13:00:00', '14:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(35, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '12:00:00', '13:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(36, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '16:00:00', '17:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(37, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '17:00:00', '18:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(38, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '18:00:00', '19:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(39, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '19:00:00', '20:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(40, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '23:00:00', '24:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(41, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '22:00:00', '23:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(42, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '21:00:00', '22:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(43, 1, 'Cliente', '00000000', '2025-10-01', '2025-10-01', '20:00:00', '21:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(44, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '08:00:00', '09:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(45, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '09:00:00', '10:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(46, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '10:00:00', '11:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(47, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '11:00:00', '12:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(48, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '15:00:00', '16:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(49, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '14:00:00', '15:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(50, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '13:00:00', '14:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(51, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '12:00:00', '13:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(52, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '16:00:00', '17:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(53, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '17:00:00', '18:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(54, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '18:00:00', '19:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(55, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '19:00:00', '20:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(56, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '23:00:00', '24:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(57, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '22:00:00', '23:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(58, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '21:00:00', '22:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19'),
(59, 1, 'Cliente', '00000000', '2025-10-02', '2025-10-02', '20:00:00', '21:00:00', 0, 'pendiente', 0, 0.00, '2025-10-21 20:38:19');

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
(1, 2, 2, 'Alberque', 250000.00, 'uploads/spaces/68f813ad7848a.jpg', NULL, 1, '2920541084', '2025-10-21 20:13:49'),
(2, 2, 4, 'Cancha F11', 15000.00, 'uploads/spaces/68f8145fb9a6c.jpg', NULL, 1, '2920541084', '2025-10-21 20:16:47'),
(3, 1, 1, 'Cancha F5', 10000.00, 'uploads/spaces/68f8148ccf461.jpg', NULL, 1, '2920541084', '2025-10-21 20:17:32');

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
(1, 1, 'monday', '07:30:00', '23:00:00', 1, '2025-10-21 20:26:25'),
(2, 1, 'tuesday', '07:30:00', '23:00:00', 1, '2025-10-21 20:26:35'),
(3, 1, 'wednesday', '07:30:00', '23:00:00', 1, '2025-10-21 20:26:49'),
(4, 1, 'thursday', '07:30:00', '23:00:00', 1, '2025-10-21 20:26:57'),
(5, 1, 'thursday', '07:30:00', '23:00:00', 1, '2025-10-21 20:27:04'),
(6, 1, 'friday', '07:30:00', '23:00:00', 1, '2025-10-21 20:27:12'),
(7, 3, 'monday', '07:00:00', '20:00:00', 0, '2025-10-21 20:27:54'),
(8, 3, 'tuesday', '07:00:00', '23:00:00', 0, '2025-10-21 20:28:15'),
(9, 3, 'thursday', '07:00:00', '23:00:00', 0, '2025-10-21 20:28:24'),
(13, 3, 'friday', '07:00:00', '23:00:00', 0, '2025-10-21 20:29:23'),
(14, 3, 'wednesday', '07:00:00', '23:00:00', 0, '2025-10-21 20:29:34'),
(15, 3, 'saturday', '08:00:00', '17:00:00', 0, '2025-10-21 20:29:49'),
(16, 3, 'sunday', '08:00:00', '17:00:00', 0, '2025-10-21 20:30:02');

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
(1, 1, 'Canchas F5', '', NULL),
(2, 2, 'Edificios Multi Espacio', '', NULL),
(4, 1, 'Canchas F11', '', NULL),
(5, 1, 'Cesped Sintetico', '', 1),
(6, 1, 'Cesped Natural', '', 1),
(7, 1, 'Cesped Sintetico', '', 4),
(8, 1, 'Cesped Natural', '', 4);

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
(2, 'Jean Pierre Lobos', 'agustin500cm@gmail.com', '$2y$10$SvS8KXlgj9gycfI3EkO/teoEhxd2hriElHUcT519K0Lnoz9foxeLe', 'usuario', 1, '2025-10-21 20:34:06');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `extra_services`
--
ALTER TABLE `extra_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `space_availability`
--
ALTER TABLE `space_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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

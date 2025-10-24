-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-10-2025 a las 03:19:32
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
(4, 'Epulaciosss', '$2y$10$cNU9KbwhhQU4JRSMj84tSerTKbfhbC1S2rzxBLh7v47ECdU84C5ku', '2920541084', 'Agustin500cm@gmail.com', 0, 'uploads/profile_68fab69f87ee6.png', '2025-10-22 17:48:20'),
(5, 'Jean Pierre Lobos', '$2y$10$cxwCyjnJQXh6hpivlkAIPOBHNhYjGejqHG7p4HPHwYyEkwewyqHMm', '02920541084', 'Agustin500cm@gmail.com', 0, 'uploads/customers/68fad36ce342a.png', '2025-10-23 20:27:30');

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

--
-- Volcado de datos para la tabla `reservations`
--

INSERT INTO `reservations` (`id`, `space_id`, `customer_id`, `customer_name`, `customer_phone`, `start_date`, `end_date`, `start_time`, `end_time`, `full_day`, `status`, `fixed_shift`, `total_price`, `created_at`, `reservation_group_id`) VALUES
(73, 1, NULL, 'Prueba1', '2920541084', '2025-10-22', '2025-10-22', '07:00:00', '08:00:00', 0, 'cancelada', 0, 250000.00, '2025-10-22 11:19:23', NULL),
(74, 1, NULL, 'Prueba1', '2920541084', '2025-10-22', '2025-10-22', '08:00:00', '09:00:00', 0, 'cancelada', 0, 250000.00, '2025-10-22 11:19:23', NULL),
(75, 1, NULL, 'Prueba1', '2920541084', '2025-10-22', '2025-10-22', '09:00:00', '10:00:00', 0, 'cancelada', 0, 250000.00, '2025-10-22 11:19:23', NULL),
(76, 1, NULL, 'Prueba1', '2920541084', '2025-10-22', '2025-10-22', '10:00:00', '11:00:00', 0, 'cancelada', 0, 250000.00, '2025-10-22 11:19:23', NULL),
(77, 1, NULL, 'jasjdsajdsasda', '3242432', '2025-10-23', '2025-10-23', '08:00:00', '09:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 11:31:36', 'grp_68f8eac860cc84.75402739'),
(78, 1, NULL, 'jasjdsajdsasda', '3242432', '2025-10-23', '2025-10-23', '09:00:00', '10:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 11:31:36', 'grp_68f8eac860cc84.75402739'),
(79, 1, NULL, 'jasjdsajdsasda', '3242432', '2025-10-23', '2025-10-23', '10:00:00', '11:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 11:31:36', 'grp_68f8eac860cc84.75402739'),
(80, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '07:00:00', '08:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(81, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '08:00:00', '09:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(82, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '09:00:00', '10:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(83, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '10:00:00', '11:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(84, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '11:00:00', '12:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(85, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '12:00:00', '13:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(86, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '13:00:00', '14:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(87, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '14:00:00', '15:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(88, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '15:00:00', '16:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(89, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '16:00:00', '17:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(90, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '17:00:00', '18:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(91, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '18:00:00', '19:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(92, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '22:00:00', '23:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(93, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '21:00:00', '22:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(94, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '20:00:00', '21:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(95, 1, NULL, 'Dale Maza', '2920541084', '2025-10-24', '2025-10-24', '19:00:00', '20:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 11:57:17', 'grp_68f8f0cdba4763.45560198'),
(96, 1, NULL, 'Oscar', '4325354654', '2025-10-23', '2025-10-23', '11:00:00', '12:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(97, 1, NULL, 'Oscar', '4325354654', '2025-10-23', '2025-10-23', '12:00:00', '13:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(98, 1, NULL, 'Oscar', '4325354654', '2025-10-23', '2025-10-23', '13:00:00', '14:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(99, 1, NULL, 'Oscar', '4325354654', '2025-10-23', '2025-10-23', '14:00:00', '15:00:00', 0, 'completada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(100, 1, NULL, 'Oscar', '4325354654', '2025-10-27', '2025-10-27', '07:00:00', '08:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(101, 1, NULL, 'Oscar', '4325354654', '2025-10-27', '2025-10-27', '08:00:00', '09:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(102, 1, NULL, 'Oscar', '4325354654', '2025-10-27', '2025-10-27', '09:00:00', '10:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(103, 1, NULL, 'Oscar', '4325354654', '2025-10-27', '2025-10-27', '10:00:00', '11:00:00', 0, 'confirmada', 0, 250000.00, '2025-10-22 15:58:04', 'grp_68f9293cdf90a7.63774402'),
(104, 3, NULL, '2dsadas', '213123', '2025-10-23', '2025-10-23', '07:00:00', '08:00:00', 0, 'cancelada', 0, 10000.00, '2025-10-22 23:44:16', 'grp_68f99680cf9fe5.69595796'),
(105, 3, NULL, '2dsadas', '213123', '2025-10-23', '2025-10-23', '08:00:00', '09:00:00', 0, 'cancelada', 0, 10000.00, '2025-10-22 23:44:16', 'grp_68f99680cf9fe5.69595796'),
(106, 3, NULL, '2dsadas', '213123', '2025-10-23', '2025-10-23', '09:00:00', '10:00:00', 0, 'cancelada', 0, 10000.00, '2025-10-22 23:44:16', 'grp_68f99680cf9fe5.69595796'),
(107, 3, NULL, '2dsadas', '213123', '2025-10-23', '2025-10-23', '10:00:00', '11:00:00', 0, 'cancelada', 0, 10000.00, '2025-10-22 23:44:16', 'grp_68f99680cf9fe5.69595796'),
(108, 1, NULL, 'Prueba001', '2920541084', '2025-10-28', '2025-10-28', '07:00:00', '08:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:34:28', 'grp_68fa2ee4382a58.48786930'),
(109, 1, NULL, 'Prueba001', '2920541084', '2025-10-28', '2025-10-28', '08:00:00', '09:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:34:28', 'grp_68fa2ee4382a58.48786930'),
(110, 1, NULL, 'Prueba001', '2920541084', '2025-10-28', '2025-10-28', '09:00:00', '10:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:34:28', 'grp_68fa2ee4382a58.48786930'),
(111, 1, NULL, 'Prueba001', '2920541084', '2025-10-28', '2025-10-28', '10:00:00', '11:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:34:28', 'grp_68fa2ee4382a58.48786930'),
(112, 1, NULL, 'Epul', '2920541084', '2025-10-28', '2025-10-28', '11:00:00', '12:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:49:26', 'grp_68fa32666b9df9.88346370'),
(113, 1, NULL, 'Epul', '2920541084', '2025-10-28', '2025-10-28', '12:00:00', '13:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:49:26', 'grp_68fa32666b9df9.88346370'),
(114, 1, NULL, 'Epul', '2920541084', '2025-10-28', '2025-10-28', '13:00:00', '14:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:49:26', 'grp_68fa32666b9df9.88346370'),
(115, 1, NULL, 'Epul', '2920541084', '2025-10-28', '2025-10-28', '14:00:00', '15:00:00', 0, 'confirmada', 0, 25000.00, '2025-10-23 10:49:26', 'grp_68fa32666b9df9.88346370'),
(116, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '07:00:00', '08:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(117, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '08:00:00', '09:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(118, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '09:00:00', '10:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(119, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '10:00:00', '11:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(120, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '14:00:00', '15:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(121, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '13:00:00', '14:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(122, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '12:00:00', '13:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(123, 1, NULL, 'Epul', '2920541084', '2025-10-29', '2025-10-29', '11:00:00', '12:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:18:12', 'grp_68fab7b44f96b0.08839855'),
(124, 1, NULL, 'Epul', '2920541084', '2025-10-30', '2025-10-30', '07:00:00', '08:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:20:05', 'grp_68fab825666e69.18279175'),
(125, 1, NULL, 'Epul', '2920541084', '2025-10-30', '2025-10-30', '11:00:00', '12:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:20:05', 'grp_68fab825666e69.18279175'),
(126, 1, NULL, 'Epul', '2920541084', '2025-10-30', '2025-10-30', '15:00:00', '16:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:20:05', 'grp_68fab825666e69.18279175'),
(127, 1, NULL, 'Jean Pierre Loboss', '02920541084', '2025-10-31', '2025-10-31', '07:00:00', '08:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:36:05', 'grp_68fabbe549b5a8.13838548'),
(128, 1, NULL, 'Jean Pierre Loboss', '02920541084', '2025-10-31', '2025-10-31', '08:00:00', '09:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:36:05', 'grp_68fabbe549b5a8.13838548'),
(129, 1, NULL, 'Jean Pierre Loboss', '02920541084', '2025-10-31', '2025-10-31', '09:00:00', '10:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:36:05', 'grp_68fabbe549b5a8.13838548'),
(130, 1, NULL, 'Jean Pierre Loboss', '02920541084', '2025-10-31', '2025-10-31', '10:00:00', '11:00:00', 0, 'pendiente', 0, 25000.00, '2025-10-23 20:36:05', 'grp_68fabbe549b5a8.13838548');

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
(1, 2, NULL, 'Alberque', 25000.00, 'uploads/spaces/68f813ad7848a.jpg', NULL, 1, '2920541084', '2025-10-21 20:13:49'),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `extra_services`
--
ALTER TABLE `extra_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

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

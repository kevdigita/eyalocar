-- phpMyAdmin SQL Dump
-- version 4.7.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  mar. 10 fév. 2026 à 16:42
-- Version du serveur :  5.7.17
-- Version de PHP :  5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `eyalocar`
--

-- --------------------------------------------------------

--
-- Structure de la table `alertes`
--

CREATE TABLE `alertes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alerte_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alerte_car_informations` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alerte_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alerte_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alerte_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alerte_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `alerte_telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `alertes`
--

INSERT INTO `alertes` (`id`, `alerte_name`, `alerte_car_informations`, `alerte_email`, `alerte_type`, `alerte_status`, `alerte_date`, `created_at`, `updated_at`, `alerte_telephone`) VALUES
(19, 'Monkiti', 'Mercedes', 'monkitinicaise@gmail.com', 'Visite Technique', 'Stopped', '2022-12-07', '2022-12-06 11:00:54', '2022-12-06 11:06:00', NULL),
(18, 'MONKITI', 'Ford 150', 'monkitinicaise@gmail.com', 'Visite Technique', 'Pending', '2022-12-31', '2022-11-24 04:59:33', '2022-11-24 04:59:33', NULL),
(20, 'MONKITI', 'Tt', 'monkitinicaise@gmail.com', 'Assurance', 'Confirmed', '2023-01-18', '2023-01-03 10:07:37', '2023-01-03 10:08:24', NULL),
(21, 'DOSSOU Pierre Paul', 'Xo', 'dossoupierrepaul2004@gmail.com', 'Assurance', 'Pending', '2023-02-25', '2023-02-23 22:07:56', '2023-02-23 22:07:56', NULL),
(63, 'bdbd', 'bwbw', 'alassanechabi5@gmail.com', 'Assurance', 'Pending', '2023-08-14', '2023-08-14 12:47:04', '2023-08-14 12:47:04', '979797'),
(62, 'MONKITI', 'Mercedes Benz', 'monkitinicaise@gmail.com', 'Assurance', 'Pending', '2022-10-21', '2023-08-13 11:09:52', '2023-08-13 11:09:52', '+229 62735893'),
(61, 'CHABI', 'Bonjour c\'est encore moi', 'alassanechabi5@gmail.com', 'Visite technique', 'Pending', '2023-08-10', '2023-08-09 11:14:29', '2023-08-09 11:14:29', '63524185'),
(60, 'CHABI', 'bonjour', 'alassanechabi5@gmail.com', 'Assurance', 'Pending', '2023-08-09', '2023-08-09 11:10:57', '2023-08-09 11:10:57', '63524152'),
(59, 'MONKITI', 'Mercedes Benz', 'monkitinicaise@gmail.com', 'Assurance', 'Pending', '2022-10-21', '2023-08-09 10:59:43', '2023-08-09 10:59:43', '+229 62735893'),
(58, 'MONKITI', 'Mercedes Benz', 'monkitinicaise@gmail.com', 'Assurance', 'Pending', '2022-10-21', '2023-08-09 10:58:36', '2023-08-09 10:58:36', '+229 62735893'),
(55, 'MONKITI', 'AR 2020 RB, Mercedes C300', 'monkitinicaise@gmail.com', 'Assurance', 'Pending', '2023-04-27', '2023-04-26 13:50:00', '2023-04-26 13:50:00', NULL),
(56, 'MANLABS', 'CC 1444 RB', 'manlabs.technologies@gmail.com', 'Assurance', 'Confirmed', '2023-04-28', '2023-04-27 17:32:40', '2023-04-27 17:34:46', NULL),
(57, 'Manlabs Technologies', 'CC 1234 RB', 'monkitinicaise@gmail.com', 'Assurance', 'Confirmed', '2023-07-01', '2023-06-30 10:15:19', '2023-06-30 10:17:51', NULL),
(64, 'véhicule', 'gggggggggg', 'monkitinicaise@gmail.com', 'Visite technique', 'Confirmed', '2023-10-11', '2023-10-01 12:08:41', '2023-10-01 12:13:16', '555888');

-- --------------------------------------------------------

--
-- Structure de la table `bonuses`
--

CREATE TABLE `bonuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `point` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `bonuses`
--

INSERT INTO `bonuses` (`id`, `id_user`, `id_booking`, `point`, `created_at`, `updated_at`) VALUES
(10, 75, 248, 400, '2024-01-26 06:34:00', '2024-01-26 06:34:00'),
(11, 88, 277, 40, '2024-02-04 21:49:43', '2024-02-04 21:49:43'),
(12, 88, 277, 40, '2024-02-04 21:54:23', '2024-02-04 21:54:23'),
(13, 88, 277, 40, '2024-02-04 21:54:29', '2024-02-04 21:54:29'),
(14, 10, 289, 15, '2024-02-06 16:13:49', '2024-02-06 16:13:49');

-- --------------------------------------------------------

--
-- Structure de la table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_car` int(11) NOT NULL,
  `booking_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `booking_user` int(11) NOT NULL,
  `booking_price` int(11) NOT NULL DEFAULT '0',
  `booking_days` int(11) NOT NULL DEFAULT '1',
  `booking_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `booking_society` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_ifu` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_phone_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_le` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_ld` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_de` date DEFAULT NULL,
  `booking_dd` date DEFAULT NULL,
  `booking_he` time DEFAULT NULL,
  `booking_amount` int(11) NOT NULL DEFAULT '0',
  `booking_circuit` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_car`, `booking_status`, `booking_user`, `booking_price`, `booking_days`, `booking_date`, `created_at`, `updated_at`, `booking_society`, `booking_ifu`, `booking_phone_number`, `booking_le`, `booking_ld`, `booking_de`, `booking_dd`, `booking_he`, `booking_amount`, `booking_circuit`) VALUES
(290, 179, 'Approved', 21, 30, 1, '2024-02-07', '2024-02-07 07:41:32', '2024-02-07 07:41:32', 'a', '1', '1', 'z', 'e', '2024-02-08', '2024-02-08', '10:37:00', 30, 'z'),
(291, 180, 'Paid', 88, 45, 1, '2024-02-13', '2024-02-13 08:44:00', '2024-05-20 23:36:51', 'bdb', '94', '94', 'hh', 'bb', '2024-02-13', '2024-02-13', NULL, 45, 'hg'),
(292, 180, 'Paid', 88, 45, 1, '2024-05-20', '2024-05-20 17:23:05', '2024-05-20 23:39:31', NULL, '21232123', '62735893', 'Cotonou', 'Porto - Novo', '2024-05-20', '2024-05-20', '20:22:00', 45, 'Porto  to  cotonou'),
(293, 180, 'Paid', 88, 45, 20, '2024-05-20', '2024-05-20 19:40:05', '2024-05-20 19:40:05', 'zilo', '21232123', '62735893', 'Cotonou', 'Porto - Novo', '2024-05-20', '2024-06-08', '14:39:00', 900, 'Porto  to  cotonou'),
(294, 180, 'Paid', 88, 45, 20, '2024-05-20', '2024-05-20 19:41:42', '2024-05-20 19:41:42', 'zilo', '21232123', '62735893', 'Cotonou', 'Porto - Novo', '2024-05-20', '2024-06-08', '14:39:00', 900, 'Porto  to  cotonou'),
(295, 180, 'Paid', 88, 45, 20, '2024-05-20', '2024-05-20 19:44:52', '2024-05-20 19:44:52', 'zilo', '21232123', '62735893', 'Cotonou', 'Porto - Novo', '2024-05-20', '2024-06-08', '14:39:00', 900, 'Porto  to  cotonou'),
(296, 180, 'Paid', 88, 45, 3, '2024-10-07', '2024-10-07 21:18:28', '2024-10-07 21:18:57', 'test', '21232123', '62735893', 'Cotonou', 'Porto - Novo', '2024-10-07', '2024-10-09', '13:18:00', 135, 'Porto  to  cotonou');

-- --------------------------------------------------------

--
-- Structure de la table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `car_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_reg_no` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_price` int(11) NOT NULL DEFAULT '0',
  `car_owner` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `car_features` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `car_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_category` int(10) UNSIGNED NOT NULL,
  `car_exterior_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `car_interior_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `car_front_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `car_rear_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `car_price_by_staff` int(11) NOT NULL DEFAULT '0',
  `car_year` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `cars`
--

INSERT INTO `cars` (`id`, `car_name`, `car_reg_no`, `car_price`, `car_owner`, `car_features`, `car_status`, `car_category`, `car_exterior_img`, `car_interior_img`, `car_front_img`, `car_rear_img`, `created_at`, `updated_at`, `car_price_by_staff`, `car_year`) VALUES
(11, 'Corolla CROSS', 'CA 7720 RB', 55000, '67', 'Toyota Corolla cross 2022 04 cylindres 05 places', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2022-12-04 14:02:54', '2023-10-24 06:19:59', 50000, '2022'),
(10, 'Vitara', 'W 30 RB', 45000, '67', 'Vitara 2022 04 cylindres 05 places', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2022-12-04 13:38:41', '2023-10-24 06:19:44', 40000, '2022'),
(15, 'TOYOTA COROLLA CROSS', 'BV 8861 RB', 55000, '16', 'Climatisation d\'origine \r\nVéhicule neuf', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2022-12-06 14:34:00', '2023-10-25 07:50:44', 35000, '2020'),
(30, 'Fourtuner', 'BT 2047 RB', 80000, '67', 'Fourtuner 2020 04 cylindres diesel 07 places', 'Deleted', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2022-12-13 14:39:23', '2023-10-24 06:19:28', 60000, '2020'),
(142, 'Mini-bus  TOYOTA HIACE', 'BZ 8670 RB', 50, '63', 'véhicule neuf moins de 5 ans ; Intérieur  tissu gris  de 15 places ; Essence- Diesel ; 4 cylindres ; 4 portières; confortable', 'Deleted', 6, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-05-24 05:51:38', '2024-04-19 13:04:24', 45000, '2021'),
(185, 'BUS', 'CB 1663 RB', 100, '67', 'Véhicule neuf de moins de 5 ans ; intérieur tissu gris de 30 places ; 4 cylindres; Essence- Diesel ;3 portes ;  confort', 'Deleted', 5, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-24 06:37:55', '2024-04-19 13:06:27', 0, '2022'),
(153, 'URBAN', 'W 30 RB', 0, '63', 'Propre et très confortable.', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-05-24 12:55:04', '2023-10-24 05:50:35', 35000, '2023'),
(163, 'COROLLA S', 'CA 3636', 100, '70', 'Climatisation en état, siège en bon état, couleur noir, amortisseur en état, pneus état', 'Deleted', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-06-15 08:35:52', '2023-10-24 05:50:25', 50000, '2022'),
(164, 'COROLLA CROSS Cfao', 'CA 7720 RB', 45, '70', 'véhicule datant de moins de 5 ans ; 4cylindres ; 5 portières ; essence ; Climatisation normale, siège en cuir , peinture en état, moteur en état, pneus en état, amortisseur en état ; confort', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-06-19 05:49:39', '2023-11-13 08:43:47', 50000, '2022'),
(179, 'starlet', 'CD 0946 RB', 30, '67', 'Véhicule Neuf; intérieur tissu velu gris ;V4 Essence  très confortable ;5 portières', 'Deleted', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-23 06:38:00', '2024-04-19 13:05:23', 0, '2023'),
(180, 'URBAN CRUISER', 'W 30 RB', 45, '67', 'véhicule neuf moins de 5 ans ; intérieur  cuir noir;4 cylindres ; Essence ;  confort ; 5 portières', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-23 06:57:58', '2024-04-19 13:05:35', 0, '2023'),
(181, 'VITARA', 'W 30 RB', 40, '67', 'véhicule neuf moins de 5 ans ; 4 cylindres ; siège moitié cuir - moitié tissu ; essence ; 5 portières;  confortable', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-23 08:58:12', '2024-04-19 13:05:49', 0, '2023'),
(182, 'Mitsubishi ECLIPSE CROSS', 'W 30 RB', 50, '67', 'Véhicule neuf moins de 5ans ; cylindres 4 ; 5 portières ; essence ; confort', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-23 10:16:39', '2024-04-19 13:06:08', 0, '2023'),
(183, '4 x 4 LAND CRUISER PRADO', 'W 30 RB', 90, '67', 'Véhicule neuf moins de 5 ans ; intérieur cuir noir ; 4 cylindres ;  Diesel ; 5 portières; confort', 'Deleted', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-23 12:04:28', '2024-04-19 13:06:14', 0, '2023'),
(184, 'PEUGEOT LANDTREK 4X4', 'CD 9835 RB', 45, '67', 'Véhicule neuf de moins de 5 ans ; 4 cylindres ; diésel ; intérieur moitié tissu- moitié cuir ;  5 portières ; confortable', 'Deleted', 3, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-23 12:36:37', '2024-04-19 13:06:20', 0, '2023'),
(186, 'Mini Bus Mercedes V 250', 'W 77 RB', 120, '67', 'Véhicule neuf de moins de 5 ans ; intérieur en cuire noir ;  4 portières ; 4 cylindres ; essence ; confort', 'Deleted', 6, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-30 17:01:11', '2024-04-19 13:06:33', 0, '2023'),
(187, 'LAND CRUISER', 'W 30 RB', 170, '67', 'Véhicule neuf de moins de 5 ans ; 8 cylindres ; Diesel ; intérieur en cuire noir ;  5 portières ;   confortable', 'Deleted', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-10-30 17:23:30', '2024-04-19 13:12:38', 0, '2023'),
(188, 'COROLLA CROSS', 'W 30 RB', 40, '67', 'Véhicule neuf de moins de 5 ans ; 4 cylindres ; intérieur en tissu noir ;  5 portières ; confort', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-11-13 08:42:29', '2024-04-19 13:12:52', 0, '2022'),
(189, 'Fortuner', 'W 30 RB', 60, '67', 'véhicule de moins de 5 ans ; 4 cylindres ; essence ; intérieur en cuire noir ; 5 portières ; confortable', 'Deleted', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-11-13 09:08:57', '2024-04-19 13:05:39', 0, '2023'),
(190, 'Camion ben', 'BP 9426', 150, '67', 'SINOTRUK HOWO ; intérieur tissu ; confortable ; moteur WD615.47, 371 cv , type de carburant / Emission Gazole ; Réservoir d\'essence 300 Litres', 'Deleted', 7, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2023-12-14 16:08:09', '2024-04-19 13:04:33', 0, '2020'),
(204, 'Toyota Corolla cross', 'CA7720RB', 0, '21', '04 cylindres 05 places', 'Deleted', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-12 11:11:44', '2024-04-19 13:12:58', 40000, '2023'),
(205, 'test pick-up', 'CF 0737 RB', 0, '21', '04 cylindres diesel', 'Deleted', 3, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-14 10:58:49', '2024-04-17 06:38:08', 45000, '2024'),
(206, 'Suzuki Spresso', 'BZ 8569 RB', 25000, '1', 'véhicules neuf,propre  intérieur Tissu année récente', 'Available', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 07:56:08', '2024-04-17 06:36:01', 0, '2022'),
(207, 'Suzuki Dzire', 'CC 5150 RB', 30000, '1', 'Véhicule Neuf ,matériaux au top ,Besoin en cas d\'urgence au point,siége en Tissu', 'Available', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 08:13:18', '2024-04-17 06:35:20', 0, '2023'),
(208, 'Suzuki Dzire', 'CC 5016 RB', 30000, '1', 'équipement  au top,et de ce qu\'il faut en cas de panne ,intérieur tissu  Etat du véhicule Neuf', 'Available', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 08:22:17', '2024-04-17 06:34:10', 0, '2023'),
(209, 'Suzuki Dzire', 'CC5127', 30000, '1', 'véhicule neuf , équiquement  au point ,intérieur tissu', 'Available', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 08:30:27', '2024-04-17 06:33:51', 0, '2023'),
(210, 'Suzuki Vitara', 'CC 5197 RB', 45000, '1', 'Euuipement au top,intérieur  Tissu ,Etat neuf', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 08:59:13', '2024-04-17 06:33:29', 0, '2023'),
(211, 'Mitsubishi ASX', 'BZ 9440 RB', 45000, '1', 'véhicule neuf ,équipement au top ,Intérieur en cuir', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 09:06:59', '2024-04-15 09:16:44', 0, '2022'),
(212, 'Toyota Belta', 'CB 8349 RB', 45000, '1', 'Equipement au point ,intérieur en cuir ,Véhicule neuf', 'Available', 1, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 09:09:55', '2024-04-15 09:16:30', 0, '2022'),
(213, 'suzuki Vitara', 'CB7427 RB', 45000, '1', 'Véhicule neuf ,équipement neuf , semi cuir', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 13:54:02', '2024-04-17 06:39:09', 0, '2023'),
(214, 'Corolla Cross', 'CA 7720 RB', 50000, '1', 'Véhicules  neuf,intérieur tissu équipement au point', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 14:01:14', '2024-04-15 14:01:14', 0, '2022'),
(215, 'Eclipse Cross', 'CD5063 RB', 50000, '1', 'Etat Neuf,intérieur neuf,équipements au point', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 14:11:31', '2024-04-15 14:11:31', 0, '2023'),
(216, 'Urban Cruiser', 'CD 0538 RB', 45000, '1', 'véhicule neuf,en Etat,intérieur en tissu', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 14:24:54', '2024-04-15 14:24:54', 0, '2023'),
(217, 'Peugeot Landtrek', 'CD 9835 RB', 45000, '1', 'Véhicule neuf ,intérieur semi cuir ,moteur Diesel V4', 'Available', 3, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 14:31:07', '2024-04-15 14:31:07', 0, '2023'),
(218, 'Suzuki Vitara', 'CC 5505 RB', 40000, '1', 'véhicule neuf ,intérirur tissu ,,essence', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-15 14:50:26', '2024-04-15 15:05:23', 0, '2022'),
(219, 'Mercedes V250', 'CD 2000 RB', 100000, '1', 'Véhicule neuf ,intérieure cuir,équipement au point', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-22 07:49:55', '2024-04-22 07:49:55', 0, '2023'),
(220, 'Land Cruiser Prado', 'BS 1000 RB', 60000, '1', 'Véhicule Neuf ,moteur diésel,intérieur en tissu,équipement au top', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-22 07:58:56', '2024-04-22 07:58:56', 0, '2019'),
(221, 'SANTEFE  Hunday', 'BY 8000 RB', 60000, '1', 'véhicule neuf,intérieur cuir,équipement au point', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-22 08:50:16', '2024-04-22 08:51:34', 0, '2019'),
(222, 'Land Cruiser Prado', 'CE 2000 RB', 70000, '1', 'Véhicule   neuf,intérieur cuir,équipement disponible', 'Available', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-22 09:01:06', '2024-04-22 09:01:06', 0, '2023'),
(223, 'Mercedes4 Matic GLC 300', 'BV 1000 RB', 80000, '1', 'Véhicule neuf,intérieur en cuir, équipement au point, essence', 'Available', 2, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-22 09:12:33', '2024-04-22 09:12:33', 0, '2019'),
(224, 'Toyota Prado', 'CE 3131 RB', 70000, '1', 'Véhicule neuf , intérieure tissu,équipement au point', 'Available', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-04-23 12:09:54', '2024-04-23 12:09:54', 0, '2023'),
(225, 'AURUS', 'AU 2025 RB', 0, '88', 'Rien de spécial', 'Pending', 4, 'car_exterior_img', 'car_interior_img', 'car_front_img', 'car_rear_img', '2024-05-12 21:20:18', '2024-05-12 21:20:18', 25000, '2020');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_reduction` int(11) NOT NULL DEFAULT '0',
  `category_tarif_apd` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_photo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `category_description`, `created_at`, `updated_at`, `category_reduction`, `category_tarif_apd`, `category_photo`, `category_status`) VALUES
(1, 'Berline', 'Une berline est une catégorie de voiture. La plupart d\'entre elles sont des autos de taille moyenne...', NULL, '2023-11-13 08:48:09', 10, '25.000', 'photo', 'Pending'),
(2, 'SUV', 'SUV est l\'abréviation de Sport Utility Vehicule. Ce type de véhicule naquit du besoin croissant d\'un véhicule capable de combiner son caractère utilitaire à un usage sous le signe de la déten', NULL, '2023-11-13 08:48:47', 0, '35.000', 'photo', 'Pending'),
(3, 'Pick-up', 'Un pick-up, ou pickup, aussi appelé SUT (de l\'anglais sport utility truck) ou camionnette (à plateau)1 au Canada, est un véhicule utilitaire léger muni d\'une benne ou d\'un espace ouvert à l\'a', NULL, '2023-11-13 08:49:19', 10, '40.000', 'photo', 'Pending'),
(4, '4x4', 'L\'appellation « 4X4 » désigne un véhicule avec une transmission intégrale permanente où les 4 roues sont entraînées par le moteur. Les 4X4 ont généralement un essieu débrayable. Cela signifie', NULL, '2023-11-13 08:51:49', 0, '60.000', 'photo', 'Pending'),
(5, 'Bus', 'Véhicule de transport routier de voyageurs en milieux urbain/périurbain et sur urbain', NULL, '2023-04-01 18:10:23', 0, '65.000', 'photo', 'Pending'),
(6, 'Mini-Bus', 'Un minibus est un véhicule permettant de transporter plus de 5 passagers, dans la limite de dix-sept sièges. Très utile pour les familles nombreuses...', NULL, '2023-11-13 08:52:33', 0, '40.000', 'photo', 'Pending'),
(7, 'Camions', 'A convertible, a.k.a. a cabriolet or roadster, is a car with a roof structure that can be \'converted\' to allow open-air or enclosed driving. They feature either a retractable hardtop roof or', NULL, '2023-10-23 15:15:24', 0, '75.000', 'photo', 'Deleted'),
(8, 'Grue', 'Une grue de chantier est un appareil de levage utilisé dans le domaine de la construction pour déplacer des charges. Grue sur chantier. Grue sur un chantier ..', NULL, '2023-10-23 15:15:18', 0, '80.000', 'photo', 'Deleted');

-- --------------------------------------------------------

--
-- Structure de la table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `driver_firstname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_lastname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_phone_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_photo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_permis` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_cip` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `driver_user` int(11) NOT NULL,
  `driver_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `driver_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `drivers`
--

INSERT INTO `drivers` (`id`, `driver_firstname`, `driver_lastname`, `driver_email`, `driver_city`, `driver_type`, `driver_address`, `driver_phone_number`, `driver_photo`, `driver_permis`, `driver_cip`, `driver_user`, `driver_status`, `created_at`, `updated_at`, `driver_year`) VALUES
(12, 'Fidèle', 'AGBO', 'francisbubel@gmail.com', 'Cotonou', 'Permis B', '61648957', '61648957', 'photo', 'AvX5TzNSKQcMxRq9V6mlOl5bviVGlbsimrep', '7vziebIPXx7VYsjNdKFFewd4ctPf0Hpic', 49, 'Deleted', '2023-03-09 09:49:02', '2023-06-09 09:49:30', '2023'),
(16, 'Claude Igor', 'GAKLI', 'gakliclaude@gmail.com', 'Cotonou', 'Permis B', 'Womey', '66815874', 'photo', 'oWOMep8zGCbL9OSh2LA4I9kBjFareBsimrep', '25NAlY4YV3J5BSbtUKkrbABgSwq33Zpic', 55, 'Deleted', '2023-03-16 16:37:24', '2024-02-06 08:13:05', '2022'),
(20, 'Tchoagninou Jean Bosco', 'Awanou', 'jeanboscoawanou@gmail.com', 'Abomey Calavi', 'Permis C', '46/alledjo', '96493857', 'photo', '3hRFUuvZlem7b0uJnCl8afVB8ETisisimrep', 'odvBn2wZF8AvOdX5nRilaz0VOlhYzZpic', 77, 'Deleted', '2023-08-03 06:19:41', '2024-02-06 08:12:28', '2018'),
(30, 'f', 'h', 'nbhh', 'gk', 'Permis B', '\'\'nnj', '65', 'photo', 'JFHR9wcOOiNNwSWP2hJJjqKvIiSCgmsimrep', 'qCEgeza2s5ynMeNhY3ZdbTdcXxYMDPpic', 1, 'Deleted', '2024-04-29 14:21:47', '2024-05-21 14:21:29', '655'),
(31, 'f', 'h', 'nbhh', 'gk', 'Permis B', '\'\'nnj', '65', 'photo', 'yXOjatWDHUdxTu43f4BsreiVfBCib8simrep', 'apjBv093wpjlOjbpsouD0h0aQnnLT7pic', 1, 'Deleted', '2024-04-29 14:23:20', '2024-05-21 14:21:25', '655'),
(32, 'Anderson', 'DEGBOEVI', 'degboevianderson@gmail.com', 'cotonou', 'Permis B', 'zogbo', '96804309', 'photo', 'Vtai40zfG0EuYwxBJfv6iY5f0m9CcOsimrep', '7JkAc7FPereExM7BauINtK161Ln5pBpic', 67, 'Pending', '2024-05-02 06:35:42', '2024-05-02 06:35:42', '2024'),
(33, 'Lauréat Mathurin', 'Noutayi', 'lolonoutayi@gmail.com', 'Calavi', 'Permis B', 'Cococodji Sédjé Maison Koumado', '0022997226839', 'photo', 'lWJavPvLfTIEVwi6dhgWn6FHCy3bUksimrep', 'mYYcBG7EAgI4sGKE0ePktdovs02RPBpic', 108, 'Pending', '2024-05-02 06:45:16', '2024-05-02 06:45:16', '2009'),
(34, 'ahlonko k. FERLY', 'sodji', 'ferlysodji64@gmail.com', 'Cotonou', 'Permis B', 'zogbo', '229   97239261/   51857600', 'photo', 'wcJIJ7lFjHxfSMsWA1ddNXUaSMJw2nsimrep', 'JGqVayHZPQRCYa660ssbNXxyg4BsLepic', 109, 'Pending', '2024-05-02 09:12:09', '2024-05-02 09:12:09', '2002'),
(35, 'Ousman', 'Djadjè', 'ousmandjadje313@gmail.com', 'Abomey/ calavi', 'Permis B', 'Abomey/ calavi maison :Hounmènou Francis', '97610974,41734071', 'photo', 'kzQM8Bgt5e9QOqpSwOyjaQv40qEEOksimrep', 'CMZ7V1tfgearZcopTjsseOIKYhzYe6pic', 94, 'Pending', '2024-05-03 05:42:58', '2024-05-03 05:42:58', '2008'),
(36, 'Nicaise', 'Monkiti', 'manlabs.technologies@gmail.com', 'Cotonoiu', 'D', 'Abomey-Calavi', '60733221', 'photo', 'KVdOa9sgw2gXBBohezgpjKgEBr4G8Jsimrep', 'NTBcG0McHWGIBtdtVpjNBztCsAj0Qgpic', 88, 'Deleted', '2024-05-12 14:21:20', '2024-05-21 14:21:12', '2025'),
(37, 'Nicaise', 'Monkiti', 'manlabs.technologies@gmail.com', 'Cotonoiu', 'B', 'Abomey-Calavi', '60733221', 'photo', 'hqENJUVNiVBifT75FvHcqrdSgQyUR0simrep', 'U8v33b5927YW4MONbHdWOTQKfS9LIGpic', 88, 'Deleted', '2024-05-12 14:24:44', '2024-05-21 14:21:15', '2024'),
(38, 'Nicaise', 'Monkiti', 'manlabs.technologies@gmail.com', 'Cotonoiu', 'Permis B', 'Abomey-Calavi', '60733221', 'photo', '8922dQFaQyVxaIHeBT8M37GVvpYAvmsimrep', 'el7i54KAA9fztaDnpP0jINh6dePSwwpic', 88, 'Deleted', '2024-05-12 14:32:04', '2024-05-21 14:21:18', '1900'),
(39, 'Nicaise', 'BEN GIGI', 'manlabs.technologies@gmail.com', 'Cotonoiu', 'Permis B', 'Abomey-Calavi', '60733221', 'photo', 'Jr6xm4ImH4NEgcXjQC0uDDJGOPu1casimrep', 'sMskHK0mC2CYetKOzxnmYsAl9cL7pupic', 88, 'Deleted', '2024-05-12 14:39:35', '2024-05-21 14:21:20', '2023'),
(40, 'MONKITI', 'NICAISE', 'monkitinicaise@gmail.com', 'PORTO NOVO', 'Permis B', 'PORTO-NOVO, ANAVIE', '62735893', 'photo', '7lbWxfW0JV3Au3yiw1NJLKEtlZvuQrsimrep', 'LltKyoHkItn4sC0quWXBj1B048rwEppic', 88, 'Pending', '2024-10-13 09:32:19', '2024-10-13 09:32:19', '2021'),
(41, 'MONKITI', 'NICAISE', 'monkitinicaise@gmail.com', 'PORTO NOVO', 'Permis B', 'PORTO-NOVO, ANAVIE', '62735893', 'photo', 'vNqpM1HigcqUbY59RWvcM1Ue82gqQosimrep', 'MsCUvBOgLPco5naFYPp0JDkiY8Bozkpic', 88, 'Pending', '2024-10-13 09:34:37', '2024-10-13 09:34:37', '2021');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `feedback_user` int(11) NOT NULL,
  `feedback_content` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feedback_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `feedback`
--

INSERT INTO `feedback` (`id`, `feedback_user`, `feedback_content`, `feedback_status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nous sommes très content du partenariat avec O\'TRADE COMPANY', 'Published', NULL, NULL),
(2, 3, 'Vos véhicules sont très confortables,  merci Otrade Company pour le Confort !', 'Published', NULL, '2022-11-06 20:07:37'),
(3, 5, 'Une totale satisfaction de leur service.', 'Unpublished', NULL, '2022-12-12 08:45:42'),
(4, 9, 'Très satisfait de l\'expérience faite avec O\'TRADE COMPANY.', 'Published', NULL, '2022-12-12 08:52:13'),
(5, 70, 'Très ému d\'être en partenariat avec O\'trade Company. Il dispose une flotte de véhicules de moins de 5 ans et très confortable . Faîtes un tour et vous ne serez pas déçu !', 'Published', NULL, '2024-02-15 14:27:26'),
(6, 70, 'Très ému d\'être en partenariat avec O\'trade Company. Il dispose une flotte de véhicules de moins de 5 ans et très confortable . Faîtes un tour et vous ne serez pas déçu !', 'Pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_10_28_162516_create_categories_table', 1),
(6, '2022_10_28_162657_create_cars_table', 1),
(7, '2022_10_28_162744_create_bookings_table', 1),
(8, '2022_10_28_162814_create_payments_table', 1),
(9, '2022_10_28_162904_create_feedbacks_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_booking` int(11) NOT NULL,
  `payment_method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_amount` int(11) NOT NULL DEFAULT '0',
  `payment_reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `admin_validation` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `payments`
--

INSERT INTO `payments` (`id`, `payment_booking`, `payment_method`, `payment_amount`, `payment_reference`, `payment_status`, `payment_date`, `created_at`, `updated_at`, `admin_validation`) VALUES
(53, 290, 'KKIAPAY', 15, '2024/02/07 08:41:32#290#15#', 'Verified', '2024-02-07', '2024-02-07 07:41:32', '2024-02-07 07:41:32', 'Pending'),
(54, 291, 'KKIAPAY', 22, '2024/02/13 09:44:00#291#22#', 'Verified', '2024-02-13', '2024-02-13 08:44:00', '2024-02-13 08:44:00', 'Pending'),
(55, 292, 'BONUS', 25, '2024/05/20 06:23:05#292#25#', 'Verified', '2024-05-20', '2024-05-20 17:23:05', '2024-05-20 17:23:05', 'Pending'),
(56, 293, 'KKIAPAY', 900, '2024/05/20 08:40:05#293#900#', 'Verified', '2024-05-20', '2024-05-20 19:40:05', '2024-05-20 19:40:05', 'Pending'),
(57, 294, 'KKIAPAY', 900, '2024/05/20 08:41:42#294#900#', 'Verified', '2024-05-20', '2024-05-20 19:41:42', '2024-05-20 19:41:42', 'Pending'),
(58, 295, 'KKIAPAY', 900, '2024/05/20 08:44:52#295#900#', 'Verified', '2024-05-20', '2024-05-20 19:44:52', '2024-05-20 19:44:52', 'Pending'),
(59, 291, 'BONUS', 23, '2024/05/21 12:36:51#291#23#', 'Verified', '2024-05-21', '2024-05-20 23:36:51', '2024-05-20 23:36:51', 'Pending'),
(60, 291, 'BONUS', 0, '2024/05/21 12:37:08#291#0#', 'Verified', '2024-05-21', '2024-05-20 23:37:08', '2024-05-20 23:37:08', 'Pending'),
(61, 292, 'BONUS', 20, '2024/05/21 12:39:31#292#20#', 'Verified', '2024-05-21', '2024-05-20 23:39:31', '2024-05-20 23:39:31', 'Pending'),
(62, 296, 'BONUS', 70, '2024/10/07 10:18:28#296#70#', 'Verified', '2024-10-07', '2024-10-07 21:18:28', '2024-10-07 21:18:28', 'Pending'),
(63, 296, 'BONUS', 65, '2024/10/07 10:18:57#296#65#', 'Verified', '2024-10-07', '2024-10-07 21:18:57', '2024-10-07 21:18:57', 'Pending');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 3, 'otradev1', '329b93c3bab2e8e71f19455df536125f6b10f7e6ac451bfd50626bf5c217b79a', '[\"*\"]', NULL, NULL, '2023-01-27 06:20:32', '2023-01-27 06:20:32'),
(2, 'App\\Models\\User', 3, 'auth_user', '5118b344e18c125d0ba20727dbd6effbe9eac2e39f9be92982958ab57ff90e70', '[\"*\"]', NULL, NULL, '2023-01-27 09:40:48', '2023-01-27 09:40:48'),
(3, 'App\\Models\\User', 3, 'auth_user', 'd80c121b28c2e0611145b4a123426ba719a897219d3d3ae013870d34d7404743', '[\"*\"]', NULL, NULL, '2023-01-27 09:42:43', '2023-01-27 09:42:43'),
(4, 'App\\Models\\User', 3, 'auth_user', 'ed817984a346eb2f276c944bff241e5583529daec9e0f2961a53657aced2ed7d', '[\"*\"]', NULL, NULL, '2023-01-27 09:43:17', '2023-01-27 09:43:17'),
(5, 'App\\Models\\User', 3, 'auth_user', '027d25ee8738405fe2d1bf62aead90cfa355e4525c9a08e1f1633638cba65145', '[\"*\"]', NULL, NULL, '2023-01-27 09:43:32', '2023-01-27 09:43:32'),
(6, 'App\\Models\\User', 3, 'auth_user', 'a5ce56c90ca10143f5b18fddd69a137ef8df6466fe2531950ed7028c2d34cbe7', '[\"*\"]', NULL, NULL, '2023-01-27 09:43:41', '2023-01-27 09:43:41'),
(7, 'App\\Models\\User', 3, 'auth_user', '21bbc73ba2fb76944acf8d6f5dfd753c2fdaac23ff7c14ffe9e61ea6150a629f', '[\"*\"]', NULL, NULL, '2023-01-27 10:20:40', '2023-01-27 10:20:40'),
(8, 'App\\Models\\User', 3, 'auth_user', '8b96ee80526fe65e3a0c2103673d5e25c7abf1e491008d131774c2b8a77e394b', '[\"*\"]', NULL, NULL, '2023-01-27 10:54:57', '2023-01-27 10:54:57'),
(9, 'App\\Models\\User', 3, 'auth_user', 'f056b6b31e5dde9ff19697bc83c1d6a57350ec23086d8ab30b42d33a9f9df6eb', '[\"*\"]', NULL, NULL, '2023-01-27 10:57:23', '2023-01-27 10:57:23'),
(10, 'App\\Models\\User', 3, 'auth_user', '2c2e5ef4c646684841f269f3a61534db88b6f46a04259e74e373003c6f91cc38', '[\"*\"]', NULL, NULL, '2023-01-28 05:16:38', '2023-01-28 05:16:38'),
(11, 'App\\Models\\User', 3, 'auth_user', 'b85e6699eee5ceaa2da5eef38708910485b6a6bcc36381d2cf602001664e811e', '[\"*\"]', NULL, NULL, '2023-01-28 05:39:40', '2023-01-28 05:39:40'),
(12, 'App\\Models\\User', 3, 'auth_user', 'f0b627382dbb21541ed8e921c1e9cd6ee951b3b3152276f308cb24e27a23d453', '[\"*\"]', NULL, NULL, '2023-01-28 05:42:25', '2023-01-28 05:42:25'),
(13, 'App\\Models\\User', 3, 'auth_user', 'd5f69c22eae3b206da34288644a91f4bdd1ffc96f07f355fe4452b42fcadfe27', '[\"*\"]', NULL, NULL, '2023-01-28 21:04:09', '2023-01-28 21:04:09'),
(14, 'App\\Models\\User', 3, 'auth_user', 'aceeafbc4f9c5c8db1af6ca8431b1c060c27118c082ac485f86caa82d58c8f4c', '[\"*\"]', NULL, NULL, '2023-01-28 21:19:56', '2023-01-28 21:19:56'),
(15, 'App\\Models\\User', 3, 'auth_user', '97cc8b5b0f36449c0cb102d0ca4333b70e06dd29f0d12651550589b93d4ec8a6', '[\"*\"]', NULL, NULL, '2023-01-28 21:32:28', '2023-01-28 21:32:28'),
(16, 'App\\Models\\User', 3, 'auth_user', 'f92be7c7fa70e3d957e39ab766bebd76c2c54c5a57db45ad654049fe53d8f7ea', '[\"*\"]', NULL, NULL, '2023-01-28 22:17:44', '2023-01-28 22:17:44'),
(17, 'App\\Models\\User', 3, 'auth_user', 'c00e71aa5bbeeb3455e0a39879fb5d269512c44a812ef2513f5d38409adb3e15', '[\"*\"]', NULL, NULL, '2023-01-29 05:15:39', '2023-01-29 05:15:39'),
(18, 'App\\Models\\User', 3, 'auth_user', '7a811d866fa82f3244e0be946008733849fa46e38c15013526c702142c0b5a10', '[\"*\"]', NULL, NULL, '2023-01-29 05:29:30', '2023-01-29 05:29:30'),
(19, 'App\\Models\\User', 3, 'auth_user', '1394b0e4229d3c1b67804fab5dbbd9197a72b2db6c6658b4220b7b3ae50645db', '[\"*\"]', NULL, NULL, '2023-01-29 05:39:56', '2023-01-29 05:39:56'),
(20, 'App\\Models\\User', 3, 'auth_user', 'fd9b9b53b781a1451e35ecda232a63931110d71f7c5f33b552f679fa7eeacb4f', '[\"*\"]', NULL, NULL, '2023-01-29 06:19:16', '2023-01-29 06:19:16'),
(21, 'App\\Models\\User', 3, 'auth_user', '14798e182d1f20260f0439298655140b19acdf3e1c23042ff87a2572c269de8b', '[\"*\"]', NULL, NULL, '2023-01-29 07:09:17', '2023-01-29 07:09:17'),
(22, 'App\\Models\\User', 3, 'auth_user', 'cee95610005ba0bb6a829edae4e60645f2d1d55b305619ee5838c34a3a2d1001', '[\"*\"]', NULL, NULL, '2023-01-29 09:35:59', '2023-01-29 09:35:59'),
(23, 'App\\Models\\User', 3, 'auth_user', '7a4093c7a1986697d0336e24e845f7b0efb0317f87de2f796ad46ce9c924dd13', '[\"*\"]', NULL, NULL, '2023-01-29 11:24:43', '2023-01-29 11:24:43'),
(24, 'App\\Models\\User', 3, 'auth_user', '641c2644c3806378abe2a7c44584b1b03bbcc00030316b0d970fa37cc64b96e5', '[\"*\"]', NULL, NULL, '2023-01-29 12:18:15', '2023-01-29 12:18:15'),
(25, 'App\\Models\\User', 3, 'auth_user', 'be874ac5e1dae41c88c6383da4c11f69e801da082cd89cd93bc799d5b0e28147', '[\"*\"]', NULL, NULL, '2023-01-29 12:23:25', '2023-01-29 12:23:25'),
(26, 'App\\Models\\User', 36, 'auth_user', '3be7dea185374a9d9e344a501b5b29c6421ac15dc464bf3e5b1b2f21f7f06a88', '[\"*\"]', NULL, NULL, '2023-01-29 13:10:52', '2023-01-29 13:10:52'),
(27, 'App\\Models\\User', 3, 'auth_user', 'fe7fccc9a9dd8d1fef603852792c37c1806bb4e7665e54eb12b57d92b46118eb', '[\"*\"]', NULL, NULL, '2023-01-29 13:16:49', '2023-01-29 13:16:49'),
(28, 'App\\Models\\User', 3, 'auth_user', '742f6082e72992c482aa1575275fb1e11c4d34a9c09be536b170b13715008925', '[\"*\"]', NULL, NULL, '2023-01-29 15:58:45', '2023-01-29 15:58:45'),
(29, 'App\\Models\\User', 3, 'auth_user', 'f02b8ca9d76fd2e0074c5486fb73760298cc8d9b9d035ead991cfd9b9ac8fd7a', '[\"*\"]', NULL, NULL, '2023-01-29 17:42:07', '2023-01-29 17:42:07'),
(30, 'App\\Models\\User', 37, 'auth_user', '9f7d0b4d2ab0e14318d07020414115bd9f1826439948492950a16c14c92296d7', '[\"*\"]', NULL, NULL, '2023-01-29 20:36:12', '2023-01-29 20:36:12'),
(31, 'App\\Models\\User', 3, 'auth_user', '00fcb1ff1c1c18aa18d84abf2ad3d00ef392476165c4001e31c5761ab1289f43', '[\"*\"]', NULL, NULL, '2023-01-29 21:28:41', '2023-01-29 21:28:41'),
(32, 'App\\Models\\User', 3, 'auth_user', '72de7e8fb10c7a467fc7028a58ff463388ee41fcf245b6fd3fe136c54f0160b9', '[\"*\"]', NULL, NULL, '2023-01-30 06:43:41', '2023-01-30 06:43:41'),
(33, 'App\\Models\\User', 3, 'auth_user', '51a085926b486d921cded1c5b4b6ad76f4e54e604ea8fcf1c4c5b28f169d11aa', '[\"*\"]', NULL, NULL, '2023-01-30 09:49:45', '2023-01-30 09:49:45'),
(34, 'App\\Models\\User', 3, 'auth_user', '76444826ee19a8ba11e52394cca69ce1ae2239f82e1817f93355972755b8adb6', '[\"*\"]', NULL, NULL, '2023-01-30 13:14:32', '2023-01-30 13:14:32'),
(35, 'App\\Models\\User', 3, 'auth_user', 'aec8fd828f720255df0216cd30f2aca21d67426c225c5ab237508b7af0b3cb79', '[\"*\"]', NULL, NULL, '2023-02-08 21:37:24', '2023-02-08 21:37:24'),
(36, 'App\\Models\\User', 40, 'auth_user', '6adf67e61055ff3e9a1f23bb070c1833106d5eadeca5c65d9dc310a35c8577a6', '[\"*\"]', NULL, NULL, '2023-02-09 16:58:18', '2023-02-09 16:58:18'),
(37, 'App\\Models\\User', 41, 'auth_user', '59b8fa47470f0143a03d7ab5ccd54fabcea64b6e924dbbd6c8dfd73da4a983da', '[\"*\"]', NULL, NULL, '2023-02-09 17:13:16', '2023-02-09 17:13:16'),
(38, 'App\\Models\\User', 42, 'auth_user', 'cfc1e8551816c3ba6acbd6c00f88665390b63480ed2dfd2b335fec8a82c418a4', '[\"*\"]', NULL, NULL, '2023-02-09 17:13:33', '2023-02-09 17:13:33'),
(39, 'App\\Models\\User', 43, 'auth_user', 'a58f48f1017a720ac27c0f6d2ac9c112da704370cd0215b933aa8b3ea9f574b3', '[\"*\"]', NULL, NULL, '2023-02-09 17:17:04', '2023-02-09 17:17:04'),
(40, 'App\\Models\\User', 44, 'auth_user', '52f2af42b66ad85c34d093274fb6f80d663d8a10c645ffc658db27b71c6b752c', '[\"*\"]', NULL, NULL, '2023-02-11 07:22:56', '2023-02-11 07:22:56'),
(41, 'App\\Models\\User', 44, 'auth_user', '8eb7b29c90f665255ca2a152bd47d9345e6da4ce5d80c20997e6e9ae929117fb', '[\"*\"]', NULL, NULL, '2023-02-11 07:23:21', '2023-02-11 07:23:21'),
(42, 'App\\Models\\User', 44, 'auth_user', 'c10ef221d462f841cf0125d860ba873e617133eff5bc82b8815fa52b8757db5a', '[\"*\"]', NULL, NULL, '2023-02-11 07:25:33', '2023-02-11 07:25:33'),
(43, 'App\\Models\\User', 44, 'auth_user', 'd74aa9934f9b4a53da0a381c02ea5c8d36666f1fb82f7667426a20e608dab35a', '[\"*\"]', NULL, NULL, '2023-02-11 07:48:59', '2023-02-11 07:48:59'),
(44, 'App\\Models\\User', 44, 'auth_user', '39c2e3579d06da8ab33757a5b4fcf49b2626eca85f963ad642d731dfd4b9f4da', '[\"*\"]', NULL, NULL, '2023-02-11 07:49:06', '2023-02-11 07:49:06'),
(45, 'App\\Models\\User', 44, 'auth_user', 'e205747542f31fb7deebd6c63213562adbc08af989e4d05a432abebe3ffe9c0e', '[\"*\"]', NULL, NULL, '2023-02-11 07:49:11', '2023-02-11 07:49:11'),
(46, 'App\\Models\\User', 44, 'auth_user', 'c06771a2aa00124fd2073ebd6d435217859d9c9869b4685fe9e55c59f0a27ba5', '[\"*\"]', NULL, NULL, '2023-02-11 07:49:37', '2023-02-11 07:49:37'),
(47, 'App\\Models\\User', 44, 'auth_user', '7d5036c811bb15d260c9a3b59c61278f6d9d7eed3b94541e4a9e0593e08101c7', '[\"*\"]', NULL, NULL, '2023-02-11 07:51:38', '2023-02-11 07:51:38'),
(48, 'App\\Models\\User', 44, 'auth_user', '90954ff30916319ab0c15ccd8e1975ed5b8d407a56b50ba284289db9375ef499', '[\"*\"]', NULL, NULL, '2023-02-11 07:53:02', '2023-02-11 07:53:02'),
(49, 'App\\Models\\User', 44, 'auth_user', 'fa032d0b0adb98026df0aaa9c2850feeba45e74040f4b5452c520161619b7dcd', '[\"*\"]', NULL, NULL, '2023-02-11 07:53:13', '2023-02-11 07:53:13'),
(50, 'App\\Models\\User', 44, 'auth_user', '29509b42e15f8fe8f8fe4498cb4afe46994f6998997aa72e29dd16cb7eecf7ec', '[\"*\"]', NULL, NULL, '2023-02-11 07:53:35', '2023-02-11 07:53:35'),
(51, 'App\\Models\\User', 44, 'auth_user', 'c9e7907238160811708af6c38bbfd11859a7cf587cfb224edd57c128d8bd17a9', '[\"*\"]', NULL, NULL, '2023-02-11 07:59:19', '2023-02-11 07:59:19'),
(52, 'App\\Models\\User', 44, 'auth_user', '50c2896060e564e552a9d03a97b65438f458850a9b90d64f80db00d84cc25da7', '[\"*\"]', NULL, NULL, '2023-02-11 07:59:29', '2023-02-11 07:59:29'),
(53, 'App\\Models\\User', 44, 'auth_user', 'a21c0ef61748a21fedd52fba82261b2be33e7ddfac8b3b300a12907207ce6e22', '[\"*\"]', NULL, NULL, '2023-02-11 08:01:28', '2023-02-11 08:01:28'),
(54, 'App\\Models\\User', 44, 'auth_user', 'bc49d45387e6a4df0a4738f4ad0e4fcadb83653c04d344b31eb06777a93a9afb', '[\"*\"]', NULL, NULL, '2023-02-11 08:02:46', '2023-02-11 08:02:46'),
(55, 'App\\Models\\User', 44, 'auth_user', 'e1d98813c842cfbfd8568387946a254b02220ee00d1fb4a90cf5ce84f66a0de6', '[\"*\"]', NULL, NULL, '2023-02-11 08:02:54', '2023-02-11 08:02:54'),
(56, 'App\\Models\\User', 44, 'auth_user', '394a206e746f2c4dbb3ac9866a28758f057cfbeea822cd8a0b6191327e1fe519', '[\"*\"]', NULL, NULL, '2023-02-11 08:02:59', '2023-02-11 08:02:59'),
(57, 'App\\Models\\User', 44, 'auth_user', '7e19668ae34d74dbbd8da3b9cb6888641e024930d3a62bfbb077c2ba416f3897', '[\"*\"]', NULL, NULL, '2023-02-11 08:03:04', '2023-02-11 08:03:04'),
(58, 'App\\Models\\User', 44, 'auth_user', '15b19549d3abb673627da69879323e35a23e067ad66ec14dbbe0d72000d3be80', '[\"*\"]', NULL, NULL, '2023-02-11 08:03:09', '2023-02-11 08:03:09'),
(59, 'App\\Models\\User', 44, 'auth_user', 'aa51940070a4ef9e74f40045c57a79262ec33da0200a0a574a3a512b12296fdc', '[\"*\"]', NULL, NULL, '2023-02-11 08:03:22', '2023-02-11 08:03:22'),
(60, 'App\\Models\\User', 44, 'auth_user', '27122a374de71a3c02d8721ecd630f0273057d8599d169b08b664c75deee3127', '[\"*\"]', NULL, NULL, '2023-02-11 08:03:27', '2023-02-11 08:03:27'),
(61, 'App\\Models\\User', 44, 'auth_user', 'c78046b9fb47c27918fdb8a15b214f4cd80cb88fa44298aea911ee0d52c6de76', '[\"*\"]', NULL, NULL, '2023-02-11 08:03:32', '2023-02-11 08:03:32'),
(62, 'App\\Models\\User', 44, 'auth_user', '785e12a1ab25cc709c60fda537f2ca4e8d62a4829deee46a3bb855f31003bf25', '[\"*\"]', NULL, NULL, '2023-02-11 08:05:24', '2023-02-11 08:05:24'),
(63, 'App\\Models\\User', 44, 'auth_user', '8ce0d50de4f3aea07c2cd7983f163fe0cbe1dc07ad2de7a4ba617f245bf17e84', '[\"*\"]', NULL, NULL, '2023-02-11 08:05:46', '2023-02-11 08:05:46'),
(64, 'App\\Models\\User', 44, 'auth_user', '9b22d9921cc3332177ff441336c9e9258c97ee83490d91eb2efd2ec849ecaf7a', '[\"*\"]', NULL, NULL, '2023-02-11 08:07:03', '2023-02-11 08:07:03'),
(65, 'App\\Models\\User', 44, 'auth_user', 'cc42c0ad642ed9ab8bf7c2f5d63975382955dafb9a31b31cee95657ed2e7f48b', '[\"*\"]', NULL, NULL, '2023-02-11 08:10:39', '2023-02-11 08:10:39'),
(66, 'App\\Models\\User', 44, 'auth_user', '3049057bee38d03e57862cf98f575d287f9f3c5a19bae6ab43bba83de6493cd4', '[\"*\"]', NULL, NULL, '2023-02-11 08:11:44', '2023-02-11 08:11:44'),
(67, 'App\\Models\\User', 44, 'auth_user', '16bd150a4dec3ad93b45a05df181c7fb904c051fb25dd454cd6017828f74655c', '[\"*\"]', NULL, NULL, '2023-02-11 08:13:02', '2023-02-11 08:13:02'),
(68, 'App\\Models\\User', 44, 'auth_user', '7fdf5c5c2c479cd29d0aea0c8009b6bdfe13a5aca0f0e68cf12b709f055ebf91', '[\"*\"]', NULL, NULL, '2023-02-11 08:13:37', '2023-02-11 08:13:37'),
(69, 'App\\Models\\User', 44, 'auth_user', 'd89aab18ffddf2c5527af117cf8532a56c388f5cb317e4269587ac8f8ed8982f', '[\"*\"]', NULL, NULL, '2023-02-11 08:14:42', '2023-02-11 08:14:42'),
(70, 'App\\Models\\User', 44, 'auth_user', '92cba82518a1ece82c0b4dbd08678ac7626da86bdd8048db74142261f8793d21', '[\"*\"]', NULL, NULL, '2023-02-11 08:24:07', '2023-02-11 08:24:07'),
(71, 'App\\Models\\User', 44, 'auth_user', '4fb16b717e0ef561900fe17b9f8b5691a9141e5e5d18546d9752e968ada20152', '[\"*\"]', NULL, NULL, '2023-02-11 08:28:20', '2023-02-11 08:28:20'),
(72, 'App\\Models\\User', 44, 'auth_user', 'fb88faaf64860f34bfa20d014f4ba88e119b1d2d57019f41c8c9433cbefadd4d', '[\"*\"]', NULL, NULL, '2023-02-11 08:28:25', '2023-02-11 08:28:25'),
(73, 'App\\Models\\User', 44, 'auth_user', 'b88f83d9620c9e3d477365b7e0cd1e35faf83beaa187efbf305de05c0cda9ab9', '[\"*\"]', NULL, NULL, '2023-02-11 08:29:17', '2023-02-11 08:29:17'),
(74, 'App\\Models\\User', 44, 'auth_user', 'a51763e05c631a903e9a7cb1b4c9de6da5ce6fa965cf30b01ec91e1b2cbc9ee6', '[\"*\"]', NULL, NULL, '2023-02-11 08:30:54', '2023-02-11 08:30:54'),
(75, 'App\\Models\\User', 44, 'auth_user', '8146203265e18fae41df7aa0dfef93640c230e1d80b3693d70789615ddcb38a7', '[\"*\"]', NULL, NULL, '2023-02-11 08:32:44', '2023-02-11 08:32:44'),
(76, 'App\\Models\\User', 44, 'auth_user', 'd3755d4d49447e4c878ed06bcc9f19c3cf3b825a7eae3e08a71fec5e1f4f5f4a', '[\"*\"]', NULL, NULL, '2023-02-11 08:34:22', '2023-02-11 08:34:22'),
(77, 'App\\Models\\User', 44, 'auth_user', 'f7e62f4c24db3108886d79aa0fd934834013182b6f0ab0c06a339fc4b781c3c0', '[\"*\"]', NULL, NULL, '2023-02-11 08:34:27', '2023-02-11 08:34:27'),
(78, 'App\\Models\\User', 44, 'auth_user', '2f1bf8575928a0c81e9b1bec65cb920ad57f97d8b81bdc7f2c8811fa804db3d9', '[\"*\"]', NULL, NULL, '2023-02-11 08:34:32', '2023-02-11 08:34:32'),
(79, 'App\\Models\\User', 44, 'auth_user', 'cdd8106b8d417ee73d6dad4218ff4a9475848aa79a8dc4859f1a4a1f50f8624c', '[\"*\"]', NULL, NULL, '2023-02-11 09:17:41', '2023-02-11 09:17:41'),
(80, 'App\\Models\\User', 44, 'auth_user', '1608e186f0cfcda66d24f77fd02320bebb1b4465f8c0a06750d8217bb8112682', '[\"*\"]', NULL, NULL, '2023-02-11 09:17:49', '2023-02-11 09:17:49'),
(81, 'App\\Models\\User', 44, 'auth_user', '476443c44ca56aa60219e3d6d54106f49c1d9728992102d6213e218688aab725', '[\"*\"]', NULL, NULL, '2023-02-11 09:18:44', '2023-02-11 09:18:44'),
(82, 'App\\Models\\User', 44, 'auth_user', '415047e4204e7fcc84e032150becc69610d72db2e606b5e5c62efa5d3d9f9890', '[\"*\"]', NULL, NULL, '2023-02-11 09:19:05', '2023-02-11 09:19:05'),
(83, 'App\\Models\\User', 44, 'auth_user', '5513446b6cc9f7ea3b869f6244753660013e5fe49fa4783e56e0d8f15fef9f5d', '[\"*\"]', NULL, NULL, '2023-02-11 09:19:21', '2023-02-11 09:19:21'),
(84, 'App\\Models\\User', 44, 'auth_user', '231b194ba51cf7d91a57a147ab529819e38d279a2f0a155fdb0643f6e9f2b67a', '[\"*\"]', NULL, NULL, '2023-02-11 09:20:44', '2023-02-11 09:20:44'),
(85, 'App\\Models\\User', 44, 'auth_user', 'd871f2d43a21baa0ac14a01bce52ba93961f30c634bc242b0c2291c0199c85e8', '[\"*\"]', NULL, NULL, '2023-02-11 09:20:56', '2023-02-11 09:20:56'),
(86, 'App\\Models\\User', 44, 'auth_user', '5075f080adf2a88dc1381687abea737d17995a651722b29db7cd5b55cd4c84c1', '[\"*\"]', NULL, NULL, '2023-02-11 09:22:29', '2023-02-11 09:22:29'),
(87, 'App\\Models\\User', 44, 'auth_user', '718dd942bbcab52c69bc78c9222b3a636b663b24ebf0e454ff3c47faa3f20c10', '[\"*\"]', NULL, NULL, '2023-02-11 09:22:38', '2023-02-11 09:22:38'),
(88, 'App\\Models\\User', 44, 'auth_user', '375059f4a8a301cc0485f672b1df05e1bb55020a9304c6f1a1fcd2a1bb61f69d', '[\"*\"]', NULL, NULL, '2023-02-11 09:26:35', '2023-02-11 09:26:35'),
(89, 'App\\Models\\User', 44, 'auth_user', 'cf3b8a917b31d4987b417da767aa8decb7de9a46895c453732a269ce41542e88', '[\"*\"]', NULL, NULL, '2023-02-11 09:26:52', '2023-02-11 09:26:52'),
(90, 'App\\Models\\User', 44, 'auth_user', 'd1b8a720ed0020cd2b0b8792577507d0a58b8cdfb201067a48efc4b19b2be3e1', '[\"*\"]', NULL, NULL, '2023-02-11 09:27:46', '2023-02-11 09:27:46'),
(91, 'App\\Models\\User', 44, 'auth_user', '9ae8e34daab95b472b5a884396eab9f4dfba888ddb9dea6828cb53dbdf354207', '[\"*\"]', NULL, NULL, '2023-02-11 09:31:39', '2023-02-11 09:31:39'),
(92, 'App\\Models\\User', 44, 'auth_user', 'f4713c6b968831a807c5ebf8281a7e9f3a30e5764a35b460554bc5eac2eaf9f1', '[\"*\"]', NULL, NULL, '2023-02-11 09:33:32', '2023-02-11 09:33:32'),
(93, 'App\\Models\\User', 44, 'auth_user', '20affcb972ca6ee1de282da887a84d3bb74013edc830dcbc891a84c828b5b53a', '[\"*\"]', NULL, NULL, '2023-02-11 10:19:04', '2023-02-11 10:19:04'),
(94, 'App\\Models\\User', 44, 'auth_user', 'd358b2215f9e419fd8f5adb823ae0d076bf1c28d514a6ad3ecafd52d0eb4a4a3', '[\"*\"]', NULL, NULL, '2023-02-11 10:19:41', '2023-02-11 10:19:41'),
(95, 'App\\Models\\User', 44, 'auth_user', '59e4a42ba931b042f33e869ca15ecf6109908d1e08ab0d6e4fa653de971f84e7', '[\"*\"]', NULL, NULL, '2023-02-11 10:23:20', '2023-02-11 10:23:20'),
(96, 'App\\Models\\User', 44, 'auth_user', 'bc81643ec3b96d3d562e9b7c6fc9c904b701212b9483e380fa91ed3f9bae9fed', '[\"*\"]', NULL, NULL, '2023-02-11 10:26:49', '2023-02-11 10:26:49'),
(97, 'App\\Models\\User', 44, 'auth_user', 'c51a19cc880217b07df1e863e82664dbb9fa24dbe84ed7be19647c9aa8e1b37b', '[\"*\"]', NULL, NULL, '2023-02-11 10:28:16', '2023-02-11 10:28:16'),
(98, 'App\\Models\\User', 44, 'auth_user', '11b0f84c73e5620c15dd67a86a0a1173994cbfde1b2ecc717547a1882f0150d7', '[\"*\"]', NULL, NULL, '2023-02-11 10:29:48', '2023-02-11 10:29:48'),
(99, 'App\\Models\\User', 44, 'auth_user', '2ebfd7b30a2be5614d5663de9b1126e32cb594b1809cc94daa78149e29bad5b4', '[\"*\"]', NULL, NULL, '2023-02-11 10:32:00', '2023-02-11 10:32:00'),
(100, 'App\\Models\\User', 44, 'auth_user', '17c4960c2efa9ee955b064110b83cf8957f972ab58fe414fb8e5f9f05c6a0048', '[\"*\"]', NULL, NULL, '2023-02-11 10:36:12', '2023-02-11 10:36:12'),
(101, 'App\\Models\\User', 44, 'auth_user', '1b04df7530a778df952fecc752f431693d5dc8f8944ed6a92f899daf12e57035', '[\"*\"]', NULL, NULL, '2023-02-11 10:39:28', '2023-02-11 10:39:28'),
(102, 'App\\Models\\User', 44, 'auth_user', '6ebb64b3ad7bdd942b7648b44d41a6a9063da622a34bbc99c0908c904a4fdb8e', '[\"*\"]', NULL, NULL, '2023-02-11 10:40:13', '2023-02-11 10:40:13'),
(103, 'App\\Models\\User', 44, 'auth_user', '61c6ec40eff724ad7d2075672679c3aa16acf0039b09e0cc1db2fce2be5b1667', '[\"*\"]', NULL, NULL, '2023-02-11 10:55:12', '2023-02-11 10:55:12'),
(104, 'App\\Models\\User', 44, 'auth_user', '330b7ec9305f5410dffcdf4d7e94d4397f9685e3709dd5710b4a3d1d34ed7283', '[\"*\"]', NULL, NULL, '2023-02-11 10:55:29', '2023-02-11 10:55:29'),
(105, 'App\\Models\\User', 44, 'auth_user', '9fa3d3978c5c51bc432789efa72a3791f5b687739bc27de5babd50c2dfd350fa', '[\"*\"]', NULL, NULL, '2023-02-11 10:55:39', '2023-02-11 10:55:39'),
(106, 'App\\Models\\User', 44, 'auth_user', '8fcf2724e6535facf63a0ac42897277c2a56fa71ef73b5cefab4a5c7b5465237', '[\"*\"]', NULL, NULL, '2023-02-11 10:55:48', '2023-02-11 10:55:48'),
(107, 'App\\Models\\User', 44, 'auth_user', '8dd8424bb0dfb9e66aefa39d885857171f065da5391c77d081434232812a1834', '[\"*\"]', NULL, NULL, '2023-02-11 11:35:07', '2023-02-11 11:35:07'),
(108, 'App\\Models\\User', 44, 'auth_user', 'c4172ced26465867db7bed6353c47b6db81706bd2c6a85baa5dacf4a4a1f02fe', '[\"*\"]', NULL, NULL, '2023-02-11 11:35:56', '2023-02-11 11:35:56'),
(109, 'App\\Models\\User', 44, 'auth_user', 'e47cf911f671074ac373914e6ebfae0f26510ca622aee9e88e87e5b3f47a4ac3', '[\"*\"]', NULL, NULL, '2023-02-11 11:41:13', '2023-02-11 11:41:13'),
(110, 'App\\Models\\User', 44, 'auth_user', '366f51c763d255a45ef64be6f75018f4309245ed2fc1f7fd2a255474258be208', '[\"*\"]', NULL, NULL, '2023-02-11 11:41:44', '2023-02-11 11:41:44'),
(111, 'App\\Models\\User', 44, 'auth_user', 'd02f93859bed33f33d92da0e5a45dbd6c88d310ba39cbf8e118631db484f00e3', '[\"*\"]', NULL, NULL, '2023-02-11 11:41:54', '2023-02-11 11:41:54'),
(112, 'App\\Models\\User', 44, 'auth_user', '0010d38a6cd084269f43b307ec10a35b0e420d73180d2256f232fa64a064d50d', '[\"*\"]', NULL, NULL, '2023-02-11 11:48:52', '2023-02-11 11:48:52'),
(113, 'App\\Models\\User', 44, 'auth_user', '2a6b8846ef2f414a36d1c68139e494721be96e2aa78d681d06182f6baf06b783', '[\"*\"]', NULL, NULL, '2023-02-11 11:49:09', '2023-02-11 11:49:09'),
(114, 'App\\Models\\User', 44, 'auth_user', 'cdc5937d7620f061312859bc6009881729ee7d1de60c8a8615ccc6345349141b', '[\"*\"]', NULL, NULL, '2023-02-11 14:07:53', '2023-02-11 14:07:53'),
(115, 'App\\Models\\User', 44, 'auth_user', '88021521d3d49dacc866110bea1f1b41ea7ba0ca05f0672db639414f4b67c5c5', '[\"*\"]', NULL, NULL, '2023-02-11 14:15:05', '2023-02-11 14:15:05'),
(116, 'App\\Models\\User', 44, 'auth_user', '860fc8403ae78020ae30dee8baf90ceb535a21016e4f10f8fcdda9aeef9b4f97', '[\"*\"]', NULL, NULL, '2023-02-11 14:15:14', '2023-02-11 14:15:14'),
(117, 'App\\Models\\User', 44, 'auth_user', '2cfab7558af9903555a624cfe6dfe9d302038f060b60cf26fd8c1650c76cfb40', '[\"*\"]', NULL, NULL, '2023-02-11 14:16:23', '2023-02-11 14:16:23'),
(118, 'App\\Models\\User', 3, 'auth_user', 'fcd372fbbc0de26839afb74ec544f8f0fe9f1b659d8600f0f12ac0b5e20898a4', '[\"*\"]', NULL, NULL, '2023-02-13 08:16:35', '2023-02-13 08:16:35'),
(119, 'App\\Models\\User', 45, 'auth_user', '862eee6ef5d370f7f7b88e8c94a718cabf6b979dd3e9c1d5dbe580a4ee285016', '[\"*\"]', NULL, NULL, '2023-02-15 07:07:03', '2023-02-15 07:07:03'),
(120, 'App\\Models\\User', 45, 'auth_user', '885e9a12f5343b7cee95eaef6d7135cc730061fc59a3f3e20fcc2900bc55eee6', '[\"*\"]', NULL, NULL, '2023-02-15 07:08:05', '2023-02-15 07:08:05'),
(121, 'App\\Models\\User', 3, 'auth_user', 'd2d7dc68124cbb9a1c4ed6bfc4ac7aeb3c75de3c9163f942cf17b31c6446a5c2', '[\"*\"]', NULL, NULL, '2023-02-15 08:28:43', '2023-02-15 08:28:43'),
(122, 'App\\Models\\User', 3, 'auth_user', '7460e9f108b092a4b25cab9b38ca5c0597ee1ceae23161c42bcac7d0a4941a44', '[\"*\"]', NULL, NULL, '2023-02-15 08:29:28', '2023-02-15 08:29:28'),
(123, 'App\\Models\\User', 44, 'auth_user', 'd8ab2b01c9fb5b1e060e79de22d386270fb1edd8d907557f1f4448ea65c7fe70', '[\"*\"]', NULL, NULL, '2023-02-21 16:51:17', '2023-02-21 16:51:17'),
(124, 'App\\Models\\User', 44, 'auth_user', '5013da98c72111831bf3e7f5c75221cc7fd4882a32f45e8fc452635537a2555f', '[\"*\"]', NULL, NULL, '2023-02-21 16:52:36', '2023-02-21 16:52:36'),
(125, 'App\\Models\\User', 44, 'auth_user', '735ed7abc5f7442ff7c7e5453c637fe4201b6ab4585c45c984dbe5dc5b8c0937', '[\"*\"]', NULL, NULL, '2023-02-21 17:01:09', '2023-02-21 17:01:09'),
(126, 'App\\Models\\User', 44, 'auth_user', '0e941412c3b2e8edbe71f0b514c0402033c94cea5b3ecd38c99c10ab6f49afd7', '[\"*\"]', NULL, NULL, '2023-02-21 17:56:13', '2023-02-21 17:56:13'),
(127, 'App\\Models\\User', 44, 'auth_user', '58c774810a4bc79b45140eaee3f767add0217db99d3d1d44bf5eca9db01f448b', '[\"*\"]', NULL, NULL, '2023-02-21 19:25:23', '2023-02-21 19:25:23'),
(128, 'App\\Models\\User', 44, 'auth_user', '7c270ac0ef74348f750535d49dcae944c8b795228f40a89eae77f2a210a11054', '[\"*\"]', NULL, NULL, '2023-02-21 19:26:05', '2023-02-21 19:26:05'),
(129, 'App\\Models\\User', 44, 'auth_user', 'b23e1e0537c660180f43a9a5c1fcebc59e6b7b22648f1d7ee8c80d6bde2341b4', '[\"*\"]', NULL, NULL, '2023-02-21 20:17:48', '2023-02-21 20:17:48'),
(130, 'App\\Models\\User', 44, 'auth_user', '5cd0e59cd006b5911dc636d8208e59c6a0ec7cb87b9f608ab5507c246bd04f19', '[\"*\"]', NULL, NULL, '2023-02-21 20:21:20', '2023-02-21 20:21:20'),
(131, 'App\\Models\\User', 44, 'auth_user', '5a5e869a02c16e626de50f15b915aaa6544aef3a7c894b5f891e637f26066a99', '[\"*\"]', NULL, NULL, '2023-02-22 12:48:22', '2023-02-22 12:48:22'),
(132, 'App\\Models\\User', 44, 'auth_user', 'fa135ef5b0f085ebf85ae637a2086405d130b0fb94b33acef1ce895855cbbdf7', '[\"*\"]', NULL, NULL, '2023-02-22 12:49:55', '2023-02-22 12:49:55'),
(133, 'App\\Models\\User', 44, 'auth_user', '788571aa6ab3bd783796da1c97a2dba71546dc266c4f28625b4dd05ce83e5e10', '[\"*\"]', NULL, NULL, '2023-02-22 12:52:51', '2023-02-22 12:52:51'),
(134, 'App\\Models\\User', 44, 'auth_user', '685e94538ecbd1d18e043973195efef32684c7ca8a7dbfe7aaa966403e154e8d', '[\"*\"]', NULL, NULL, '2023-02-22 13:13:15', '2023-02-22 13:13:15'),
(135, 'App\\Models\\User', 44, 'auth_user', '33befca0537a1fefe6711edb3c8ae767339c40d76128788a7589fc4fa7f622fe', '[\"*\"]', NULL, NULL, '2023-02-22 13:15:49', '2023-02-22 13:15:49'),
(136, 'App\\Models\\User', 44, 'auth_user', '7f2d25b23265830e6521074cbe2dbfa890b4fd18f80007f7ebcb7ded0b838717', '[\"*\"]', NULL, NULL, '2023-02-22 13:38:14', '2023-02-22 13:38:14'),
(137, 'App\\Models\\User', 44, 'auth_user', 'e8a408232a02e311abce6358e7d25120f76cd0f50795b5aca03aba270ba0cf73', '[\"*\"]', NULL, NULL, '2023-02-22 15:42:40', '2023-02-22 15:42:40'),
(138, 'App\\Models\\User', 44, 'auth_user', '6eb41f50b08e84af435c72a69ee8193156fa660e820cdeb845ff2e46ce400c50', '[\"*\"]', NULL, NULL, '2023-02-22 15:44:17', '2023-02-22 15:44:17'),
(139, 'App\\Models\\User', 44, 'auth_user', '7bc90d3b59d6c5029b72991e573e9e7c4bb5353d29d290c3d1f58fdcea78bb51', '[\"*\"]', NULL, NULL, '2023-02-22 15:45:47', '2023-02-22 15:45:47'),
(140, 'App\\Models\\User', 44, 'auth_user', '62dd70d2b6c6eb2813746ba13dca9fe562fcdd7454ad97cafc1220b43aa4f8c7', '[\"*\"]', NULL, NULL, '2023-02-22 15:52:33', '2023-02-22 15:52:33'),
(141, 'App\\Models\\User', 44, 'auth_user', '41cc77067499f374691949e1d51c9a3c56bd7765b19021c7483cd63ee7211fc2', '[\"*\"]', NULL, NULL, '2023-02-22 15:52:47', '2023-02-22 15:52:47'),
(142, 'App\\Models\\User', 44, 'auth_user', 'cf17b222acdc76267f8f25664b4daeeb3d5656d35a6075b5e3caacd7fc552014', '[\"*\"]', NULL, NULL, '2023-02-22 15:53:29', '2023-02-22 15:53:29'),
(143, 'App\\Models\\User', 44, 'auth_user', 'fb7c11580e84e375a17a3cc0c70be59122c3d7c519cdfdcdd4e7555a139c9ed2', '[\"*\"]', NULL, NULL, '2023-02-22 16:01:00', '2023-02-22 16:01:00'),
(144, 'App\\Models\\User', 44, 'auth_user', '37fbbb61abdc94a90a0f4e5d175c47c799627bcf0a5c371c45813180838d01d0', '[\"*\"]', NULL, NULL, '2023-02-22 16:01:09', '2023-02-22 16:01:09'),
(145, 'App\\Models\\User', 44, 'auth_user', 'bcd63bf659a820f6c6cc9b640f91db1053113438bed980ff35c98f8747a35f22', '[\"*\"]', NULL, NULL, '2023-02-22 16:04:26', '2023-02-22 16:04:26'),
(146, 'App\\Models\\User', 44, 'auth_user', '824b8680d89740c6c40d7ffd247ac46f035429df33ddb2e9c6bad5e0d775c52f', '[\"*\"]', NULL, NULL, '2023-02-22 16:19:42', '2023-02-22 16:19:42'),
(147, 'App\\Models\\User', 3, 'auth_user', '355be45d54859b487482c839fc5ab641717d8cb39e8e7f8a2be110799d3ad637', '[\"*\"]', NULL, NULL, '2023-02-22 16:49:14', '2023-02-22 16:49:14'),
(148, 'App\\Models\\User', 44, 'auth_user', '9d479c6fe62661960460c43e4bab0f2edd516da6844f15b91c15d28652262370', '[\"*\"]', NULL, NULL, '2023-02-23 08:08:17', '2023-02-23 08:08:17'),
(149, 'App\\Models\\User', 3, 'auth_user', 'b80af5be9f635037f71d4f4f6fd30a2596c89aaf4573372ce0d00fe6634c621e', '[\"*\"]', NULL, NULL, '2023-02-23 10:59:51', '2023-02-23 10:59:51'),
(150, 'App\\Models\\User', 44, 'auth_user', '8d79384dc9d058888a7cd6dce56231f063ebc5af8a0345b14a6b12e282674c91', '[\"*\"]', NULL, NULL, '2023-02-23 11:03:18', '2023-02-23 11:03:18'),
(151, 'App\\Models\\User', 44, 'auth_user', '02767010570a0c2283f792a3cbba462ff5d5cef2bcfa348ff8a6591548cece85', '[\"*\"]', NULL, NULL, '2023-02-28 22:26:37', '2023-02-28 22:26:37'),
(152, 'App\\Models\\User', 44, 'auth_user', '3d7d97cf8b8d18e85bc64170cae0c1ac29091e81eb63adc5b6f485c478b35c26', '[\"*\"]', NULL, NULL, '2023-03-08 05:13:01', '2023-03-08 05:13:01'),
(153, 'App\\Models\\User', 44, 'auth_user', '9beebdd8a86c356c00210b23bb8d61748ab69860b1b36b71e56a8b8834acda61', '[\"*\"]', NULL, NULL, '2023-03-17 16:10:20', '2023-03-17 16:10:20'),
(154, 'App\\Models\\User', 44, 'auth_user', 'baabb66cd482be80537b9b852da5a13e0e48f5d14226a15027733d3246d3309c', '[\"*\"]', NULL, NULL, '2023-03-17 16:11:08', '2023-03-17 16:11:08'),
(155, 'App\\Models\\User', 44, 'auth_user', 'f9f5981ee3478806fceeb494a41967eb0c7c8a0672ae9279866730a372a0879f', '[\"*\"]', NULL, NULL, '2023-03-17 16:12:28', '2023-03-17 16:12:28'),
(156, 'App\\Models\\User', 44, 'auth_user', '20926a328333b1b5f00253932a8ab406828a3642c321f53b138f66b1bff66f20', '[\"*\"]', NULL, NULL, '2023-03-17 16:14:56', '2023-03-17 16:14:56'),
(157, 'App\\Models\\User', 44, 'auth_user', '4c894e350e172f5c11f159a6b3ae2e7befee5d54204b4898d6cc3fca4e1d5f9f', '[\"*\"]', NULL, NULL, '2023-03-17 16:18:36', '2023-03-17 16:18:36'),
(158, 'App\\Models\\User', 44, 'auth_user', '7ef231125d586b6d76ba7a5b2355e4bb77d84ed05b9a3bac2a0bc11e2c19d5f4', '[\"*\"]', NULL, NULL, '2023-03-17 16:19:05', '2023-03-17 16:19:05'),
(159, 'App\\Models\\User', 44, 'auth_user', '4d23698abd7e60f801c03fd239ee2de651dfaef039a73426ae7dff047794f6a3', '[\"*\"]', NULL, NULL, '2023-03-17 16:20:51', '2023-03-17 16:20:51'),
(160, 'App\\Models\\User', 44, 'auth_user', '4d3da613380a6ee94ecd9d1a91bdb9c12dcde3a15dfa60d1f051a6cb9340b351', '[\"*\"]', NULL, NULL, '2023-03-17 16:28:30', '2023-03-17 16:28:30'),
(161, 'App\\Models\\User', 44, 'auth_user', 'f71cdcc94bab9054778e3c0d1f94ff9402a985ffd8a92cb21bfb5c4e55825f40', '[\"*\"]', NULL, NULL, '2023-03-17 16:37:40', '2023-03-17 16:37:40'),
(162, 'App\\Models\\User', 44, 'auth_user', 'ef6103f620b725d3a45a45e6cdc54ca89c7b830ec146178047a0b1d85bd4be58', '[\"*\"]', NULL, NULL, '2023-03-17 16:45:03', '2023-03-17 16:45:03'),
(163, 'App\\Models\\User', 44, 'auth_user', 'bd202911de6602db9c89eab886358c6a4d3fd81439936fb143bdc1c0ebdecda0', '[\"*\"]', NULL, NULL, '2023-03-17 16:49:10', '2023-03-17 16:49:10'),
(164, 'App\\Models\\User', 44, 'auth_user', '764dfda944f3874f92099107bd1c4671ad7ab79e3f1fa121bc442f9ecf237639', '[\"*\"]', NULL, NULL, '2023-03-17 16:57:29', '2023-03-17 16:57:29'),
(165, 'App\\Models\\User', 44, 'auth_user', '6d827040e92bc90952f5e10670716a8f695a0ba767648026a6251b2247095776', '[\"*\"]', NULL, NULL, '2023-03-17 17:01:25', '2023-03-17 17:01:25'),
(166, 'App\\Models\\User', 44, 'auth_user', '3ad370b736d60f84ad4866ba504a3eb479c01ce60adb9cdac40ab5177ec0a052', '[\"*\"]', NULL, NULL, '2023-03-17 17:05:05', '2023-03-17 17:05:05'),
(167, 'App\\Models\\User', 44, 'auth_user', '7269a395e4d23cd137b28814331284b13fd6862536308991515519ce3a307acd', '[\"*\"]', NULL, NULL, '2023-03-17 17:05:15', '2023-03-17 17:05:15'),
(168, 'App\\Models\\User', 44, 'auth_user', '8ad06cd9f3c1f80bcbf08ee047c03d34b897feda0f3d2b30e7dbb60d6df45df3', '[\"*\"]', NULL, NULL, '2023-03-17 17:05:20', '2023-03-17 17:05:20'),
(169, 'App\\Models\\User', 44, 'auth_user', '7ed27b89614f4bcdc461e5a86297b8e290cd6ba6a21345e4045f2cae17461092', '[\"*\"]', NULL, NULL, '2023-03-17 17:05:25', '2023-03-17 17:05:25'),
(170, 'App\\Models\\User', 44, 'auth_user', '709faa38d6c77094cc1aa7a4780b86965f0f481a6cb2db2086637c05d0c15d2b', '[\"*\"]', NULL, NULL, '2023-03-18 04:52:24', '2023-03-18 04:52:24'),
(171, 'App\\Models\\User', 44, 'auth_user', '4985d8890d2af8f65ce4a5258904289475b40d5f254793d310761153801bb995', '[\"*\"]', NULL, NULL, '2023-03-18 04:52:46', '2023-03-18 04:52:46'),
(172, 'App\\Models\\User', 44, 'auth_user', 'ddc5d32afa7717f287a2931e16a9b011344dd7db38786fe4df3852f6c76ba058', '[\"*\"]', NULL, NULL, '2023-03-18 04:53:08', '2023-03-18 04:53:08'),
(173, 'App\\Models\\User', 44, 'auth_user', '6168953499e8439ee1d5189f24b251e592cd1657c9d37d56948b8bf10dc134dc', '[\"*\"]', NULL, NULL, '2023-03-18 04:53:55', '2023-03-18 04:53:55'),
(174, 'App\\Models\\User', 44, 'auth_user', 'fa2acef94175d5bb27049bfcdf2c0c383967b1883c32f0f3e3e5c01ea1882341', '[\"*\"]', NULL, NULL, '2023-03-18 04:59:36', '2023-03-18 04:59:36'),
(175, 'App\\Models\\User', 44, 'auth_user', 'd0210db763fbc24328d35a9ed3b5006c90ced837ec383710b37d56d593c8ba37', '[\"*\"]', NULL, NULL, '2023-03-18 05:25:23', '2023-03-18 05:25:23'),
(176, 'App\\Models\\User', 44, 'auth_user', 'c792422e795eb047d34bfadb3208da66882bea5835bfe7517f5c11c67d7d2a17', '[\"*\"]', NULL, NULL, '2023-03-18 05:25:48', '2023-03-18 05:25:48'),
(177, 'App\\Models\\User', 44, 'auth_user', '3e032e8be990ca0033412bb662cd809728c3b5f128f844fcd8b88ab2c86fddcd', '[\"*\"]', NULL, NULL, '2023-03-18 05:26:55', '2023-03-18 05:26:55'),
(178, 'App\\Models\\User', 44, 'auth_user', '8be09125338637fa9d99ccb962ad190abb052a56a0f98a953fffbc70bdef7105', '[\"*\"]', NULL, NULL, '2023-03-18 05:29:52', '2023-03-18 05:29:52'),
(179, 'App\\Models\\User', 44, 'auth_user', '1a79141a399cedb12787ceae82c9d42a332f43de91529398f299df4fd164d672', '[\"*\"]', NULL, NULL, '2023-03-18 05:30:26', '2023-03-18 05:30:26'),
(180, 'App\\Models\\User', 44, 'auth_user', '97ffff056bb91e67616631f95485257fe4addffeaeb2ecf28508dfb873c8564a', '[\"*\"]', NULL, NULL, '2023-03-18 05:31:18', '2023-03-18 05:31:18'),
(181, 'App\\Models\\User', 3, 'auth_user', '710b01a1676beb3782b3062f7bb0052af1db7d3c709dd225f014dd6c0890dd81', '[\"*\"]', NULL, NULL, '2023-03-18 08:05:14', '2023-03-18 08:05:14'),
(182, 'App\\Models\\User', 3, 'auth_user', 'b2edb62b38b659ed84fbdf04d0a2f3c53021ac8732aa8745a9ceeebb3f419a49', '[\"*\"]', NULL, NULL, '2023-03-18 08:28:41', '2023-03-18 08:28:41'),
(183, 'App\\Models\\User', 44, 'auth_user', 'b22e848415f12a73e54ae985051218e57e1a17989d1b8e778201de0534741ee1', '[\"*\"]', NULL, NULL, '2023-03-19 17:53:18', '2023-03-19 17:53:18'),
(184, 'App\\Models\\User', 44, 'auth_user', '40373668337bd135991f3a82a08cea835f6f265587edcc2f16b7bcb22e5bbab4', '[\"*\"]', NULL, NULL, '2023-03-19 19:54:14', '2023-03-19 19:54:14'),
(185, 'App\\Models\\User', 44, 'auth_user', '94be9a71ebd478fa4ea15a6374c6c90f9c4b453018d20b7c61153d205f50f88f', '[\"*\"]', NULL, NULL, '2023-03-19 19:54:33', '2023-03-19 19:54:33'),
(186, 'App\\Models\\User', 44, 'auth_user', '2bae684d7e6d55b61f6e30a6d2acdbf4769aa6652df4d981435df1b5385b51b6', '[\"*\"]', NULL, NULL, '2023-03-19 20:12:43', '2023-03-19 20:12:43'),
(187, 'App\\Models\\User', 44, 'auth_user', 'd952511e617943fb2a564c13377df37f14beca3c6e3908bb26af2a3f230ba824', '[\"*\"]', NULL, NULL, '2023-03-19 20:14:43', '2023-03-19 20:14:43'),
(188, 'App\\Models\\User', 44, 'auth_user', '50896556c35b5a0a22ca5bc5df8383c60d28c2b9ea528cf980f7ca9761196133', '[\"*\"]', NULL, NULL, '2023-03-19 20:16:22', '2023-03-19 20:16:22'),
(189, 'App\\Models\\User', 44, 'auth_user', '72b86d8906803f480af4f67adf3094e5ab723fe7a51940162e769303e644529c', '[\"*\"]', NULL, NULL, '2023-03-19 20:17:48', '2023-03-19 20:17:48'),
(190, 'App\\Models\\User', 44, 'auth_user', '0a9e687b6078f2e4a45dca9ad6819480209652f20624d2be3283f2e94ef30d24', '[\"*\"]', NULL, NULL, '2023-03-19 20:21:30', '2023-03-19 20:21:30'),
(191, 'App\\Models\\User', 44, 'auth_user', '887b97e63fde27fbab67c88326b66623e00dd62d711b02a556c1e7c58aaa1c6a', '[\"*\"]', NULL, NULL, '2023-03-19 20:41:25', '2023-03-19 20:41:25'),
(192, 'App\\Models\\User', 44, 'auth_user', '2456192be7ceb1c3dc328fb9b2c7436ee1a5c89c8511f93e500dd6cc5af531dd', '[\"*\"]', NULL, NULL, '2023-03-19 20:43:29', '2023-03-19 20:43:29'),
(193, 'App\\Models\\User', 44, 'auth_user', '6822d2d3c2e0fab5a4b276810c112494814073121026af09d65e1bb6620608ea', '[\"*\"]', NULL, NULL, '2023-03-19 20:49:30', '2023-03-19 20:49:30'),
(194, 'App\\Models\\User', 44, 'auth_user', '0fa2a8d089ec0efb4f9bd98d2e032298a77f2c700ed632c8f4e11d86c5a60a5d', '[\"*\"]', NULL, NULL, '2023-03-19 20:50:57', '2023-03-19 20:50:57'),
(195, 'App\\Models\\User', 44, 'auth_user', '291fdada13d8b56abb0b5d06ee52254fb2fc7689f6e52e52064346d432a17d2e', '[\"*\"]', NULL, NULL, '2023-03-20 04:38:45', '2023-03-20 04:38:45'),
(196, 'App\\Models\\User', 44, 'auth_user', '951fbb296fd51ae53567a0e3efaed5277f317cc57912929237eadef40b1d14fc', '[\"*\"]', NULL, NULL, '2023-03-20 04:48:05', '2023-03-20 04:48:05'),
(197, 'App\\Models\\User', 44, 'auth_user', '53a87d2f4514af44530a23c95ee2d63bcc3269b82f7f7a3edda0edbb49171eee', '[\"*\"]', NULL, NULL, '2023-03-20 04:50:51', '2023-03-20 04:50:51'),
(198, 'App\\Models\\User', 44, 'auth_user', '1867274c35120f6733ae010248ca363d1d02d07742a44be1613ee34083d6d5fc', '[\"*\"]', NULL, NULL, '2023-03-20 04:51:04', '2023-03-20 04:51:04'),
(199, 'App\\Models\\User', 44, 'auth_user', 'eebc67a40d89cffe7ae91aa78e6ab125ee9bc975e3997ac77ca06fd692966484', '[\"*\"]', NULL, NULL, '2023-03-20 04:51:20', '2023-03-20 04:51:20'),
(200, 'App\\Models\\User', 44, 'auth_user', '5d20fd1b559c0782b783d6be461d0c44ed9f06554aa074854ea60fd618e3028d', '[\"*\"]', NULL, NULL, '2023-03-20 05:01:52', '2023-03-20 05:01:52'),
(201, 'App\\Models\\User', 44, 'auth_user', '3e50789b1f51b38258cfc2ea57c27ed2ed9537f7451de6a9ab6d0b93b0ae56e3', '[\"*\"]', NULL, NULL, '2023-03-20 05:02:36', '2023-03-20 05:02:36'),
(202, 'App\\Models\\User', 44, 'auth_user', 'd8e6090b255c35d990841791cec7e259251a240e5fbd2b5c6598b9cfbaf6486a', '[\"*\"]', NULL, NULL, '2023-03-20 05:02:37', '2023-03-20 05:02:37'),
(203, 'App\\Models\\User', 44, 'auth_user', 'e2aaf09b07146f1c41946123e0d2926098bbdec2a9313c214361e3c398a5f6ce', '[\"*\"]', NULL, NULL, '2023-03-20 05:02:39', '2023-03-20 05:02:39'),
(204, 'App\\Models\\User', 44, 'auth_user', '963f8255eef7e4e98f2649d6d7397a2ed1899afaad0147227c17a170f00c3b9b', '[\"*\"]', NULL, NULL, '2023-03-20 05:02:39', '2023-03-20 05:02:39'),
(205, 'App\\Models\\User', 44, 'auth_user', 'bcf3f0f2ee70a14060b0a76ad7ce9c6c40711e47c7917efd359be265e9edb425', '[\"*\"]', NULL, NULL, '2023-03-20 05:02:49', '2023-03-20 05:02:49'),
(206, 'App\\Models\\User', 44, 'auth_user', '1580689676e525c60f850930a6363e9589843e56e738ee651598a98876c07ecd', '[\"*\"]', NULL, NULL, '2023-03-20 16:51:38', '2023-03-20 16:51:38'),
(207, 'App\\Models\\User', 44, 'auth_user', 'eff7eeabe0dd4c06f57ba5eba89c83f4113c7b455234487d8cc204c3fdb53a5a', '[\"*\"]', NULL, NULL, '2023-03-20 16:55:00', '2023-03-20 16:55:00'),
(208, 'App\\Models\\User', 44, 'auth_user', 'd518c041565cfe3b6102414e78cb9a79eba845a81b4b6518ede53778ddbf00db', '[\"*\"]', NULL, NULL, '2023-03-20 17:06:24', '2023-03-20 17:06:24'),
(209, 'App\\Models\\User', 44, 'auth_user', '19715e45a47d1a7575c174e3fbbac00a1cf841f808af9e202fb8e3f4e31cfae9', '[\"*\"]', NULL, NULL, '2023-03-20 17:09:02', '2023-03-20 17:09:02'),
(210, 'App\\Models\\User', 44, 'auth_user', '75b663502729d3777dad59801bb806277afc05291c90b7bf2ce7f02ee266c396', '[\"*\"]', NULL, NULL, '2023-03-20 19:54:21', '2023-03-20 19:54:21'),
(211, 'App\\Models\\User', 44, 'auth_user', 'fe16702a859bc29e34596e0df8c12c79d00aee9bd69d4daf5834ac0c2bcf7f7e', '[\"*\"]', NULL, NULL, '2023-03-20 20:25:53', '2023-03-20 20:25:53'),
(212, 'App\\Models\\User', 44, 'auth_user', '0baa9ea4e548d3f260d423a3a16f1e8dff1df08bdcf2d2ba26f534a1ea269836', '[\"*\"]', NULL, NULL, '2023-03-21 09:12:34', '2023-03-21 09:12:34'),
(213, 'App\\Models\\User', 44, 'auth_user', '4046d92688a3d37a089e9e6ef682cf797f37785f0770f40570a592d19ceda00f', '[\"*\"]', NULL, NULL, '2023-03-21 09:14:44', '2023-03-21 09:14:44'),
(214, 'App\\Models\\User', 44, 'auth_user', '8c0f0cfedf8c7d00062c737dc208810e6b233fec97d533eda2fb9b9bd29ed450', '[\"*\"]', NULL, NULL, '2023-03-21 09:17:06', '2023-03-21 09:17:06'),
(215, 'App\\Models\\User', 44, 'auth_user', '899e0255ce8c8b1eecae30746b0ccb22644080f2ff13fc6f085a7615d3ffee54', '[\"*\"]', NULL, NULL, '2023-03-21 09:19:36', '2023-03-21 09:19:36'),
(216, 'App\\Models\\User', 44, 'auth_user', '9eb746bf81cc058b3b087fa8826a7fd0ee121dfad2be407221b0ff4b12748174', '[\"*\"]', NULL, NULL, '2023-03-21 09:25:53', '2023-03-21 09:25:53'),
(217, 'App\\Models\\User', 44, 'auth_user', 'ef23190f9e37b0d2ec0b2c4d1696b5458802204dba3c31567f59d8a40f6e31f9', '[\"*\"]', NULL, NULL, '2023-03-21 09:27:33', '2023-03-21 09:27:33'),
(218, 'App\\Models\\User', 44, 'auth_user', '892641f4ac997ea13d93186862bbbcbe2c1e9fbc68924390247d85bca15d109f', '[\"*\"]', NULL, NULL, '2023-03-21 09:29:18', '2023-03-21 09:29:18'),
(219, 'App\\Models\\User', 44, 'auth_user', '5432890c9cd63419f55cc2f6554d91828a73d67545d60f75bc96ec18aaf2d2fc', '[\"*\"]', NULL, NULL, '2023-03-21 09:30:44', '2023-03-21 09:30:44'),
(220, 'App\\Models\\User', 44, 'auth_user', 'b50d0b9eb6ab2966fd959ffc297fe229f8ee79c5d393cbeb33d8da07b276519d', '[\"*\"]', NULL, NULL, '2023-03-21 09:32:55', '2023-03-21 09:32:55'),
(221, 'App\\Models\\User', 44, 'auth_user', 'ff53ff47cd549a4eefb4d141bbb8008d45f8a42a4c69623bf24ce88324b17370', '[\"*\"]', NULL, NULL, '2023-03-21 09:35:17', '2023-03-21 09:35:17'),
(222, 'App\\Models\\User', 44, 'auth_user', 'd98cdc0e88e2bdab896d0bc2e6fe525a75124fe8c832e8e690169318ffd62b03', '[\"*\"]', NULL, NULL, '2023-03-21 09:41:54', '2023-03-21 09:41:54'),
(223, 'App\\Models\\User', 44, 'auth_user', 'be0435ea43acff392e38654163242502bd0fddf5c468f30e2c0c41f9d23021c2', '[\"*\"]', NULL, NULL, '2023-03-21 09:43:42', '2023-03-21 09:43:42'),
(224, 'App\\Models\\User', 44, 'auth_user', '8ba0b006774f32468a8e05e158428c31af135acfdc152af8af44a3587e9beb9f', '[\"*\"]', NULL, NULL, '2023-03-21 09:45:10', '2023-03-21 09:45:10'),
(225, 'App\\Models\\User', 44, 'auth_user', 'a8f6f47e90673c709f5c13fb54b1b7a13a23e75f83542f42e01b3a8f1371f80a', '[\"*\"]', NULL, NULL, '2023-03-21 10:14:54', '2023-03-21 10:14:54'),
(226, 'App\\Models\\User', 44, 'auth_user', 'bad4f7d4fa78b97a020c35c22ea344b9d1efbf773441f6daf76f7d2410e760f3', '[\"*\"]', NULL, NULL, '2023-03-21 10:17:50', '2023-03-21 10:17:50'),
(227, 'App\\Models\\User', 44, 'auth_user', '9ecd57fe1d9a7295aeb1f71e6b549059cd98d431ecbd9fbf75202a575b9965e5', '[\"*\"]', NULL, NULL, '2023-03-21 10:19:32', '2023-03-21 10:19:32'),
(228, 'App\\Models\\User', 44, 'auth_user', 'ed80b463058e28440993882eb21dba759881c5cbe95d7aecb11df9debb01b59f', '[\"*\"]', NULL, NULL, '2023-03-21 10:21:55', '2023-03-21 10:21:55'),
(229, 'App\\Models\\User', 44, 'auth_user', '318395c0e67f96359a52afb3aecd421fe7c0ec50492cdf2a469eedf0e580eac6', '[\"*\"]', NULL, NULL, '2023-03-21 10:25:08', '2023-03-21 10:25:08'),
(230, 'App\\Models\\User', 44, 'auth_user', '00349bef23f4df79eeeb547eb1c19c7a3aeaed9af7e306cab38905c500939a4b', '[\"*\"]', NULL, NULL, '2023-03-21 10:27:49', '2023-03-21 10:27:49'),
(231, 'App\\Models\\User', 44, 'auth_user', 'a5be1c9f9790cee168be2a5ed27ff1657d952ca48680e37e2b139fe0a042b46c', '[\"*\"]', NULL, NULL, '2023-03-21 10:30:52', '2023-03-21 10:30:52'),
(232, 'App\\Models\\User', 44, 'auth_user', 'a4a4f6904d0ef45db6805d7b40e0da232d44d1b9863ad144316db172afc4e8f8', '[\"*\"]', NULL, NULL, '2023-03-21 10:34:44', '2023-03-21 10:34:44'),
(233, 'App\\Models\\User', 44, 'auth_user', 'e554eb6dfedd5832f0ac4bcf4b9e9f52db01e6a6e9c728c0ac363cff26700400', '[\"*\"]', NULL, NULL, '2023-03-21 10:36:25', '2023-03-21 10:36:25'),
(234, 'App\\Models\\User', 44, 'auth_user', 'b9b7f2f0b65c15cfad7e71f208fc69ae99818487b734019dff9eba5f19bff50f', '[\"*\"]', NULL, NULL, '2023-03-21 10:51:39', '2023-03-21 10:51:39'),
(235, 'App\\Models\\User', 44, 'auth_user', 'dd4f366bac68797bc1ccedda6ecd14362a6403923e06dfcc0a77b7a4776fccc1', '[\"*\"]', NULL, NULL, '2023-03-21 10:56:06', '2023-03-21 10:56:06'),
(236, 'App\\Models\\User', 44, 'auth_user', '3b64a629bced8a376dd0e65f59e328c3cee1d7dcf35d8978ae2e2d697770b621', '[\"*\"]', NULL, NULL, '2023-03-21 10:56:27', '2023-03-21 10:56:27'),
(237, 'App\\Models\\User', 44, 'auth_user', '20996fc17680d5cf119ebe4685dc16e6734e7463a4ac19aeb1e3f7820969e26e', '[\"*\"]', NULL, NULL, '2023-03-21 10:58:41', '2023-03-21 10:58:41'),
(238, 'App\\Models\\User', 44, 'auth_user', '90aff91e2f3573a8c5416d5dc656155a3ab366eb17c190654aa044489f51e4df', '[\"*\"]', NULL, NULL, '2023-03-21 11:03:41', '2023-03-21 11:03:41'),
(239, 'App\\Models\\User', 44, 'auth_user', '7e0a59510b46a566fb2ea65a92afbd6d757bf48b48e2712daab353d0174abd96', '[\"*\"]', NULL, NULL, '2023-03-21 11:06:36', '2023-03-21 11:06:36'),
(240, 'App\\Models\\User', 44, 'auth_user', '9951d4a5c9b50db92b7024ec03eea484390e539c1ed3f1f5e384d641498d0249', '[\"*\"]', NULL, NULL, '2023-03-21 11:07:56', '2023-03-21 11:07:56'),
(241, 'App\\Models\\User', 44, 'auth_user', '0f2ec488225bcf49916785cb26073968d30844eeeb25ad3dda80063226778882', '[\"*\"]', NULL, NULL, '2023-03-21 11:09:59', '2023-03-21 11:09:59'),
(242, 'App\\Models\\User', 44, 'auth_user', '828c6bc013cbb7a3662d3baf345af363c21cd5080aefcf725013cf19fc3e679f', '[\"*\"]', NULL, NULL, '2023-03-26 13:56:56', '2023-03-26 13:56:56'),
(243, 'App\\Models\\User', 44, 'auth_user', '63e060770e12e9792b432230b5d19e0f2f05a04807b6942121f1aaabe41a605c', '[\"*\"]', NULL, NULL, '2023-03-26 13:57:04', '2023-03-26 13:57:04'),
(244, 'App\\Models\\User', 44, 'auth_user', '3e5d897c3b9c7afa39620df6a523bb09d9a42482a34104f40a839cb81eba674d', '[\"*\"]', NULL, NULL, '2023-03-26 13:58:00', '2023-03-26 13:58:00'),
(245, 'App\\Models\\User', 44, 'auth_user', 'dc77d3762329c3fe47ba0cffbe405af5ef009ca9c8ea3fd2f32c24ff7af2071a', '[\"*\"]', NULL, NULL, '2023-04-01 06:32:21', '2023-04-01 06:32:21'),
(246, 'App\\Models\\User', 44, 'auth_user', '08375813d5ca937b8eedf7cdbfce8d059f6a08359530c58676f4d0f326b547bd', '[\"*\"]', NULL, NULL, '2023-04-01 11:01:51', '2023-04-01 11:01:51'),
(247, 'App\\Models\\User', 44, 'auth_user', 'df50710ec32c53fe5f0d9f19c7db1a8f30942a1c9dffc25e3f4315db91476ee7', '[\"*\"]', NULL, NULL, '2023-04-01 11:12:28', '2023-04-01 11:12:28'),
(248, 'App\\Models\\User', 44, 'auth_user', '1b8f8f80dbfd26d1a4a677363327d59478be594948791af2a03c2fdfe17be219', '[\"*\"]', NULL, NULL, '2023-04-01 11:39:18', '2023-04-01 11:39:18'),
(249, 'App\\Models\\User', 44, 'auth_user', '3c24e41eb7467584103a4fa5806eb39d760069a19c502ac3e8924908651c3d8d', '[\"*\"]', NULL, NULL, '2023-04-01 11:41:06', '2023-04-01 11:41:06'),
(250, 'App\\Models\\User', 44, 'auth_user', 'e84d7213df930a8af0553e1d982c4ba5cbbd2262d6a3daa6879aeda2861580ac', '[\"*\"]', NULL, NULL, '2023-04-01 11:49:18', '2023-04-01 11:49:18'),
(251, 'App\\Models\\User', 44, 'auth_user', '00fc06a907a7fd9c1258117bd297f8fb4458ea2255cc2fd8bcbd05ae3cbf07cc', '[\"*\"]', NULL, NULL, '2023-04-01 11:51:16', '2023-04-01 11:51:16'),
(252, 'App\\Models\\User', 44, 'auth_user', '4523edda1b1859ee95de4ed57012e83ff21e567522e80da3507418289dd5c33f', '[\"*\"]', NULL, NULL, '2023-04-04 11:49:52', '2023-04-04 11:49:52'),
(253, 'App\\Models\\User', 44, 'auth_user', 'a57cc85e6630046177dc4c1466dc3a6ecb8320ab9dd8c52adf9cce7f2187d0d9', '[\"*\"]', NULL, NULL, '2023-04-05 11:07:01', '2023-04-05 11:07:01'),
(254, 'App\\Models\\User', 44, 'auth_user', 'b0d390707a63a691f43929ba20c2d3013e255569556c82816d0ab75cbef15676', '[\"*\"]', NULL, NULL, '2023-04-05 11:13:10', '2023-04-05 11:13:10'),
(255, 'App\\Models\\User', 44, 'auth_user', '7d98ab100cbebcd4a5d10eb01ba14599c5834b10d1e18cfa49ad54309e546854', '[\"*\"]', NULL, NULL, '2023-04-05 11:24:22', '2023-04-05 11:24:22'),
(256, 'App\\Models\\User', 44, 'auth_user', 'f8b349a43b6472c318e8f2ef3342060af59d5ea97ad57e715a2388bc7f570e09', '[\"*\"]', NULL, NULL, '2023-04-05 11:26:08', '2023-04-05 11:26:08'),
(257, 'App\\Models\\User', 44, 'auth_user', '76476db3fbd5cc6c03eadbe02183cc585c769f5833fbb65cd67dd13b3d31d3e7', '[\"*\"]', NULL, NULL, '2023-04-05 11:29:29', '2023-04-05 11:29:29'),
(258, 'App\\Models\\User', 44, 'auth_user', '47f1fd36d7f805216a22dc37af8a764a4ab3c14d977cb2ce75745e089f36b819', '[\"*\"]', NULL, NULL, '2023-04-05 12:29:05', '2023-04-05 12:29:05'),
(259, 'App\\Models\\User', 44, 'auth_user', '54cc03f6bd4875aca6d0992d16fbf32ef0a3a8a39cc061302eee9be497ca84d2', '[\"*\"]', NULL, NULL, '2023-04-05 12:42:37', '2023-04-05 12:42:37'),
(260, 'App\\Models\\User', 44, 'auth_user', '9c96281036aa9cd7ac889aed8eab1d1015872afdcd5783cbb1eafb3bc88a2036', '[\"*\"]', NULL, NULL, '2023-04-05 12:45:46', '2023-04-05 12:45:46'),
(261, 'App\\Models\\User', 44, 'auth_user', '3b426cf6ae25c17ee89922c809bc5d10378d86ebb522bf5f1c5fec7189a15e3e', '[\"*\"]', NULL, NULL, '2023-04-05 12:45:59', '2023-04-05 12:45:59'),
(262, 'App\\Models\\User', 44, 'auth_user', 'ac7627e07df1d3e42d354e29bf30af0807644c4decfb49a7c4a7cd8866b5f41f', '[\"*\"]', NULL, NULL, '2023-04-05 13:02:48', '2023-04-05 13:02:48'),
(263, 'App\\Models\\User', 44, 'auth_user', '69eb838c24265d2d121cb63ba99786f286773be80b61d44bb139ea53604d5d0b', '[\"*\"]', NULL, NULL, '2023-04-05 13:03:01', '2023-04-05 13:03:01'),
(264, 'App\\Models\\User', 44, 'auth_user', 'bcf74fa66b137e7209b78fc666ae039c27a8a1b8c85affcaa1e6ad3a076585e6', '[\"*\"]', NULL, NULL, '2023-04-05 13:04:25', '2023-04-05 13:04:25'),
(265, 'App\\Models\\User', 44, 'auth_user', '1cf98ee273f882216cb180fb5a59fe4046ecc0371408ac0731c956da0e605808', '[\"*\"]', NULL, NULL, '2023-04-05 13:16:03', '2023-04-05 13:16:03'),
(266, 'App\\Models\\User', 44, 'auth_user', 'f1baf625cd96ceacf1a95c68a2968362cab1ba458d19909247d9331309287657', '[\"*\"]', NULL, NULL, '2023-04-05 13:18:46', '2023-04-05 13:18:46'),
(267, 'App\\Models\\User', 44, 'auth_user', 'f1ef8b4a65c7aed31603b8f4855471a38b8bfe0570d5a8dd07f3d3404f0b447f', '[\"*\"]', NULL, NULL, '2023-04-05 13:59:05', '2023-04-05 13:59:05'),
(268, 'App\\Models\\User', 3, 'auth_user', '4be4c2b77c03a87496cc02f9bdaae3d12db18c52c3d59c5a09b8538c6a9466e1', '[\"*\"]', NULL, NULL, '2023-04-05 15:09:58', '2023-04-05 15:09:58'),
(269, 'App\\Models\\User', 44, 'auth_user', 'd962df93c18c7cc259c18f70ab873c7c906969207b8316b0a24d7ba363067627', '[\"*\"]', NULL, NULL, '2023-04-06 16:24:17', '2023-04-06 16:24:17'),
(270, 'App\\Models\\User', 44, 'auth_user', '3a82bc6aefa5c8e7081eec570c5dbe22acbee7848f6bd0128cec6f2cdd5d99af', '[\"*\"]', NULL, NULL, '2023-04-06 16:26:01', '2023-04-06 16:26:01'),
(271, 'App\\Models\\User', 44, 'auth_user', 'c3765730e000d0634fc97b4c439b002f184eb888d3c5d56d1f4a81034949047a', '[\"*\"]', NULL, NULL, '2023-04-06 16:28:19', '2023-04-06 16:28:19'),
(272, 'App\\Models\\User', 44, 'auth_user', 'c39a66eac9cd47c8fc206eacf4048812fde6c785e320124011835db63b794184', '[\"*\"]', NULL, NULL, '2023-04-06 17:10:22', '2023-04-06 17:10:22'),
(273, 'App\\Models\\User', 44, 'auth_user', '11d53895d26fec3f136c39c88bcb175f68f31bafd24b1cba6ffa42380b979850', '[\"*\"]', NULL, NULL, '2023-04-06 17:10:32', '2023-04-06 17:10:32'),
(274, 'App\\Models\\User', 44, 'auth_user', '4687a373746a87507cc18e79a05a43cd3b01cfc70d0aad83288942fc0eea4c46', '[\"*\"]', NULL, NULL, '2023-04-06 17:15:41', '2023-04-06 17:15:41'),
(275, 'App\\Models\\User', 44, 'auth_user', 'f2f6a199b1cf69dd0f1f70188b39640e66ba54e9f3d414c167ae7a4a8be3ec67', '[\"*\"]', NULL, NULL, '2023-04-06 17:22:36', '2023-04-06 17:22:36'),
(276, 'App\\Models\\User', 44, 'auth_user', '475dc936c785cd9f089f1c52985e9afeb47b0a7cccd37b374c2f5a859e01c116', '[\"*\"]', NULL, NULL, '2023-04-06 17:35:40', '2023-04-06 17:35:40'),
(277, 'App\\Models\\User', 44, 'auth_user', '0fc48ff0a4f0b36bb8a50622b610ede07e92f4d550948f7ea086b4c3d7002add', '[\"*\"]', NULL, NULL, '2023-04-06 17:38:34', '2023-04-06 17:38:34');
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(278, 'App\\Models\\User', 44, 'auth_user', 'd05dc324d06e0a0e54de2aced4a28ac249f7af1a98f76cb0c7820b1abf8b0f21', '[\"*\"]', NULL, NULL, '2023-04-06 21:34:17', '2023-04-06 21:34:17'),
(279, 'App\\Models\\User', 44, 'auth_user', '5b558defedfec1d4eadf01c54464e6f526c3829160577d634072a0b711155faf', '[\"*\"]', NULL, NULL, '2023-04-06 21:38:04', '2023-04-06 21:38:04'),
(280, 'App\\Models\\User', 44, 'auth_user', 'f785f3d76e48b74b94611e0ca9db3a2e3cc37720e44fee1287523193cfb5657d', '[\"*\"]', NULL, NULL, '2023-04-06 21:44:18', '2023-04-06 21:44:18'),
(281, 'App\\Models\\User', 44, 'auth_user', 'b9a6a94d1849f9995ad88e28ce051a55e3129916cb0c805ff0b5a8631f39dad7', '[\"*\"]', NULL, NULL, '2023-04-07 04:19:47', '2023-04-07 04:19:47'),
(282, 'App\\Models\\User', 44, 'auth_user', 'e967df9c06632c2cc1fc025992f3d90dea5cebd51d7710c0c3328c59168ffb8e', '[\"*\"]', NULL, NULL, '2023-04-07 04:52:04', '2023-04-07 04:52:04'),
(283, 'App\\Models\\User', 44, 'auth_user', 'd44ca5146ca0c7fb6ea20c767392fa8f864b32080b3a3eb4ff12df11ca86ab8d', '[\"*\"]', NULL, NULL, '2023-04-07 05:49:45', '2023-04-07 05:49:45'),
(284, 'App\\Models\\User', 44, 'auth_user', 'e6362690e49be20a6deed3ee484ef45c5f7b00f2090df3717ecff69ccc2a6824', '[\"*\"]', NULL, NULL, '2023-04-07 06:17:53', '2023-04-07 06:17:53'),
(285, 'App\\Models\\User', 44, 'auth_user', '40b004cf29783cad27972d214f393c2ef7976180ef301a5b93016b188dff9481', '[\"*\"]', NULL, NULL, '2023-04-07 06:18:12', '2023-04-07 06:18:12'),
(286, 'App\\Models\\User', 44, 'auth_user', 'a6200afec34208369c0e7364f88d6be908f3a6b4fcadd0b0b0bdecd31411f3cd', '[\"*\"]', NULL, NULL, '2023-04-07 06:19:27', '2023-04-07 06:19:27'),
(287, 'App\\Models\\User', 44, 'auth_user', '63e0d95adcab8c919b647b737fa8afb4f238387179d662f47072d407b6a5ce22', '[\"*\"]', NULL, NULL, '2023-04-07 06:22:13', '2023-04-07 06:22:13'),
(288, 'App\\Models\\User', 44, 'auth_user', '1513fba6593f1b95914bfbc9f0e430ac387f03fa67fa41b3e2f45fc480430a81', '[\"*\"]', NULL, NULL, '2023-04-07 06:23:19', '2023-04-07 06:23:19'),
(289, 'App\\Models\\User', 44, 'auth_user', '15cebc4ba78dbb01db5da0aed56051c6963a628d72b0e6a350ac05c24e5c1620', '[\"*\"]', NULL, NULL, '2023-04-07 07:34:05', '2023-04-07 07:34:05'),
(290, 'App\\Models\\User', 44, 'auth_user', '70f8fc101a0c93a67fb1c9a0c560ea614f2733a3e5bf49b5a7e1bdb26a3e065c', '[\"*\"]', NULL, NULL, '2023-04-07 07:44:41', '2023-04-07 07:44:41'),
(291, 'App\\Models\\User', 44, 'auth_user', 'c5a0e531477a8e6d2be8bebd29761082f213020cfd1e4d8467efb50b85b22241', '[\"*\"]', NULL, NULL, '2023-04-07 07:46:33', '2023-04-07 07:46:33'),
(292, 'App\\Models\\User', 44, 'auth_user', '3144b813fbb919106844ae4ef4d727347f21511070ca3dec50eb4148d7fcd9d1', '[\"*\"]', NULL, NULL, '2023-04-07 07:47:45', '2023-04-07 07:47:45'),
(293, 'App\\Models\\User', 44, 'auth_user', 'f9119030fadcba439b24337d698e1a3850c24c4201c0bc7a3a4d6db10b290ea3', '[\"*\"]', NULL, NULL, '2023-04-07 07:56:36', '2023-04-07 07:56:36'),
(294, 'App\\Models\\User', 44, 'auth_user', '519c501fa22bbffa6dace6025754edb6238cb501acf27f787ff5c5570bcffd7d', '[\"*\"]', NULL, NULL, '2023-04-07 07:58:24', '2023-04-07 07:58:24'),
(295, 'App\\Models\\User', 44, 'auth_user', '985281212746c11705a003a46254839ff9b723b73e61aa13b85d8a7c853f73a6', '[\"*\"]', NULL, NULL, '2023-04-07 08:00:42', '2023-04-07 08:00:42'),
(296, 'App\\Models\\User', 44, 'auth_user', '864cc9afc7ac0c3f417e4eae38fb3a65c4587fc6e2d876ef9a05183a45b20cb4', '[\"*\"]', NULL, NULL, '2023-04-07 08:03:28', '2023-04-07 08:03:28'),
(297, 'App\\Models\\User', 44, 'auth_user', 'af47418f98c504bc5adaea4f1685ec4a25d5ffcea7cc7f66367a8381114d0dd6', '[\"*\"]', NULL, NULL, '2023-04-07 08:29:06', '2023-04-07 08:29:06'),
(298, 'App\\Models\\User', 44, 'auth_user', 'acdfbab04204b5822f34ffea6d664dde1b1ee9ba136db9cbf1a9c7868846dc4f', '[\"*\"]', NULL, NULL, '2023-04-07 09:29:12', '2023-04-07 09:29:12'),
(299, 'App\\Models\\User', 44, 'auth_user', 'fef34cb6ede24156611cdbebe88ceb71fc00f3b0aa35d6be05d9e0ad9a6bbc54', '[\"*\"]', NULL, NULL, '2023-04-07 10:16:59', '2023-04-07 10:16:59'),
(300, 'App\\Models\\User', 44, 'auth_user', 'a51c773eac9f3f61655c295ad18409bcd75dddead8791a4f355923f493a87604', '[\"*\"]', NULL, NULL, '2023-04-07 12:20:09', '2023-04-07 12:20:09'),
(301, 'App\\Models\\User', 44, 'auth_user', '2da9c67d7bc57a231aacdfa6100d03f3fd86d0afe776511e0e2574b0fc009867', '[\"*\"]', NULL, NULL, '2023-04-07 12:21:23', '2023-04-07 12:21:23'),
(302, 'App\\Models\\User', 44, 'auth_user', '93e47c18f2da4bef68b5fa03253654046093207ca819296ec931d348270ddd6b', '[\"*\"]', NULL, NULL, '2023-04-07 12:26:59', '2023-04-07 12:26:59'),
(303, 'App\\Models\\User', 44, 'auth_user', 'f96280ea17710ed10e40457fb34c6bc8910eba341ea78bcc5e0822c4198cd22c', '[\"*\"]', NULL, NULL, '2023-04-07 12:29:37', '2023-04-07 12:29:37'),
(304, 'App\\Models\\User', 44, 'auth_user', '8ac145ab22321c34a3093e1cd07e508e7a8dd64547985b64158f223d8037ca45', '[\"*\"]', NULL, NULL, '2023-04-07 13:27:53', '2023-04-07 13:27:53'),
(305, 'App\\Models\\User', 44, 'auth_user', 'bf9961099cce05a9e4c2c7c157be7b247480091b54e86857355c40983fcc0b95', '[\"*\"]', NULL, NULL, '2023-04-07 13:31:19', '2023-04-07 13:31:19'),
(306, 'App\\Models\\User', 44, 'auth_user', 'bb70b4add44ae601a5a1f1aa9f8dff9cb1dfdc01c9b4c579f3db16a7bd899bb8', '[\"*\"]', NULL, NULL, '2023-04-07 13:33:46', '2023-04-07 13:33:46'),
(307, 'App\\Models\\User', 44, 'auth_user', 'c296084e97b2491cb112c0ff84364f57ee474f476294a3ac6d3beb64811eccd7', '[\"*\"]', NULL, NULL, '2023-04-07 14:45:31', '2023-04-07 14:45:31'),
(308, 'App\\Models\\User', 44, 'auth_user', '657cb16ee5a64d99ab07df3716c5f735dc5581ba94142ffbe493a8fba3e51372', '[\"*\"]', NULL, NULL, '2023-04-07 15:05:56', '2023-04-07 15:05:56'),
(309, 'App\\Models\\User', 44, 'auth_user', '5182a1982a0b6031cfbb34e6c3be544c407828c732b84c142ab305335fe102bd', '[\"*\"]', NULL, NULL, '2023-04-07 15:10:52', '2023-04-07 15:10:52'),
(310, 'App\\Models\\User', 44, 'auth_user', 'c84e969b16eae79cce5c8b56b676882d504d9899d2f4886cc786d10c1176c384', '[\"*\"]', NULL, NULL, '2023-04-07 15:59:25', '2023-04-07 15:59:25'),
(311, 'App\\Models\\User', 44, 'auth_user', 'b80efbbed2a6373aa3c18b75a4da594f09986ab4ff559320c893b164f131d020', '[\"*\"]', NULL, NULL, '2023-04-07 20:05:20', '2023-04-07 20:05:20'),
(312, 'App\\Models\\User', 44, 'auth_user', 'c27dc1441f499932497e891414d4aa4f285380835a2193476b1903beb33d2367', '[\"*\"]', NULL, NULL, '2023-04-07 20:08:45', '2023-04-07 20:08:45'),
(313, 'App\\Models\\User', 44, 'auth_user', 'ab4faeb633aca5b975be6a7fecbeb427a7235210fd4cc438217cc064e4fbb6fd', '[\"*\"]', NULL, NULL, '2023-04-07 20:13:07', '2023-04-07 20:13:07'),
(314, 'App\\Models\\User', 44, 'auth_user', '624870e52b49a4216e2d0a3c13e7fa4bfac7c1d36d71753d4d2e6a80ad8d8a03', '[\"*\"]', NULL, NULL, '2023-04-07 20:14:26', '2023-04-07 20:14:26'),
(315, 'App\\Models\\User', 44, 'auth_user', '7038d129fc65fe9b817a61055f3c66fb6687c746034ecdfb0da76c462efd84cd', '[\"*\"]', NULL, NULL, '2023-04-07 20:19:36', '2023-04-07 20:19:36'),
(316, 'App\\Models\\User', 44, 'auth_user', '123b08bbbc19b1c03e19d7914ad486b7b367cd81d7b46e34a2adc2aebad89a7f', '[\"*\"]', NULL, NULL, '2023-04-07 20:26:22', '2023-04-07 20:26:22'),
(317, 'App\\Models\\User', 44, 'auth_user', 'b897be4f66ef08c81ee9263612832428e0015d88311d59faff502a8334168a67', '[\"*\"]', NULL, NULL, '2023-04-08 06:38:19', '2023-04-08 06:38:19'),
(318, 'App\\Models\\User', 44, 'auth_user', 'db44ff8ea6824404ee9741ec454a1b1d4201988b7aca425bd41ce9950dda3693', '[\"*\"]', NULL, NULL, '2023-04-08 06:38:33', '2023-04-08 06:38:33'),
(319, 'App\\Models\\User', 44, 'auth_user', 'cd467a0c922704bb758734f75e5ccc97b3490fb0dc33ac7b2a7c6bec4fdcae32', '[\"*\"]', NULL, NULL, '2023-04-08 06:40:16', '2023-04-08 06:40:16'),
(320, 'App\\Models\\User', 4, 'auth_user', 'fbc3abbeced8b8b9bd483d6bb9fab1c81e86b853b4253dce8358036798440a1c', '[\"*\"]', NULL, NULL, '2023-04-08 07:40:00', '2023-04-08 07:40:00'),
(321, 'App\\Models\\User', 44, 'auth_user', 'c40f3192a80933dd2ebfedb5acf3b716327b00556b0e526e28274650460f3c71', '[\"*\"]', NULL, NULL, '2023-04-08 07:54:37', '2023-04-08 07:54:37'),
(322, 'App\\Models\\User', 4, 'auth_user', '6b679d7219d6b75e0b97a48b9094b15dee16431d720a3b83a4605b5f68e2dffe', '[\"*\"]', NULL, NULL, '2023-04-08 07:55:47', '2023-04-08 07:55:47'),
(323, 'App\\Models\\User', 4, 'auth_user', '4ed032bb5a1432a787a69bed21a47577f42c7d812bce144faa1cca67f0f709ad', '[\"*\"]', NULL, NULL, '2023-04-08 07:57:40', '2023-04-08 07:57:40'),
(324, 'App\\Models\\User', 4, 'auth_user', '3587e0fbfca348429e6e0d71c27dd05d2725dffaa64ff79cb417919470d8860b', '[\"*\"]', NULL, NULL, '2023-04-08 07:59:23', '2023-04-08 07:59:23'),
(325, 'App\\Models\\User', 44, 'auth_user', 'c0f027d08a62c50966513801841a3c40de6178b6f8ff6a0a20527a3df40efb99', '[\"*\"]', NULL, NULL, '2023-04-08 08:01:44', '2023-04-08 08:01:44'),
(326, 'App\\Models\\User', 4, 'auth_user', '0f1673751ac5178aaaac9c1545c3dacfd775c1b94aced70480c1ff8f7c1783b1', '[\"*\"]', NULL, NULL, '2023-04-08 08:04:08', '2023-04-08 08:04:08'),
(327, 'App\\Models\\User', 44, 'auth_user', 'e5e20f49d8d6788d49860ad5a447de520e3911731b3af0efd703869b10fee550', '[\"*\"]', NULL, NULL, '2023-04-08 08:31:47', '2023-04-08 08:31:47'),
(328, 'App\\Models\\User', 44, 'auth_user', '9e4d36e8b2d96be92e4d950ea92370fcfe0819ec4a1aaedaca671936fc7376d6', '[\"*\"]', NULL, NULL, '2023-04-08 08:59:15', '2023-04-08 08:59:15'),
(329, 'App\\Models\\User', 44, 'auth_user', 'b84c15165e9f902e271aebbddf493d8328f7ea4dbecdf1f32448a5cc3bd42638', '[\"*\"]', NULL, NULL, '2023-04-08 09:03:02', '2023-04-08 09:03:02'),
(330, 'App\\Models\\User', 44, 'auth_user', '2c3815838824e203532ce3c7bab83f55a761dd3bbcb36703f376ab840c8bc1da', '[\"*\"]', NULL, NULL, '2023-04-08 09:07:04', '2023-04-08 09:07:04'),
(331, 'App\\Models\\User', 44, 'auth_user', '3753ea69c501917d1047dd7f6346c82670ba680be68cbbb84d5a05a8a9a506d6', '[\"*\"]', NULL, NULL, '2023-04-08 09:29:17', '2023-04-08 09:29:17'),
(332, 'App\\Models\\User', 44, 'auth_user', '083f3beda343713f82feaf88da9b908efe9cd72c6e8ae080b64a64b3bd67d0d0', '[\"*\"]', NULL, NULL, '2023-04-10 13:49:38', '2023-04-10 13:49:38'),
(333, 'App\\Models\\User', 44, 'auth_user', '442ed9ad9b686e1aa461a24e31fcb19b99cdf51d52eec8d2ad9e4f988afb73ac', '[\"*\"]', NULL, NULL, '2023-04-10 16:39:33', '2023-04-10 16:39:33'),
(334, 'App\\Models\\User', 4, 'auth_user', '69d7616372f9ec97101916264e9baf528e572f297b5841330917836191783a14', '[\"*\"]', NULL, NULL, '2023-04-10 17:21:10', '2023-04-10 17:21:10'),
(335, 'App\\Models\\User', 44, 'auth_user', '5fb83633494539d2eccbd723a69e592a51dec3f5083e2543f3a10ee14b1ccb65', '[\"*\"]', NULL, NULL, '2023-04-11 03:40:38', '2023-04-11 03:40:38'),
(336, 'App\\Models\\User', 44, 'auth_user', '746c0131d5d53db6642431d750a801353379617b48d32745a21d7dc2ed80647d', '[\"*\"]', NULL, NULL, '2023-04-11 04:00:56', '2023-04-11 04:00:56'),
(337, 'App\\Models\\User', 44, 'auth_user', '32426aed85cfcc831e180d0833119400772d5bf95485eaff61f3886dd477175e', '[\"*\"]', NULL, NULL, '2023-04-11 04:15:14', '2023-04-11 04:15:14'),
(338, 'App\\Models\\User', 44, 'auth_user', 'c2e71b88a98785d936a28f81847661d4e00882151b0d0ec904eb5087f14ac9b1', '[\"*\"]', NULL, NULL, '2023-04-11 04:20:40', '2023-04-11 04:20:40'),
(339, 'App\\Models\\User', 44, 'auth_user', '7a0de1553083b114e1d310fde4d93765b25c86a4d5793430c9ed6231bff7d5dd', '[\"*\"]', NULL, NULL, '2023-04-11 04:39:57', '2023-04-11 04:39:57'),
(340, 'App\\Models\\User', 44, 'auth_user', '06b851b81dc0d89ca2d46c8844e19e268c8dd2dbf9e307934d2a0390468853b5', '[\"*\"]', NULL, NULL, '2023-04-11 12:21:58', '2023-04-11 12:21:58'),
(341, 'App\\Models\\User', 44, 'auth_user', '0550142cc0a26611f6876008b2f853ead11212917457911d2b07d742714d2bbb', '[\"*\"]', NULL, NULL, '2023-04-12 07:27:50', '2023-04-12 07:27:50'),
(342, 'App\\Models\\User', 44, 'auth_user', 'c61b390f4bba8a30ae06fb4d30e00afa775f975483746cba02ddf0fa21122a1f', '[\"*\"]', NULL, NULL, '2023-04-12 07:31:57', '2023-04-12 07:31:57'),
(343, 'App\\Models\\User', 44, 'auth_user', 'a4f799e383355ac3f0e3a55eaec93595cb73296c057c71fc328281a7fcc836a0', '[\"*\"]', NULL, NULL, '2023-04-12 07:32:45', '2023-04-12 07:32:45'),
(344, 'App\\Models\\User', 44, 'auth_user', 'f1922f3653579f22237e2c89562a7eda62c6a2d44282d042e94466a1d6ba104e', '[\"*\"]', NULL, NULL, '2023-04-12 07:49:40', '2023-04-12 07:49:40'),
(345, 'App\\Models\\User', 44, 'auth_user', 'a45d8bb87e26b5475275e0660f67fd699b0c8ea8ed0f8c2096ca6ca18441ccc6', '[\"*\"]', NULL, NULL, '2023-04-12 08:26:25', '2023-04-12 08:26:25'),
(346, 'App\\Models\\User', 44, 'auth_user', '2d0a044b1a8ba6312d0f621c25c708871c60afe01fc9836cc3c3cd8731d14199', '[\"*\"]', NULL, NULL, '2023-04-12 09:57:39', '2023-04-12 09:57:39'),
(347, 'App\\Models\\User', 44, 'auth_user', '5ce2ed29af253aa4f321bdf886f2e97b34e7d08b95a13db804475fa5bd178420', '[\"*\"]', NULL, NULL, '2023-04-12 10:32:42', '2023-04-12 10:32:42'),
(348, 'App\\Models\\User', 44, 'auth_user', 'e510aed019f18c590dba12f79d727af1ed388becd0f19ced1a56f0068522a3aa', '[\"*\"]', NULL, NULL, '2023-04-14 03:16:31', '2023-04-14 03:16:31'),
(349, 'App\\Models\\User', 44, 'auth_user', '706ea95795c48fe6b2e1ec0725648836baf0bf40bfa84794035d334c5fb925ba', '[\"*\"]', NULL, NULL, '2023-04-14 03:27:19', '2023-04-14 03:27:19'),
(350, 'App\\Models\\User', 44, 'auth_user', 'a3d1eea7867dcb3daac632bc7de3d2a608adf8a6728689ab6b0b4c8c3247c464', '[\"*\"]', NULL, NULL, '2023-04-14 03:30:34', '2023-04-14 03:30:34'),
(351, 'App\\Models\\User', 44, 'auth_user', '57a1cb7ebf0b9e3d3dd3427171fcf66ed36285c250f24144d720c1c9d21524f8', '[\"*\"]', NULL, NULL, '2023-04-14 05:54:21', '2023-04-14 05:54:21'),
(352, 'App\\Models\\User', 44, 'auth_user', '048dfdfce8fd8d8a639a5854a3a1565a817c69272425ccf978406415c6f82d6f', '[\"*\"]', NULL, NULL, '2023-04-14 06:24:39', '2023-04-14 06:24:39'),
(353, 'App\\Models\\User', 44, 'auth_user', '448e4bacd1327adbd13b741fa37ef3c9d49e8bd909fe307634bce845a0e5ff22', '[\"*\"]', NULL, NULL, '2023-04-14 06:26:19', '2023-04-14 06:26:19'),
(354, 'App\\Models\\User', 44, 'auth_user', 'c53b0fc0741c46b79ac83dbc9c2f30543a49b3da97ab8b914941573b90a12229', '[\"*\"]', NULL, NULL, '2023-04-16 09:14:45', '2023-04-16 09:14:45'),
(355, 'App\\Models\\User', 44, 'auth_user', '1d756ffe9624e709466c86651da6ef1f25999fd75a45900958cec008185aa4cc', '[\"*\"]', NULL, NULL, '2023-04-16 09:15:33', '2023-04-16 09:15:33'),
(356, 'App\\Models\\User', 44, 'auth_user', '434e18ff4222a52b4b7219281cd8df9911b01772783d50b3a7e082a799eb7726', '[\"*\"]', NULL, NULL, '2023-04-16 09:24:07', '2023-04-16 09:24:07'),
(357, 'App\\Models\\User', 44, 'auth_user', '3b49a7c69d47798079469aae13aba71767a4173bd14031b1d8e97f66b8695baf', '[\"*\"]', NULL, NULL, '2023-04-16 09:27:19', '2023-04-16 09:27:19'),
(358, 'App\\Models\\User', 44, 'auth_user', '9d9604758eb74256e61f13e640db38f4f21da0430b6edf50e99405fb077742e0', '[\"*\"]', NULL, NULL, '2023-04-16 09:37:24', '2023-04-16 09:37:24'),
(359, 'App\\Models\\User', 44, 'auth_user', '02de48ed007735fbe3fe66639abf75125ec1ff11a24c30f14d10b269c3270ed3', '[\"*\"]', NULL, NULL, '2023-04-16 09:45:03', '2023-04-16 09:45:03'),
(360, 'App\\Models\\User', 44, 'auth_user', '13623481b45634ad423457e3e68e5322065108c792c1cc3ee80cd08f9c6bc25e', '[\"*\"]', NULL, NULL, '2023-04-16 09:47:16', '2023-04-16 09:47:16'),
(361, 'App\\Models\\User', 44, 'auth_user', '7793b0b6543bef4613fa81732a329859dc97be73ff72d44b3058d401e92622e3', '[\"*\"]', NULL, NULL, '2023-04-16 09:56:02', '2023-04-16 09:56:02'),
(362, 'App\\Models\\User', 44, 'auth_user', 'eeb28f86f425f4031d69d543dc318b2a059b7543b42ed3045571b1349aeda295', '[\"*\"]', NULL, NULL, '2023-04-16 10:11:20', '2023-04-16 10:11:20'),
(363, 'App\\Models\\User', 44, 'auth_user', '2562376e7ff4fa60c58a041ba22b10a2754ae34a57fe524c9537c59365ede54c', '[\"*\"]', NULL, NULL, '2023-04-16 10:14:25', '2023-04-16 10:14:25'),
(364, 'App\\Models\\User', 44, 'auth_user', 'caa634693e488d0608b07fc245bad8af6e8fac3d5c392bd7b5ca49b39b2489e0', '[\"*\"]', NULL, NULL, '2023-04-16 10:29:50', '2023-04-16 10:29:50'),
(365, 'App\\Models\\User', 44, 'auth_user', '5da8977e60c80db9697f460b53ab5668fde72753f845844723e5a70317de4f75', '[\"*\"]', NULL, NULL, '2023-04-16 10:31:50', '2023-04-16 10:31:50'),
(366, 'App\\Models\\User', 44, 'auth_user', '79a0417c1ad24ff1b01a6044695694e19672d34c130624068b83587f6468c147', '[\"*\"]', NULL, NULL, '2023-04-16 10:50:32', '2023-04-16 10:50:32'),
(367, 'App\\Models\\User', 44, 'auth_user', 'aecb6e0ab08c5a0d5abfaababc949e277ab683c790948cfd63114bd0f879ba92', '[\"*\"]', NULL, NULL, '2023-04-16 11:26:55', '2023-04-16 11:26:55'),
(368, 'App\\Models\\User', 44, 'auth_user', '456e293eef2e44d8d5a45e824dbb2d854a5bd68b9cd090782d3d350877d771b2', '[\"*\"]', NULL, NULL, '2023-04-16 11:29:57', '2023-04-16 11:29:57'),
(369, 'App\\Models\\User', 44, 'auth_user', '8a4ffdee2ff7dd8497dfa316e80b8e90866d5cc8d64a3cb3e53ad757f9a124e3', '[\"*\"]', NULL, NULL, '2023-04-16 11:58:08', '2023-04-16 11:58:08'),
(370, 'App\\Models\\User', 44, 'auth_user', 'd6ac9894a54afa8d62237ece9bcca7160c1629d065804a72c9abe1f75821760d', '[\"*\"]', NULL, NULL, '2023-04-16 12:00:08', '2023-04-16 12:00:08'),
(371, 'App\\Models\\User', 44, 'auth_user', '6aebba6bea5ac961e2bd55a3374900220cca63a367c0001f6c7d4f14b5b0fd2e', '[\"*\"]', NULL, NULL, '2023-04-16 12:02:13', '2023-04-16 12:02:13'),
(372, 'App\\Models\\User', 44, 'auth_user', '359c0461f7d5824dc31e8f5eaa8014b3247c273d97e0711bdf5ff01b57bafe61', '[\"*\"]', NULL, NULL, '2023-04-16 21:08:08', '2023-04-16 21:08:08'),
(373, 'App\\Models\\User', 44, 'auth_user', 'c4a45df6c5d5644c6310a9d644ce66e905d9b7d716dd86f6f4f9c9aea873de12', '[\"*\"]', NULL, NULL, '2023-04-16 21:30:19', '2023-04-16 21:30:19'),
(374, 'App\\Models\\User', 44, 'auth_user', 'de82af236cfa7a1d295cc2b698bb9b66bc4ac621acd1ad372f33f322d414005d', '[\"*\"]', NULL, NULL, '2023-04-17 15:29:04', '2023-04-17 15:29:04'),
(375, 'App\\Models\\User', 44, 'auth_user', '6a93c4a8515ef5bc6c8ddae9f21c632cb24c1f4398d4b330f9519ce10c20f749', '[\"*\"]', NULL, NULL, '2023-04-17 16:33:37', '2023-04-17 16:33:37'),
(376, 'App\\Models\\User', 44, 'auth_user', 'bd399d6dd8ea7cef860aeb55e7403a6d85323da48c8900f2e050207fb40c5a50', '[\"*\"]', NULL, NULL, '2023-04-17 16:43:03', '2023-04-17 16:43:03'),
(377, 'App\\Models\\User', 44, 'auth_user', 'd560f45845b1ae444264bc137b18bc9498083d69b8ae6af8bd4d945d94712c61', '[\"*\"]', NULL, NULL, '2023-04-17 16:48:58', '2023-04-17 16:48:58'),
(378, 'App\\Models\\User', 44, 'auth_user', '989ae3f3d1d00e61e92987bdf82c55a6d6bac4eff63c1eb36c98d766286b3cfb', '[\"*\"]', NULL, NULL, '2023-04-17 16:59:55', '2023-04-17 16:59:55'),
(379, 'App\\Models\\User', 44, 'auth_user', '450b9171d05a53064b9558146a559f156fe3c0b40c7120b956e7da62e96cfaab', '[\"*\"]', NULL, NULL, '2023-04-17 17:10:41', '2023-04-17 17:10:41'),
(380, 'App\\Models\\User', 44, 'auth_user', '47a299b2da0d0d56ed804413a55e6e9f3d78acb88af8fa0352673e1f81d44318', '[\"*\"]', NULL, NULL, '2023-04-17 17:14:24', '2023-04-17 17:14:24'),
(381, 'App\\Models\\User', 44, 'auth_user', 'e1fde8d837679649f4b1ca0e5820acf309c354f6efb24664980d19f10a6345a7', '[\"*\"]', NULL, NULL, '2023-04-17 17:19:38', '2023-04-17 17:19:38'),
(382, 'App\\Models\\User', 44, 'auth_user', '5e91d7d6f6adef85c6fd169852d8a28ed2a733632132c20838bf84e0eeac3861', '[\"*\"]', NULL, NULL, '2023-04-17 20:49:02', '2023-04-17 20:49:02'),
(383, 'App\\Models\\User', 44, 'auth_user', 'beb5d3d18da4f51232e42825cb09a92a478f9a9f51d2a9a4788a067ccd287791', '[\"*\"]', NULL, NULL, '2023-04-18 04:20:05', '2023-04-18 04:20:05'),
(384, 'App\\Models\\User', 44, 'auth_user', '138322b8fc2d07f67fb96271d677a1339cb650198d02c8d66eda9892618817d9', '[\"*\"]', NULL, NULL, '2023-04-18 08:33:37', '2023-04-18 08:33:37'),
(385, 'App\\Models\\User', 44, 'auth_user', 'd4b86806003560010598024adeaabf0611a6fcb35f35c0c06cdbfdb5aca9940f', '[\"*\"]', NULL, NULL, '2023-04-18 08:42:27', '2023-04-18 08:42:27'),
(386, 'App\\Models\\User', 44, 'auth_user', '34da4ab8749dab7be0dd9bca345c128e73c32f3df310aaf3f34cf37b7ea9e950', '[\"*\"]', NULL, NULL, '2023-04-18 08:57:48', '2023-04-18 08:57:48'),
(387, 'App\\Models\\User', 44, 'auth_user', '5e8bfa67d8b6bd691258f9c649930c0f65d381015cd13aaf86693cb5bf1f8a8e', '[\"*\"]', NULL, NULL, '2023-04-18 09:07:05', '2023-04-18 09:07:05'),
(388, 'App\\Models\\User', 44, 'auth_user', '3c69e6f28ca88a2e2b4204d8f994527c5f10257664a4029d10ab48e6b8521df3', '[\"*\"]', NULL, NULL, '2023-04-18 09:14:44', '2023-04-18 09:14:44'),
(389, 'App\\Models\\User', 44, 'auth_user', '766248f1412b284987840ddd80a44d8eebe9797bb38369813a3d0bf985281510', '[\"*\"]', NULL, NULL, '2023-04-18 09:51:01', '2023-04-18 09:51:01'),
(390, 'App\\Models\\User', 44, 'auth_user', '6c60e4f019b31566f1188af4f88da5f2438db085b092dc2a36c739372c6c7d58', '[\"*\"]', NULL, NULL, '2023-04-18 11:31:36', '2023-04-18 11:31:36'),
(391, 'App\\Models\\User', 44, 'auth_user', 'c1f1be4ad5eb47b08bb4ac916309e043c4b6e68c62475b21df1e046edeb258db', '[\"*\"]', NULL, NULL, '2023-04-18 11:37:01', '2023-04-18 11:37:01'),
(392, 'App\\Models\\User', 44, 'auth_user', '8f74f2fa8a1d656f61dce18800b0f621eacc7c4f88b94e6493a2b4ccd1ae5673', '[\"*\"]', NULL, NULL, '2023-04-18 12:03:07', '2023-04-18 12:03:07'),
(393, 'App\\Models\\User', 44, 'auth_user', '0006400745f0cc6b9e1089c780352b48ca44f0055c11edb46edae0a1e7015841', '[\"*\"]', NULL, NULL, '2023-04-18 12:10:52', '2023-04-18 12:10:52'),
(394, 'App\\Models\\User', 44, 'auth_user', 'dcd77a722fa33c8544c914019428bcffa4ea00003bfc3e61605d4fb2f322832c', '[\"*\"]', NULL, NULL, '2023-04-18 12:17:23', '2023-04-18 12:17:23'),
(395, 'App\\Models\\User', 44, 'auth_user', 'ad8d71cda21431a682991ad6f637afd2013208938fe16efddb7647d985127e82', '[\"*\"]', NULL, NULL, '2023-04-18 12:21:55', '2023-04-18 12:21:55'),
(396, 'App\\Models\\User', 44, 'auth_user', '8231fd63a01d7eedf613ecbbbe5cbe2fc45d58b9ddc717650905c8c925948c17', '[\"*\"]', NULL, NULL, '2023-04-18 12:23:18', '2023-04-18 12:23:18'),
(397, 'App\\Models\\User', 44, 'auth_user', 'c157032271479928b9c2454c8ce2a1cca634adb94bf4277f2a3e9fdad47cfb89', '[\"*\"]', NULL, NULL, '2023-04-18 12:39:32', '2023-04-18 12:39:32'),
(398, 'App\\Models\\User', 44, 'auth_user', '886c63fc74fd01ad6a5b3f3f2ad56a31ccee519e0c61f5bf4ab5ed26c04ad733', '[\"*\"]', NULL, NULL, '2023-04-18 13:12:36', '2023-04-18 13:12:36'),
(399, 'App\\Models\\User', 44, 'auth_user', 'af187de7625de58d87152d7c3341afd0233ec3bf9efb11a41e237da8ae15aa76', '[\"*\"]', NULL, NULL, '2023-04-18 13:12:36', '2023-04-18 13:12:36'),
(400, 'App\\Models\\User', 44, 'auth_user', 'be1006c2219660fd9107552d7b84cb2711cae597e7e0ca67738682dbc36fcc62', '[\"*\"]', NULL, NULL, '2023-04-18 15:57:27', '2023-04-18 15:57:27'),
(401, 'App\\Models\\User', 44, 'auth_user', 'fad8e262bdaf6bdff44e5ffa87d90f0afad9d69cf97d63025323822ea7499a91', '[\"*\"]', NULL, NULL, '2023-04-18 15:57:32', '2023-04-18 15:57:32'),
(402, 'App\\Models\\User', 44, 'auth_user', '2ebe71a23808f6f9cb617ebfc2f308cdfeddf9bf4e40a3eb80557bbd922bb1a3', '[\"*\"]', NULL, NULL, '2023-04-18 15:57:40', '2023-04-18 15:57:40'),
(403, 'App\\Models\\User', 44, 'auth_user', 'c773e239c48d377a916937514267cda3f1f3b7f6e6918719bcb9750183d06f1c', '[\"*\"]', NULL, NULL, '2023-04-18 15:58:51', '2023-04-18 15:58:51'),
(404, 'App\\Models\\User', 44, 'auth_user', 'ac541247ae34db68caaf6b4bb20e3f63dcea294c14968f5d234f6e4483b0af74', '[\"*\"]', NULL, NULL, '2023-04-18 16:10:03', '2023-04-18 16:10:03'),
(405, 'App\\Models\\User', 44, 'auth_user', '3058c3ebf67145cc80415f9d93233121212a26e01f8ac6085be9dd4b340f4b3f', '[\"*\"]', NULL, NULL, '2023-04-19 03:49:59', '2023-04-19 03:49:59'),
(406, 'App\\Models\\User', 44, 'auth_user', 'acaa9c16746bd7d18d7b0952afa4bc3de31f093589dfc12d0dcb151fc14de7da', '[\"*\"]', NULL, NULL, '2023-04-19 04:00:08', '2023-04-19 04:00:08'),
(407, 'App\\Models\\User', 44, 'auth_user', '3771d6919c48e862553a4ef75fcac018c73afe42ee681efcac061acfdf28e309', '[\"*\"]', NULL, NULL, '2023-04-19 04:14:22', '2023-04-19 04:14:22'),
(408, 'App\\Models\\User', 44, 'auth_user', '1faa8f613a8d6417e3be30b1fbcf4f65685b34d78479072cb30d6035f751cd1f', '[\"*\"]', NULL, NULL, '2023-04-19 04:57:36', '2023-04-19 04:57:36'),
(409, 'App\\Models\\User', 44, 'auth_user', 'fa886fa17a1b8733da1608bf6701d7691eb1d2f2ebf64cf5d1bc1309269acc12', '[\"*\"]', NULL, NULL, '2023-04-19 06:18:06', '2023-04-19 06:18:06'),
(410, 'App\\Models\\User', 44, 'auth_user', 'bd00819459c52dee5f10ce287a674f58b88b921c272324d0b6d55b3e6013d4a3', '[\"*\"]', NULL, NULL, '2023-04-19 06:20:39', '2023-04-19 06:20:39'),
(411, 'App\\Models\\User', 59, 'auth_user', '71eee310049de20af7267ad397f16f7c9acafbd646dee0bb5de9bafb4ec77fc6', '[\"*\"]', NULL, NULL, '2023-04-19 06:45:19', '2023-04-19 06:45:19'),
(412, 'App\\Models\\User', 60, 'auth_user', 'a686321c0a924b5ba8d9305e75316f46825f34e57cdaf666c7b91635136148d1', '[\"*\"]', NULL, NULL, '2023-04-19 06:46:27', '2023-04-19 06:46:27'),
(413, 'App\\Models\\User', 60, 'auth_user', 'bf73bbc667676e101d034ca9def17e2ec694bb924a10ff5d9da490d045298f8a', '[\"*\"]', NULL, NULL, '2023-04-19 06:46:38', '2023-04-19 06:46:38'),
(414, 'App\\Models\\User', 4, 'auth_user', 'a895c26aa550fc99dc475ece84ec2057637ceac6b173787f4696052dd17db12c', '[\"*\"]', NULL, NULL, '2023-04-19 06:57:46', '2023-04-19 06:57:46'),
(415, 'App\\Models\\User', 3, 'auth_user', 'fbab602523312fabd287d6c50c0a926b3bec90af3264b63e29c1e1f1c7923bf2', '[\"*\"]', NULL, NULL, '2023-04-19 07:04:21', '2023-04-19 07:04:21'),
(416, 'App\\Models\\User', 3, 'auth_user', 'e08858f0fe8ac736fbb743e812bdbec1f9875cdff9870eacae8b9f15aa30d3df', '[\"*\"]', NULL, NULL, '2023-04-19 07:05:12', '2023-04-19 07:05:12'),
(417, 'App\\Models\\User', 3, 'auth_user', '14dac11288f745e703d20581297de56278ba646b862b8aea470b4f4d43a279ce', '[\"*\"]', NULL, NULL, '2023-04-19 07:06:25', '2023-04-19 07:06:25'),
(418, 'App\\Models\\User', 44, 'auth_user', 'a164d72333bdb50050ffbd6a33969748c67ba3dad325450470819934d3b11a9d', '[\"*\"]', NULL, NULL, '2023-04-19 09:07:10', '2023-04-19 09:07:10'),
(419, 'App\\Models\\User', 61, 'auth_user', '1c332b9f992310228d6e280bd4a95a5bca5ad22f73e4312bf88c57df4c6f9be0', '[\"*\"]', NULL, NULL, '2023-04-19 12:24:31', '2023-04-19 12:24:31'),
(420, 'App\\Models\\User', 3, 'auth_user', '8a731ace6be918ee86e90d4dbe864a3366b8fccd424a575c7b26ab9005b67d15', '[\"*\"]', NULL, NULL, '2023-04-19 12:31:15', '2023-04-19 12:31:15'),
(421, 'App\\Models\\User', 62, 'auth_user', 'a152e64f32ca52900bb5371dbdbfdbaa350af58b6db1a4f38c3b19c14b4f9bec', '[\"*\"]', NULL, NULL, '2023-04-22 13:48:59', '2023-04-22 13:48:59'),
(422, 'App\\Models\\User', 62, 'auth_user', '21c60c074ffce71f937823f6fe1dcadf54e1c63f77768560742030c86e12e1f9', '[\"*\"]', NULL, NULL, '2023-04-22 13:49:18', '2023-04-22 13:49:18'),
(423, 'App\\Models\\User', 3, 'auth_user', 'badca4d107073443ee8ab32df2c7aef663c1c37abe61e0f202bb727d379c8f88', '[\"*\"]', NULL, NULL, '2023-04-26 02:32:11', '2023-04-26 02:32:11'),
(424, 'App\\Models\\User', 44, 'auth_user', '41aa1358916d435a53275269e9da7fabe0ea2419782540a1c415ec868e6b7271', '[\"*\"]', NULL, NULL, '2023-05-10 19:04:19', '2023-05-10 19:04:19'),
(425, 'App\\Models\\User', 44, 'auth_user', '912c1e8017148104e2a09b900480e2bf6264ab93cf484940cfad510374828db5', '[\"*\"]', NULL, NULL, '2023-05-14 16:59:11', '2023-05-14 16:59:11'),
(426, 'App\\Models\\User', 44, 'auth_user', '63be5e9523ad7c2cee439d24592476403f8e90f62ba33371b3506cd2073058ae', '[\"*\"]', NULL, NULL, '2023-05-30 05:06:02', '2023-05-30 05:06:02'),
(427, 'App\\Models\\User', 44, 'auth_user', '9d5fdd1f85024820d2a7b0fc26f95f031767375290c9daedc496175635c0bde6', '[\"*\"]', NULL, NULL, '2023-06-03 21:39:22', '2023-06-03 21:39:22'),
(428, 'App\\Models\\User', 65, 'auth_user', 'fde066e7fe87756f32f239ddc3284adbe342b5cd141702ca519f39aa54f611b6', '[\"*\"]', NULL, NULL, '2023-06-06 08:58:03', '2023-06-06 08:58:03'),
(429, 'App\\Models\\User', 65, 'auth_user', 'c585642e7cfb080e1ddfcf37e133fffcb6ade1852ef403caf00cf484e77beea4', '[\"*\"]', NULL, NULL, '2023-06-06 09:30:15', '2023-06-06 09:30:15'),
(430, 'App\\Models\\User', 68, 'auth_user', '2063a398ea748751ab66ca6562ceaa2d52f8c93c2b2f560854e5cfbc9f9f13d6', '[\"*\"]', NULL, NULL, '2023-06-13 12:44:27', '2023-06-13 12:44:27'),
(431, 'App\\Models\\User', 68, 'auth_user', '218626089d94cad1969b0b0b05409e7f7bff1ae3351f3dc4634fdc7bbdd2f57c', '[\"*\"]', NULL, NULL, '2023-06-14 06:02:57', '2023-06-14 06:02:57'),
(432, 'App\\Models\\User', 68, 'auth_user', '526d09703b2ab45becc0c634e1be5268a3a1d2244e65b23308294db4868e7bb0', '[\"*\"]', NULL, NULL, '2023-06-14 06:18:30', '2023-06-14 06:18:30'),
(433, 'App\\Models\\User', 68, 'auth_user', 'aecc408901c8c319a2a4b5ec613a482f94521a8c6208f7cbc15523dda5900c53', '[\"*\"]', NULL, NULL, '2023-06-14 06:19:30', '2023-06-14 06:19:30'),
(434, 'App\\Models\\User', 68, 'auth_user', '31b1005274303d881d190c7d647a4ee403ce298d57c09fdca0530b5df67f9a83', '[\"*\"]', NULL, NULL, '2023-06-14 06:48:17', '2023-06-14 06:48:17'),
(435, 'App\\Models\\User', 68, 'auth_user', '76d2144f6b50829456bf02d9accce7b69db6496e26289544a8909749014fa42e', '[\"*\"]', NULL, NULL, '2023-06-14 06:54:37', '2023-06-14 06:54:37'),
(436, 'App\\Models\\User', 68, 'auth_user', '908f9aaecbe5b0bf6949470b5de10ce0bff99ffd0fa316b09cfd853f11056176', '[\"*\"]', NULL, NULL, '2023-06-14 07:44:28', '2023-06-14 07:44:28'),
(437, 'App\\Models\\User', 68, 'eyalocarv2', '714da909b5f277efc863f84d119eb4a5cbbea2307101931be00cf892a26b0d1d', '[\"*\"]', NULL, NULL, '2023-06-14 08:55:23', '2023-06-14 08:55:23'),
(438, 'App\\Models\\User', 68, 'eyalocarv2', 'd450c5913270940ad9ab0059d9cccac4fa4a44cf4d8285469165370ed11be5cb', '[\"*\"]', NULL, NULL, '2023-06-14 08:57:41', '2023-06-14 08:57:41'),
(439, 'App\\Models\\User', 68, 'eyalocarv2', '6bccecd132e1f48cf882e053e4711f84325d6b3de1331c2f2f580437b6e50004', '[\"*\"]', NULL, NULL, '2023-06-14 14:06:46', '2023-06-14 14:06:46'),
(440, 'App\\Models\\User', 68, 'eyalocarv2', '226cf12ec0a0cd57cefb37095ed3bc673b8fb32d205fdd7e302f95ce232e3313', '[\"*\"]', NULL, NULL, '2023-06-14 14:07:56', '2023-06-14 14:07:56'),
(441, 'App\\Models\\User', 68, 'eyalocarv2', '6e53de7c58f01e9a5d6be503082333ad29b1c7f8aa87aaa4e67ee5234534215a', '[\"*\"]', NULL, NULL, '2023-06-14 14:18:46', '2023-06-14 14:18:46'),
(442, 'App\\Models\\User', 68, 'eyalocarv2', '7ac0879f32a780a2a752f20b23a4b3fe6fcfbe2c8a0d14d0b2bb27027f8ec010', '[\"*\"]', NULL, NULL, '2023-06-14 14:29:22', '2023-06-14 14:29:22'),
(443, 'App\\Models\\User', 68, 'eyalocarv2', '103f524aad1ae8cc65fba9d81293d40604a886ab1f02af0e1c183ee1cbe9eae5', '[\"*\"]', NULL, NULL, '2023-06-14 14:41:38', '2023-06-14 14:41:38'),
(444, 'App\\Models\\User', 68, 'eyalocarv2', '620353206c9eedcc7e68b817449df55c8fc7279660811a329760edfee5e163e7', '[\"*\"]', NULL, NULL, '2023-06-14 15:08:21', '2023-06-14 15:08:21'),
(445, 'App\\Models\\User', 68, 'eyalocarv2', '5170beaffe4aef8d08e312149594af77fa14a2bd73dbe6f8213b0d7f9331280d', '[\"*\"]', NULL, NULL, '2023-06-14 15:17:06', '2023-06-14 15:17:06'),
(446, 'App\\Models\\User', 68, 'eyalocarv2', '8dfe7d59dad5cef213f8a38dba12cbe723536756b52b134e54cdba0775de7b63', '[\"*\"]', NULL, NULL, '2023-06-14 15:22:19', '2023-06-14 15:22:19'),
(447, 'App\\Models\\User', 68, 'eyalocarv2', 'eae778ce3b395ccfa91a2c73c1176d7accd0c0d984ed4fbdcc42af05eed9be68', '[\"*\"]', NULL, NULL, '2023-06-14 16:02:02', '2023-06-14 16:02:02'),
(448, 'App\\Models\\User', 68, 'eyalocarv2', 'bcb99375c3d6471c1f816814edf5ea5d1abea136d7aaedcf680c8d974dbf7e94', '[\"*\"]', NULL, NULL, '2023-06-14 16:11:05', '2023-06-14 16:11:05'),
(449, 'App\\Models\\User', 68, 'eyalocarv2', '6a0592ae9521b5998112b290a94da0e6cb73a0c7aea8aa5cf907afd7e6b133de', '[\"*\"]', NULL, NULL, '2023-06-14 16:14:39', '2023-06-14 16:14:39'),
(450, 'App\\Models\\User', 68, 'eyalocarv2', '403b35aea0e4de3f10a994a8bf8857b56970b1dee898aed194e09063e39ab8a8', '[\"*\"]', NULL, NULL, '2023-06-14 16:20:40', '2023-06-14 16:20:40'),
(451, 'App\\Models\\User', 68, 'eyalocarv2', 'aff33e5e4539032e04afdd3de4b151b17614822434f3837260bd1b42d0a56658', '[\"*\"]', NULL, NULL, '2023-06-14 16:30:44', '2023-06-14 16:30:44'),
(452, 'App\\Models\\User', 68, 'eyalocarv2', '309813f81bfd93010379ac9cfb9e8aa7156f591b7a339fbf80264ddd1a5dd5f7', '[\"*\"]', NULL, NULL, '2023-06-14 16:37:49', '2023-06-14 16:37:49'),
(453, 'App\\Models\\User', 68, 'eyalocarv2', 'cea99bcdff647212bdccedac839cf27ce8c2c5cdcc006189ea05b77524bf4b6b', '[\"*\"]', NULL, NULL, '2023-06-14 17:50:23', '2023-06-14 17:50:23'),
(454, 'App\\Models\\User', 68, 'eyalocarv2', 'd2b04ad68b69526ab24b20be9f4a6496d42d242b6f498424985681437c58b659', '[\"*\"]', NULL, NULL, '2023-06-14 17:56:40', '2023-06-14 17:56:40'),
(455, 'App\\Models\\User', 68, 'eyalocarv2', '264d9ba68e429dd6b7e0c493c7f1aa2a72e1e156c060db49483a974b0f0a4cd1', '[\"*\"]', NULL, NULL, '2023-06-14 18:01:48', '2023-06-14 18:01:48'),
(456, 'App\\Models\\User', 68, 'eyalocarv2', 'e8cc128e0751d7c038cda90cc508541a19a278c388b4d3e32a5dfe358506f0a0', '[\"*\"]', NULL, NULL, '2023-06-15 12:50:58', '2023-06-15 12:50:58'),
(457, 'App\\Models\\User', 68, 'eyalocarv2', 'b45dd17eac9045c8597bddd0d14d843174665f7f79ee76c9f1e9634bf6b1a854', '[\"*\"]', NULL, NULL, '2023-06-15 13:45:26', '2023-06-15 13:45:26'),
(458, 'App\\Models\\User', 12, 'auth_user', '647a468e509ec6b8e8b93dc3311c71362b6a61b7df315eee7b6a76549e574feb', '[\"*\"]', NULL, NULL, '2023-06-16 13:53:20', '2023-06-16 13:53:20'),
(459, 'App\\Models\\User', 12, 'auth_user', 'c166b8d5c83dd6dca3276d86897458d8c3d669cc8e3f37cee8d4906265e4539a', '[\"*\"]', NULL, NULL, '2023-06-16 13:53:34', '2023-06-16 13:53:34'),
(460, 'App\\Models\\User', 3, 'auth_user', 'e528bf5e420129ff633749c0602fe77ed90974d1baaf906d026583fe2c896c66', '[\"*\"]', NULL, NULL, '2023-06-16 14:47:27', '2023-06-16 14:47:27'),
(461, 'App\\Models\\User', 3, 'auth_user', '0d4df641d7ca9ce9db2efbf71de25416df5abedea1f03371fe91325f10ae42d6', '[\"*\"]', NULL, NULL, '2023-06-16 15:18:21', '2023-06-16 15:18:21'),
(462, 'App\\Models\\User', 44, 'auth_user', 'e65883bad6f3cb001d7b8e53626b73cf60ecfae0fa4f3c8a12a5459c08491f2b', '[\"*\"]', NULL, NULL, '2023-06-19 20:39:09', '2023-06-19 20:39:09'),
(463, 'App\\Models\\User', 68, 'eyalocarv2', 'a01a21c4d147c42e3d2f5a03ce8baedbfbbdfe78a376f288b4a266f3250c2a5d', '[\"*\"]', NULL, NULL, '2023-06-21 22:16:55', '2023-06-21 22:16:55'),
(464, 'App\\Models\\User', 68, 'eyalocarv2', '0591090e2c451cc477a7f403e7b6ec7d41dc74d67cfddedc4bd7ec4f6fa4660a', '[\"*\"]', NULL, NULL, '2023-06-22 03:00:59', '2023-06-22 03:00:59'),
(465, 'App\\Models\\User', 68, 'eyalocarv2', 'a59d1cbce5f70dcb2b4be386ca05cb94c88cba7ffd428a880d1305f5ccddc41b', '[\"*\"]', NULL, NULL, '2023-06-22 03:12:59', '2023-06-22 03:12:59'),
(466, 'App\\Models\\User', 68, 'eyalocarv2', '4663a10b20ee9b55d16915579bb892fbb16834dc41b819af519ee8237fe7cf6a', '[\"*\"]', NULL, NULL, '2023-06-22 03:26:19', '2023-06-22 03:26:19'),
(467, 'App\\Models\\User', 68, 'eyalocarv2', '672342a8a8d020878e2971dc3b09a889c2d740d595a89fc9d3e074be3c1714aa', '[\"*\"]', NULL, NULL, '2023-06-22 03:44:57', '2023-06-22 03:44:57'),
(468, 'App\\Models\\User', 68, 'eyalocarv2', '34a3e804aab7d407bea083f5d92e4a2d3ed509364e7bfcd2444881078fd30485', '[\"*\"]', NULL, NULL, '2023-06-22 04:25:39', '2023-06-22 04:25:39'),
(469, 'App\\Models\\User', 68, 'eyalocarv2', '075acd234806d257bf366fdd40b9de78bbf0d500ad9a6c6e40e87c1d25429e48', '[\"*\"]', NULL, NULL, '2023-06-22 04:33:47', '2023-06-22 04:33:47'),
(470, 'App\\Models\\User', 68, 'eyalocarv2', '491641346d9a1e4ec3720852723e3e496c663c9cfa86b6b2faa68af7b0e9b7b2', '[\"*\"]', NULL, NULL, '2023-06-22 04:37:57', '2023-06-22 04:37:57'),
(471, 'App\\Models\\User', 68, 'eyalocarv2', '3a9be1523e5c8962bc5bbcfacf050851ae29eac89d59a224292fb0cc94ab5a20', '[\"*\"]', NULL, NULL, '2023-06-22 04:39:03', '2023-06-22 04:39:03'),
(472, 'App\\Models\\User', 68, 'eyalocarv2', '51605cddae85440a54f4251351ce3ef1317a36be1686ce964579008ee7c54b76', '[\"*\"]', NULL, NULL, '2023-06-22 04:40:26', '2023-06-22 04:40:26'),
(473, 'App\\Models\\User', 68, 'eyalocarv2', '23a8d06011090df3337b30d20242605729e8d39a7a9aec54f4697d35e37848f3', '[\"*\"]', NULL, NULL, '2023-06-22 05:35:16', '2023-06-22 05:35:16'),
(474, 'App\\Models\\User', 68, 'eyalocarv2', 'abe6d35be5c49113b2a230c93ab834c5bc57f02b986e4fc1d060f7dc0ea89d57', '[\"*\"]', NULL, NULL, '2023-06-22 06:12:51', '2023-06-22 06:12:51'),
(475, 'App\\Models\\User', 68, 'eyalocarv2', 'ec159d330fbbfaf6a221513425750427913b797273d50dfc972461670fd6014e', '[\"*\"]', NULL, NULL, '2023-06-22 06:21:48', '2023-06-22 06:21:48'),
(476, 'App\\Models\\User', 68, 'eyalocarv2', '8b1994c01381bc1efd90333efec514f6bfc5cd35476c249da6aa4a5233f87f64', '[\"*\"]', NULL, NULL, '2023-06-22 06:28:38', '2023-06-22 06:28:38'),
(477, 'App\\Models\\User', 68, 'eyalocarv2', '34e69ea7e6cc12b6acbac13380575c274a8bc91cb0b8dfa8a850ac2a316f2039', '[\"*\"]', NULL, NULL, '2023-06-22 06:30:02', '2023-06-22 06:30:02'),
(478, 'App\\Models\\User', 68, 'eyalocarv2', '81ede844b90e565b93fb05319b97e9272660e74e167035025b172fc366e6dd7c', '[\"*\"]', NULL, NULL, '2023-06-22 06:31:08', '2023-06-22 06:31:08'),
(479, 'App\\Models\\User', 68, 'eyalocarv2', '0b62487715619a139160019ced9d1fce63e2bfce5b994cbeb71cb8d341b058cb', '[\"*\"]', NULL, NULL, '2023-06-22 06:43:10', '2023-06-22 06:43:10'),
(480, 'App\\Models\\User', 68, 'eyalocarv2', '62a917da4e16968fd8278257911e1f452d5e79a0ae4a70f3b6e3e8509218f676', '[\"*\"]', NULL, NULL, '2023-06-22 06:53:48', '2023-06-22 06:53:48'),
(481, 'App\\Models\\User', 68, 'eyalocarv2', '40010d8e0398f3ee39a61b93cf78b4da1170bfc97367d006cd4a08f381bdfa94', '[\"*\"]', NULL, NULL, '2023-06-22 06:58:36', '2023-06-22 06:58:36'),
(482, 'App\\Models\\User', 68, 'eyalocarv2', '54f17b3714c51bd0e6a28ae5b14e33c47a83b4321310cfce4f803b7a7db2294c', '[\"*\"]', NULL, NULL, '2023-06-22 07:02:09', '2023-06-22 07:02:09'),
(483, 'App\\Models\\User', 68, 'eyalocarv2', '71071dd605421667dd5933e947c755c4534b6325a96f688289d24255f267f1d3', '[\"*\"]', NULL, NULL, '2023-06-22 08:02:38', '2023-06-22 08:02:38'),
(484, 'App\\Models\\User', 68, 'eyalocarv2', 'bb4b7c45f5f7356cb1ec1ae7e18cd876babcb84638282848c994d122a5bc5d68', '[\"*\"]', NULL, NULL, '2023-06-22 11:25:32', '2023-06-22 11:25:32'),
(485, 'App\\Models\\User', 68, 'eyalocarv2', '01ba91bdbf339e43d6a809bcbaadd7d7c0793ede2286a08d55909f943ca5452a', '[\"*\"]', NULL, NULL, '2023-06-22 14:50:31', '2023-06-22 14:50:31'),
(486, 'App\\Models\\User', 68, 'eyalocarv2', '335c1b8d27d4b8a592c7a9577dd62df2e388b4fd811edf0ba70d342fb2307732', '[\"*\"]', NULL, NULL, '2023-06-23 06:05:04', '2023-06-23 06:05:04'),
(487, 'App\\Models\\User', 68, 'eyalocarv2', '6dffb87408809b0139eaa05e95afd250fe696fa5313482229d7a52f864c57202', '[\"*\"]', NULL, NULL, '2023-06-23 09:27:34', '2023-06-23 09:27:34'),
(488, 'App\\Models\\User', 68, 'eyalocarv2', '13e4106b2e49b15b6b009b800d61529584c9f2909f30ce187cfdbd4ba79f5cb7', '[\"*\"]', NULL, NULL, '2023-06-23 09:48:44', '2023-06-23 09:48:44'),
(489, 'App\\Models\\User', 68, 'eyalocarv2', 'b9de0511692a85686c18f3202ed1a531f68351414ad818dfb385b04223c84e38', '[\"*\"]', NULL, NULL, '2023-06-23 09:57:21', '2023-06-23 09:57:21'),
(490, 'App\\Models\\User', 68, 'eyalocarv2', 'afc1805658073be9131d2dc4e6b5fc1562878049b924b3bfd1c5fee1903f5f00', '[\"*\"]', NULL, NULL, '2023-06-24 07:20:02', '2023-06-24 07:20:02'),
(491, 'App\\Models\\User', 68, 'eyalocarv2', 'a504bfcb2c896e63f8d782b59a86b478879a3d81361706b02d78e25aa0754228', '[\"*\"]', NULL, NULL, '2023-06-24 07:22:17', '2023-06-24 07:22:17'),
(492, 'App\\Models\\User', 68, 'eyalocarv2', '86163cafc852f845fb728f5e526d2a6fa40d9b5bc7b57c377ca8bfd5562c01cc', '[\"*\"]', NULL, NULL, '2023-06-24 08:47:04', '2023-06-24 08:47:04'),
(493, 'App\\Models\\User', 68, 'eyalocarv2', '528adb73ab8fdeebe4f82016bf41b782bf463cc3fef2895149bd5b7d7dbb9868', '[\"*\"]', NULL, NULL, '2023-06-24 11:09:21', '2023-06-24 11:09:21'),
(494, 'App\\Models\\User', 68, 'eyalocarv2', 'd535028f5276cf40dce59adf2a9761b5f0605d05b7185f94568466fd6598f47f', '[\"*\"]', NULL, NULL, '2023-06-24 17:11:44', '2023-06-24 17:11:44'),
(495, 'App\\Models\\User', 74, 'eyalocarv2', '7a8f561d3409e49b8236cdef4d8f9037c3261b723f1fa22343025da630b1638c', '[\"*\"]', NULL, NULL, '2023-07-26 11:36:40', '2023-07-26 11:36:40'),
(496, 'App\\Models\\User', 74, 'eyalocarv2', 'cdcdc2a1c0fa6833ab27c89126c9dbc1f84c8249e742422696146c7c2431a93d', '[\"*\"]', NULL, NULL, '2023-07-26 11:36:56', '2023-07-26 11:36:56'),
(497, 'App\\Models\\User', 74, 'eyalocarv2', 'afc01caeb4fe0db60d91af325e16a5d8a0157d82648bcad110f8022f19d6bcba', '[\"*\"]', NULL, NULL, '2023-07-26 20:20:17', '2023-07-26 20:20:17'),
(498, 'App\\Models\\User', 74, 'eyalocarv2', '6ad61bb780b99cdf2889b82e4cfd1643b038477c43f8c84ccd6eecfe87249461', '[\"*\"]', NULL, NULL, '2023-07-27 13:08:01', '2023-07-27 13:08:01'),
(499, 'App\\Models\\User', 74, 'eyalocarv2', '996901d54550191f1cd94b45458a72d5acb1eda6650981d6624a439c0b34db28', '[\"*\"]', NULL, NULL, '2023-07-27 13:19:44', '2023-07-27 13:19:44'),
(500, 'App\\Models\\User', 74, 'eyalocarv2', '27c35317cb792c7fd9a7be674f8787898285f167684a99f631401bed91110c48', '[\"*\"]', NULL, NULL, '2023-07-28 07:09:47', '2023-07-28 07:09:47'),
(501, 'App\\Models\\User', 74, 'eyalocarv2', '3affb1eaa3fe3e2a958e7f290fe02f2856c93ef2cb26e725aaf8d5a9cd63f240', '[\"*\"]', NULL, NULL, '2023-07-28 07:42:34', '2023-07-28 07:42:34'),
(502, 'App\\Models\\User', 74, 'eyalocarv2', 'a8884f6cfe6c6925b571b8a7672e6222180a534d882cb3e8aae7897ab3d6c0e0', '[\"*\"]', NULL, NULL, '2023-07-28 18:41:38', '2023-07-28 18:41:38'),
(503, 'App\\Models\\User', 75, 'eyalocarv2', '03a4a3a99d71566bdf7ad374c70f237e1432d2c630d1bb1c2aefaadabf88ef46', '[\"*\"]', NULL, NULL, '2023-07-29 19:54:36', '2023-07-29 19:54:36'),
(504, 'App\\Models\\User', 75, 'eyalocarv2', '043bcb7cbb28e6f9ccdb3c6e24b8908a266a10d8c49c5b4057ccef2098ac405b', '[\"*\"]', NULL, NULL, '2023-07-29 19:54:39', '2023-07-29 19:54:39'),
(505, 'App\\Models\\User', 75, 'eyalocarv2', '7632c9e2e6cfee843182394b8a1eeabddccdabc8fcfa58fbb9d799316d071e68', '[\"*\"]', NULL, NULL, '2023-07-29 19:56:15', '2023-07-29 19:56:15'),
(506, 'App\\Models\\User', 75, 'eyalocarv2', '13f91344eba0b9f527ae3770a7e87f7aa54447f3ef04eb506785533c7e32b176', '[\"*\"]', NULL, NULL, '2023-07-29 19:58:52', '2023-07-29 19:58:52'),
(507, 'App\\Models\\User', 78, 'eyalocarv2', '366f6c1cf5b7f62810d50f8bf5748c4dad68ced929a60e47766ac238ca7afc99', '[\"*\"]', NULL, NULL, '2023-08-07 12:38:34', '2023-08-07 12:38:34'),
(508, 'App\\Models\\User', 78, 'eyalocarv2', '669cd32ed837ae802a894677dab0ad380739b51618780101e60105409dd24813', '[\"*\"]', NULL, NULL, '2023-08-07 12:38:54', '2023-08-07 12:38:54'),
(509, 'App\\Models\\User', 78, 'eyalocarv2', '6b4f2385eacdf19d56f1e84c0565185fee1b8a99327269713a3ec2b3225c40f0', '[\"*\"]', NULL, NULL, '2023-08-07 13:28:38', '2023-08-07 13:28:38'),
(510, 'App\\Models\\User', 78, 'eyalocarv2', '5e652d23242d84b1ab17e7793004391f814ece7f82dee6391d91305f5d5953e5', '[\"*\"]', NULL, NULL, '2023-08-07 14:21:50', '2023-08-07 14:21:50'),
(511, 'App\\Models\\User', 78, 'eyalocarv2', 'd11a02063f107e6bd477f9799220bcfa16193df807d78948fdf70df19c5d80f6', '[\"*\"]', NULL, NULL, '2023-08-07 14:24:09', '2023-08-07 14:24:09'),
(512, 'App\\Models\\User', 78, 'eyalocarv2', 'abde207ff0689b02e33dcefb978930e89a3214e5d1fd03a4a399fe00be8d8fc3', '[\"*\"]', NULL, NULL, '2023-08-07 14:43:10', '2023-08-07 14:43:10'),
(513, 'App\\Models\\User', 78, 'eyalocarv2', 'a16413f59bb69c808961b3eebc49d19abb7dd3fbd332a50ebf42077276e1bbc2', '[\"*\"]', NULL, NULL, '2023-08-07 14:45:09', '2023-08-07 14:45:09'),
(514, 'App\\Models\\User', 78, 'eyalocarv2', 'edb027713d55fc43471b35b816b1c9541742b8965adcb3c5173252219986ad1f', '[\"*\"]', NULL, NULL, '2023-08-07 14:57:20', '2023-08-07 14:57:20'),
(515, 'App\\Models\\User', 78, 'eyalocarv2', 'aad3ef6e73cc97499f5827653debd7c4209e475ec85bc5ec21f295cc69ba9f05', '[\"*\"]', NULL, NULL, '2023-08-07 15:08:13', '2023-08-07 15:08:13'),
(516, 'App\\Models\\User', 78, 'eyalocarv2', '7cc31f864bff0db8633f108a2d3076eb09e55cde3a31c4188bf17d977b762767', '[\"*\"]', NULL, NULL, '2023-08-07 15:35:48', '2023-08-07 15:35:48'),
(517, 'App\\Models\\User', 78, 'eyalocarv2', '14f913b70419d5a83bb0f064d17ab93515a0921e6faec4e9fb89fe12721ea3f9', '[\"*\"]', NULL, NULL, '2023-08-07 15:44:40', '2023-08-07 15:44:40'),
(518, 'App\\Models\\User', 78, 'eyalocarv2', '98bde01501079739af5163a05425b330d26b6ad30a23eb2e5092b55a42bc2c39', '[\"*\"]', NULL, NULL, '2023-08-07 20:06:38', '2023-08-07 20:06:38'),
(519, 'App\\Models\\User', 78, 'eyalocarv2', '08dc7a8403e3649930ec5fc858b262d62f7b3aff3002936c04c3c41a75f41991', '[\"*\"]', NULL, NULL, '2023-08-07 20:35:13', '2023-08-07 20:35:13'),
(520, 'App\\Models\\User', 78, 'eyalocarv2', '28a4bb7e0b0f24ee2ef3052c0b86437cdefb2c28e2cbc2cb2ab4d231e71467e9', '[\"*\"]', NULL, NULL, '2023-08-08 03:46:03', '2023-08-08 03:46:03'),
(521, 'App\\Models\\User', 78, 'eyalocarv2', '48dda7c491d07af32c5d1c70da5b1c2715fd9a79ecd44abde48223b67f0a6645', '[\"*\"]', NULL, NULL, '2023-08-08 04:06:30', '2023-08-08 04:06:30'),
(522, 'App\\Models\\User', 78, 'eyalocarv2', 'd73e0cf0fef7a480e5463c61d6cb8ddf7e0826028bc9a94381d41fb3ce318d18', '[\"*\"]', NULL, NULL, '2023-08-08 04:40:56', '2023-08-08 04:40:56'),
(523, 'App\\Models\\User', 78, 'eyalocarv2', 'dbb5abfa11aab5bc6ce5b209320195d2848286d965cecaa38d4a3e87389231b3', '[\"*\"]', NULL, NULL, '2023-08-08 04:42:40', '2023-08-08 04:42:40'),
(524, 'App\\Models\\User', 78, 'eyalocarv2', 'd6fa68c9ecfd04926c9ea16ffca34607a6fd4dd431f1db9c9b80a039741b638b', '[\"*\"]', NULL, NULL, '2023-08-08 04:44:04', '2023-08-08 04:44:04'),
(525, 'App\\Models\\User', 78, 'eyalocarv2', 'cf2fccfece8def3f2de414f251ccf9bebfc292ea2d3977cea29d6ed6a811456c', '[\"*\"]', NULL, NULL, '2023-08-08 06:01:52', '2023-08-08 06:01:52'),
(526, 'App\\Models\\User', 78, 'eyalocarv2', '9959d22f9efae6c50e8cc836eee2a36d1cf73df914ff3e511a7443318f0389e6', '[\"*\"]', NULL, NULL, '2023-08-08 06:06:45', '2023-08-08 06:06:45'),
(527, 'App\\Models\\User', 78, 'eyalocarv2', 'ff697de7c18d63b6750e56f0156e762fcba861d0d3afe5b2439519e76d43aa91', '[\"*\"]', NULL, NULL, '2023-08-08 06:12:36', '2023-08-08 06:12:36'),
(528, 'App\\Models\\User', 65, 'eyalocarv2', 'a0565c1d1840ee7ab9ca98d945bbcf7e872fa57cb9c91d6e5906b9979a76d775', '[\"*\"]', NULL, NULL, '2023-08-08 06:39:23', '2023-08-08 06:39:23'),
(529, 'App\\Models\\User', 65, 'auth_user', '5385434267bf0f39e2acb51fd7fbe77a7da38e61a2bb610ed6519b29770eaf81', '[\"*\"]', NULL, NULL, '2023-08-08 06:44:27', '2023-08-08 06:44:27'),
(530, 'App\\Models\\User', 65, 'auth_user', '6248d0a562292d83ae76f1fdcdc4ac5373724b6926faa5966d35a3ef7252c92a', '[\"*\"]', NULL, NULL, '2023-08-08 06:47:32', '2023-08-08 06:47:32'),
(531, 'App\\Models\\User', 65, 'eyalocarv2', '97dfdbf6700dda05b8159479b31d4e4856ca9359d608bb53236822c2f89a505e', '[\"*\"]', NULL, NULL, '2023-08-08 07:04:43', '2023-08-08 07:04:43'),
(532, 'App\\Models\\User', 65, 'eyalocarv2', '5e9e5908a2d1c83f8654fa33ff4d80648e3aeb7984dbd93b2d3983e239a413e5', '[\"*\"]', NULL, NULL, '2023-08-08 07:19:06', '2023-08-08 07:19:06'),
(533, 'App\\Models\\User', 65, 'eyalocarv2', '5f97d59414bfcf5f2c133dc373585759296d82f8e97c52e328f3c26b9c8fe1a0', '[\"*\"]', NULL, NULL, '2023-08-08 07:21:55', '2023-08-08 07:21:55'),
(534, 'App\\Models\\User', 65, 'eyalocarv2', '0ee102ed1d4d6f29a354453ca0f6a82c878080785a126190f2f14a9a3ce2a0d4', '[\"*\"]', NULL, NULL, '2023-08-08 07:22:57', '2023-08-08 07:22:57'),
(535, 'App\\Models\\User', 65, 'eyalocarv2', '0455bac992436f6eb17b6459f9b80364f433166144c8c2f1734291e690913142', '[\"*\"]', NULL, NULL, '2023-08-08 07:24:49', '2023-08-08 07:24:49'),
(536, 'App\\Models\\User', 65, 'eyalocarv2', '3a7683acc5e956e8c51ab4352b64162c5f2e6b2729a2ae03efdeb2e326dfda73', '[\"*\"]', NULL, NULL, '2023-08-08 08:19:47', '2023-08-08 08:19:47'),
(537, 'App\\Models\\User', 65, 'eyalocarv2', '656b782ca7853cf52f02abbd974534a529f3e3903a43c5a31ba92d7930210fa1', '[\"*\"]', NULL, NULL, '2023-08-08 08:35:16', '2023-08-08 08:35:16'),
(538, 'App\\Models\\User', 65, 'eyalocarv2', 'e75dd54a6f6ca021b27634da1258752e43271c4512ba0f2d301dfdec0ffdb725', '[\"*\"]', NULL, NULL, '2023-08-08 08:54:27', '2023-08-08 08:54:27'),
(539, 'App\\Models\\User', 78, 'eyalocarv2', 'c2512ae2c286ef3094696425212cf029df18702d9b16c7a9456da3d98e8d8c0e', '[\"*\"]', NULL, NULL, '2023-08-08 08:56:35', '2023-08-08 08:56:35'),
(540, 'App\\Models\\User', 65, 'eyalocarv2', '586a08ece61974f96a403180e2af633b452e48624918ac40edb7a6941f8900b3', '[\"*\"]', NULL, NULL, '2023-08-08 09:00:22', '2023-08-08 09:00:22'),
(541, 'App\\Models\\User', 65, 'eyalocarv2', '5934cadd11f2e52b3a4c2428987ede992ad9a35283b06dded1593d8704bd29c0', '[\"*\"]', NULL, NULL, '2023-08-08 09:07:12', '2023-08-08 09:07:12'),
(542, 'App\\Models\\User', 65, 'eyalocarv2', 'ff4c7244e0e9ff1151c046d9d2ce7e7fba570bf3d4c5595d71093f22a2cf3462', '[\"*\"]', NULL, NULL, '2023-08-08 09:14:15', '2023-08-08 09:14:15'),
(543, 'App\\Models\\User', 65, 'eyalocarv2', '50450583a6ed28341d9342b48f2396ad3e111cbd42dffdf406b45a6a63ed1937', '[\"*\"]', NULL, NULL, '2023-08-08 11:04:45', '2023-08-08 11:04:45'),
(544, 'App\\Models\\User', 65, 'eyalocarv2', '8072915e2240a5eda98708eadef6031fd95c00e88fa7bebb6506b31d4bf1e71b', '[\"*\"]', NULL, NULL, '2023-08-08 11:21:16', '2023-08-08 11:21:16'),
(545, 'App\\Models\\User', 65, 'eyalocarv2', '43e485db76030b95fe986713964a6f4c399e760fcdd8a022b9d635e3e165821e', '[\"*\"]', '2023-08-08 11:26:13', NULL, '2023-08-08 11:25:05', '2023-08-08 11:26:13'),
(546, 'App\\Models\\User', 65, 'auth_user', '90b9d94d028b3cd5d032840a8a094d1f37abaa90b8f0369bf2a20daa1649ee24', '[\"*\"]', NULL, NULL, '2023-08-08 11:31:03', '2023-08-08 11:31:03'),
(547, 'App\\Models\\User', 65, 'auth_user', '73b518d5ca51e7d642b33c6b6cb507d00b861c9f82d62b8bb10c7125ad54628b', '[\"*\"]', NULL, NULL, '2023-08-08 11:31:08', '2023-08-08 11:31:08'),
(548, 'App\\Models\\User', 65, 'eyalocarv2', 'f8563016c56c2f7b46a6ba0502ba7af3bd9c18a34e9a152f101b41fe2eb736e5', '[\"*\"]', NULL, NULL, '2023-08-08 12:17:31', '2023-08-08 12:17:31'),
(549, 'App\\Models\\User', 75, 'eyalocarv2', '4a9b6ff8d7b05799bf90e86093c022d6a6080190f2a11aed19ff7309e22d8970', '[\"*\"]', '2023-08-27 07:47:32', NULL, '2023-08-08 12:18:19', '2023-08-27 07:47:32'),
(550, 'App\\Models\\User', 65, 'eyalocarv2', '940aa8cd46937a07d76572a06bd9ab0bc8bdc3d089e186c5793052fa537f0c1c', '[\"*\"]', NULL, NULL, '2023-08-08 12:33:05', '2023-08-08 12:33:05'),
(551, 'App\\Models\\User', 65, 'eyalocarv2', 'ec7929b754427aea3dffd874189b361e9a5276a93bd8185f042688b96b1a7ec3', '[\"*\"]', NULL, NULL, '2023-08-08 12:36:42', '2023-08-08 12:36:42'),
(552, 'App\\Models\\User', 65, 'eyalocarv2', '6cacfbd67f30cdc16e079f7b14f1c89b3dbdc5df58daad7517f866039840011b', '[\"*\"]', NULL, NULL, '2023-08-08 12:39:37', '2023-08-08 12:39:37'),
(553, 'App\\Models\\User', 65, 'eyalocarv2', '95a33986f0c78befe77b77cd2efb15192b375e74239d1ebc1d9a5281d68165f5', '[\"*\"]', '2023-08-08 12:47:28', NULL, '2023-08-08 12:43:01', '2023-08-08 12:47:28');
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(554, 'App\\Models\\User', 65, 'eyalocarv2', 'c2df710ccbe8fdc90d78fe5e9d4b71e4ece401f20e87e56933bac502750a422d', '[\"*\"]', NULL, NULL, '2023-08-08 12:55:52', '2023-08-08 12:55:52'),
(555, 'App\\Models\\User', 65, 'eyalocarv2', 'b8dc5d2d286fbd25ceeb0e3e538b8651ceb0a4e698fdd928fd9a3871cd32b340', '[\"*\"]', NULL, NULL, '2023-08-08 13:10:10', '2023-08-08 13:10:10'),
(556, 'App\\Models\\User', 65, 'auth_user', '6241af19749aeaf8560f9813eff1e2b03f8d299e361ce5be357b24b92ad16397', '[\"*\"]', NULL, NULL, '2023-08-08 13:22:11', '2023-08-08 13:22:11'),
(557, 'App\\Models\\User', 65, 'eyalocarv2', '0dd90bb01f97cb638eee6db4f45900f39a1394c1f95963245ab418cc3c558706', '[\"*\"]', '2023-08-14 12:39:36', NULL, '2023-08-08 20:48:04', '2023-08-14 12:39:36'),
(558, 'App\\Models\\User', 65, 'auth_user', '2b78a33475b6707ea4116a6da223ebf71b1c2ad71fce232411411ea0933d563f', '[\"*\"]', NULL, NULL, '2023-08-09 03:16:42', '2023-08-09 03:16:42'),
(559, 'App\\Models\\User', 65, 'auth_user', '9b02459b6a3e4a1338622aad74659ded13bd8421e3e5adc5881f7d6bb89206c8', '[\"*\"]', NULL, NULL, '2023-08-09 10:58:04', '2023-08-09 10:58:04'),
(560, 'App\\Models\\User', 65, 'auth_user', '5e523408ac4bd03a722841728b759396333a04b492d5dfc07dc0d11ca733b2be', '[\"*\"]', NULL, NULL, '2023-08-09 15:12:44', '2023-08-09 15:12:44'),
(561, 'App\\Models\\User', 65, 'auth_user', 'f5cd8b89c85f8b4ed3b20a7a5c8dec70fbefcd6dfaff6cb662c5e5c31227db95', '[\"*\"]', NULL, NULL, '2023-08-13 08:01:01', '2023-08-13 08:01:01'),
(562, 'App\\Models\\User', 65, 'auth_user', '133dd8ee9cf6234e11f32580f40f298fe6c87bc82cb6d27b6e493a14a4cdda82', '[\"*\"]', NULL, NULL, '2023-08-13 08:49:38', '2023-08-13 08:49:38'),
(563, 'App\\Models\\User', 75, 'eyalocarv2', '9cb9456acdc95d97e97f34075accc6b39df6d96d431ea618dbfb4d4508bbeab8', '[\"*\"]', NULL, NULL, '2023-08-13 11:23:41', '2023-08-13 11:23:41'),
(564, 'App\\Models\\User', 65, 'auth_user', 'c136766185865ac45343e478405cff7ef8ebf24d304f66f6d8cbe5ca63d51a08', '[\"*\"]', NULL, NULL, '2023-08-14 12:20:19', '2023-08-14 12:20:19'),
(565, 'App\\Models\\User', 65, 'eyalocarv2', '4eb38cb708d9c513a2413d67e95c855ae8585d539b586311a1fc00e2978d678c', '[\"*\"]', '2023-08-14 12:53:45', NULL, '2023-08-14 12:53:07', '2023-08-14 12:53:45'),
(566, 'App\\Models\\User', 65, 'eyalocarv2', '9321fcd7a070df9d6f432eea5d4653551e7a9a8d3bdf4c25a61b2d1e1848dcc7', '[\"*\"]', '2023-08-14 15:06:13', NULL, '2023-08-14 12:55:19', '2023-08-14 15:06:13'),
(567, 'App\\Models\\User', 75, 'eyalocarv2', 'f3d811dc54327b15eec1a1ce7e4f04a41dd1428bb9c2efabe7b757861dc0042a', '[\"*\"]', '2023-08-14 16:02:59', NULL, '2023-08-14 16:01:25', '2023-08-14 16:02:59'),
(568, 'App\\Models\\User', 65, 'eyalocarv2', 'ebd71ea314f4e178d1fca1ce1f768cfb601f3030f7572ecaea3542d1019ad5e9', '[\"*\"]', '2023-08-15 11:54:10', NULL, '2023-08-15 08:33:41', '2023-08-15 11:54:10'),
(569, 'App\\Models\\User', 65, 'auth_user', 'a962765ce3565fae205bc3cf77b34ad7e0db4e031a06526626e4fafc53330cfc', '[\"*\"]', NULL, NULL, '2023-08-15 10:42:17', '2023-08-15 10:42:17'),
(570, 'App\\Models\\User', 75, 'eyalocarv2', '12ac9eef67d3016dba4f145aac43cec7e38e976030e30f625d582f5d26136a53', '[\"*\"]', NULL, NULL, '2023-08-15 12:16:19', '2023-08-15 12:16:19'),
(571, 'App\\Models\\User', 65, 'eyalocarv2', 'e5577a571a4a4cfe46ccee6c0d7cbc2ae7713e049f458f4dea4692f0ce0d413c', '[\"*\"]', NULL, NULL, '2023-08-15 12:25:20', '2023-08-15 12:25:20'),
(572, 'App\\Models\\User', 75, 'eyalocarv2', '56f16d49a45c7eb1a6d5b37b6fe2b1f951437a82a7227cc6e78d9fe5498ba5c8', '[\"*\"]', NULL, NULL, '2023-08-15 12:34:35', '2023-08-15 12:34:35'),
(573, 'App\\Models\\User', 65, 'eyalocarv2', '7f57fd15dd03d4a0386abadb40f250c1a4aee14a0e82cd0bf3bf8cef7a312f6f', '[\"*\"]', '2023-08-16 05:17:52', NULL, '2023-08-16 04:57:11', '2023-08-16 05:17:52'),
(574, 'App\\Models\\User', 65, 'eyalocarv2', '7b2e006c9f2ce783d2a1be0d92ae6d0389f20a333f0e565e5659e721d8967168', '[\"*\"]', NULL, NULL, '2023-08-16 05:24:17', '2023-08-16 05:24:17'),
(575, 'App\\Models\\User', 80, 'eyalocarv2', 'cceede8526b8b5aca40463ddd79bf4f3fe38eaa1a98a22247638704b82befb6a', '[\"*\"]', NULL, NULL, '2023-08-16 09:02:24', '2023-08-16 09:02:24'),
(576, 'App\\Models\\User', 81, 'eyalocarv2', '7e1882f24c22429c40411a89777a461a8ec3df0407664d329f1078a72298b951', '[\"*\"]', NULL, NULL, '2023-08-16 09:04:46', '2023-08-16 09:04:46'),
(577, 'App\\Models\\User', 81, 'eyalocarv2', 'acaf99b768acc04e0998dcb976aca386ecdaf5194ba1cc4c70a74b63df32da15', '[\"*\"]', NULL, NULL, '2023-08-16 09:05:22', '2023-08-16 09:05:22'),
(578, 'App\\Models\\User', 82, 'eyalocarv2', '3b7ae326e0e8aeaa26fbbbe50009be18c11a75c94306316ae7e8adc907a5512c', '[\"*\"]', NULL, NULL, '2023-08-16 14:07:32', '2023-08-16 14:07:32'),
(579, 'App\\Models\\User', 82, 'eyalocarv2', 'aed1c8eed52ce1490bf48eafd94a5640a628559ad13fb6e77aaf7847c7bf92f2', '[\"*\"]', '2023-08-16 14:10:24', NULL, '2023-08-16 14:09:39', '2023-08-16 14:10:24'),
(580, 'App\\Models\\User', 65, 'eyalocarv2', '0213756ddd9f2fbf9dab40d904e7441125947829947ea29f7f60d3961f583a06', '[\"*\"]', NULL, NULL, '2023-08-17 04:05:17', '2023-08-17 04:05:17'),
(581, 'App\\Models\\User', 65, 'eyalocarv2', 'ed40c584e15af69836717669187ba838f707bd0726b568b9a0fb0b51885a77b1', '[\"*\"]', NULL, NULL, '2023-08-17 13:14:21', '2023-08-17 13:14:21'),
(582, 'App\\Models\\User', 65, 'eyalocarv2', '5ce53580f78e68497c0f5d821417235309ead0c3aceb3938368c92d26d1a8428', '[\"*\"]', '2023-08-18 07:47:06', NULL, '2023-08-17 19:20:56', '2023-08-18 07:47:06'),
(583, 'App\\Models\\User', 65, 'eyalocarv2', '1ed8ecb0384d510401c22ff910bd3af9d2e2490fd8ddc721b01fc4c2aeb0e18f', '[\"*\"]', NULL, NULL, '2023-08-18 07:57:16', '2023-08-18 07:57:16'),
(584, 'App\\Models\\User', 65, 'eyalocarv2', 'bb5a83e642833eb5e27244e1df0d87241e785428591f6b64ffd023cffac3dbb9', '[\"*\"]', NULL, NULL, '2023-08-18 08:00:16', '2023-08-18 08:00:16'),
(585, 'App\\Models\\User', 65, 'eyalocarv2', '63bb79457de84394ed2c6c1630b73af8d7d06c66b61cf17e26775934a9b51302', '[\"*\"]', NULL, NULL, '2023-08-18 08:41:23', '2023-08-18 08:41:23'),
(586, 'App\\Models\\User', 65, 'eyalocarv2', 'd5461c3982c84cb9e18afd2d9e7d3df02e821087962841608f3ed4ab1e469080', '[\"*\"]', '2023-08-20 06:13:16', NULL, '2023-08-20 05:56:12', '2023-08-20 06:13:16'),
(587, 'App\\Models\\User', 65, 'eyalocarv2', '420e6205a55fa5edfed5d71df4ff0b2f0c2aa83869f2f54efbc36b7feec79cc2', '[\"*\"]', NULL, NULL, '2023-08-20 06:37:21', '2023-08-20 06:37:21'),
(588, 'App\\Models\\User', 75, 'eyalocarv2', '205d0da8766db74d3d3875e5a2fc8eb7ae01e7d570be657bc4cc2acadadbaa5c', '[\"*\"]', NULL, NULL, '2023-08-20 06:55:25', '2023-08-20 06:55:25'),
(589, 'App\\Models\\User', 75, 'eyalocarv2', 'a66f2f3241dc4e4a9fac9b238db3e1ffbc342fab234e166f0b323c265024100a', '[\"*\"]', '2023-08-20 07:00:06', NULL, '2023-08-20 06:59:55', '2023-08-20 07:00:06'),
(590, 'App\\Models\\User', 75, 'eyalocarv2', 'db240bf286c2b8a1777011c1ee9806f07ab1312f66134d765a763a37d1ae0c9d', '[\"*\"]', NULL, NULL, '2023-08-21 11:24:18', '2023-08-21 11:24:18'),
(591, 'App\\Models\\User', 75, 'eyalocarv2', '517b5a92f15ea3111298768919da3906deceade5494072ae64a1d71a1c9d861c', '[\"*\"]', '2023-08-21 11:52:45', NULL, '2023-08-21 11:51:30', '2023-08-21 11:52:45'),
(592, 'App\\Models\\User', 75, 'eyalocarv2', '78f0fe8939c325a588513ccd798e223605d5b731384e7aa2675d708346ab66f4', '[\"*\"]', '2023-08-21 15:31:24', NULL, '2023-08-21 15:31:15', '2023-08-21 15:31:24'),
(593, 'App\\Models\\User', 83, 'eyalocarv2', 'c9698fff0989276dd2b2d1b5e2708009c089372cbc9e383f05f61afc49a0e0c1', '[\"*\"]', NULL, NULL, '2023-08-22 08:25:13', '2023-08-22 08:25:13'),
(594, 'App\\Models\\User', 83, 'eyalocarv2', '798f376551e224a0f5944b9fef08a067049eb2713c628f9d167cc6de0584b050', '[\"*\"]', NULL, NULL, '2023-08-22 08:26:31', '2023-08-22 08:26:31'),
(595, 'App\\Models\\User', 84, 'eyalocarv2', 'ac50aeeb6cc0ac1332c0a581881ed9f776763e6046b1875d26dd33e04acbfcc9', '[\"*\"]', NULL, NULL, '2023-08-22 14:38:35', '2023-08-22 14:38:35'),
(596, 'App\\Models\\User', 84, 'eyalocarv2', '32fcba6c8448bde9842884f9d9a28f30100282af840bf8d9dde9ceee5a757ad9', '[\"*\"]', '2023-08-22 14:43:42', NULL, '2023-08-22 14:39:03', '2023-08-22 14:43:42'),
(597, 'App\\Models\\User', 65, 'eyalocarv2', 'bf3b7b8c3fe61c4a3c6c313bcf85a24d7a35ce2ffc936cfd480680d79ab5e620', '[\"*\"]', '2023-08-23 18:54:19', NULL, '2023-08-23 18:54:09', '2023-08-23 18:54:19'),
(598, 'App\\Models\\User', 65, 'eyalocarv2', '7f5cc623b2127aab1164903865c9e9d08579dc2ea0b29f829417f83e736ca4e5', '[\"*\"]', NULL, NULL, '2023-08-24 03:44:13', '2023-08-24 03:44:13'),
(599, 'App\\Models\\User', 65, 'eyalocarv2', 'd4db0dba98a933592cb87c8c809751724ccb4bfea6da2e000858cbb50d3cc53a', '[\"*\"]', NULL, NULL, '2023-08-24 04:31:51', '2023-08-24 04:31:51'),
(600, 'App\\Models\\User', 65, 'eyalocarv2', '57e5f22f9ef425b4fca9146bbee8a4daff21e0129225a509fa27a6e402321fed', '[\"*\"]', NULL, NULL, '2023-08-24 05:18:07', '2023-08-24 05:18:07'),
(601, 'App\\Models\\User', 65, 'eyalocarv2', '43638d43e4ef73ac9155b88cb64d524d3ccdcb72610c8efce59fa97de2e8fe89', '[\"*\"]', '2023-08-24 05:34:36', NULL, '2023-08-24 05:20:33', '2023-08-24 05:34:36'),
(602, 'App\\Models\\User', 75, 'eyalocarv2', '9cea996d84111e889df80ee87eaa2ba85fca992b2ecdfe955ff798d3707c11a9', '[\"*\"]', NULL, NULL, '2023-08-24 19:12:13', '2023-08-24 19:12:13'),
(603, 'App\\Models\\User', 65, 'eyalocarv2', '202fa2c8588d21ec869562cfbc52e90a8309e52ec98905bd31a8554ad2868a7d', '[\"*\"]', NULL, NULL, '2023-08-25 07:20:33', '2023-08-25 07:20:33'),
(604, 'App\\Models\\User', 75, 'eyalocarv2', '90a5eb2eec661e705c0c577789f250140db0e2ba726fb37655fad183974b3727', '[\"*\"]', NULL, NULL, '2023-08-26 07:53:06', '2023-08-26 07:53:06'),
(605, 'App\\Models\\User', 65, 'eyalocarv2', '8d420e2427a76532639d2764f6c50faf5c60b0682b546287177fcc7d101808a3', '[\"*\"]', '2023-10-02 06:40:00', NULL, '2023-08-27 07:29:43', '2023-10-02 06:40:00'),
(606, 'App\\Models\\User', 75, 'eyalocarv2', '4b5d830a12a66838845f35c872616b0819195640202360b57632b5568e2f15a9', '[\"*\"]', NULL, NULL, '2023-08-27 07:38:06', '2023-08-27 07:38:06'),
(607, 'App\\Models\\User', 75, 'eyalocarv2', '5e344ffaff0057afeedd61fe3e55a1a42fa16d620d81653689cc23ae1f87104b', '[\"*\"]', NULL, NULL, '2023-08-27 07:38:07', '2023-08-27 07:38:07'),
(608, 'App\\Models\\User', 75, 'eyalocarv2', '3215dd1bce61b1ad6dbdc296ded03f87e8903adc8aa1dadc26b187893d894a4f', '[\"*\"]', '2023-08-27 08:20:18', NULL, '2023-08-27 08:06:26', '2023-08-27 08:20:18'),
(609, 'App\\Models\\User', 65, 'eyalocarv2', '63dbd5f1880a556fbe9d49b6ceb1078d2f63f45f663bdd523c041584e627b80d', '[\"*\"]', '2023-08-27 09:40:22', NULL, '2023-08-27 08:23:58', '2023-08-27 09:40:22'),
(610, 'App\\Models\\User', 75, 'eyalocarv2', '3b8266af7981b32886f04440bfea675df1a909cdaa29ddd36188f3a4157374f8', '[\"*\"]', '2023-08-27 08:33:21', NULL, '2023-08-27 08:33:09', '2023-08-27 08:33:21'),
(611, 'App\\Models\\User', 75, 'eyalocarv2', '9a2fc60f540f5ac97c005daecf2cb6d5af4c9ae6a85e4b0384289b8b2df34d56', '[\"*\"]', NULL, NULL, '2023-08-27 08:36:38', '2023-08-27 08:36:38'),
(612, 'App\\Models\\User', 75, 'eyalocarv2', '8b862d01d19ec468551707308da875d04318eeb0da593a581fcb99de56f830f2', '[\"*\"]', '2023-08-27 20:43:56', NULL, '2023-08-27 09:04:32', '2023-08-27 20:43:56'),
(613, 'App\\Models\\User', 75, 'eyalocarv2', '3f57cb9ca5ca1adf6af95d16f9599104ba6c761663f61d8f5041585e4dbb37a5', '[\"*\"]', NULL, NULL, '2023-08-27 10:55:19', '2023-08-27 10:55:19'),
(614, 'App\\Models\\User', 75, 'eyalocarv2', '2223d833e1058c95bca175b07d4e74a67d49703a9ee9da3bd3026bfc2175774e', '[\"*\"]', NULL, NULL, '2023-08-28 13:32:55', '2023-08-28 13:32:55'),
(615, 'App\\Models\\User', 75, 'eyalocarv2', 'fc278502bde8ae12221ab2e1492570fd473a9ce30af23adebfffa41569704f1e', '[\"*\"]', NULL, NULL, '2023-08-28 13:33:41', '2023-08-28 13:33:41'),
(616, 'App\\Models\\User', 4, 'eyalocarv2', 'c47850026e998d3c7413f062bf9feb8e47d681e74b19d6780f3ffafd14aeff1f', '[\"*\"]', NULL, NULL, '2023-08-28 13:34:27', '2023-08-28 13:34:27'),
(617, 'App\\Models\\User', 75, 'eyalocarv2', 'b4372f1d6ad458481316711f10b3aa9fa54ea8f50f145532a5659409b001986e', '[\"*\"]', '2023-09-02 07:24:10', NULL, '2023-08-28 13:39:29', '2023-09-02 07:24:10'),
(618, 'App\\Models\\User', 75, 'eyalocarv2', '2f31964de02c3d5b0340b6a382c3812d8545d0cb524f248a0015d947bcb136e0', '[\"*\"]', NULL, NULL, '2023-08-28 19:36:15', '2023-08-28 19:36:15'),
(619, 'App\\Models\\User', 85, 'eyalocarv2', '3e2d6edd589c7db9db9f82e65d3c15a363a0ce6d852d309415b8740554edb9a9', '[\"*\"]', NULL, NULL, '2023-08-30 05:43:17', '2023-08-30 05:43:17'),
(620, 'App\\Models\\User', 85, 'eyalocarv2', '0b2bc9d3d037c42243e7731134909c8d99e9c0f124781f27301fa93355e4d931', '[\"*\"]', '2023-08-30 05:46:19', NULL, '2023-08-30 05:43:52', '2023-08-30 05:46:19'),
(621, 'App\\Models\\User', 4, 'eyalocarv2', 'eb392ac60a864d5491266e4869d93def48ae92130745f01be92b6b6222931fb8', '[\"*\"]', '2023-09-08 07:59:12', NULL, '2023-08-30 06:52:22', '2023-09-08 07:59:12'),
(622, 'App\\Models\\User', 85, 'eyalocarv2', 'e1825839308ac68f70f077acb8032beb72751c84f65a06695db9a3b1215a9f79', '[\"*\"]', NULL, NULL, '2023-08-30 08:36:11', '2023-08-30 08:36:11'),
(623, 'App\\Models\\User', 11, 'eyalocarv2', '74e9deed9d0b3f1ce14b263f3af559b8b6656d5168f407d41c14d0649dcf853a', '[\"*\"]', '2023-08-30 21:25:10', NULL, '2023-08-30 21:24:51', '2023-08-30 21:25:10'),
(624, 'App\\Models\\User', 86, 'eyalocarv2', '1997087c5a3c5f628d40d29a14e5d7102642e54969ceac3032d808c66a38d6e0', '[\"*\"]', NULL, NULL, '2023-09-04 08:30:47', '2023-09-04 08:30:47'),
(625, 'App\\Models\\User', 86, 'eyalocarv2', '817f81c68e6cf36458c300ec8e1c9da0164303ec31a195006b9556656ad66b30', '[\"*\"]', '2023-09-04 08:31:58', NULL, '2023-09-04 08:31:03', '2023-09-04 08:31:58'),
(626, 'App\\Models\\User', 65, 'eyalocarv2', 'cafc186019d908ba2c47e1d901533dec4c89ffb5f167515a1d7339fc1f0ae152', '[\"*\"]', '2023-09-07 08:04:24', NULL, '2023-09-07 08:00:36', '2023-09-07 08:04:24'),
(627, 'App\\Models\\User', 1, 'eyalocarv2', 'e01134f4d6cb40d0a7e584f386e8433ac7e91b66e17cb4f08b5166689ead8a8a', '[\"*\"]', NULL, NULL, '2023-10-01 12:04:35', '2023-10-01 12:04:35'),
(628, 'App\\Models\\User', 4, 'eyalocarv2', '40c4801154e8dcd62282c7442161a64790fe87aa6e57882bea848ad2c502fd22', '[\"*\"]', NULL, NULL, '2023-10-09 19:30:52', '2023-10-09 19:30:52'),
(629, 'App\\Models\\User', 88, 'eyalocarv2', 'd15ce540afe2113e3ac2f377493c244af0665b217d70798756f957f01628f7b4', '[\"*\"]', NULL, NULL, '2023-11-18 17:25:14', '2023-11-18 17:25:14'),
(630, 'App\\Models\\User', 65, 'eyalocarv2', '4e2ac501e2abefa063c124b61e8f8325ca138c459a47fc9d7c0d78201e2f330e', '[\"*\"]', NULL, NULL, '2023-11-18 18:59:43', '2023-11-18 18:59:43'),
(631, 'App\\Models\\User', 65, 'eyalocarv2', 'f12881f02bf0a62679b814f416b33147dc1682c3f1ed4d0e4fd84519002484d7', '[\"*\"]', NULL, NULL, '2023-11-19 05:06:44', '2023-11-19 05:06:44'),
(632, 'App\\Models\\User', 65, 'eyalocarv2', 'ca05a134717da1a292987b41326bbd8d4fc37286bac544952ed74b97da2e7467', '[\"*\"]', NULL, NULL, '2023-11-19 05:34:25', '2023-11-19 05:34:25'),
(633, 'App\\Models\\User', 65, 'eyalocarv2', '33e1eaebbd28249c282d28557660fb44bb90bbf184b3e8778ffa7326c88068b5', '[\"*\"]', '2023-11-19 20:24:16', NULL, '2023-11-19 07:53:46', '2023-11-19 20:24:16'),
(634, 'App\\Models\\User', 88, 'eyalocarv2', '100b4feabd32c08c0c98080863cfbd5777c434f4b76a26fa25e8a0d7105dac97', '[\"*\"]', NULL, NULL, '2023-11-19 18:57:58', '2023-11-19 18:57:58'),
(635, 'App\\Models\\User', 88, 'eyalocarv2', '5dc5162b0f8614dbc101fb4f5f0251a7c049a685912dd50c9b5ec14e3905bf6d', '[\"*\"]', '2023-11-20 14:20:59', NULL, '2023-11-19 19:02:20', '2023-11-20 14:20:59'),
(636, 'App\\Models\\User', 65, 'eyalocarv2', '11b31064d2701cc7461b0f2a4d72dfa21d176de58e9fe4830b8da174fae9c55c', '[\"*\"]', NULL, NULL, '2023-11-20 09:26:54', '2023-11-20 09:26:54'),
(637, 'App\\Models\\User', 65, 'eyalocarv2', 'fbebca891200491ca5c198f0e94a24efeeb74241c682b6ea6b30b68d1ad2bc8c', '[\"*\"]', '2023-11-20 13:40:52', NULL, '2023-11-20 09:31:47', '2023-11-20 13:40:52'),
(638, 'App\\Models\\User', 65, 'eyalocarv2', '8d84c7f33af5578eb0257173523c4b4c22bb088d9776b346e943721f26b4dd48', '[\"*\"]', '2023-11-20 14:17:32', NULL, '2023-11-20 13:54:27', '2023-11-20 14:17:32'),
(639, 'App\\Models\\User', 65, 'eyalocarv2', '8c5aa4e287dacc0c074edc039109a0424bb4e863d3c5829c8146ec834b6d5464', '[\"*\"]', '2023-11-20 14:31:08', NULL, '2023-11-20 14:18:03', '2023-11-20 14:31:08'),
(640, 'App\\Models\\User', 65, 'eyalocarv2', 'ceb356e57bcdafaf595c96ac82feb247a8f660d66d12093d4bf4ca48ff899925', '[\"*\"]', '2023-11-20 22:56:08', NULL, '2023-11-20 14:33:23', '2023-11-20 22:56:08'),
(641, 'App\\Models\\User', 88, 'eyalocarv2', '9b0e366201ee69352b5254c28ddd9fb8b8dc342d071c50456a5e6670628fff9c', '[\"*\"]', '2023-11-22 10:18:13', NULL, '2023-11-20 22:13:05', '2023-11-22 10:18:13'),
(642, 'App\\Models\\User', 65, 'eyalocarv2', 'ced6f186cc0d00d29c58dfe88cdd55baeda28d6c1029f396a8d356be40e0023e', '[\"*\"]', '2023-11-26 16:50:56', NULL, '2023-11-21 20:59:09', '2023-11-26 16:50:56'),
(643, 'App\\Models\\User', 88, 'eyalocarv2', '72cb4aceeff0d590ce34e2cef50e37490af2c6124bffe54e2b89a8f9af1c300c', '[\"*\"]', '2023-12-10 20:55:17', NULL, '2023-11-22 10:20:15', '2023-12-10 20:55:17'),
(644, 'App\\Models\\User', 88, 'eyalocarv2', '4a0dd1663b87abcb29df0923247ad52bad9060a1c3bd1c2420760e607f871b14', '[\"*\"]', '2023-11-26 16:35:49', NULL, '2023-11-23 13:38:58', '2023-11-26 16:35:49'),
(645, 'App\\Models\\User', 4, 'eyalocarv2', 'c27640d2d60224ac886610686d05270da07ef300ed5d207affa1534ac77e4554', '[\"*\"]', '2023-12-03 14:08:18', NULL, '2023-11-26 07:32:22', '2023-12-03 14:08:18'),
(646, 'App\\Models\\User', 65, 'eyalocarv2', '79edbecacda5a7d644f114bf765efb106e77322e42ef2bcef53f43aa0cd8519b', '[\"*\"]', '2023-11-26 17:16:00', NULL, '2023-11-26 16:54:26', '2023-11-26 17:16:00'),
(647, 'App\\Models\\User', 65, 'eyalocarv2', 'f4e924064a1116e80425b1a537bac8ec628ac12677b7f7ff0b4b8f9171052b10', '[\"*\"]', '2023-11-26 17:46:45', NULL, '2023-11-26 17:46:10', '2023-11-26 17:46:45'),
(648, 'App\\Models\\User', 65, 'eyalocarv2', '1ee1188d00bbd8f8cd9d5fe951e30a3f1971a9c04d888e00f20cab5261ce3cc3', '[\"*\"]', NULL, NULL, '2023-11-26 18:00:31', '2023-11-26 18:00:31'),
(649, 'App\\Models\\User', 65, 'eyalocarv2', '6d2fa84e793d7c323f74014f478d4ecc1d0d6f3752a41f18a85d5946392b5ca0', '[\"*\"]', NULL, NULL, '2023-11-26 18:06:37', '2023-11-26 18:06:37'),
(650, 'App\\Models\\User', 65, 'eyalocarv2', '079e9025adc8f6f44838421576f86804959635ced7bc0ba8434d54f1a08b502d', '[\"*\"]', NULL, NULL, '2023-11-26 18:18:25', '2023-11-26 18:18:25'),
(651, 'App\\Models\\User', 65, 'eyalocarv2', '142804643db9c7f5f94935ea1dd47ee93d58f13c6c61c158dd500b810fb0f3d2', '[\"*\"]', NULL, NULL, '2023-11-26 18:22:06', '2023-11-26 18:22:06'),
(652, 'App\\Models\\User', 65, 'eyalocarv2', '28b37982b86ade3dc503984a8fc6f77bbc2fee409dba29f0591f90f0c5d6723a', '[\"*\"]', '2023-11-26 18:30:20', NULL, '2023-11-26 18:29:29', '2023-11-26 18:30:20'),
(653, 'App\\Models\\User', 65, 'eyalocarv2', '818e2c911acaed07fb2cc40f8f8c97796ad0a7bd43555a9079361b41360aab33', '[\"*\"]', NULL, NULL, '2023-11-26 18:35:45', '2023-11-26 18:35:45'),
(654, 'App\\Models\\User', 65, 'eyalocarv2', 'cb3f17b4541fb372cc306b1aeba601bbe4d7085ecfe6c0c07c87d8703b832297', '[\"*\"]', NULL, NULL, '2023-11-26 18:37:38', '2023-11-26 18:37:38'),
(655, 'App\\Models\\User', 65, 'eyalocarv2', '154ca69c17bda49cc38450061f3c9010b9e92ea344b0c49e856f3cc20d6c9467', '[\"*\"]', NULL, NULL, '2023-11-26 18:38:14', '2023-11-26 18:38:14'),
(656, 'App\\Models\\User', 65, 'eyalocarv2', '682be523e81225c04a5f83196aa9afddcf2bd03bfd5cd9940b14d935432cd577', '[\"*\"]', NULL, NULL, '2023-11-26 18:40:07', '2023-11-26 18:40:07'),
(657, 'App\\Models\\User', 65, 'eyalocarv2', '4851aa9c93e5f99c35c8e54cfef27edbe7a7bb8d605337b3425619a1ddc02826', '[\"*\"]', NULL, NULL, '2023-11-26 18:49:50', '2023-11-26 18:49:50'),
(658, 'App\\Models\\User', 65, 'eyalocarv2', '3377c649fee92d5ed8c933e9c93dda69fc81e5ac36aebd53defc87b3eb56681c', '[\"*\"]', NULL, NULL, '2023-11-27 08:08:55', '2023-11-27 08:08:55'),
(659, 'App\\Models\\User', 65, 'eyalocarv2', '4484ed665d0c32feb891dfad0d29eba7eebc960832864a03ec1de531007e46fe', '[\"*\"]', '2023-12-10 11:20:47', NULL, '2023-11-27 08:11:12', '2023-12-10 11:20:47'),
(660, 'App\\Models\\User', 66, 'eyalocarv2', 'd5691622fde9eeb6b7434d42b2197ec9b00d4f6df67e7a906af87653542cb7e0', '[\"*\"]', NULL, NULL, '2023-12-02 09:07:05', '2023-12-02 09:07:05'),
(661, 'App\\Models\\User', 10, 'eyalocarv2', '4a2c194aa28c8d90bcaf572e302c65085440ee2cd428cb4eba90a49a09251183', '[\"*\"]', '2023-12-08 12:59:45', NULL, '2023-12-06 07:53:47', '2023-12-08 12:59:45'),
(662, 'App\\Models\\User', 4, 'eyalocarv2', 'dc3a6139aba588a6d57c7aa079d85abbb78542a0ab3e50f8e337bbe51f0875ca', '[\"*\"]', '2024-01-25 13:36:25', NULL, '2023-12-08 07:10:26', '2024-01-25 13:36:25'),
(663, 'App\\Models\\User', 65, 'eyalocarv2', 'cb088a7b9199b6c59004a1f156d927a099e99242f90cb2a680492745b40c692d', '[\"*\"]', NULL, NULL, '2023-12-10 11:25:26', '2023-12-10 11:25:26'),
(664, 'App\\Models\\User', 88, 'eyalocarv2', '70b7c3d7e53b5dfbaccd39421d3f65ebfc70bf698ade40f7f717fe43c781c93a', '[\"*\"]', '2023-12-10 20:30:21', NULL, '2023-12-10 13:07:03', '2023-12-10 20:30:21'),
(665, 'App\\Models\\User', 11, 'eyalocarv2', '523af6be42f61e88edc9e6ccccf1f28ee9c4dfbc1c9e667ac4f31451c3896ee4', '[\"*\"]', '2023-12-10 14:15:08', NULL, '2023-12-10 14:03:34', '2023-12-10 14:15:08'),
(666, 'App\\Models\\User', 88, 'eyalocarv2', '837d57c180fc6e052ca1b1f135c04b3a27837b2d70915ff30d4185f20db7bf66', '[\"*\"]', '2024-01-06 16:35:31', NULL, '2023-12-10 20:38:36', '2024-01-06 16:35:31'),
(667, 'App\\Models\\User', 91, 'eyalocarv2', '19c21a9e5f5a3d5c6046d941791862648491b1df6ef89f6966e9dd3877b7e659', '[\"*\"]', NULL, NULL, '2023-12-12 15:52:02', '2023-12-12 15:52:02'),
(668, 'App\\Models\\User', 91, 'eyalocarv2', '8ea4877ec56e378d98ad7d8b1d64ab18495b4d95ab51b1529df6c7b234481dd4', '[\"*\"]', '2024-01-09 09:32:10', NULL, '2023-12-12 15:52:16', '2024-01-09 09:32:10'),
(669, 'App\\Models\\User', 65, 'eyalocarv2', 'a57eb8061e4034d2112694b51807db674863a40103cb791f4a37490c32ab6bf7', '[\"*\"]', '2024-01-09 16:51:58', NULL, '2024-01-09 10:49:28', '2024-01-09 16:51:58'),
(670, 'App\\Models\\User', 65, 'eyalocarv2', '967f165cf4f9d3cb50ec1d9b39a1126f60a33a23292b439f4ede5fcb3326afc6', '[\"*\"]', NULL, NULL, '2024-01-09 17:22:21', '2024-01-09 17:22:21'),
(671, 'App\\Models\\User', 88, 'eyalocarv2', '9595b9ff1441c327db2016dab412be207fe4213ef2c2f5d9e57716e06e1cb9ba', '[\"*\"]', '2024-01-24 13:00:27', NULL, '2024-01-09 21:19:59', '2024-01-24 13:00:27'),
(672, 'App\\Models\\User', 65, 'eyalocarv2', 'b07434c507d225464c2a54c1515f4bb87bdd449bd8c8648e633f15f06d1e190a', '[\"*\"]', NULL, NULL, '2024-01-10 20:02:46', '2024-01-10 20:02:46'),
(673, 'App\\Models\\User', 88, 'eyalocarv2', '42ff377f922c79cc521e7ba22ee57b4ef6edd5e77af5588da7ca426f4928565f', '[\"*\"]', '2024-01-26 09:23:33', NULL, '2024-01-20 04:02:44', '2024-01-26 09:23:33'),
(674, 'App\\Models\\User', 65, 'eyalocarv2', '0a79831eae92a58c84441531844bb7d7c7b1881bf90004314a95ee56bdd7e0f6', '[\"*\"]', NULL, NULL, '2024-01-21 08:02:41', '2024-01-21 08:02:41'),
(675, 'App\\Models\\User', 65, 'eyalocarv2', '6121ade11221ff80293297e91df39381820a08fce1a8639b978d7ba417fa9d18', '[\"*\"]', NULL, NULL, '2024-01-21 08:03:56', '2024-01-21 08:03:56'),
(676, 'App\\Models\\User', 65, 'eyalocarv2', '47027df42f8843c17dd92461359459a3f1cc4357e1e38a3cac41a922e1441443', '[\"*\"]', NULL, NULL, '2024-01-21 08:06:02', '2024-01-21 08:06:02'),
(677, 'App\\Models\\User', 65, 'eyalocarv2', 'e93d868dd3629e78a999b10a56e5c7191ef1d6d0912e10cc33ab9a1b184315f8', '[\"*\"]', '2024-01-21 10:29:58', NULL, '2024-01-21 08:12:23', '2024-01-21 10:29:58'),
(678, 'App\\Models\\User', 65, 'eyalocarv2', '1fac144f2a76609f7e0e0d82f720440010e6395b82769d5742f2510a098c9921', '[\"*\"]', '2024-01-24 08:41:27', NULL, '2024-01-21 10:31:24', '2024-01-24 08:41:27'),
(679, 'App\\Models\\User', 88, 'eyalocarv2', '7caea853fb4de22207313c59e9ab52f99c1760328020f3e3f928a52890f97e3d', '[\"*\"]', '2024-02-12 17:47:19', NULL, '2024-01-21 12:56:12', '2024-02-12 17:47:19'),
(680, 'App\\Models\\User', 65, 'eyalocarv2', '065534f695d35eb2abc6c9bb61ac07952a1e0fcc08d637d343d5890ec8a40c28', '[\"*\"]', '2024-01-24 10:52:32', NULL, '2024-01-24 10:52:18', '2024-01-24 10:52:32'),
(681, 'App\\Models\\User', 88, 'eyalocarv2', '3d26ca3791d51d908b228884d289847c757e6b79d56b45909c4f6d03a12fd8c5', '[\"*\"]', '2024-02-05 08:14:37', NULL, '2024-01-24 13:14:32', '2024-02-05 08:14:37'),
(682, 'App\\Models\\User', 65, 'eyalocarv2', '4265b2a75813608c10ee834b5bca0b73345bd30c23e3042edbe340dfce9c0d33', '[\"*\"]', '2024-01-25 08:37:01', NULL, '2024-01-25 06:05:25', '2024-01-25 08:37:01'),
(683, 'App\\Models\\User', 4, 'eyalocarv2', 'd0745654670a8b8d909ef4d615aa9c3cb2b6d3114e70adb2e44ea4eb2da1fb36', '[\"*\"]', '2024-01-25 14:31:04', NULL, '2024-01-25 14:28:01', '2024-01-25 14:31:04'),
(684, 'App\\Models\\User', 4, 'eyalocarv2', '58c88566654f7d64440f01f5a03629969d91c6ab913f60f3b36fafe55270094c', '[\"*\"]', '2024-01-26 05:42:40', NULL, '2024-01-25 14:33:09', '2024-01-26 05:42:40'),
(685, 'App\\Models\\User', 21, 'eyalocarv2', '06a253a6c74fb72ae18e8c31800f655e65f957e2674c6d4e4d49cd0af9cda550', '[\"*\"]', '2024-01-25 14:47:50', NULL, '2024-01-25 14:34:41', '2024-01-25 14:47:50'),
(686, 'App\\Models\\User', 93, 'eyalocarv2', 'db57c47ae9240cc0e0b92d8e3bbb8a5545852d52e5c30eab47e2075431f0df45', '[\"*\"]', NULL, NULL, '2024-01-25 21:28:20', '2024-01-25 21:28:20'),
(687, 'App\\Models\\User', 65, 'eyalocarv2', '8f5b247a9f2a567467106a6a43643e1b210c28f429bc49ecf7e211300767bc1f', '[\"*\"]', '2024-01-28 16:31:15', NULL, '2024-01-25 21:31:27', '2024-01-28 16:31:15'),
(688, 'App\\Models\\User', 4, 'eyalocarv2', 'f5f2fe1d61927436766261b9e273236676de58bd4022594860c072ec055b1ac0', '[\"*\"]', '2024-01-26 05:51:27', NULL, '2024-01-26 05:45:10', '2024-01-26 05:51:27'),
(689, 'App\\Models\\User', 65, 'eyalocarv2', 'b6549aa733a7ef5700e20b0fd392f013ce8a885789073781d34e5fa0399d56e5', '[\"*\"]', '2024-02-28 04:19:33', NULL, '2024-01-26 09:32:45', '2024-02-28 04:19:33'),
(690, 'App\\Models\\User', 4, 'eyalocarv2', '92becf19aafa29711477f74efe823acf8576429997e067b8706185dbf8f79b9b', '[\"*\"]', '2024-01-30 08:44:19', NULL, '2024-01-26 13:20:58', '2024-01-30 08:44:19'),
(691, 'App\\Models\\User', 21, 'eyalocarv2', '6c9161a6eeb9b232e448c77dee4674c0998e7609db85a26d617e5570bb47b7cd', '[\"*\"]', NULL, NULL, '2024-01-30 06:02:25', '2024-01-30 06:02:25'),
(692, 'App\\Models\\User', 4, 'eyalocarv2', '9a1e4a273d418e0d73465eeb858215b5fe574721c35db18649e93f4c143d86f1', '[\"*\"]', '2024-02-04 21:47:21', NULL, '2024-01-30 13:58:00', '2024-02-04 21:47:21'),
(693, 'App\\Models\\User', 4, 'eyalocarv2', '4e0db81f11f577ec2a2052fa2dfcff8a2ffde675fcb55a339ff79444899d0ffd', '[\"*\"]', '2024-02-05 07:54:10', NULL, '2024-02-05 07:53:56', '2024-02-05 07:54:10'),
(694, 'App\\Models\\User', 4, 'eyalocarv2', 'e4d3a27fd02d9fcf1a829e3869a5224374375b891d347ab4fc939db955520fd0', '[\"*\"]', '2024-02-13 19:59:53', NULL, '2024-02-05 07:57:03', '2024-02-13 19:59:53'),
(695, 'App\\Models\\User', 10, 'eyalocarv2', '0685804aee08b02caecc1b44d2115833841b59ff001c33728a72960cfcb65968', '[\"*\"]', '2024-02-06 12:31:31', NULL, '2024-02-05 08:06:57', '2024-02-06 12:31:31'),
(696, 'App\\Models\\User', 88, 'eyalocarv2', 'b18b753ae06dd8ae83f035204dc2cdaafedb11c3f0988f05050cd8d6a07f7177', '[\"*\"]', '2024-02-06 16:17:51', NULL, '2024-02-06 06:37:09', '2024-02-06 16:17:51'),
(697, 'App\\Models\\User', 21, 'eyalocarv2', 'ce48f761032f1f623699255c30f75542b2c2bed7d72a69d73eb401d6c319df50', '[\"*\"]', '2024-02-14 06:51:37', NULL, '2024-02-06 09:01:32', '2024-02-14 06:51:37'),
(698, 'App\\Models\\User', 10, 'eyalocarv2', '3a4594a4526d5e6ff7ec95b7248c1ceb8303f94ffa748c1dc3417ff552e7347c', '[\"*\"]', '2024-03-11 07:04:49', NULL, '2024-02-06 12:54:32', '2024-03-11 07:04:49'),
(699, 'App\\Models\\User', 88, 'eyalocarv2', 'f22442874ebf0fd2f1478f3fe9364ea7c832707594f506086cdeedcdbaaf3a7a', '[\"*\"]', NULL, NULL, '2024-02-06 16:27:40', '2024-02-06 16:27:40'),
(700, 'App\\Models\\User', 88, 'eyalocarv2', '3ccf13a3da8238a63709d9b8d10b595e6703ec455f198ea2eea819fb6cfabe28', '[\"*\"]', '2024-02-06 20:31:56', NULL, '2024-02-06 16:29:17', '2024-02-06 20:31:56'),
(701, 'App\\Models\\User', 88, 'eyalocarv2', '342791bce55f46b74669e26a213e03a26b767031ee655388763c3679492a22bf', '[\"*\"]', '2024-02-15 16:37:40', NULL, '2024-02-06 20:58:08', '2024-02-15 16:37:40'),
(702, 'App\\Models\\User', 88, 'eyalocarv2', 'be6e125dcc75d56be9f208f898b686dd4b6f0101f13adf83319736ad2000279c', '[\"*\"]', '2024-02-12 18:12:51', NULL, '2024-02-12 17:46:35', '2024-02-12 18:12:51'),
(703, 'App\\Models\\User', 4, 'eyalocarv2', 'b4b8ff66d3a6217c55374c84eda08dda087aa23590648dd58dfd2ca707c1b913', '[\"*\"]', '2024-02-29 18:45:10', NULL, '2024-02-13 20:00:45', '2024-02-29 18:45:10'),
(704, 'App\\Models\\User', 21, 'eyalocarv2', 'c1c5e4b47020f227b3280a4d148e40c9a620b0dcc18252fab7dddace8faa2700', '[\"*\"]', '2024-02-14 20:09:57', NULL, '2024-02-14 17:07:25', '2024-02-14 20:09:57'),
(705, 'App\\Models\\User', 21, 'eyalocarv2', '88482c9fd8f23e5444e88e570a325e124f933c8117348ffccba53c3738bef936', '[\"*\"]', '2024-02-18 15:45:25', NULL, '2024-02-15 07:03:13', '2024-02-18 15:45:25'),
(706, 'App\\Models\\User', 88, 'eyalocarv2', '75f17197b7c0b3ec532d6c19f2c1e7bc69838c20d083f291b0174fa97c0bf3a6', '[\"*\"]', '2024-03-24 15:23:40', NULL, '2024-02-18 15:37:50', '2024-03-24 15:23:40'),
(707, 'App\\Models\\User', 21, 'eyalocarv2', '674278d631ffbf71966f52ef255f35bbc23c72b4ab63fbf150566cc8e90a12c9', '[\"*\"]', '2024-02-19 08:10:19', NULL, '2024-02-18 15:46:28', '2024-02-19 08:10:19'),
(708, 'App\\Models\\User', 21, 'eyalocarv2', '40f0791f62980501de9d851248e2e22f8f1bb372b0ffabf2bbc1eb14cb97e74c', '[\"*\"]', '2024-02-21 16:22:36', NULL, '2024-02-19 08:18:25', '2024-02-21 16:22:36'),
(709, 'App\\Models\\User', 65, 'eyalocarv2', '6646d6c60184a128b724c3655e7d08ad4cc3545f2d161b1486357232a7f4fe65', '[\"*\"]', '2024-03-09 23:36:41', NULL, '2024-02-28 04:21:08', '2024-03-09 23:36:41'),
(710, 'App\\Models\\User', 4, 'eyalocarv2', '7f468dec8b523343af45ef626a55c587f2f492fa565d9b854695b0a0f204277f', '[\"*\"]', '2024-03-10 07:39:49', NULL, '2024-02-29 18:50:55', '2024-03-10 07:39:49'),
(711, 'App\\Models\\User', 21, 'eyalocarv2', '19ad28b3bd5f526d36d83af612ba8ba87f0237d7a1c6acd8423f9d92bec1b0e4', '[\"*\"]', '2024-04-22 11:53:07', NULL, '2024-03-01 07:53:59', '2024-04-22 11:53:07'),
(712, 'App\\Models\\User', 67, 'eyalocarv2', 'd8430033b12df1800ad307f89baf94e63825492359cf9310313f4944514658b0', '[\"*\"]', '2024-05-02 15:46:14', NULL, '2024-03-07 09:23:14', '2024-05-02 15:46:14'),
(713, 'App\\Models\\User', 65, 'eyalocarv2', 'b44d46456485ecf850ed0215e461caa26bfb162867694c5b849339f6f3814149', '[\"*\"]', '2024-03-09 23:39:06', NULL, '2024-03-09 23:37:00', '2024-03-09 23:39:06'),
(714, 'App\\Models\\User', 65, 'eyalocarv2', '87f2bd7f4942128bd832feb35ec374c0a9c0512135631b0c62f62e251496dd5a', '[\"*\"]', '2024-03-09 23:41:03', NULL, '2024-03-09 23:41:02', '2024-03-09 23:41:03'),
(715, 'App\\Models\\User', 65, 'eyalocarv2', 'c9379195deba3840619402cf6e920c935571f71284754cf3baab1cd2e21097c2', '[\"*\"]', '2024-04-27 17:42:28', NULL, '2024-03-10 00:03:48', '2024-04-27 17:42:28'),
(716, 'App\\Models\\User', 4, 'eyalocarv2', 'a3171df1cf511c2ac38aacd92ac189813aea676ab276bd6ffaa011692e58955e', '[\"*\"]', '2024-03-11 19:05:15', NULL, '2024-03-11 19:03:34', '2024-03-11 19:05:15'),
(717, 'App\\Models\\User', 4, 'eyalocarv2', 'a5c7549d9974489f282976d6a081ecef52b03d933a5d30b4db439f94d6e1a144', '[\"*\"]', '2024-04-01 07:12:32', NULL, '2024-03-11 19:18:54', '2024-04-01 07:12:32'),
(718, 'App\\Models\\User', 10, 'eyalocarv2', '6c9a3aa1458f57b42fa93025c2de284ce5296439fd57487135189b1e33432b9c', '[\"*\"]', '2024-04-05 12:56:04', NULL, '2024-03-12 06:45:20', '2024-04-05 12:56:04'),
(719, 'App\\Models\\User', 88, 'eyalocarv2', '4265ad4ef7af27ba0fb84ba6559f2d996a11c68846950fa9e383d42cba50c322', '[\"*\"]', '2024-04-11 20:20:03', NULL, '2024-03-24 15:25:52', '2024-04-11 20:20:03'),
(720, 'App\\Models\\User', 99, 'eyalocarv2', '3d1407ba65c6525146456d3c721b470ad3fcc389e2b2c33c882e57ea34823359', '[\"*\"]', NULL, NULL, '2024-04-03 13:23:28', '2024-04-03 13:23:28'),
(721, 'App\\Models\\User', 99, 'eyalocarv2', '56578d23f683fff4be2540e8124db830d82a330022c1c833ed9964098006c3d0', '[\"*\"]', '2024-04-19 13:16:18', NULL, '2024-04-03 13:23:52', '2024-04-19 13:16:18'),
(722, 'App\\Models\\User', 100, 'eyalocarv2', '7f19237985da705a19a530785a80a83fd8946a6fae43f0017eff3a42cf566054', '[\"*\"]', NULL, NULL, '2024-04-04 08:26:27', '2024-04-04 08:26:27'),
(723, 'App\\Models\\User', 100, 'eyalocarv2', '44378d4d89b2614efb5e593285806229a981379644a3fe746e979a2894d703a8', '[\"*\"]', '2024-04-12 13:45:54', NULL, '2024-04-04 08:27:02', '2024-04-12 13:45:54'),
(724, 'App\\Models\\User', 101, 'eyalocarv2', '7e7ec4bfddd5f6c4f622f1ad184fd1b48815b9a6b73d3ce9bae167ba751bd338', '[\"*\"]', NULL, NULL, '2024-04-04 08:54:40', '2024-04-04 08:54:40'),
(725, 'App\\Models\\User', 1, 'eyalocarv2', '205793d000e60f0e8df9db79696d7e6741e1761ad40ba5e8e9fed24a34ecf089', '[\"*\"]', '2024-04-09 13:06:40', NULL, '2024-04-09 13:06:39', '2024-04-09 13:06:40'),
(726, 'App\\Models\\User', 1, 'eyalocarv2', '0a4016a6ce0820b15fa7519ff8dd6cd86d601b5fa34679804e6d2749b746ac05', '[\"*\"]', '2024-04-30 07:37:31', NULL, '2024-04-09 13:07:54', '2024-04-30 07:37:31'),
(727, 'App\\Models\\User', 88, 'eyalocarv2', '433a7a0ee5ad8b2736ea4a842e468200b9b854602c69fc3b5a431c2497499265', '[\"*\"]', '2024-04-11 06:49:06', NULL, '2024-04-11 06:34:50', '2024-04-11 06:49:06'),
(728, 'App\\Models\\User', 88, 'eyalocarv2', 'd6e0c1ed09ab3958d70b764fa97cfd867dfcc7a06278ffd3a35bcbafd9723779', '[\"*\"]', '2024-04-12 06:36:03', NULL, '2024-04-11 07:58:25', '2024-04-12 06:36:03'),
(729, 'App\\Models\\User', 88, 'eyalocarv2', 'fd1bf960f97ac95e43f29cacdbc253809d7852eb31dfc36302880aa3bad207da', '[\"*\"]', '2024-05-03 23:20:27', NULL, '2024-04-12 09:44:27', '2024-05-03 23:20:27'),
(730, 'App\\Models\\User', 102, 'eyalocarv2', '3fe478c89ea1923cbfeac670aacd114dacd1860dbdc95e7362b42850d64b2c17', '[\"*\"]', NULL, NULL, '2024-04-17 10:27:43', '2024-04-17 10:27:43'),
(731, 'App\\Models\\User', 102, 'eyalocarv2', '9bc6bbb301bbfebea867f0fc45adb66141028400be88d1a98b6a50631d667fe7', '[\"*\"]', '2024-04-18 13:02:06', NULL, '2024-04-17 10:27:55', '2024-04-18 13:02:06'),
(732, 'App\\Models\\User', 88, 'eyalocarv2', '83551e564d1fbb4b800c0538f8bb4ee9fe8b367c7c30f9806944ca1d7737bd85', '[\"*\"]', '2024-04-26 20:51:36', NULL, '2024-04-18 09:13:44', '2024-04-26 20:51:36'),
(733, 'App\\Models\\User', 103, 'eyalocarv2', '3f190ce452e65b77e72b15cb5b7ef7193d6e05fc40614f29fb6861e2bc6147b5', '[\"*\"]', NULL, NULL, '2024-04-18 10:15:35', '2024-04-18 10:15:35'),
(734, 'App\\Models\\User', 103, 'eyalocarv2', '629b826bd0a83623f3e80f3973b20a02b08e694821dd9120d5a19ec5e6177f16', '[\"*\"]', '2024-04-29 07:17:23', NULL, '2024-04-18 10:15:58', '2024-04-29 07:17:23'),
(735, 'App\\Models\\User', 6, 'eyalocarv2', '40dcb8d114ba0a4ca4759180c44fd6a68e2e484291f7a1da34f1cf36e5fc7a60', '[\"*\"]', NULL, NULL, '2024-04-19 12:48:07', '2024-04-19 12:48:07'),
(736, 'App\\Models\\User', 104, 'eyalocarv2', '2bf57acf950341b617df2d44616c287a32b6f1366f0e79b8a1123515d80657f0', '[\"*\"]', NULL, NULL, '2024-04-24 07:04:16', '2024-04-24 07:04:16'),
(737, 'App\\Models\\User', 104, 'eyalocarv2', 'd4e047871e45f38dd7b3c91680c6364593e671314306be47111ebf14d0d513c0', '[\"*\"]', '2024-04-24 07:15:52', NULL, '2024-04-24 07:04:59', '2024-04-24 07:15:52'),
(738, 'App\\Models\\User', 105, 'eyalocarv2', 'c63935851002ccf6af4a3ff09d0394a13d77be7339e1346b78282e15e0958e25', '[\"*\"]', NULL, NULL, '2024-04-24 10:15:40', '2024-04-24 10:15:40'),
(739, 'App\\Models\\User', 105, 'eyalocarv2', 'b43f56ed292d7f84e65679a389886a949bb1189ae90be4fb906c200ff6a0a169', '[\"*\"]', '2024-04-30 23:18:04', NULL, '2024-04-24 10:16:49', '2024-04-30 23:18:04'),
(740, 'App\\Models\\User', 106, 'eyalocarv2', '7859684f615c57bab0b6ff650c808c76a818c2a53cbeb880b4d77f1a82904138', '[\"*\"]', NULL, NULL, '2024-04-24 10:40:49', '2024-04-24 10:40:49'),
(741, 'App\\Models\\User', 106, 'eyalocarv2', '66a06cc61313d318fd4c0ee10fa87876182dbda3e317bc82a7e66a645bea6803', '[\"*\"]', '2024-04-24 10:41:54', NULL, '2024-04-24 10:40:59', '2024-04-24 10:41:54'),
(742, 'App\\Models\\User', 4, 'eyalocarv2', 'd10f685fd2ebd0dec8ced04ca17a7604b4e6b710c41259bfb6f38e58d5ce59e8', '[\"*\"]', '2024-04-25 13:53:56', NULL, '2024-04-25 13:50:55', '2024-04-25 13:53:56'),
(743, 'App\\Models\\User', 107, 'eyalocarv2', '68a04f11baa819688cce423fa5b4505d998cc98140e3fb4241a67de52fe98451', '[\"*\"]', NULL, NULL, '2024-04-27 16:58:45', '2024-04-27 16:58:45'),
(744, 'App\\Models\\User', 107, 'eyalocarv2', '37be9de01b0a6cbe38c8297c3eb266c80766655d84cc0c067b3d365137db9c8b', '[\"*\"]', '2024-04-27 16:58:59', NULL, '2024-04-27 16:58:58', '2024-04-27 16:58:59'),
(745, 'App\\Models\\User', 107, 'eyalocarv2', 'b4d457dab1064c72f81a8dd17dbaba9ae5ed20a4d77509e24d3348e4d063379a', '[\"*\"]', '2024-04-27 16:59:46', NULL, '2024-04-27 16:59:45', '2024-04-27 16:59:46'),
(746, 'App\\Models\\User', 108, 'eyalocarv2', '5e0a087988eb752abe9c24fcb85231d0eb33cda9e758951ee136d35f332d6fa5', '[\"*\"]', NULL, NULL, '2024-04-29 13:23:16', '2024-04-29 13:23:16'),
(747, 'App\\Models\\User', 108, 'eyalocarv2', '0b849702467737dd32ea80a93a2a6c969fc70d6fd0ae81dbbc4b580a46e043a0', '[\"*\"]', '2024-05-02 06:45:23', NULL, '2024-04-29 13:23:54', '2024-05-02 06:45:23'),
(748, 'App\\Models\\User', 99, 'eyalocarv2', '086dc5cfea577fc8bf3985fcd729d0cbf176f2026a040dd9fe4c97e078d8c5db', '[\"*\"]', '2024-05-03 05:48:42', NULL, '2024-04-30 06:37:37', '2024-05-03 05:48:42'),
(749, 'App\\Models\\User', 109, 'eyalocarv2', 'ce08667bd204e085bfe767d45cc9906225bc7e007d69125d3e24bdcd3596a97d', '[\"*\"]', NULL, NULL, '2024-05-02 08:59:44', '2024-05-02 08:59:44'),
(750, 'App\\Models\\User', 109, 'eyalocarv2', '92d78a89e910ffbdcd99bb078a84e374e66000bda01af5d306ab22213d38f61c', '[\"*\"]', '2024-05-02 09:17:34', NULL, '2024-05-02 09:00:07', '2024-05-02 09:17:34'),
(751, 'App\\Models\\User', 110, 'eyalocarv2', '7cfefbc24b337378e093e78c67afad5ad2501fdeaa796ba3bb928704137a58fc', '[\"*\"]', NULL, NULL, '2024-05-02 17:04:33', '2024-05-02 17:04:33'),
(752, 'App\\Models\\User', 94, 'eyalocarv2', '626edd78ab2a0fc4449e8d7247d10e33ad1feb388dc7e42239d86633711dac95', '[\"*\"]', '2024-05-03 05:53:49', NULL, '2024-05-03 05:33:49', '2024-05-03 05:53:49');

-- --------------------------------------------------------

--
-- Structure de la table `request_cars`
--

CREATE TABLE `request_cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `year_minimum` int(11) NOT NULL DEFAULT '0',
  `year_maximum` int(11) NOT NULL DEFAULT '0',
  `budget` int(11) NOT NULL DEFAULT '0',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `category_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `request_cars`
--

INSERT INTO `request_cars` (`id`, `user_id`, `year_minimum`, `year_maximum`, `budget`, `status`, `category_id`, `created_at`, `updated_at`) VALUES
(84, 4, 2020, 2024, 30, 'Treated', 1, '2024-01-30 18:36:34', '2024-01-30 18:37:22'),
(83, 4, 2020, 2024, 30, 'Treated', 1, '2024-01-30 18:36:33', '2024-02-04 21:43:51'),
(82, 4, 2020, 2023, 30, 'Treated', 1, '2024-01-30 18:35:09', '2024-01-30 18:35:33'),
(81, 4, 2020, 2023, 30, 'Pending', 1, '2024-01-30 18:35:09', '2024-01-30 18:35:09'),
(80, 4, 2020, 2023, 30, 'Treated', 1, '2024-01-30 18:32:02', '2024-01-30 18:32:23'),
(79, 88, 2019, 2024, 50, 'Treated', 1, '2024-01-30 08:51:04', '2024-01-30 08:52:46'),
(78, 88, 2019, 2024, 50, 'Pending', 1, '2024-01-30 08:51:04', '2024-01-30 08:51:04'),
(77, 88, 2019, 2024, 50, 'Treated', 1, '2024-01-30 08:51:04', '2024-02-04 21:44:00'),
(76, 88, 2019, 2024, 50, 'Treated', 1, '2024-01-30 08:47:09', '2024-02-04 21:49:14'),
(75, 4, 2022, 2024, 50, 'Treated', 1, '2024-01-30 08:38:06', '2024-01-30 08:39:28'),
(74, 65, 2021, 2022, 2580, 'Treated', 5, '2024-01-29 12:20:06', '2024-01-29 12:21:07'),
(73, 65, 2021, 2022, 250, 'Treated', 3, '2024-01-29 11:35:41', '2024-01-29 11:39:04'),
(72, 65, 2021, 2022, 2500, 'Treated', 2, '2024-01-29 11:02:02', '2024-01-29 11:02:22'),
(71, 65, 2020, 2021, 50000, 'Treated', 1, '2024-01-29 10:32:52', '2024-01-29 10:36:04'),
(85, 65, 2021, 2022, 250, 'Treated', 1, '2024-02-04 12:57:56', '2024-02-04 13:01:03'),
(86, 65, 2021, 2022, 25, 'Treated', 1, '2024-02-04 15:30:14', '2024-02-04 15:31:38'),
(87, 65, 2021, 2022, 250, 'Treated', 2, '2024-02-04 15:32:24', '2024-02-04 15:34:41'),
(88, 65, 2021, 2022, 235, 'Treated', 2, '2024-02-04 15:54:21', '2024-02-04 15:57:31'),
(89, 88, 2021, 2024, 5000, 'Treated', 2, '2024-02-04 20:12:18', '2024-02-04 21:43:44'),
(90, 88, 2021, 2024, 5000, 'Treated', 2, '2024-02-04 20:12:33', '2024-02-04 20:12:56'),
(91, 65, 2021, 2022, 2508, 'Treated', 1, '2024-02-05 06:38:15', '2024-02-05 06:40:04'),
(92, 65, 2021, 2022, 2506, 'Treated', 3, '2024-02-05 06:41:03', '2024-02-05 06:41:22'),
(93, 65, 2021, 2022, 212, 'Treated', 2, '2024-02-05 06:55:33', '2024-02-05 06:56:07'),
(94, 4, 2020, 2024, 30, 'Treated', 1, '2024-02-05 07:54:07', '2024-02-05 07:55:17'),
(95, 4, 2020, 2024, 30, 'Treated', 1, '2024-02-05 07:57:57', '2024-02-05 07:58:35'),
(96, 4, 2020, 2024, 30, 'Treated', 1, '2024-02-05 07:59:21', '2024-02-05 07:59:33'),
(97, 4, 2020, 2024, 30, 'Pending', 1, '2024-02-05 08:21:07', '2024-02-05 08:21:07'),
(98, 4, 2020, 2024, 30, 'Treated', 1, '2024-02-05 08:21:10', '2024-02-05 08:22:14'),
(99, 65, 2021, 2022, 25, 'Treated', 3, '2024-02-05 15:50:24', '2024-02-05 15:51:06'),
(100, 65, 2021, 2022, 258, 'Treated', 4, '2024-02-05 15:52:30', '2024-02-05 15:54:59'),
(101, 10, 2020, 2024, 30, 'Treated', 1, '2024-02-06 15:48:33', '2024-02-06 15:54:56'),
(102, 4, 2020, 2024, 30, 'Pending', 1, '2024-02-06 15:57:20', '2024-02-06 15:57:20'),
(103, 4, 2020, 2024, 30, 'Treated', 1, '2024-02-06 15:57:21', '2024-02-06 15:57:45'),
(104, 10, 2020, 2024, 30, 'Treated', 1, '2024-02-06 15:59:25', '2024-02-06 15:59:37'),
(105, 10, 2020, 2024, 30, 'Pending', 1, '2024-02-06 16:01:23', '2024-02-06 16:01:23'),
(106, 10, 2020, 2024, 30, 'Treated', 1, '2024-02-06 16:01:24', '2024-02-06 16:02:12'),
(107, 88, 2020, 2024, 2000, 'Pending', 1, '2024-02-06 20:21:48', '2024-02-06 20:21:48'),
(108, 88, 2021, 2024, 50000, 'Pending', 3, '2024-02-06 21:00:53', '2024-02-06 21:00:53'),
(109, 88, 2021, 2024, 12000, 'Pending', 4, '2024-02-06 21:03:47', '2024-02-06 21:03:47'),
(110, 88, 2020, 2024, 50000, 'Pending', 2, '2024-02-06 21:09:53', '2024-02-06 21:09:53'),
(111, 88, 2020, 2024, 25000, 'Pending', 3, '2024-02-06 21:27:05', '2024-02-06 21:27:05'),
(112, 88, 2020, 2024, 23000, 'Pending', 3, '2024-02-06 21:33:36', '2024-02-06 21:33:36'),
(113, 88, 2022, 2024, 5000, 'Pending', 3, '2024-02-06 21:47:21', '2024-02-06 21:47:21'),
(114, 21, 2022, 2023, 30, 'Treated', 1, '2024-02-07 07:35:37', '2024-02-07 07:36:12'),
(115, 65, 2020, 2023, 5000, 'Pending', 5, '2024-02-07 13:53:04', '2024-02-07 13:53:04'),
(116, 65, 2020, 2023, 5000, 'Pending', 5, '2024-02-07 13:55:25', '2024-02-07 13:55:25'),
(117, 65, 2020, 2023, 5000, 'Not available', 5, '2024-02-07 14:03:04', '2024-02-13 08:34:29'),
(118, 88, 2020, 2023, 5000, 'Treated', 5, '2024-02-07 14:15:47', '2024-02-07 14:19:06'),
(119, 65, 2020, 2023, 5000, 'Not available', 5, '2024-02-07 14:30:41', '2024-02-13 07:46:41'),
(120, 65, 2020, 2023, 5000, 'Treated', 5, '2024-02-08 03:42:16', '2024-02-13 07:08:14'),
(121, 88, 2019, 2022, 2000, 'Treated', 1, '2024-02-12 17:52:04', '2024-02-12 18:11:45'),
(122, 88, 2019, 2022, 2000, 'Treated', 1, '2024-02-12 17:52:05', '2024-02-12 17:55:42'),
(123, 65, 2020, 2021, 250, 'Treated', 2, '2024-02-13 08:32:13', '2024-02-13 08:33:50'),
(124, 65, 2021, 2022, 25, 'Treated', 3, '2024-02-13 09:00:45', '2024-02-13 09:02:13'),
(125, 4, 2020, 2024, 30000, 'Pending', 1, '2024-02-16 13:39:54', '2024-02-16 13:39:54'),
(126, 65, 2016, 2024, 25000, 'Treated', 2, '2024-02-18 14:42:09', '2024-02-20 07:24:19'),
(127, 88, 2016, 2024, 25000, 'Not available', 2, '2024-02-18 15:38:23', '2024-03-08 06:53:53'),
(128, 4, 2017, 2023, 30000, 'Not available', 1, '2024-02-22 07:41:00', '2024-03-08 06:53:38'),
(129, 10, 2020, 2024, 50000, 'Treated', 3, '2024-03-08 06:46:00', '2024-03-08 06:48:00'),
(130, 10, 2020, 2024, 50000, 'Treated', 3, '2024-03-08 06:47:32', '2024-03-08 06:48:15'),
(131, 67, 2022, 2023, 45000, 'Not available', 2, '2024-03-08 06:50:58', '2024-03-08 06:53:45'),
(132, 67, 2022, 2023, 50000, 'Treated', 2, '2024-03-08 06:52:42', '2024-03-08 06:53:07'),
(133, 67, 2023, 2023, 50000, 'Pending', 3, '2024-03-08 06:57:17', '2024-03-08 06:57:17'),
(134, 4, 2020, 2024, 30000, 'Pending', 1, '2024-03-19 14:19:28', '2024-03-19 14:19:28'),
(135, 100, 2020, 2020, 50000, 'Pending', 1, '2024-04-04 08:31:00', '2024-04-04 08:31:00'),
(136, 21, 2020, 2023, 40000, 'Pending', 2, '2024-04-09 12:57:41', '2024-04-09 12:57:41'),
(137, 65, 2018, 2020, 25000, 'Pending', 1, '2024-04-12 19:41:26', '2024-04-12 19:41:26'),
(138, 1, 2023, 2023, 40000, 'Treated', 2, '2024-04-17 08:23:35', '2024-04-17 08:24:11'),
(139, 1, 2023, 2023, 35000, 'Treated', 1, '2024-04-17 08:27:31', '2024-04-17 08:28:36'),
(140, 88, 2021, 2023, 50000, 'Treated', 2, '2024-04-18 09:14:32', '2024-04-18 09:19:40'),
(141, 99, 2017, 2024, 35000, 'Treated', 1, '2024-04-19 12:51:17', '2024-04-19 12:55:54'),
(142, 67, 2022, 2023, 45000, 'Treated', 2, '2024-04-19 12:51:38', '2024-04-19 12:58:37'),
(143, 21, 2020, 2023, 40000, 'Treated', 2, '2024-04-22 10:35:25', '2024-04-22 11:36:28'),
(144, 21, 2020, 2024, 40000, 'Pending', 2, '2024-04-22 11:45:10', '2024-04-22 11:45:10'),
(145, 103, 2016, 2022, 25000, 'Pending', 4, '2024-04-23 08:30:10', '2024-04-23 08:30:10'),
(146, 88, 2023, 2024, 25000, 'Pending', 4, '2024-10-07 16:50:09', '2024-10-07 16:50:09'),
(147, 88, 2023, 2024, 25000, 'Pending', 4, '2024-10-07 17:00:28', '2024-10-07 17:00:28');

-- --------------------------------------------------------

--
-- Structure de la table `request_drivers`
--

CREATE TABLE `request_drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `tranche_age` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permis` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `request_drivers`
--

INSERT INTO `request_drivers` (`id`, `user_id`, `tranche_age`, `permis`, `status`, `created_at`, `updated_at`) VALUES
(23, 88, '25 ans  - 35 ans', 'Permis B', 'Treated', '2024-02-08 04:27:50', '2024-02-08 04:29:24'),
(24, 88, '25 ans  - 35 ans', 'Permis B', 'Pending', '2024-02-08 04:29:00', '2024-02-08 04:29:00'),
(25, 88, '25 ans  - 35 ans', 'Permis B', 'Pending', '2024-02-08 04:32:16', '2024-02-08 04:32:16'),
(26, 88, '25 ans  - 35 ans', 'Permis B', 'Treated', '2024-02-08 04:32:41', '2024-02-13 07:59:23'),
(27, 65, '25 à 35 ans', 'B', 'Pending', '2024-02-08 04:34:26', '2024-02-08 04:34:26'),
(28, 65, '25 à 35 ans', 'B', 'Not available', '2024-02-08 04:36:57', '2024-02-13 07:59:14'),
(29, 88, '25 ans  - 35 ans', 'Permis B', 'Treated', '2024-02-08 04:37:23', '2024-02-08 05:06:57'),
(30, 65, '25 ans  - 35 ans', 'Permis A', 'Not available', '2024-02-13 06:45:25', '2024-02-13 07:59:02'),
(31, 1, '25 ans  - 35 ans', 'Permis B', 'Pending', '2024-04-11 07:57:46', '2024-04-11 07:57:46'),
(32, 1, '25 ans  - 35 ans', 'Permis B', 'Pending', '2024-04-11 07:57:47', '2024-04-11 07:57:47'),
(33, 103, 'Tranche d\'âge', 'Type de permis', 'Pending', '2024-04-23 08:28:39', '2024-04-23 08:28:39'),
(34, 103, '25 ans  - 35 ans', 'Permis B', 'Treated', '2024-04-23 08:28:57', '2024-04-23 08:45:46'),
(35, 88, '25 ans - 35 ans', 'Permis B', 'Pending', '2024-05-12 15:23:43', '2024-05-12 15:23:43'),
(36, 88, '25 ans - 35 ans', 'Permis C', 'Pending', '2024-05-12 15:33:29', '2024-05-12 15:33:29'),
(37, 88, '35 ans à 45 ans', 'Permis C', 'Pending', '2024-05-20 23:42:23', '2024-05-20 23:42:23'),
(38, 88, '35 ans à 45 ans', 'Permis C', 'Pending', '2024-10-11 08:48:57', '2024-10-11 08:48:57'),
(39, 88, 'Tranche d\'âge', 'Type de permis', 'Pending', '2024-10-11 11:38:39', '2024-10-11 11:38:39'),
(40, 88, 'Tranche d\'âge', 'Type de permis', 'Pending', '2024-10-11 11:38:48', '2024-10-11 11:38:48'),
(41, 88, 'Tranche d\'âge', 'Type de permis', 'Pending', '2024-10-11 11:42:00', '2024-10-11 11:42:00');

-- --------------------------------------------------------

--
-- Structure de la table `r_r_cars`
--

CREATE TABLE `r_r_cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_id` int(10) UNSIGNED NOT NULL,
  `car_id` int(10) UNSIGNED NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not reserved',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `r_r_cars`
--

INSERT INTO `r_r_cars` (`id`, `request_id`, `car_id`, `status`, `created_at`, `updated_at`) VALUES
(72, 84, 179, 'not reserved', '2024-01-30 18:37:18', '2024-01-30 18:37:18'),
(71, 82, 179, 'not reserved', '2024-01-30 18:35:31', '2024-01-30 18:35:31'),
(70, 80, 179, 'not reserved', '2024-01-30 18:32:22', '2024-01-30 18:32:22'),
(69, 79, 179, 'reserved', '2024-01-30 08:51:32', '2024-01-30 09:01:18'),
(68, 75, 179, 'not reserved', '2024-01-30 08:39:13', '2024-01-30 08:39:13'),
(67, 74, 185, 'reserved', '2024-01-29 12:21:03', '2024-01-29 12:22:18'),
(66, 73, 184, 'reserved', '2024-01-29 11:39:03', '2024-01-29 11:53:15'),
(65, 72, 181, 'reserved', '2024-01-29 11:02:19', '2024-01-29 11:04:11'),
(64, 72, 180, 'not reserved', '2024-01-29 11:02:17', '2024-01-29 11:02:17'),
(63, 71, 179, 'reserved', '2024-01-29 10:35:50', '2024-01-29 10:45:59'),
(73, 85, 179, 'reserved', '2024-02-04 13:01:01', '2024-02-04 15:18:41'),
(74, 87, 180, 'reserved', '2024-02-04 15:34:38', '2024-02-04 15:42:54'),
(75, 87, 181, 'not reserved', '2024-02-04 15:34:39', '2024-02-04 15:34:39'),
(76, 88, 181, 'reserved', '2024-02-04 15:57:22', '2024-02-04 16:00:16'),
(77, 88, 188, 'not reserved', '2024-02-04 15:57:25', '2024-02-04 15:57:25'),
(78, 88, 182, 'not reserved', '2024-02-04 15:57:27', '2024-02-04 15:57:27'),
(79, 88, 180, 'not reserved', '2024-02-04 15:57:29', '2024-02-04 15:57:29'),
(80, 90, 181, 'reserved', '2024-02-04 20:12:52', '2024-02-04 20:15:42'),
(81, 90, 180, 'reserved', '2024-02-04 20:12:53', '2024-02-04 20:20:36'),
(82, 89, 180, 'reserved', '2024-02-04 21:43:43', '2024-02-06 15:41:27'),
(83, 83, 179, 'not reserved', '2024-02-04 21:43:51', '2024-02-04 21:43:51'),
(84, 77, 179, 'reserved', '2024-02-04 21:43:59', '2024-02-06 15:22:15'),
(85, 76, 179, 'reserved', '2024-02-04 21:49:13', '2024-02-06 06:38:45'),
(86, 92, 184, 'not reserved', '2024-02-05 06:41:22', '2024-02-05 06:41:22'),
(87, 93, 181, 'reserved', '2024-02-05 06:56:04', '2024-02-05 06:57:52'),
(88, 94, 179, 'not reserved', '2024-02-05 07:55:16', '2024-02-05 07:55:16'),
(89, 95, 179, 'not reserved', '2024-02-05 07:58:33', '2024-02-05 07:58:33'),
(90, 96, 179, 'reserved', '2024-02-05 07:59:34', '2024-02-05 08:12:48'),
(91, 98, 179, 'reserved', '2024-02-05 08:22:12', '2024-02-05 08:25:27'),
(92, 100, 183, 'reserved', '2024-02-05 15:54:49', '2024-02-05 16:35:19'),
(93, 100, 187, 'not reserved', '2024-02-05 15:54:54', '2024-02-05 15:54:54'),
(94, 100, 189, 'not reserved', '2024-02-05 15:54:56', '2024-02-05 15:54:56'),
(95, 101, 179, 'not reserved', '2024-02-06 15:54:53', '2024-02-06 15:54:53'),
(96, 103, 179, 'not reserved', '2024-02-06 15:57:41', '2024-02-06 15:57:41'),
(97, 104, 179, 'not reserved', '2024-02-06 15:59:35', '2024-02-06 15:59:35'),
(98, 106, 179, 'not reserved', '2024-02-06 16:02:10', '2024-02-06 16:02:10'),
(99, 107, 179, 'not reserved', '2024-02-06 20:22:12', '2024-02-06 20:22:12'),
(100, 114, 179, 'not reserved', '2024-02-07 07:36:03', '2024-02-07 07:36:03'),
(101, 118, 185, 'not reserved', '2024-02-07 14:19:02', '2024-02-07 14:19:02'),
(102, 122, 179, 'not reserved', '2024-02-12 17:55:41', '2024-02-12 17:55:41'),
(103, 121, 179, 'not reserved', '2024-02-12 18:11:44', '2024-02-12 18:11:44'),
(104, 120, 185, 'not reserved', '2024-02-13 07:08:13', '2024-02-13 07:08:13'),
(105, 123, 180, 'not reserved', '2024-02-13 08:33:46', '2024-02-13 08:33:46'),
(106, 132, 180, 'not reserved', '2024-03-08 06:53:02', '2024-03-08 06:53:02'),
(107, 132, 181, 'not reserved', '2024-03-08 06:53:03', '2024-03-08 06:53:03'),
(108, 139, 179, 'not reserved', '2024-04-17 08:28:16', '2024-04-17 08:28:16'),
(109, 139, 206, 'not reserved', '2024-04-17 08:28:23', '2024-04-17 08:28:23'),
(110, 139, 207, 'not reserved', '2024-04-17 08:28:27', '2024-04-17 08:28:27'),
(111, 139, 208, 'not reserved', '2024-04-17 08:28:31', '2024-04-17 08:28:31'),
(112, 140, 180, 'reserved', '2024-04-18 09:19:33', '2024-05-18 18:13:34'),
(113, 140, 181, 'reserved', '2024-04-18 09:19:36', '2024-05-18 17:59:11'),
(114, 141, 179, 'not reserved', '2024-04-19 12:55:11', '2024-04-19 12:55:11'),
(115, 141, 206, 'not reserved', '2024-04-19 12:55:15', '2024-04-19 12:55:15'),
(116, 141, 207, 'not reserved', '2024-04-19 12:55:18', '2024-04-19 12:55:18'),
(117, 141, 208, 'not reserved', '2024-04-19 12:55:22', '2024-04-19 12:55:22'),
(118, 141, 209, 'not reserved', '2024-04-19 12:55:25', '2024-04-19 12:55:25'),
(119, 141, 212, 'not reserved', '2024-04-19 12:55:42', '2024-04-19 12:55:42'),
(120, 142, 181, 'not reserved', '2024-04-19 12:57:49', '2024-04-19 12:57:49'),
(121, 142, 180, 'not reserved', '2024-04-19 12:57:52', '2024-04-19 12:57:52'),
(122, 142, 182, 'not reserved', '2024-04-19 12:57:53', '2024-04-19 12:57:53'),
(123, 142, 188, 'not reserved', '2024-04-19 12:57:59', '2024-04-19 12:57:59'),
(124, 142, 204, 'not reserved', '2024-04-19 12:58:06', '2024-04-19 12:58:06'),
(125, 142, 211, 'not reserved', '2024-04-19 12:58:09', '2024-04-19 12:58:09'),
(126, 142, 213, 'not reserved', '2024-04-19 12:58:15', '2024-04-19 12:58:15'),
(127, 142, 214, 'not reserved', '2024-04-19 12:58:18', '2024-04-19 12:58:18'),
(128, 142, 215, 'not reserved', '2024-04-19 12:58:20', '2024-04-19 12:58:20'),
(129, 142, 216, 'not reserved', '2024-04-19 12:58:25', '2024-04-19 12:58:25'),
(130, 142, 218, 'not reserved', '2024-04-19 12:58:31', '2024-04-19 12:58:31'),
(131, 143, 210, 'not reserved', '2024-04-22 11:35:54', '2024-04-22 11:35:54'),
(132, 143, 211, 'not reserved', '2024-04-22 11:35:58', '2024-04-22 11:35:58'),
(133, 143, 213, 'not reserved', '2024-04-22 11:36:01', '2024-04-22 11:36:01'),
(134, 143, 214, 'not reserved', '2024-04-22 11:36:03', '2024-04-22 11:36:03'),
(135, 143, 215, 'not reserved', '2024-04-22 11:36:05', '2024-04-22 11:36:05'),
(136, 143, 216, 'not reserved', '2024-04-22 11:36:08', '2024-04-22 11:36:08'),
(137, 143, 218, 'not reserved', '2024-04-22 11:36:10', '2024-04-22 11:36:10');

-- --------------------------------------------------------

--
-- Structure de la table `r_r_drivers`
--

CREATE TABLE `r_r_drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_id` int(10) UNSIGNED NOT NULL,
  `driver_id` int(10) UNSIGNED NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not reserved',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `r_r_drivers`
--

INSERT INTO `r_r_drivers` (`id`, `request_id`, `driver_id`, `status`, `created_at`, `updated_at`) VALUES
(4, 23, 12, 'not reserved', '2024-02-08 04:28:11', '2024-02-08 04:28:11'),
(5, 23, 16, 'not reserved', '2024-02-08 04:28:12', '2024-02-08 04:28:12'),
(6, 29, 12, 'not reserved', '2024-02-08 05:06:54', '2024-02-08 05:06:54'),
(7, 29, 16, 'reserved', '2024-02-08 05:06:56', '2024-10-09 22:31:54'),
(8, 26, 12, 'reserved', '2024-02-13 07:59:21', '2024-10-11 08:28:00'),
(9, 26, 16, 'reserved', '2024-02-13 07:59:22', '2024-05-20 19:32:59');

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `minimum_paiement` int(11) NOT NULL DEFAULT '100',
  `pourcentage_bonus` int(11) NOT NULL DEFAULT '0',
  `limite_bonus` int(11) NOT NULL DEFAULT '0',
  `expiration_bonus` int(11) NOT NULL DEFAULT '30',
  `allow_bonus` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id`, `minimum_paiement`, `pourcentage_bonus`, `limite_bonus`, `expiration_bonus`, `allow_bonus`, `created_at`, `updated_at`) VALUES
(1, 50, 50, 30000, 30, 1, NULL, '2024-02-05 08:15:39');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `firstname` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastname` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pin` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_identifier` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identifier` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `photo` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `device_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bonus` int(11) DEFAULT '0',
  `bonus_expiration` date NOT NULL DEFAULT '2024-01-01'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `firstname`, `lastname`, `email`, `email_verified_at`, `password`, `pin`, `role`, `type_identifier`, `identifier`, `city`, `address`, `phone_number`, `about`, `photo`, `remember_token`, `created_at`, `updated_at`, `device_token`, `bonus`, `bonus_expiration`) VALUES
(1, 'Admin', 'NINA', 'BIGNON', 'eyalocar@gmail.com', NULL, '$2y$10$MZt4c79H03nyzJcch35H1.IJi0QS2elPboymoOZF4mRudmAlCWxla', NULL, 'admin', 'IFU', '3201641963710', 'Cotonou', 'Houeyiho', '52242474', 'Administrateur', 'photo', NULL, NULL, '2024-05-21 14:20:31', 'd5zlo3DoF4A:APA91bHWdWdp_quMvDJRvmfyDYoM-QUjjNIhBKzjgVFjPsRWhu_g8JsD_G_reefvSMn8QKmByNtWeyy3xqCNn_EBTj6Ignk2B_HB3rmGRzlzzWKTY6d-7agZTfTu4cL8U8_98dbQ5ypK', 0, '2024-01-25'),
(75, 'test', 'Store', 'TEST', 'test@otradecompany.com', NULL, '$2y$10$8E9Z2GjuIaTiwZwMRPkYkefkV3VtEd0iezkPFIV115bQ4EokTWAXO', 'VfNcjC', 'staff', 'NPI', '526398823', 'Cotonou', 'Godomey', '65735082', NULL, NULL, NULL, '2023-07-29 19:54:36', '2024-01-26 06:34:00', NULL, 400, '2024-01-25'),
(76, 'Blek AMEGNIAVE', 'Blek', 'AMEGNIAVE', 'blekamegniave@gmail.com', NULL, '$2y$10$ImtMvvfectC1Bu/PA969c.Qxidxzz8SHFJRd9mE7I1FhzsVFvyx9i', NULL, 'staff', 'NPI', '201771040', 'Cotonou', 'Mènontin', '+22996347577', 'RAS', 'photo', NULL, '2023-08-01 14:15:25', '2023-08-28 08:44:27', NULL, 0, '2024-01-25'),
(4, 'RUFISSS', 'Rufiss', 'KEDOHOUNDE', 'rufisskedohounde600@gmail.com', NULL, '$2y$10$E3wLEQqZU81CLqd8meFnru6AKAolDVCbKoJQD/7EvHSGv7ZyUiWUC', 'gjEaXT', 'staff', 'NPI', '38999448848', 'Calavi', 'Calavi', '+22961050467', 'Très compréhensible', 'photo', NULL, '2022-11-06 19:33:06', '2024-03-11 19:18:54', 'ccr1LxLPQ02WVi9CyfwFH6:APA91bEExLgO4yywuEcRgCtt7Jr8x06T3gWlYeanZqOoklhpYKigYiIhQnj7mKMjN-pQD5ZPKakDlsF0OC9Y-3v2yMq_1wlAeJ7AK7cjypTRhLAe-mGOfVIA7NpQkZ8YTZz3OqWEhnB8', 440, '2024-01-25'),
(5, 'Coin', NULL, NULL, 'coinminingfarm@gmail.com', NULL, '$2y$10$qAm0Wj1j9d5eUcDp/DV/DOSVMoTxAHi2H3zc7LjrU2g/e4cp9/93i', NULL, 'staff', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-07 06:18:06', '2022-11-07 06:18:06', NULL, 0, '2024-01-25'),
(6, 'Clementine', NULL, NULL, 'yedoclementine9@gmail.com', NULL, '$2y$10$gwIJWpB3x7I//CiNWZAVF.xr1vQ1oghSCb0Y2m0oEX5oCv8bdtlTS', NULL, 'staff', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-07 14:00:56', '2024-04-19 12:48:07', 'cGLRxZlLTXCQKAC6vNBta2:APA91bE_gLhE7M6yyniOrd4eTrcSotQlxv9b4zjjdGTv1vv0hdJQrtX4IkpYq5GjHYxChVnYQlEkMFGZPRtkajtjjs35IEPDUTQPF8OHLvGa1Ao4jQN284qP337Yj7XBIwD67WOKRsHk', 0, '2024-01-25'),
(7, 'Rufiss', NULL, NULL, 'commercialeotrade40@gmail.com', NULL, '$2y$10$MTwMWfVZ6TvmmG.pZOdgB.sATyaltwY4bGueu7AuMFsiORBfHV2ZK', NULL, 'staff', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-10 13:57:33', '2022-11-10 13:57:33', NULL, 0, '2024-01-25'),
(8, 'Bib', NULL, NULL, 'binancecharity89@gmail.com', NULL, '$2y$10$SexFog9X1LTLOSPqTnYtDODrS3s5HzaQpVobnlRNtoATjn4TKAPke', NULL, 'staff', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-14 16:10:49', '2022-11-14 16:10:49', NULL, 0, '2024-01-25'),
(9, 'Hermann Ulrich WOLLO', 'Hermann Ulrich', 'Wollo', 'ulrichwollo88@gmail.com', NULL, '$2y$10$8s51VexxBvHxcmHz0pJ66ep5Yi8/EZ06delAs1acOj.TdjJaf9y0m', NULL, 'staff', 'NPI', '8304628183', 'Cotonou', 'Godomey togoudo', '61012859', 'Conducteur', 'photo', NULL, '2022-11-25 06:53:31', '2023-03-07 07:49:47', NULL, 0, '2024-01-25'),
(10, 'Nina', 'Nina', 'Ahouangan', 'Shadnak1990@gmail.com', NULL, '$2y$10$OAS9JW5Zi3vdnhAIjFl14.CxRMiBK5GxkWHLQHlZCvM3D6R8BeqqW', '017918', 'staff', 'NPI', '0094595004', 'Cotonou', 'Cotonou Bènin', '62825390', 'Nèant', '', NULL, '2022-11-25 07:15:28', '2024-03-12 06:45:20', 'd0dcGnVLTpe5NH59LUGhLX:APA91bHQsFBLJkTZRS1gMgBLGeACneG0pZBjWDg3pCaEJHj0CgQzl8u590TDNvhtCQHvuuzDLkkCJVfIemMFud8TjBlLXDusdqSSIIjG6Edkd4OHHNVIpb60AkHNQLw3s8eDbXiveZ2T', 15, '2024-01-25'),
(11, 'ALOFA Gael', 'ALOFA', 'Gaël', 'ogael40@gmail.com', NULL, '$2y$10$b.yxSzhpm5YgmKE4.Yu50uJhGq6H7vjtcTCQALi6u6gl0uo7UJVAG', '7WYa52', 'staff', 'NPI', '1370569149', 'Cotonou', 'Cotonou', '+22996291414', NULL, 'photo', NULL, '2022-11-28 09:19:36', '2023-12-10 14:03:34', 'fLsTqGdkQSmvQbuPnSzcYh:APA91bFY934RLImFZpjA3Cy8q3AuxCTm4PX9Qy18SvwDkt7L5kLgePq14ZsWyXaPLhIweGDoWsKTkOqVEEDmS-RZmBXkn8etMX4H-kmKRS0irKLbQ_xiUbj4ROsUKQjoK3b5jbmtdYjI', 0, '2024-01-25'),
(12, 'djimadjaaa@gmail.com', 'Giovani Ismaël', 'DJIMADJA', 'djimadjaaa@gmail.com', NULL, '$2y$10$cxKIvXnOxnw.vEOr1Ni/H..g1zyvsWKFnXjl10uTuIbr8.RdfqOdC', 'Cp6iqz', 'staff', 'NPI', '4905759112', 'Cotonou', 'Lot 207', '+22997034604', NULL, '', NULL, '2022-12-05 09:42:07', '2023-12-04 18:09:53', NULL, 0, '2024-01-25'),
(13, 'Daniel25', NULL, NULL, 'rchallservices@gmail.com', NULL, '$2y$10$GG7f2tDu4GERyoS5mPiuM.eaTqLkW9CZ1baHdNtN1lBAX8WYwS3A.', NULL, 'staff', 'NPI', NULL, NULL, NULL, NULL, NULL, '', NULL, '2022-12-05 18:07:32', '2022-12-05 18:10:03', NULL, 0, '2024-01-25'),
(14, 'Marc-Aurel', 'Marc-Aurel', 'HOUNSINOU', 'marcsun_30@yahoo.fr', NULL, '$2y$10$YHfb77/xIO1z.0KjF91F6.Z0z0Glg6d32V0Iza78e.VZBRulMxr0q', NULL, 'staff', 'NPI', 'Sur CNI', 'Cotonou', 'C/700 tchahounkpamè', '67 25 26 54', NULL, '', NULL, '2022-12-05 20:32:32', '2022-12-06 06:53:50', NULL, 0, '2024-01-25'),
(15, 'Moi', 'Moi', 'Moi', 'susandell632@gmail.com', NULL, '$2y$10$agjB040Fd1MIeJRQaroBY.8COQ0/hb30H1Ufia/eT5SV9pNg1ndNO', NULL, 'staff', 'NPI', '6666', 'Cal', 'Moi', '43', 'Oui', '', NULL, '2022-12-06 12:05:59', '2022-12-06 12:07:05', NULL, 0, '2024-01-25'),
(16, 'Jean-Pierre CORREA MARTIN', 'Jean-Pierre Aristide', 'CORREA MARTIN', 'jcorreiamartin@gmail.com', NULL, '$2y$10$drbWcNTyR1OBqAZna9AHCe5vbYJMoUCP6uhd2nvd77BuZwWZ9SLka', NULL, 'staff', 'NPI', 'Corolla', 'Cotonou', 'Carré 772-G Cadjehoun Gare', '+229 95951066', 'COROLLA CROSS  2020', '', NULL, '2022-12-06 13:43:53', '2022-12-06 14:18:39', NULL, 0, '2024-01-25'),
(19, 'Roman', 'Roman', 'HOUNKPONOU', 'hounkponou11@gmail.com', NULL, '$2y$10$EoMh7w6a25QT9ZkxH2N06e4N9QA7ysM50lDIUoAUnSteah7Z0pPYG', NULL, 'staff', 'NPI', NULL, 'Cotonou', 'Fidjrosse', '+22963503040', NULL, '', NULL, '2022-12-08 07:13:04', '2022-12-08 07:15:17', NULL, 0, '2024-01-25'),
(18, 'Bertrand MIGAN', NULL, NULL, 'deogracism@yahoo.fr', NULL, '$2y$10$NTEccPWMhccrBGlxe2k/HOPtS4NWp0BUxCB715FX9/y1xMjwI9vB6', NULL, 'staff', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-06 15:32:14', '2022-12-06 15:32:14', NULL, 0, '2024-01-25'),
(20, 'Moi', 'moi', 'moi', 'k.nrufiss@gmail.com', NULL, '$2y$10$eppZsdGRTaa8V4PB0b.4H.xaC0CUwGo6yZQBQiwgICD3al5jxDcWq', NULL, 'staff', 'IFU', '1455', 'Abomey-calavi', 'Abomey-Calavi', '+2296105456', 'moi', NULL, NULL, '2022-12-08 13:52:46', '2022-12-08 13:52:46', NULL, 0, '2024-01-25'),
(21, 'Associé', 'Olive Gaël', 'Alofa', 'alofaolive@gmail.com', NULL, '$2y$10$DmdG0Sl27isyaUYU3oFER.1HjcrfUfdTIs67kPdEgd..jXS8H0ekG', 'FSYxPe', 'staff', 'Type d\'identité', '8160911665', 'Cotonou', 'Houéyiho, Cotonou', '66459527', NULL, NULL, NULL, '2022-12-09 07:17:16', '2024-03-01 07:53:59', 'f0iwWkODQFup31CV6D00oy:APA91bHI1zOpuFAGCOdd6zcSLEas_M49nvJ57XB9nNmoqLI6eN5X3o11hsa93_Av4LpZz9ZZEjdKKXfX7MiIa5GqF5qYfxOFEToxIZLumMJkwRGUfj6VSqJa5ui3Apv4NKYtNUfRQc_k', 0, '2024-01-25'),
(22, 'Guy', 'Guillaume', 'You', 'yehoueguy75@gmail.com', NULL, '$2y$10$aIbwEw4e8c0oc8wigYRi1Ogs7YJ1ACoXMGSX//gtWvf/jhzyyp0Lm', NULL, 'staff', 'NPI', '8765434530', 'Cotonou', 'Cotonou', '94437996', NULL, NULL, NULL, '2022-12-12 19:10:24', '2022-12-12 19:10:24', NULL, 0, '2024-01-25'),
(23, 'Akomech', 'hinnouho p mechac', 'AKODJENOU', 'akomech38@gmail.com', NULL, '$2y$10$X8jOX.LiN7zC7HwsezjynuKiLt51P4f4U0EgHIREOeAOMeQ3VA89e', NULL, 'staff', 'NPI', '7195533812', 'akpakpa', 'cotonou', '96336147', 'Opérateur économique. AG de la société AKO MECH.', 'photo', NULL, '2022-12-12 22:15:26', '2022-12-12 22:32:22', NULL, 0, '2024-01-25'),
(24, 'Neerem Design', 'Nadjibatou', 'IBRAHIM', 'nadjibath.ibrahim@yahoo.fr', NULL, '$2y$10$hHHhGa3rc6KU66sfHLdmyu3lyw0sAOcSRs4DsbfDd5ItM1tmVYG6.', NULL, 'staff', 'NPI', '4655372883', 'Cotonou', 'Agla Hlazounto', '97895808', NULL, NULL, NULL, '2022-12-14 06:50:55', '2022-12-14 06:50:55', NULL, 0, '2024-01-25'),
(25, 'Deb\'s', 'Déborah', 'PADONOU', 'debbypadonou@gmail.com', NULL, '$2y$10$Fk8KcOAuvptbqbIhMaMjJ.Si2U3i0BLioitJVwFoUrZ8WgLWVjn4S', NULL, 'staff', 'IFU', '0201910888479', 'Cotonou', 'Agla', '62 04 02 72', 'Jeune entrepreneur', NULL, NULL, '2022-12-14 12:53:41', '2022-12-14 12:53:41', NULL, 0, '2024-01-25'),
(26, 'Mehinto Alfred', 'Alfred', 'Mehinto', 'mehintoalfred5@gmail.com', NULL, '$2y$10$hX84gBZAuMf4w0yYwNZsn.RA7UhAdOTnpVC7P3lf.7i2vfV1vQSvS', NULL, 'staff', 'NPI', 'CNI', 'Cotonou', 'Cotonou', '53303904', NULL, NULL, NULL, '2022-12-15 06:43:21', '2022-12-15 06:43:21', NULL, 0, '2024-01-25'),
(27, 'ACoPro BENIN', 'Bertrand', 'MIGAN', 'acoprobenin@gmail.com', NULL, '$2y$10$6V6vTxnEAd/my4lpU7UmgOtkux6CWUYlRN0LoodDeNd5Coi7ON86u', NULL, 'staff', 'IFU', '0201910881294', 'Cotonou', 'PK10 Marina', '+22996625264', NULL, NULL, NULL, '2022-12-15 18:26:28', '2022-12-15 18:26:28', NULL, 0, '2024-01-25'),
(28, 'FIRST CLASS', 'M. Arsène E.', 'ADOUHOUEKONOU', 'arsene964@gmail.com', NULL, '$2y$10$W0w9ULdPGxomspaTZ0O1v.YZkbCsbsV1qbVLoiW5NTcgv9daFm6FO', NULL, 'staff', 'NPI', '0525336683', 'Sème podji', 'Agblangandan', '+22996422780', 'Je suis spécialisé dans location de voiture,achat et vente de voiture .', NULL, NULL, '2022-12-18 11:59:27', '2022-12-18 11:59:27', NULL, 0, '2024-01-25'),
(29, 'Kham94', 'Abdoul karim', 'Hamani', 'khamani077@gmail.com', NULL, '$2y$10$NsxCaORPmjzmicyUNma94Oz/AF4/xMrN1ncOvnnLTt2sCUkDC.PSG', NULL, 'staff', 'IFU', '0202012107435', 'Cotonou', 'C/618 gbegamey', '96425135', 'Homme', NULL, NULL, '2022-12-24 11:41:53', '2022-12-24 11:41:53', NULL, 0, '2024-01-25'),
(30, 'Nicolas', 'Nicolas', 'Agbo', 'nicolasagbo1206@icloud.com', NULL, '$2y$10$E6CP7nQ6NImqoFrTCX9Q8O3Vz3ZKLVGEOp1b9kmEfkSHn2elB7TFO', NULL, 'staff', 'NPI', '201656126', 'Cotonou', 'C/2065', '67543962', 'Moi', NULL, NULL, '2022-12-25 14:25:13', '2022-12-25 14:25:13', NULL, 0, '2024-01-25'),
(31, 'benmac', 'Bénito', 'GBEMANA', 'bmac82745@gmail.com', NULL, '$2y$10$Y0tyKemsymNxINhtVq2nnOsWK8I.sHYRd1tuF1JOTVesWdzWzTk3e', NULL, 'staff', 'NPI', '400370475', 'Calavi', 'hêvié-houinmin', '54325390', 'fan des voitures', NULL, NULL, '2023-01-08 10:38:17', '2023-01-08 10:38:17', NULL, 0, '2024-01-25'),
(32, 'steeve229', 'kpatinde', 'Emmanuel', 'steevekpatinde@gmail.com', NULL, '$2y$10$7Am83KblejC5gbvxhOlN.uKqwba2ZlE0YVO7q81wgWW4//yE33G66', NULL, 'staff', 'NPI', '250065711', 'cotonou', 'Agla von figaro', '+22952720950', 'Je suis ici pour faciliter mes déplacements quand je rentre au pays et pour mettre mes véhicules à disposition si possible', NULL, NULL, '2023-01-11 15:06:22', '2023-01-11 15:06:22', NULL, 0, '2024-01-25'),
(33, 'Ayodé', 'Victoire', 'Ogoutchoro', 'ogoutchorovictoire@gmail.com', NULL, '$2y$10$Cr3do5/TjwZLzfv9693AK.Fl1lyGr.mKEcMkCk6RD6etppA.Hw3oS', NULL, 'staff', 'NPI', '6963836601', 'Calavi', 'Zopah', '+229 52225377', NULL, NULL, NULL, '2023-01-12 06:38:15', '2023-01-12 06:38:15', NULL, 0, '2024-01-25'),
(34, 'Wall', 'ceatives', 'Solutions', 'wallcreativesolutions@gmail.com', NULL, '$2y$10$2bcacbi5fmCKai7sTZV/eOjFZjmnelbBXgolXGjAQMSDOPadAgdFG', NULL, 'staff', 'IFU', '32022143211082', 'Cotonou', '01 Bp 835', '99891818', NULL, NULL, NULL, '2023-01-12 10:14:23', '2023-01-12 10:14:23', NULL, 0, '2024-01-25'),
(35, 'AFFAGNON', 'Isidore', 'AFFAGNON', 'affagnonisidore@gmail.com', NULL, '$2y$10$bDLz0BlBg7cvOto0.2enCuiC0SzRqmbpkv/bg4ZJ298lP8ZFQxl6C', NULL, 'staff', 'NPI', '3831594589', 'Cotonou', 'AglaAkplomey', '96551401', NULL, NULL, NULL, '2023-01-28 18:13:46', '2023-01-28 18:13:46', NULL, 0, '2024-01-25'),
(38, 'sylvertrade', 'sylvestre', 'NATHAN', 'sylvertrade@gmail.com', NULL, '$2y$10$fQOlBQkblv.S.ghCPR8QGeaAvVkaOl.1QMYc7533haF9IB18JoaC2', NULL, 'staff', 'IFU', '0202112897225', 'cotonou', '64108383', '64198383', 'Conduire est une passion...', NULL, NULL, '2023-01-30 12:52:43', '2023-01-30 12:52:43', NULL, 0, '2024-01-25'),
(46, 'Amialofa', 'Germain', 'BADJAGOU', 'badjager@yahoo.fr', NULL, '$2y$10$uyrns13rP4uAbT8XKF.xlergZe38YppV6cNjCfO6VzM4AUF9VxFGS', NULL, 'staff', 'NPI', '2886246425', 'Cotonou', 'O8 BP926 Porto Novo', '97880471', NULL, NULL, NULL, '2023-02-20 12:27:19', '2023-02-20 12:27:19', NULL, 0, '2024-01-25'),
(47, 'yulia', 'Juliana', 'OTENIA', 'oteniajulie@gmail.com', NULL, '$2y$10$ONxTeuoK2l1nYxNKUnnYAuxmznb42okW5iN3Z3/zfj4itMWvYKVAa', NULL, 'staff', 'NPI', 'B0605240', 'Cotonou', 'C/590 Cotonou', '94942095', 'Rien', 'photo', NULL, '2023-03-02 14:26:34', '2023-03-02 14:34:27', NULL, 0, '2024-01-25'),
(49, 'AGBO', 'Fidèle', 'AGBO', 'francisbubel@gmail.com', NULL, '$2y$10$lsPoddyhRp3z3LGJWvQZuOZQmS4HCzjwpVLszwZn7RhdYygBpTP2u', NULL, 'staff', 'NPI', '201601915', 'Cotonou', '61648957', '61648957', 'Je suis dinamique et fiable en mon travail', NULL, NULL, '2023-03-09 09:38:21', '2023-03-09 09:38:21', NULL, 0, '2024-01-25'),
(50, 'wewal', 'Gwendolyn', 'Maynard', 'pesepepi@mailinator.com', NULL, '$2y$10$05UExHEAr2/LpAFzqZGVMOr.WXK9iacUhJhBKne5fhNx9oQwY53P6', NULL, 'staff', 'NPI', 'Consectetur totam do', 'Omnis sint obcaecat', 'Officiis deserunt se', '+1 (565) 185-7489', 'Amet consectetur q', NULL, NULL, '2023-03-10 16:27:48', '2023-03-10 16:27:48', NULL, 0, '2024-01-25'),
(51, 'iwaju.office@gmail.com', 'Arsene', 'LAWANI', 'iwaju.office@gmail.com', NULL, '$2y$10$kkvrkZkKRrIBQJwh6YU5meoZ1K5Oi054MO51eULZeSFuHnn7e99qG', NULL, 'staff', 'NPI', '8687355346564', 'Calavi', 'Calavi, Benin', '+22963399996', 'MoiMeme', NULL, NULL, '2023-03-11 19:18:44', '2023-03-11 19:18:44', NULL, 0, '2024-01-25'),
(52, 'issa', 'issa', 'issam', 'issa.lac92@gmail.com', NULL, '$2y$10$ShMsmlOu5Z/xgmF0Wy1Ik.5iJ3kwTgv.UE7MY5s9TUX7GEgM2xTv.', NULL, 'staff', 'IFU', '0202236902161', 'parakou', 'titirou', '94943703', 'dev', NULL, NULL, '2023-03-11 19:21:05', '2023-03-11 19:21:05', NULL, 0, '2024-01-25'),
(53, 'wanoqafo', 'Brennan', 'Winters', 'bevugig@mailinator.com', NULL, '$2y$10$UItKAgrCtQs5fi.7NgW6a.rim/e3IYCnsIyOcEs6HPiE54ntLD8zO', NULL, 'staff', 'IFU', 'In totam corrupti a', 'Ut soluta ipsum dolo', 'Dolorem consequatur', '+1 (208) 466-9803', 'Quia qui consectetur', NULL, NULL, '2023-03-11 20:18:59', '2023-03-11 20:18:59', NULL, 0, '2024-01-25'),
(54, 'Neerem Design', 'Nadjibatou', 'IBRAHIM', 'nadjibath.ibrahim@gmail.com', NULL, '$2y$10$NTl38dDAASYQLfy1Us.WQeiOK/Crv.bRKBqMTWPg7hqJadN/oAHdm', NULL, 'staff', 'NPI', '4655372883', 'Cotonou', 'Agla Hlazounto', '97895808', NULL, NULL, NULL, '2023-03-13 05:23:40', '2023-03-13 05:23:40', NULL, 0, '2024-01-25'),
(55, 'Claude', 'Claude Igor', 'GAKLI', 'gakliclaude@gmail.com', NULL, '$2y$10$vKAZ375dADMCbsekMBd.9uXqKL/FVzeKF9zON6PKu7ODUd916c1ma', NULL, 'staff', 'IFU', '0202370745533', 'Cotonou', 'Womey', '66815874', NULL, NULL, NULL, '2023-03-13 07:47:15', '2023-03-15 09:47:16', NULL, 0, '2024-01-25'),
(56, 'modestegodan', 'Modeste', 'Godan', 'modestegodan55@gmail.com', NULL, '$2y$10$NsXVrkcCHZ8.3n1pwL5YSuU5nHIF9MgWgxvzbDONwLDK6MBkiIMDm', NULL, 'staff', 'IFU', '378€9€(€+(_)_+_++', 'Cotonou', 'Bohicon', '52856106', 'Ouii', NULL, NULL, '2023-03-16 09:34:44', '2023-03-16 09:34:44', NULL, 0, '2024-01-25'),
(57, 'Ronel', 'Ronel', 'HOUNON', 'ronelhounonmailbusiness@gmail.com', NULL, '$2y$10$auUQsE608F1LsBoaSEF2HekwoxBA8sQwOspfKyIinqpQFCoI0ERnK', NULL, 'staff', 'NPI', 'Ouii', 'Parakou', '96221191', '96221191', 'Je suis propre', NULL, NULL, '2023-03-16 18:30:34', '2023-03-16 18:30:34', NULL, 0, '2024-01-25'),
(58, 'Romuald AKPOVI', 'Romuald', 'AKPOVI', 'rom6377@gmail.com', NULL, '$2y$10$pfuZjxvJbXYFr1SwILrSLurvlUZ/KUkeWaB5wiLdykdbt.SNYdNpi', NULL, 'staff', 'NPI', '201902776', 'Hêvié , Abomey-Calavi', '01BP 7625 Cotonou', '97694968', NULL, 'photo', NULL, '2023-03-22 15:29:13', '2023-03-22 15:36:41', NULL, 0, '2024-01-25'),
(62, 'ruf', 'ruf', 'ruf', 'rufisskedohounde@gmail.com', NULL, '$2y$10$cyQpXWEkiEe1qDyARcKJw.XsySbbRTK3XJW14UAybvEAYBlIGubj2', NULL, 'staff', 'IFU', '444', 'Bénin', 'Ben', 'rufisskedohounde@gmail.com', NULL, NULL, NULL, '2023-04-22 13:48:59', '2023-04-22 13:48:59', NULL, 0, '2024-01-25'),
(63, 'Anduran Cod', 'Anduran', 'CODJOVI', 'andurancodjovi@gmail.com', NULL, '$2y$10$m5P/KXKFxxtGoTs8IMeooe9EgbnVFKYb7l7nBBxnr3DabRXeXPuv2', NULL, 'staff', 'NPI', '250150584', 'Abomey-Calavi', 'Godomey Togoudo', '+229 94732196', 'Juriste en formation, militant dans la fondation (club) OHADA Bénin', NULL, NULL, '2023-05-24 05:40:30', '2023-05-24 05:40:30', NULL, 0, '2024-01-25'),
(64, 'blackgoku', 'Steeven', 'De Souza', 'stnoel54@gmail.com', NULL, '$2y$10$Lem6aCNRpkPqNKMbsEI97uQ8i0o5x4JKffwBa5ddDwnE6L/Zn/Oi.', NULL, 'staff', 'NPI', '15ff7689', 'SHEFFIELD', '44A', '07950 713444', NULL, NULL, NULL, '2023-06-02 15:34:52', '2023-06-02 15:34:52', NULL, 0, '2024-01-25'),
(65, 'Alassane', 'Alassane', 'CHABI', 'alassanechabi5@gmail.com', NULL, '$2y$10$epXmscX4tyJZDv50lP5xgufETm5TR.zArVDOWZLysYMVm94iZUgmm', 'qa4Jjp', 'staff', 'Type d\'identité', '255558856658', '12345678', 'Calavi', '65735082', NULL, NULL, NULL, '2023-06-06 08:58:03', '2024-03-10 00:03:48', 'fVZuZ8JGT7KqMbKj9tkrho:APA91bF2UodrPpu5kJXAlSBYQVMcgnl65TON7NKis-ozB0mb5e2LaNcsXSUpryDD2TGrEOr74JFIj5VK6usewMPJeTsI6t6MBWhuxF39F-nviPcxGfFLDU-JruKCqKW8kBE-uA_fM1UO', 0, '2024-01-25'),
(66, 'Service', 'Commercial', 'Service', 'commercial@otrade-company.com', NULL, '$2y$10$7dwuzaAuHaqFKxxQrtksteeRaq6nTdIeGdoExh991NElbqwlXVmDC', NULL, 'commercial', 'IFU', NULL, 'Cotonou', 'Houeyiho', NULL, 'Chargé du Marketing et de l\'action commercial', 'photo', NULL, NULL, '2024-03-18 10:25:13', 'f1OV-rnPJZo:APA91bFtrABjBPh2r1FI6A1SnrzOr24b7FV7gb06Sa2W_I28SZD-sVicuy9Z1XPG8gpo6ZYho6oDaAa4IUoxHuU52KsoHmTm27Jg-LZQ5AU3WyoHzJyC2Gq9Oo_gz8xU1zErtNGrmwWb', 0, '2024-01-25'),
(67, 'Logistique', 'Logistique', 'Service', 'logistique@otrade-company.com', NULL, '$2y$10$7dwuzaAuHaqFKxxQrtksteeRaq6nTdIeGdoExh991NElbqwlXVmDC', NULL, 'logistique', 'IFU', '0202011817578', 'Cotonou', 'Houeyiho', '52910001', 'Chargé de la logistique', '', NULL, NULL, '2024-04-09 12:50:45', 'fyBMPKsE4aw:APA91bFuxFxCMf-WgEGF8D4J3dFOt_kkqHMYFHDPb2j5f3sGLC3UDbagSa7n4Oog-PEaSMoMDQ7_XDiglt5iu2jyBKyIEK3d8ZciVvMRQIy7THQS93E2NE7ChJifpX-mqHeDtwWyDl6R', 0, '2024-01-25'),
(88, 'Test', 'Test', 'store', 'monkitinicaise@gmail.com', NULL, '$2y$10$2pvatY5KZHAd0Uq7q1G3X.E99yFWwK7XuxJ0a5JVRccu1CWIYLpWS', '975604', 'staff', 'IFU', '54786932', 'Cotonou', 'Abomey-Calavi', '60733221', 'Utilisateur', NULL, NULL, '2023-10-11 08:31:53', '2024-10-12 01:07:26', 'cKteCYMCcVJSGsBlNHcbbC:APA91bHLV9VblE_2yJll_XRv-U_MwVfF1emqzzHTxed0-re1sk8SP-Kp-ZQHaWab-TKa1evj06I-AjUIHGIgaShetIDo8iQX0YIpOBosCjf7s1x7tJ13Dt57fle_L5jtRrgBsUHNASyo', 117, '2024-01-25'),
(69, 'BioSublime', 'SAGNON', 'Adjara', 'adjasagnon81@gmail.com', NULL, '$2y$10$NZcZZBkVlsV0EmLbM.mGaeF07rI.j6Mj3SFkTOmN0mKlQ/OvvOXbS', NULL, 'staff', 'NPI', 'B9423924', 'Cotonou', 'Adjaha', '51.20.92.62', NULL, NULL, NULL, '2023-06-14 15:42:25', '2023-06-14 15:42:25', NULL, 0, '2024-01-25'),
(70, 'Anderson 17', 'Anderson', 'DEGBOEVI', 'degboevianderson@gmail.com', NULL, '$2y$10$IAo3iUNCXt0/LXnDEPmu/uzp88N8bSVMO19gfWFzO0mxbbRk1AQ9e', NULL, 'staff', 'NPI', '6970266731', 'COTONOU', 'ZOGBO', '96804309', 'La connaissance est une arme', NULL, NULL, '2023-06-15 06:13:27', '2024-02-15 14:19:11', 'eONuJ9AbvWk:APA91bEdKAmeb428zo9Wuerc-BMDShet0pFmAFwdPwzmWZZmAYMWAwTLEDh57OvS9h4xn1YGynEpURwOO6qpi4S_rXujfnitzhizdbnoBvZZpE1zGfYiJjlf43VFiNKhSUVD3Mw65wcr', 0, '2024-01-25'),
(71, 'Corneille', 'Corel', 'Bkle', 'bankolecorneille@gmail.com', NULL, '$2y$10$M8RVTl7e2QxnIBXWyTT7buxbBDCQbVbe7FdZinpPc.G0ec4CUVliq', NULL, 'staff', 'NPI', '4833932936', 'Porto-Novo', 'PN/DW/155', '52050591', NULL, NULL, NULL, '2023-07-09 12:59:57', '2023-07-09 12:59:57', NULL, 0, '2024-01-25'),
(72, 'gatigossou', 'Atigossou', 'Gilles Thibaut', 'gatigossou@gmail.com', NULL, '$2y$10$HOq8y8GYGUo7ghyZQdwCXObcMKt3ebHSxZqZCtLxRBYn7f7G7lEdO', NULL, 'staff', 'NPI', '1234567', 'Morges', 'Chemin de la grosse-pierre 11', '0789355654', NULL, NULL, NULL, '2023-07-14 21:28:53', '2023-07-14 21:28:53', NULL, 0, '2024-01-25'),
(73, 'PEREDICE', 'PEREDICE', 'ADANZOUNNON', 'sylvioadanzounnon@hotmail.fr', NULL, '$2y$10$0V0I/yXYFUBAA3wRHSGeQu5rOGKLp5qjUBjMZClUfuWiJb235Bt/W', NULL, 'staff', 'NPI', '3588181932', 'Cotonou', 'Fiyegnon maison FANDOHAN', '+33695134238', NULL, NULL, NULL, '2023-07-19 15:22:01', '2023-07-19 15:22:01', NULL, 0, '2024-01-25'),
(77, 'JB', 'Tchoagninou Jean Bosco', 'Awanou', 'jeanboscoawanou@gmail.com', NULL, '$2y$10$nUQ3dr.FHWBas0NZTiYATeC8eTouuyzTWtZaKmRi7Qj8eBVoplMJ6', NULL, 'staff', 'NPI', '0048211875', 'Abomey Calavi', '46/alledjo', '96493857', 'Je m\'appelle Jean Bosco AWANOU. Je conduis depuis prêt de trois ans. Je maîtrise plus ou moins le Bénin, Togo et le Ghana', 'photo', NULL, '2023-08-03 05:58:52', '2023-08-03 06:58:07', NULL, 0, '2024-01-25'),
(78, 'vd', 'bB', 'bB', 'allo@gmail.com', NULL, '$2y$10$lp6.0hmh9Gn/CobWJEJpROdMb4RV4rP7mjR.15Aa21jCu1XLYGdkW', NULL, 'staff', 'NPI', '9797979', 'vsh', 'sbbs', '65735082', NULL, NULL, NULL, '2023-08-07 12:38:34', '2023-08-07 12:38:34', NULL, 0, '2024-01-25'),
(79, 'SEWADE', 'Sokégbé Désire', 'SEWADE', 'sewadedsir@gmail.com', NULL, '$2y$10$L3AyrPJjovByIO5uTWk9iOcJ/ngm6ob57yw7GsL.1JRZUjF9KkASK', NULL, 'staff', 'NPI', '1796946262', 'Cotonou', 'c/1077 minonkpo', '97466642', NULL, NULL, NULL, '2023-08-14 14:17:30', '2023-08-14 14:17:30', NULL, 0, '2024-01-25'),
(80, 'AHISSOU', 'Ghislaine', 'AHISSOU', 'ghislaineahissou@gmail.com', NULL, '$2y$10$mDhXcICjlq3fHu8O6FsIKeEwjW7OHWTChJrmp3g1yKkW8CR2QOeJi', NULL, 'staff', 'Tye d\'identité', '255', 'Cotonou', 'Ghislainea869@gmail.com', '65735082', NULL, NULL, NULL, '2023-08-16 09:02:24', '2023-08-16 09:02:24', NULL, 0, '2024-01-25'),
(81, 'az', 'jfk', 'ru', 'ghislainea869@gmail.com', NULL, '$2y$10$UR9n4Bp01uUpgws4FxSYXO4Twenq16yyvhEoIh78fDNZCOv20vFLG', NULL, 'staff', 'NPI', '5888', 'fk', 'fk', '65735082', NULL, NULL, NULL, '2023-08-16 09:04:46', '2023-08-16 09:04:46', NULL, 0, '2024-01-25'),
(82, 'ruf', 'ruf', 'ruf', 'shadanak1990@gmail.com', NULL, '$2y$10$EBDgDsly01NciWf9nV7c4uk5zsAORq9vjXpY9aL3mKDd5XAmU4CSa', NULL, 'staff', 'NPI', '12358', 'ruf', 'ruf', '65735082', NULL, NULL, NULL, '2023-08-16 14:07:32', '2023-08-16 14:07:32', NULL, 0, '2024-01-25'),
(83, 'Appolinaire', 'Appolinaire', 'OTCHOUN', 'appo@otcho-center.com', NULL, '$2y$10$/Wc.T3.9bNYKph3/tb2VAu4bFn1WbPUKdeGuAv7VRDX8CSLfHBMzO', NULL, 'staff', 'NPI', '63968574', 'Parakou', 'Parakou', '65735082', NULL, NULL, NULL, '2023-08-22 08:25:12', '2023-08-22 08:25:13', NULL, 0, '2024-01-25'),
(84, 'Mme Sylvana', 'Sylvana', 'Sodabi', 'sissydedieu@gmail.com', NULL, '$2y$10$AQDODyrq7bAkzxfCmpp6A.bfJ9LEMzh8hqQFhV.4szJc3WPK/LeMW', NULL, 'staff', 'NPI', '8560529746', 'cotonou', 'zogbohoue', '65735082', NULL, NULL, NULL, '2023-08-22 14:38:35', '2023-08-22 14:38:35', NULL, 0, '2024-01-25'),
(85, 'O\'trade', 'Nina', 'Ahouangan', 'communication@otrade-company.com', NULL, '$2y$10$TiLOQ8VMRj/cHyw/zQvHb.XlVMXmadrRqunsfI6BAPR3NHIi79roO', NULL, 'staff', 'Tye d\'identité', '20400595490022', 'Cotonou', 'védoko', '65735082', NULL, NULL, NULL, '2023-08-30 05:43:17', '2023-08-30 05:43:17', NULL, 0, '2024-01-25'),
(86, 'Alou', 'Djalilou', 'Alou', 'aloudjalilou@gmail.com', NULL, '$2y$10$Or/oClNDlU/Xhfs9tmSRl.goUl.vqs8lvBDjsJiYey6fFEKzVBgMa', NULL, 'staff', 'NPI', '20780300300622', 'natitingou', 'natitingou', '65735082', NULL, NULL, NULL, '2023-09-04 08:30:47', '2023-09-04 08:30:47', NULL, 0, '2024-01-25'),
(89, 'oDzjvjXPWioB', 'oDzjvjXPWioB', 'oDzjvjXPWioB', 'kDdJpS.qctdtcw@virilia.life', NULL, '$2y$10$FoqNUmrPkNU7ctT3iyl9R.yqmwMA/2OdgNrvHBCfyy2MS4HSxTeAW', NULL, 'staff', 'NPI', 'cUCDKzywcLQCUEkSoXc', NULL, 'esIdlfOnvoa 29300', '156-194-50-86', 'cUCDKzywcLQCUEkSoXc', NULL, NULL, '2023-11-23 10:57:12', '2023-11-23 10:57:12', NULL, 0, '2024-01-25'),
(90, 'aoSJUdjuOHhhS', 'aoSJUdjuOHhhS', 'aoSJUdjuOHhhS', 'djWaOw.dqpbmjj@rottack.autos', NULL, '$2y$10$bQXSilWhDY6BwDssK3qjMORGoyeQKt38hoMCCn64rUPjOTnvpPoSK', NULL, 'staff', 'NPI', 'wASweMknqcjjlhhCiMJj', NULL, 'oXoFtJwFOf 32750', '136-361-82-50', 'wASweMknqcjjlhhCiMJj', NULL, NULL, '2023-12-05 03:36:43', '2023-12-05 03:36:43', NULL, 0, '2024-01-25'),
(91, 'Dannon Horracien', 'Horracien', 'Dannon', 'horraciendannon03@gmail.com', NULL, '$2y$10$/ls8Pq3n2LaKLyvGgGsyOujH8fhqdyASzghQpTrADb4P/pl1N5nQy', NULL, 'staff', 'NPI', '7494055974', 'Cotonou', 'Cotonou Agla', '65735082', NULL, NULL, NULL, '2023-12-12 15:52:02', '2023-12-12 15:52:16', 'ejbk6zKNTuyICaxHgJY-vE:APA91bF01x9wzSYP2wx33TogRnpu5k_gMlQWDaNqhw14laRBtsylxcxQghIylV8Sfes_JfzJ2KexaJyzuT6C2Xyx7X5y_lpAXAwdbnDcIQQLS_6S1R-iUAsC5TFwLncwGIrMgj_NXXNn', 0, '2024-01-25'),
(92, 'babacacajesus', 'CAca', 'BIG', 'babacacajesus@gmail.com', NULL, '$2y$10$JS9mlTEUzx2lJIucdf9BweT0PeT2Ky5cAQSVHUbMcOwjmChteyqze', NULL, 'staff', 'NPI', 'lacantine', 'COTONOU', 'cotonou', '97707701', NULL, NULL, NULL, '2024-01-16 07:02:00', '2024-01-16 07:02:00', NULL, 0, '2024-01-25'),
(93, 'Nadjime', 'BONI', 'BONI', 'boni@gmail.com', NULL, '$2y$10$dup13r5I6l8St4uepUSq7ux1f8mYXZI6YFqJl.evQlem6CYOxrbP2', NULL, 'staff', 'NPI', '254584', 'Calavi', 'Calavi', '65735082', NULL, NULL, NULL, '2024-01-25 21:28:20', '2024-01-25 21:28:20', NULL, 0, '2024-01-01'),
(94, 'Djadje Ousman', 'Ousman', 'Djadje', 'ousmandjadje313@gmail.com', NULL, '$2y$10$XAu6uLUlOYxjHDPua6XjQ.a4hBLOA9WvanYtYPRXLcC6RKM9Hlqje', '177388', 'staff', 'NPI', '3988871813', 'Calavi', 'Calavi/Aïtchédji maison Hounmènou /Cré 1286', '97610974', 'Salut moi c\'est Ousman je suis un chauffeur', NULL, NULL, '2024-02-08 08:13:59', '2024-05-03 05:33:49', 'f-wEJ3mvQHWL4oW_HWjhbp:APA91bFxrpjU2FvOWT4wdFpV877UlCCDtG4MkFPb3IV-Dqm-9J-7-wFGYZPZXfBGJ_Wlk3bkrZlwMb73x8qJbbftSwC4FbeM2fxrDmQsV4RsAfqtkVZEORCt9geqKcmMNn80ZF7pfAF5', 0, '2024-01-01'),
(95, 'Conducteur de véhicule', 'Achiraf', 'Ibrahim', 'ibrahimachraf4@gmail.com', NULL, '$2y$10$NCor6IDCy7MDiOHfA28ifOtXjw3biGMbtLIkqplGTSWsDovzvIi8y', NULL, 'staff', 'NPI', '20828560763322', 'Cotonou', 'Calavi', '96422487', NULL, NULL, NULL, '2024-02-08 11:29:13', '2024-02-08 11:29:13', NULL, 0, '2024-01-01'),
(96, 'KAKANOU', 'Marcellin', 'KAKANOU', 'kmmarcel@yahoo.fr', NULL, '$2y$10$qjG57A1oHL9rSCXMEHtrVusMS26kodmqJKheN9D/y2aDIq94IP6dW', NULL, 'staff', 'NPI', '8235338346', 'Abomey calavi', 'Cococodji', '97497844', 'Chauffeur', NULL, NULL, '2024-02-11 10:27:16', '2024-02-11 10:27:16', NULL, 0, '2024-01-01'),
(97, 'cbOAXW.hdwwqjd', 'Lyric', 'Lyric', 'cbOAXW.hdwwqjd@zetetic.sbs', NULL, '$2y$10$2/ZUFTIqdLQjot/R4/z2u.qxh2ThhCAG5qmu2qM605OMfLMq9X0qu', NULL, 'staff', 'NPI', 'Chris Cross', 'Salinas', '251 Pacheco', '957-400-84-76', 'Chris Cross', NULL, NULL, '2024-02-22 06:32:20', '2024-02-22 06:32:20', NULL, 0, '2024-01-01'),
(98, 'Mfjejdjw uUHHUUJdiwjdiwj твагРГРГРГашоаувауга jhduwifjefheufheuh eufhudfjhuhоарвоаруауаруг аРГРПРОРПРПРПавоыорр dhfhsdhsdhudhsfuHGHGH fhdhhhffh otrade-company.com', 'Mfjejdjw uUHHUUJdiwjdiwj твагРГРГРГашоаувауга jhduwifjefheufheuh eufhudfjhuhоарвоаруауаруг аРГРПРОРПРПРПавоыорр dhfhsdhsdhudhsfuHGHGH fhdhhhffh otrade-company.com', 'Mfjejdjw uUHHUUJdiwjdiwj твагРГРГРГашоаувауга jhduwifjefheufheuh eufhudfjhuhоарвоаруауаруг аРГРПРОРПРПРПавоыорр dhfhsdhsdhudhsfuHGHGH fhdhhhffh otrade-company.com', 'yasen.krasen.13+70879@mail.ru', NULL, '$2y$10$DnEultf4wAdNcQWtweux3e2hQOW35zOHUjukYR4Ah/9zZZexKiLuO', NULL, 'staff', 'IFU', 'Mfjejdjw uUHHUUJdiwjdiwj твагРГРГРГашоаувауга jhduwifjefheufheuh eufhudfjhuhоарвоаруауаруг аРГРПРОРПРПРПавоыорр dhfhsdhsdhudhsfuHGHGH fhdhhhffh #hostname', 'Mfjejdjw uUHHUUJdiwjdiwj твагРГРГРГашоаувауга jhduwifjefheufheuh eufhudfjhuhоарвоаруауаруг аРГРПРОРПРПРПавоыорр dhfhsdhsdhudhsfuHGHGH fhdhhhffh otrade-company.com', 'Homeless', '87384743742', 'Rockstar', NULL, NULL, '2024-03-19 07:24:59', '2024-03-19 07:24:59', NULL, 0, '2024-01-01'),
(99, 'Gisèle', 'Léa', 'NOUGBO', 'moufilea09@gmail.com', NULL, '$2y$10$1j0jLwY9UbuVw.lUUoN3HulS7jGJsM46AfQcAK7XyMNOoIBnPSo9q', NULL, 'staff', 'NPI', '94546286', 'Cotonou', 'fifadji', '65735082', NULL, NULL, NULL, '2024-04-03 13:23:28', '2024-04-30 06:37:37', 'ef8bXitCSgOXFXixfYJqZJ:APA91bHUNij32pYXWuSF-U0TlBw1yPj296ooDeBzNG-xnnIDTzTj1d8KBrigzEUs5zl_xRqe68W1xlgxfbCU059CJSQJRu5aL5lNwI_ShLniYrjRHw7Xvv8FtVWmhczz59Hw_q08JOs-', 0, '2024-01-01'),
(100, 'Titans', 'Olivier', 'AGOUNON', 'ahoholiv@gmail.com', NULL, '$2y$10$HA5lnBTjKVM8IoRZdexQ3.hQaOngA7xIjBLrzVn3q6d.I.yp0a3jW', NULL, 'staff', 'NPI', '3369220245', 'Cotonou', 'ahoholiv@gmail.com', '65735082', NULL, NULL, NULL, '2024-04-04 08:26:27', '2024-04-04 08:27:02', 'coJ9q5VDTaSYPTnT5L-eGx:APA91bEkaUuqmH5dPKNNp46lpYfQoOb92F9fuAXKT0KrVVC6omEwokKRRFM4ydSrnOv6F-YPDalkj1hiN81AEUzjOzOhFfIWHqZtYPRF0BSnrSl3E-EjOLuSPJqcz-brZxhxzL9VX5g2', 0, '2024-01-01'),
(101, 'mounvi cosme', 'cosme', 'Mounvi', 'cosmemounvi22@gmail.com', NULL, '$2y$10$df2jRteiIKeJM.5kSBruUOjdYnVETEs/DNHL9ulaK08kVauQ0EnGa', '335462', 'staff', 'Tye d\'identité', '95123185', 'cotonou', 'zogbohoue', '65735082', NULL, NULL, NULL, '2024-04-04 08:54:40', '2024-04-04 09:08:47', NULL, 0, '2024-01-01'),
(102, 'Mouss', 'Christel', 'AVANON', 'moussavn@gmail.com', NULL, '$2y$10$s9vZ0PBMhcFA3QqHPfkAYOHlCDj4Dm/dTlobVmxHhxstw7/JHm6AS', NULL, 'staff', 'NPI', '7619827926', 'Cotonou', 'Cotonou', '65735082', NULL, NULL, NULL, '2024-04-17 10:27:43', '2024-04-17 10:27:55', 'eJqWoGOxQLGkxEnxZvh-td:APA91bEEd2s_NWhY6IifQ1KexxI2whFnuzmEaXW6WpMdbQ_X6w94Uh6ftg9PxTwN6xOt0Wr6Uei6JAIwIHj5eggXAVckqacsPSPONQtLDBEWGnsuhniPw4GrktauOLgHpdnI_lSGkXob', 0, '2024-01-01'),
(103, 'Kifa', 'Georgy', 'AHO', 'ahoueyageorgette@gmail.com', NULL, '$2y$10$bWk0wXsn53f3ZIBzFjpQYeXj4yj0Ll8Ym7J08LmFH/bZwrTcbxuhG', NULL, 'staff', 'Type d\'identité', '02012710083061', 'cotonou', 'Dandji', '65735082', NULL, NULL, NULL, '2024-04-18 10:15:35', '2024-04-23 12:51:46', 'ezXrOnaVRGismMbk4nm13m:APA91bGPsqrs1Id_tEmKxagfxaJ5VsAZAG7mgg7soPPZVrmVreFuJciMigD5e9rmWdKOpT5Yle9MvyegSKmbdJUNk3PvfCV8nqQV0C8-trZhXgWricdhF4OMB17LRLZH4ZZqsBhRX1r6', 0, '2024-01-01'),
(104, 'kdigit', 'KEVIN', 'd\'ALMEIDA', 'dalmeidakevin910@gmail.com', NULL, '$2y$10$J.ImWcLEv6c6SsYdCBpAZ.ucw3nCPU4kel5zm0O6I3llN6.r1Qxwa', NULL, 'staff', 'Tye d\'identité', '90553557', 'OUIDAH', 'pahou', '65735082', NULL, NULL, NULL, '2024-04-24 07:04:16', '2024-04-24 07:04:59', 'edabzWvnQzWiU4W9sL-W1Y:APA91bEUavq2QeG2MTMy6lShO8wYv7d8SjdFk1u3-Yen82IktG_hajc_xQGRwBiZt4Pa2TjRAsjQnGScUqt2iPbR6Q6ovUO_hEUixc1iy21srvSSK0OGuFSV8Hscb5SPd32ma0H4pZYu', 0, '2024-01-01'),
(105, 'TAKRI', 'Boliga Casimir', 'TAKRI', 'casimirtakri@gmail.com', NULL, '$2y$10$1pQXehCZe3n0kDxVXVlGZ.Y1WG111V0jdnz5PyPvtAGOzpzkF4TL6', NULL, 'staff', 'Tye d\'identité', '+22967056905', 'Abidjan', 'ganhi', '65735082', NULL, NULL, NULL, '2024-04-24 10:15:40', '2024-04-24 10:16:49', 'dcXDA2-yQP6Z5Wu5kom76w:APA91bG0rSU5fzD7SKwskHRe9bLJiicPGco1dASiRLpU7ualor6GekBi0Jb4_7tsJZs_a5vu4V8Jo6fmuvwvLqLQCc8c1BWItEsLiElxp_SIJj3GmVmklVKvNNFihsbCEaRMYftbwoBp', 0, '2024-01-01'),
(106, 'TINO', 'Nafiou', 'TINO', 'nafiou531@gmail.com', NULL, '$2y$10$ITVjX/LEvAFKH5T.2KcuFOtGimB/xleUDl3xiUY.ylYGoaQXJO3ny', NULL, 'staff', 'Tye d\'identité', '67879149', 'Malanville', 'Copernic', '65735082', NULL, NULL, NULL, '2024-04-24 10:40:49', '2024-04-24 10:40:59', 'dV4NSEhbTg-6OI5W5TbTxn:APA91bHeD_gOGcIlhDKQSB3GuS9fcJ4Z3y8IVifuzijRkKpOOKwYNv4u6w8X4UFfINWBm9cEmIkMj-lDadq9aRGu_Fl9qKQWsky2UDR1qBug0OHvKhCkRQxpSBIwBW2V8lK5Xs9hqn9e', 0, '2024-01-01'),
(107, 'Carlos', 'Carlos', 'AVOHOU', 'carlospremier69@gmail.com', NULL, '$2y$10$9TIeigO4du2OtIRmHj2ThO3GbbEtfmpSSqES6pYzFdj1fQGFhJzga', '098170', 'staff', 'NPI', '851985', 'Cotonou', 'Agla', '65735082', NULL, NULL, NULL, '2024-04-27 16:58:45', '2024-04-27 17:49:57', 'csyP1hNPRXWRbJtj6YDW2t:APA91bFIOvsCPc5UCPt3O0iaciU4HK6Cp6n4offScEcxjzcRxAAFHthtYNv64QUtEaFcU_UyA7P3crPgIagGo7NeBJOQR8JqQ6wS_UHpIdYfVM0amNSo5zM-G_af6FBfITMdpzDeqyQ9', 0, '2024-01-01'),
(108, 'lauréat', 'Laureat', 'Noutayi', 'lolonoutayi@gmail.com', NULL, '$2y$10$.SX9pkjEEwi9Klm690X.POar/ER0V1senauZ6mIf5w59pZ6K5tR52', NULL, 'staff', 'NPI', '2603421201', 'Calavi', 'cococodji Sédjé Maison Koumado', '65735082', NULL, NULL, NULL, '2024-04-29 13:23:16', '2024-04-29 13:23:54', 'fRzY2qoTSg2ETL_bB_mMeq:APA91bEMIBIw1VQOYBG4eTm7Bh_TJTIQOMiRs99nSbltOp3JJcDn3krsULIk2FltBnNouiZXhumthI0GABaOEOmHgYoSNskzq4CV831YGx3lOKETirH4kYYhuDk_BSR5L0YGLI5aZz2c', 0, '2024-01-01'),
(109, 'sodji', 'Ahlonko k. Ferly', 'sodji', 'ferlysodji64@gmail.com', NULL, '$2y$10$Lj61pkKH7oQ5DG6jHxX12uuKZ1qABHtfAx37.6pK8JuEUgp1MA.7W', NULL, 'staff', 'IFU', '0202011828631', 'Cotonou', 'zogbo /maison  mounirou', '65735082', NULL, NULL, NULL, '2024-05-02 08:59:44', '2024-05-02 09:15:38', 'dCvRYInnRiSJhQVX705c7G:APA91bG-xc55ZxTCX6o0mU1ph0wW1yJHREpfj4UMHD5ec3MCcASNKqtE3hUGU_LNzXl4YRMBKl3SCqaPLDStqAD1lpFe8RzQwPu9C01KRjqDVbm9ptImjv3CpzDQiazBvq1PF58uvU6I', 0, '2024-01-01'),
(110, 'gaziroma76', 'romarick', 'gazard', 'gaziroma76@gmail.com', NULL, '$2y$10$vYFvS2RQzhrnPkHutjNjWOGU7uxh2vyUgsY8IAtR6xq41jhc7s7Ju', NULL, 'staff', 'Tye d\'identité', '20032809152122197610', 'paris', '4 place du marché', '65735082', NULL, NULL, NULL, '2024-05-02 17:04:33', '2024-05-02 17:04:33', NULL, 0, '2024-01-01');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `bonuses`
--
ALTER TABLE `bonuses`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_booking_car_foreign` (`booking_car`),
  ADD KEY `bookings_booking_user_foreign` (`booking_user`);

--
-- Index pour la table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cars_car_category_foreign` (`car_category`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `drivers_driver_user_foreign` (`driver_user`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedbacks_feedback_user_foreign` (`feedback_user`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Index pour la table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_payment_booking_foreign` (`payment_booking`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `request_cars`
--
ALTER TABLE `request_cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_cars_category_id_foreign` (`category_id`),
  ADD KEY `request_cars_user_id_foreign` (`user_id`);

--
-- Index pour la table `request_drivers`
--
ALTER TABLE `request_drivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_drivers_user_id_foreign` (`user_id`);

--
-- Index pour la table `r_r_cars`
--
ALTER TABLE `r_r_cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `r_r_cars_car_id_foreign` (`car_id`),
  ADD KEY `r_r_cars_request_id_foreign` (`request_id`);

--
-- Index pour la table `r_r_drivers`
--
ALTER TABLE `r_r_drivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `r_r_drivers_driver_id_foreign` (`driver_id`),
  ADD KEY `r_r_drivers_request_id_foreign` (`request_id`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `alertes`
--
ALTER TABLE `alertes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;
--
-- AUTO_INCREMENT pour la table `bonuses`
--
ALTER TABLE `bonuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
--
-- AUTO_INCREMENT pour la table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=297;
--
-- AUTO_INCREMENT pour la table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;
--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT pour la table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT pour la table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT pour la table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=753;
--
-- AUTO_INCREMENT pour la table `request_cars`
--
ALTER TABLE `request_cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;
--
-- AUTO_INCREMENT pour la table `request_drivers`
--
ALTER TABLE `request_drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
--
-- AUTO_INCREMENT pour la table `r_r_cars`
--
ALTER TABLE `r_r_cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=138;
--
-- AUTO_INCREMENT pour la table `r_r_drivers`
--
ALTER TABLE `r_r_drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

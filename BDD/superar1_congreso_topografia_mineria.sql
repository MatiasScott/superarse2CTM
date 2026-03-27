-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 18-02-2026 a las 15:01:45
-- Versión del servidor: 8.0.45
-- Versión de PHP: 8.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `superar1_congreso_topografia_mineria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `archivo_ruta` varchar(255) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'pendiente',
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `hora_entrada` timestamp NULL DEFAULT NULL,
  `hora_salida` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id`, `nombres`, `apellidos`, `correo`, `telefono`, `cedula`, `categoria`, `archivo_ruta`, `estado`, `fecha_registro`, `hora_entrada`, `hora_salida`) VALUES
(5, 'Matias', 'Valdivieso', 'matias.valdivieso@superarse.edu.ec', '0963796633', '1725433203', 'Comunidad Superarse', NULL, 'aprobado', '2025-08-28 21:01:11', '2025-09-16 20:42:27', '2025-09-16 20:47:41'),
(7, 'Díaz Tipan', 'Jorge Luis', 'jorge.diaz@superarse.edu.ec', '0987522623', '1709985459', 'Comunidad Superarse', NULL, 'pendiente', '2025-08-29 13:18:46', NULL, NULL),
(8, 'Carlos Andrés', 'Romero Nieves', 'romeroandres955@gmail.com', '0994392978', '0929239408', 'Comunidad Superarse', NULL, 'pendiente', '2025-08-29 15:37:03', NULL, NULL),
(9, 'VIETIC', 'CIA LTDA', 'vietic@vieticcl.com', '+593983314477', '1790984710001', 'publico general', NULL, 'pendiente', '2025-09-01 17:45:30', NULL, NULL),
(10, 'PAULO FERNANDO', 'ALBARRASIN VEINTIMILLA', 'paulo.albarrasin@superarse.edu.ec', '0988190770', '1713420154', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-01 17:46:02', NULL, NULL),
(11, 'Sisa Kimberly', 'Tanguila Chimbo', 'sisa.tanguila@superarse.edu.ec', '0998686729', '1501190548', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-01 21:10:21', NULL, NULL),
(12, 'Daniel', 'Chiguano', 'ddchiguano@gmail.com', '09939024585', '1727481010', 'publico general', NULL, 'pendiente', '2025-09-02 18:36:04', NULL, NULL),
(16, 'Jorge Walter', 'Altafuya Nevarez', 'jorge.altafuya@superarse.edu.ec', '0993794003', '0801862731', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-03 00:14:19', NULL, NULL),
(33, 'Miguel Alejandro', 'Rodriguez Arevalo', 'miguel.rodriguez@superarse.edu.ec', '0967966967', '1401006521', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-03 00:51:46', NULL, NULL),
(36, 'KEVIN ALEXANDER', 'BAUTISTA CHILE', 'kevin.bautista@superarse.edu.ec', '0987651068', '1719153791', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-03 10:49:59', NULL, NULL),
(40, 'Kenig Gabriel', 'Montero Ortiz', 'ken.mon.ort@gmail.com', '0995329039', '1600620213', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-03 20:48:42', NULL, NULL),
(41, 'Carlos Augusto', 'Yanza Miranda', 'carlos.yanza@superarse.edu.ec', '0979277997', '0604877092', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-03 21:28:57', NULL, NULL),
(49, 'Anthony Freddy', 'Gualan Jaramillo', 'anthony.gualan@superarse.edu.ec', '0983503536', '0705855542', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-04 13:38:18', NULL, NULL),
(50, 'Daniela Estefanía', 'López Camino', 'ventas1@instyopt.com', '0993306931', '1726034604', 'publico general', NULL, 'pendiente', '2025-09-04 15:12:01', NULL, NULL),
(51, 'Paul Andrés', 'Arévalo Noguera', 'paul_andres5@outlook.es', '0988741701', '1400752612', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-04 22:20:25', NULL, NULL),
(52, 'Cristian Ricardo', 'Churaco Caiza', 'churacocristian70@gmail.com', '0999001306', '1728575968', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-04 23:21:08', NULL, NULL),
(56, 'Karla Paulina', 'Pardo Cuenca', 'karpaulina.kl@gmail.com', '0985473303', '1104171093', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-05 01:54:20', NULL, NULL),
(57, 'LILIANA ALEXANDRA', 'CURIMILMA CHAMBA', 'liliana.curimilma@superarse.edu.ec', '0981634251', '1900809730', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-05 18:28:56', NULL, NULL),
(58, 'Manuel heriberto', 'Quishpe Paredes', 'manucuyspe@gmail.com', '0992737239', '0502024631', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-06 13:05:14', NULL, NULL),
(59, 'HECTOR HUGO', 'OROZCO RUIZ', 'hehugor@gmail.com', '0999733865', '1724312994', 'Comunidad Superarse', 'uploads/doc_68cc0f2c4b585.jpeg', 'aprobado', '2025-09-06 19:33:44', NULL, NULL),
(60, 'ERMEL OLMEDO', 'VALAREZO MURILLO', 'ermelvalarezo2019@gmail.com', '0980119345', '0703251884', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-07 03:21:25', NULL, NULL),
(61, 'Oscar Fabián', 'Maiza Siza', 'oscarmaiza89@gmail.com', '0939571604', '1804751384', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-07 19:11:07', NULL, NULL),
(63, 'Stalin Alejandro', 'Bastidas Paredes', 'bastidasstalin3@gmail.com', '0984871522', '1720068160', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-08 03:23:49', NULL, NULL),
(64, 'Rosa Esperanza', 'Fajardo Reinoso', 'rf3716532@gmail.com', '0985837808', '0106291586', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-08 12:24:46', NULL, NULL),
(76, 'Edwin Eduardo', 'Zumba Veintimilla', 'infocadlatacunga@gmail.com', '0999814657', '0501736300', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-08 15:08:39', NULL, NULL),
(90, 'Carlos Xavier', 'Lavayen Escobar', 'xlavayen10@hotmail.com', '0996355493', '2100118211', 'Comunidad Superarse', 'uploads/doc_68cc0ef35eeca.jpeg', 'aprobado', '2025-09-09 17:02:30', NULL, NULL),
(95, 'RIGOBERTO EFRÉN', 'CÁRDENAS OBANDO', 'corecad2@hotmail.es', '0994990336', '0400884490', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-09 22:30:24', NULL, NULL),
(96, 'Ricardo David', 'Díaz Araque', 'ricardodiazaraque@gmail.com', '0998902455', '1720534351', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-10 02:49:48', NULL, NULL),
(107, 'Miguel Angel', 'Peña Merchan', 'miguelangelpe1993@gmail.com', '0959636166', '1725734410', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-10 18:32:02', NULL, NULL),
(108, 'Angel Miguel', 'Vique Simbaña', 'ange.vique@superarse.edu.ec', '0984790982', '1719663526', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-10 19:22:39', NULL, NULL),
(109, 'Kevin Alexis', 'Pila Lidioma', 'pilalidioma@gmail.com', '0984328833', '0550206767', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 00:20:39', NULL, NULL),
(116, 'Washinton Eddy', 'BRITO CHIRIBOGA', 'eddybrito123@gmail.com', '0983021693', '1900753136', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 01:21:14', NULL, NULL),
(117, 'Jostyn Steven', 'Carrasco Merchan', 'jostyn.carrasco@superarse.edu.ec', '0991815588', '0106157613', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 02:12:01', NULL, NULL),
(118, 'Yolanda Maribel', 'Guanuchi Chimbo', 'yolandamaribel44@gmail.com', '0988852681', '1401069495', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 11:45:06', NULL, NULL),
(119, 'Diego', 'Loza', 'roeilo@yahoo.es', '0983353748', '1714596606', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 16:12:30', NULL, NULL),
(120, 'Jorge Anibal', 'Pillajo Pillajo', 'criminalistico12345@hotmail.com', '0987438950', '1712246469', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 16:13:43', NULL, NULL),
(121, 'Angélica Piedad', 'Valdiviezo Sánchez', 'angelica.valdiviezo@superarse.edu.ec', '0990900341', '1950103919', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 16:14:01', NULL, NULL),
(122, 'Juan José', 'Campoverde Rodríguez', 'campoverdejuanjose87@gmail.com', '0978724965', '0106292345', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-11 16:15:44', NULL, NULL),
(123, 'Aaron Jheremy', 'García Trelles', 'agarcia@sachayaya.com', '0982521451', '2200515068', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-11 16:18:57', NULL, NULL),
(124, 'Jorge Andrés', 'Garzón Flores', 'jorge.garzon@superarse.edu.ec', '0988213907', '1002784971', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 16:21:26', NULL, NULL),
(127, 'DIEGO', 'PERALTA', 'diegocar_777@hotmail.com', '0961288932', '0105423305', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-11 17:07:21', NULL, NULL),
(130, 'Edison Javier', 'Chuchuca Macas', 'javierchuchuca93@gmail.com', '0994632543', '1950151256', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-11 17:48:03', NULL, NULL),
(131, 'Christian Stalin', 'Correa Tinoco', 'cristiansct@hotmail.com', '0967850811', '1713918710', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-11 22:16:20', NULL, NULL),
(132, 'Ivan Calixto', 'Tsamaraint Atamaint', 'ivantsamaraint@yahoo.es', '0986142594', '1400797286', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-12 13:46:42', NULL, NULL),
(133, 'MARCO VINICIO', 'LLIVIZACA PAUTA', 'marcopauta_04@icloud.com', '0982514866', '0106252166', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-12 14:54:46', NULL, NULL),
(137, 'Enner Faby', 'Jaramillo Girón', 'ennerjg1996@gmail.com', '0967496953', '1900816222', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-12 16:45:25', NULL, NULL),
(138, 'marcos joel', 'sanmartin mastian', 'marcos.sanmartin@superarse.edu.ec', '0969191746', '1725530321', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-12 16:48:43', NULL, NULL),
(139, 'Jhonny Javier', 'Guallpa Morocho', 'jhonnyg-2016@hotmail.com', '0960558025', '1400752190', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-12 17:12:23', NULL, NULL),
(140, 'Diego Marcelo', 'Vargas Gómez', 'dv366657@gmail.com', '0980583028', '0504136318', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-12 17:29:08', NULL, NULL),
(141, 'Jorge Marcelo', 'Calderon  Moreno', 'centropolitecnico.1@gmail.com', '0981993086', '1600387706', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-12 17:40:37', NULL, NULL),
(142, 'Nifa Magaly', 'Sanchez Saraguro', 'nifa.sanchez@superarse.edu.ec', '0988554258', '0940596307', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-12 17:52:40', NULL, NULL),
(143, 'ALVARO ANDRES', 'ANGAMARCA SOLANO', 'andres_angamarca@hotmail.com', '0982569298', '1002503553', 'publico general', NULL, 'pendiente', '2025-09-12 20:17:52', NULL, NULL),
(144, 'Luis Alfonso', 'Tobar Subia Contento', 'luistob.178@gmail.com', '0993513971', '1002444196', 'publico general', NULL, 'pendiente', '2025-09-12 21:04:51', NULL, NULL),
(145, 'Luis Alonso', 'Escobar Jimenez', 'laej110166@gmail.com', '0979666608', '0501498646', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-13 04:42:03', NULL, NULL),
(146, 'Flavio Alejandro', 'Montero vega', 'flavio.montero@superarse.edu.ec', '0961410324', '0301266722', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-13 16:17:59', NULL, NULL),
(147, 'Luis Alfonso', 'Meneses Toro', 'luismeneses2018@gmail.com', '0985501476', '2100563036', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-13 18:36:19', NULL, NULL),
(148, 'Claudio Ramon', 'Tapia Pintado', 'claudiotp1986@gmail.com', '0989662774', '0704658152', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-14 21:07:34', NULL, NULL),
(189, 'Darlyn Paul', 'Garcés Chávez', 'darlyn.garces@superarse.edu.ec', '0997860237', '1500987787', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-15 12:08:47', NULL, NULL),
(190, 'Joel Vicente', 'Moreno Granda', 'joe0967581561@gmail.com', '0967581571', '1104447360', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-15 13:23:06', NULL, NULL),
(191, 'OLGER GERMAN', 'USHIÑA', 'olger.ushina@superarse.edu.ec', '0984712921', '1709344053', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-15 15:45:54', NULL, NULL),
(210, 'Carlos Javier', 'Sanmartin Sanmartin', 'cjavier90.js@gmail.com', '0984753702', '0104947015', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-15 17:14:03', NULL, NULL),
(218, 'Jonathan Enrique', 'Carrillo Silva', 'jonathan.carrillo@superarse.edu.ec', '0983946229', '1720291333', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-15 20:10:49', NULL, NULL),
(220, 'Maximo', 'Arteta', 'maximo1998arteta@gmail.com', '0989182542', '1950007748', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-15 23:49:48', NULL, NULL),
(221, 'Erick Mateo', 'Fajardo Otavalo', 'chinomat349@gmail.com', '0959104140', '0106045253', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-16 00:19:27', NULL, NULL),
(222, 'Fabian Alfonso', 'Ceballos Claros', '12noviembre1997fabian@gmail.com', '0988869897', '2100962857', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 00:21:36', NULL, NULL),
(224, 'Gilver Antonio', 'Saavedra Ortiz', 'gilver.saavedra@superarse.edu.ec', '0969898388', '1104618507', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 00:24:23', NULL, NULL),
(225, 'Robinson Fernando', 'Herrera Sánchez', 'robinherrerasanchez16@gmail.com', '0967238301', '0941137622', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-16 00:24:23', NULL, NULL),
(226, 'Dixon Keddyr', 'Castillo Palacios', 'keddyrcastillo87@hotmail.com', '0996174083', '1900534585', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 00:59:39', NULL, NULL),
(227, 'Carlos Eduardo', 'Vaca Triviño', 'carlos_eduard1994p@hotmail.com', '0980168647', '2101108484', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 01:20:57', NULL, NULL),
(230, 'Nixon Javier', 'Duarte Jimenez', 'nixonjavierduartejimenez@yahoo.com', '0991156509', '1900895754', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 13:40:33', NULL, NULL),
(231, 'Alex', 'Armijos', 'alex.armijos@superarse.edu.ec', '0994173052', '1711726818', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 14:03:47', NULL, NULL),
(232, 'Jason Rodrigo', 'Caiza Rojas', 'jasoncaizarojas@gmail.com', '0993957448', '1805541222', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-16 15:10:00', NULL, NULL),
(240, 'David Esteban', 'Andrade Dahua', 'davidandrade.da@hotmail.com', '0989443269', '1722683941', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 16:04:36', NULL, NULL),
(299, 'ROSA MAYLI', 'CHUMAPI ENTSAKUA', 'chrosamayli@gmail.com', '0967959384', '1900887702', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 19:21:27', NULL, NULL),
(300, 'JORLY XAVIER', 'GAONA RODRIGUEZ', 'xgaona.355@gmail.com', '0981627191', '1106045782', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-16 23:17:04', NULL, NULL),
(302, 'Ariel Luis', 'Valenzuela Tapia', 'ariel.valenzuela@superarse.edu.ec', '0993849239', '1150677290', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 00:24:00', NULL, NULL),
(315, 'Jhonn', 'Pogo', 'jhonnpg@gmail.com', '0986286563', '1104596745', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 12:54:06', NULL, NULL),
(317, 'Jiphson Rodrigo', 'Guerrón Ponce', 'poncerodrigo606@gmail.com', '0986161559', '1150637021', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 14:13:28', NULL, NULL),
(318, 'Bryan Andres', 'Macias Sinchez', 'bmaciassinches@gmail.com', '0939518948', '0106261639', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-17 14:37:45', NULL, NULL),
(319, 'Pedro Jacob', 'Remache Toapanta', 'jacobrt-85@outlook.es', '0988982910', '1722024716', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 14:43:33', NULL, NULL),
(320, 'Andrea Yamileth', 'Ligña Cruz', 'andrea.ligna@superarse.edu.ec', '0969163006', '1755907548', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 14:45:34', NULL, NULL),
(321, 'Patricio', 'Maldonado Quinchuquí', 'patricio.maldonado@superarse.edu.ec', '0988127895', '1002413282', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 14:50:02', NULL, NULL),
(322, 'Gipson Antonio', 'Intriago Aveiga', 'gipson.intriago@superarse.edu.ec', '0990458517', '2300203227', 'colegio de topografos', NULL, 'pendiente', '2025-09-17 15:26:31', NULL, NULL),
(323, 'Luis Miguel', 'Panchi Medina', 'luis.panchi@superarse.edu.ec', '0996479584', '1726185364', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-17 15:41:24', NULL, NULL),
(324, 'Jairo', 'Vivanco', 'jairo.vivanco@superarse.edu.ec', '0990667989', '1104813678', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-17 15:43:40', NULL, NULL),
(352, 'Angelo Arturo', 'Rosero Tutillo', 'ange.qzh@gmail.com', '0979236107', '1724141401', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-17 16:55:04', NULL, NULL),
(353, 'Jennifer', 'Demera Lucas', 'jennifer.demera@superarse.edu.ec', '0962901154', '1314287366', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-17 16:59:11', NULL, NULL),
(354, 'LUIS WLADIMIR', 'REZA GONZALEZ', 'wladireza@gmail.com', '0969679812', '1712257979', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 17:12:18', NULL, NULL),
(357, 'Edwin Santiago', 'Michilena Proaño', 'am.tecnico.juridico@gmail.com', '0962908891', '1716254600', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 17:20:29', NULL, NULL),
(373, 'GUIDO ROBERTO', 'MONTOYA GUAMAN', 'patitog-cu@hotmail.com', '0991081539', '1900579143', 'Comunidad Superarse', 'uploads/doc_68cc0e9c0a2c6.jpeg', 'aprobado', '2025-09-17 19:17:16', NULL, NULL),
(374, 'Julio César', 'Figueroa Suárez', 'topografias-47@hotmail.com', '0985753588', '1719729160', 'colegio de topografos', NULL, 'aprobado', '2025-09-17 20:50:33', NULL, NULL),
(376, 'SILVA HERRERA', 'CELIO RICARDO', 'ricardolicen6@gmail.com', '0985449154', '0605377241', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 21:09:34', NULL, NULL),
(377, 'CARLOS PATRICIO', 'INGA CONDOR', 'patrick_inga@yahoo.com', '0968223526', '0503073439', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 22:13:00', NULL, NULL),
(379, 'Frank Jefrey', 'Mashiant Juep', 'frankjuep2004@gmail.com', '0989342061', '1400960488', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-17 23:37:20', NULL, NULL),
(385, 'Rafael Geovany', 'Guallpa Gonzalez', 'rafael.gualpa@superarse.edu.ec', '0983386151', '0301582276', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-18 00:50:15', NULL, NULL),
(386, 'MARCOS OSWALDO', 'HURTADO MACAO', 'cosmarhurtado@gmail.com', '0992033358', '1400563969', 'Comunidad Superarse', NULL, 'aprobado', '2025-09-18 00:53:03', NULL, NULL),
(393, 'Bryan Javier', 'Ordóñez Montoya', 'ordonezbi23@gmail.com', '0984323171', '1723303390', 'publico general', NULL, 'pendiente', '2025-09-18 01:38:42', NULL, NULL),
(394, 'Víctor Andrés', 'Vaca Rivadeneyra', 'victorvr.1987@gmail.com', '0984647173', '1500514961', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-18 02:26:05', NULL, NULL),
(396, 'Carina Elizabeth', 'Vicente Gaona', 'Carinavicente14@gmail.com', '0979433352', '1105257784', 'publico general', NULL, 'pendiente', '2025-09-18 02:51:34', NULL, NULL),
(407, 'RICHARD JAVIER', 'ACONDA TANA', 'riconda18@gmail.com', '0983878109', '1724790603', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-18 04:40:34', NULL, NULL),
(411, 'Jhandry Alexander', 'Abarca Tenesaca', 'jhandryalexa.00@gmail.com', '0989862932', '1900845064', 'Comunidad Superarse', 'uploads/doc_68cb92fd25ad4.jpg', 'pendiente', '2025-09-18 05:05:01', NULL, NULL),
(416, 'Victor  Ulpiano', 'Shuguli Aconda', 'victor_shuguli@hotmail.com', '0989142272', '1725969560', 'Comunidad Superarse', 'uploads/doc_68cc014f04b35.jpeg', 'aprobado', '2025-09-18 12:55:43', NULL, NULL),
(449, 'Cesar Alexander', 'Agreda Jiménez', 'cesaralexanderagredajimenez@gmail.com', '0990896358', '1900698414', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-18 14:54:04', NULL, NULL),
(450, 'BYRON DAVID', 'CRIOLLO CÉSPEDES', 'byroncriollo123@gmail.com', '0994486464', '1805042130', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-29 21:36:27', NULL, NULL),
(451, 'Edison Fernando', 'Jami Casa', 'fernjami_08@hotmail.com', '0969071400', '0503986853', 'Comunidad Superarse', NULL, 'pendiente', '2025-09-29 21:43:52', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `created_at`) VALUES
(3, 'congresoCTM2025', 'SuperarseCTM2025', '2025-08-22 20:50:34');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD KEY `idx_correo` (`correo`),
  ADD KEY `idx_cedula` (`cedula`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=452;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

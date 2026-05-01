-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-05-2026 a las 01:09:06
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
-- Base de datos: `farmacia_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `categoria` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen_url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `stock`, `categoria`, `descripcion`, `imagen_url`) VALUES
(1, 'Caja 100 Guantes de Nitrilo Azul Talla S', 99.00, 0, 'Higiene', NULL, 'https://www.adioffice.cl/cdn/shop/files/GUANILAS01-CAJA-GUANTES-NITRILO-S-POLVO-AZUL-S_1024x1024.jpg?v=1719413536'),
(4, 'Barbijo N95 de la marca 3M plegable', 700.00, 0, 'Dispositivos médicos', NULL, 'https://www.segutecnica.com/downloads/3m-9820-respirador-n95-segutecnica.png'),
(5, 'Alcohol al 70% Guabirá de un litro', 13.00, 0, 'Dispositivos médicos', NULL, 'https://icnorteb2c.vteximg.com.br/arquivos/ids/155924-600-600/Alcohol-Guabira-1-Lt-1-187.jpg?v=637345691529670000'),
(6, 'Alcohol Isopropílico 99,9% de 250 ml', 25.00, 0, 'Dispositivos médicos', NULL, 'https://epyelectronica.com/wp-content/uploads/Alcohol-250ml.jpg'),
(7, 'Nivea Milk Nutritiva de 220 ml', 32.00, 0, 'Cuidado de la piel', NULL, 'https://locatelvenezuela.vtexassets.com/arquivos/ids/185369/2116536.jpg?v=638634704593030000'),
(8, 'Crema Nivea Soft 100ml', 25.00, 0, 'Cuidado de la piel', NULL, 'https://farmacorp.com/cdn/shop/files/4005808890590_1200x1200.jpg?v=1775708787'),
(9, 'Nosotras Invisible Clásica de 10 unidades', 14.00, 0, 'Salud femenina', NULL, 'https://farmacorp.com/cdn/shop/files/7702027494512_1200x1200.jpg?v=1769024969'),
(11, 'Toallitas Nosotras Naturales Buenas Noches de 10 unidades', 18.00, 0, 'Salud femenina', NULL, 'https://farmacorp.com/cdn/shop/files/350252_700x700.jpg?v=1769024969'),
(12, 'Protectores diarios Kotex de 15 unidades', 10.00, 0, 'Salud femenina', NULL, 'data:image/jpeg;base64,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'),
(13, 'Preservativos Pantera Classic Original', 5.00, 98, 'Planificación Familiar', 'Es un método anticonceptivo de barrera hecho de látex natural. Esta versión \"Classic\" se caracteriza por ser lisa, con paredes paralelas y lubricada para mayor comodidad y seguridad.', 'https://farmacorp.com/cdn/shop/files/110664_1200x1200.jpg?v=1717011652'),
(14, 'Preservativos Pantera Chocolate Ultra Texturado', 8.60, 500, 'Planificación Familiar', 'Es un preservativo de látex de caucho natural que combina un aroma a chocolate con una superficie \"ultra texturada\" (punteada y acanalada) diseñada para aumentar la estimulación. El empaque contiene 3 unidades.', 'https://farmacorp.com/cdn/shop/files/7775110000082_1200x1200.jpg?v=1714441645'),
(15, 'Preservativos Pantera Gold Premium', 9.40, 49, 'Planificación Familiar', 'Es un preservativo de látex natural, liso y lubricado, que se distingue por su color dorado metalizado. Cada empaque individual contiene 3 unidades.', 'https://amarket.com.bo/cdn/shop/files/7771100000759_1200x1200.jpg?v=1712344431'),
(16, 'Preservativos Pantera Gold Premium', 9.40, 50, 'Planificación Familiar', 'Es un preservativo de látex natural, liso y lubricado, que se distingue por su color dorado metalizado. Cada empaque individual contiene 3 unidades.', 'https://amarket.com.bo/cdn/shop/files/7771100000759_1200x1200.jpg?v=1712344431'),
(17, 'Preservativos Pantera Classic Original (Caja Grande)', 45.00, 24, 'Planificación Familiar', 'Método anticonceptivo de barrera fabricado en látex de caucho natural, lubricado, con paredes paralelas y superficie lisa para mayor resistencia y sensibilidad. Esta presentación en caja vertical suele contener 24 unidades (8 paquetes de 3).', 'https://farmaciastelchi.com/wp-content/uploads/2026/03/M02011.png'),
(18, 'Prueba de embarazo Femtest Cassette', 22.00, 47, 'Planificación Familiar', 'Es un test de diagnóstico rápido que utiliza un dispositivo tipo \"cassette\" y un gotero para mayor precisión en la muestra de orina. Detecta la hormona hCG y ofrece resultados claros en solo 3 minutos con una alta fiabilidad.', 'https://scontent.fsrz1-1.fna.fbcdn.net/v/t39.30808-6/482319887_974057121483967_4293414524300394019_n.jpg?stp=dst-jpg_p526x296_tt6&_nc_cat=111&ccb=1-7&_nc_sid=13d280&_nc_ohc=dBA8mnzwN9kQ7kNvwF3LMPG&_nc_oc=AdofJMhGkuSefWAJgGO7VvOq8hPUUmrA-QVPYA8c0ywqb9uO48VfzMQ_Q-7-uJFqvVYoYtXUq_JmAHt1uupe_QvR&_nc_zt=23&_nc_ht=scontent.fsrz1-1.fna&_nc_gid=q3DkTqYVz0h58_rDJwkyaw&_nc_ss=7b2a8&oh=00_Af1u9PakLazL0Z1L6_OoL1mES7y_MS_wRvi3kEFmlxToEQ&oe=69F81D42'),
(19, 'Prueba de embarazo Femtest Plus (Midstream)', 45.00, 44, 'Planificación Familiar', 'Es un test de diagnóstico de alta sensibilidad en formato \"lapicero\" o flujo directo. Permite realizar la prueba directamente en el chorro de orina, lo que la hace la opción más higiénica y cómoda, ofreciendo resultados en 3 minutos.', 'https://scontent.fsrz1-2.fna.fbcdn.net/v/t39.30808-6/482026053_974058094817203_6099233608571889030_n.jpg?stp=dst-jpg_p526x296_tt6&_nc_cat=107&ccb=1-7&_nc_sid=13d280&_nc_ohc=dTEGnm8079QQ7kNvwHsz8Qz&_nc_oc=Ado81ITTNFpRV29JyRqkngalmxFcBDibvYEEN4Y0gZITaxGCqEqgg1HbKSuF2aXIZHDbCljutiU8bV9aDE-niP8R&_nc_zt=23&_nc_ht=scontent.fsrz1-2.fna&_nc_gid=g-uwz3ihG3412udFHFEMLg&_nc_ss=7b2a8&oh=00_Af3W0Zz3eLOOp3WTeqAbdkgp6T4ccTP_uDaLHQYHOjQbdA&oe=69F8021A'),
(20, 'Prueba de embarazo Femtest Strip', 15.00, 48, 'Planificación Familiar', 'Es un test de diagnóstico en formato de tira reactiva (strip). Incluye un pequeño recipiente para recolectar la orina, donde se debe sumergir la tira hasta la marca indicada para obtener el resultado en pocos minutos.', 'https://scontent.fsrz1-1.fna.fbcdn.net/v/t39.30808-6/469880403_2097421187353237_614463181835384237_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=13d280&_nc_ohc=yDiqJih0XzEQ7kNvwHlO-r2&_nc_oc=AdrvG-gLGEaS5QirIucxke72X_N-D3M9GelUwcidB4FHmF7CoW1EfX3vbVud8hf3T6xLWRGn0PGRMzDrxgPgk2Ey&_nc_zt=23&_nc_ht=scontent.fsrz1-1.fna&_nc_gid=kLVyazLOJb1caotgCFIMOg&_nc_ss=7b2a8&oh=00_Af096w-Ne3RlJzNPtSyjJwlHB_YgmLHvxehEL4qiPg2fFQ&oe=69F80CAE'),
(21, 'Protector Solar Facial Neutrogena Sun Fresh Hydro Boost FPS 50', 95.00, 24, 'Cuidado de la Piel', 'Es un protector solar facial de textura fluida y ultraligera que se absorbe rápidamente sin dejar sensación grasosa. Está formulado con ácido hialurónico y tecnología Helioplex, lo que proporciona una alta protección contra los rayos UVA/UVB mientras mantiene la piel hidratada.', 'https://farmacorp.com/cdn/shop/files/7891010256449_223x223.jpg?v=1777435659'),
(22, 'Asepxia Carbón Detox (Limpiador Exfoliante Purificante)', 48.00, 11, 'Cuidado de la Piel', 'Es un limpiador facial formulado con carbón activado y ácido salicílico, diseñado para pieles mixtas con imperfecciones. Su acción exfoliante ayuda a combatir puntos negros, prevenir granitos y realizar una limpieza profunda de los poros.', 'https://farmacorp.com/cdn/shop/files/7798140259435_480x480.jpg?v=1744609281'),
(23, 'Cicatricure Gel Cicatrices', 135.00, 12, 'Cuidado de la Piel', 'Es un gel formulado con el complejo Regenerare Complex diseñado para mejorar gradualmente la apariencia, textura y color de cicatrices causadas por cirugías, lesiones, quemaduras, acné y estrías.', 'https://farmacorp.com/cdn/shop/files/650240001864_480x480.jpg?v=1717011399'),
(24, 'Enjuague Bucal Listerine Sandía & Menta', 38.00, 72, 'Higiene', 'Es un antiséptico bucal sin alcohol que ofrece una frescura suave con sabor a sandía y menta. Ayuda a eliminar hasta el 99.9% de los gérmenes que causan el mal aliento y la placa bacteriana, brindando hasta 24 horas de protección.', 'https://farmacorp.com/cdn/shop/files/7891010257521_480x480.jpg?v=1777436520'),
(25, 'Venditas Adhesivas Nexcare (Caja de 30 unidades)', 25.00, 48, 'Primeros Auxilios', 'Son parches adhesivos diseñados para proteger heridas pequeñas, cortes o raspaduras. Son de un material flexible y transpirable que permite que la piel se recupere mientras la mantiene protegida del sucio y las bacterias.', 'https://farmacorp.com/cdn/shop/files/074343608704_480x480.jpg?v=1769026776'),
(26, 'Venditas Transparentes Doctor Cure (Caja de 500 unidades)', 160.00, 12, 'Primeros Auxilios', 'Son venditas adhesivas estériles y resistentes al agua con un diseño transparente. Cuentan con ventilación y una gasa que no se pega a la herida, lo que facilita su retiro.', 'https://farmacorp.com/cdn/shop/files/074343608209_480x480.jpg?v=1769026777'),
(27, 'Tónico Inti SC (Sin Cafeína)', 35.00, 36, 'Vitaminas', 'Es un jarabe reconstituente que contiene una combinación de aminoácidos y vitaminas del complejo B. Está diseñado para combatir el agotamiento físico y mental, mejorar la concentración y fortalecer el sistema inmunológico sin utilizar estimulantes como la cafeína.', 'https://fsa.bo/productos/04622-01.jpg'),
(28, 'Vitasang VITA (Tónico Antianémico)', 40.00, 30, 'Vitaminas', 'Es un suplemento mineral y vitamínico formulado con sulfato ferroso, glicerofosfato de sodio y hemoglobina. Está indicado para el tratamiento y prevención de la anemia, estados de debilidad general y deficiencia de hierro.', 'https://vita.com.bo/wp-content/uploads/VITASANG-JARABE-425.jpg'),
(29, 'Paracetamol 500 mg (Laboratorio Mintlab)', 45.00, 36, 'Analgésicos', 'Es un medicamento analgésico (para aliviar el dolor) y antipirético (para reducir la fiebre). Esta presentación específica es un fármaco bioequivalente que contiene 96 comprimidos.', 'https://farmacorp.com/cdn/shop/files/7800063111438_472x472.jpg?v=1714442496'),
(30, 'Paracetamol 500 mg (Laboratorio Chile / LCh).', 40.00, 12, 'Analgésicos', 'Medicamento analgésico y antipirético utilizado para aliviar dolores leves a moderados y reducir la fiebre. Esta presentación es bioequivalente y la caja contiene 80 comprimidos.', 'https://farmacorp.com/cdn/shop/files/7800007806222_472x472.jpg?v=1714442360'),
(31, 'Ibuprofeno 400 mg (Laboratorio La Santé)', 60.00, 12, 'Analgésicos', 'Es un medicamento antiinflamatorio no esteroideo (AINE) que funciona como analgésico y antipirético. Es ideal para aliviar dolores inflamatorios (como musculares, de muelas o menstruales), además de reducir la fiebre y la inflamación.', 'https://farmacorp.com/cdn/shop/files/7703763270620_472x472.jpg?v=1714439761'),
(32, 'Recolector de Leche Materna Lansinoh', 210.00, 6, 'Infantil', 'Es un extractor manual fabricado en silicona 100% de grado alimenticio. Funciona mediante succión natural para recolectar la leche del pecho contrario mientras el bebé amamanta, evitando desperdicios. Incluye una base con ventosa para evitar derrames y una correa ajustable para el cuello.', 'https://farmacorp.com/cdn/shop/files/44677507004_480x480.jpg?v=1717011141');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `rol` enum('admin','cliente') DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `user`, `pass`, `rol`) VALUES
(1, 'admin', '123', 'admin'),
(2, 'Tadeo', 'sc.6178747', ''),
(3, 'jadefc', '8158157', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `productos_detalle` text NOT NULL,
  `estado` enum('Pendiente','Pagado','Entregado') DEFAULT 'Pagado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

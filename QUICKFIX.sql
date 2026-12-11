-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-11-2026 a las 20:06:20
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
-- Base de datos: `quickfix_db2`
--
CREATE DATABASE IF NOT EXISTS `quickfix_db2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `quickfix_db2`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--

CREATE TABLE `administrador` (
  `id_administrador` int(11) NOT NULL COMMENT 'Identificador único del administrador',
  `cargo` varchar(80) DEFAULT NULL COMMENT 'Cargo o función del administrador dentro de la plataforma',
  `estado` tinyint(1) NOT NULL COMMENT 'Estado del administrador: 1 = activo, 0 = inactivo',
  `fecha_registro` datetime NOT NULL COMMENT 'Fecha y hora en que la persona se registró como administrador',
  `PERSONA_id_persona` int(10) UNSIGNED NOT NULL COMMENT 'Persona a la que corresponde el perfil de administrador (llave foránea a PERSONA, relación 1:1)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administrador`
--

INSERT INTO `administrador` (`id_administrador`, `cargo`, `estado`, `fecha_registro`, `PERSONA_id_persona`) VALUES
(1, 'Coordinadora de soporte', 1, '2026-10-16 13:50:17', 10),
(2, 'Administrador general', 1, '2026-10-16 13:50:17', 11);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivos`
--

CREATE TABLE `archivos` (
  `id_archivo` int(11) NOT NULL COMMENT 'Identificador único del archivo',
  `id_tipo_archivo` int(11) NOT NULL COMMENT 'Identificador del tipo de archivo (imagen, documento, etc.). No tiene llave foránea porque el modelo no incluye una tabla de tipos de archivo',
  `nombre_original` varchar(255) NOT NULL COMMENT 'Nombre original del archivo tal como lo subió el usuario',
  `mime_type` varchar(100) NOT NULL COMMENT 'Tipo MIME del archivo (por ejemplo, image/png o application/pdf)',
  `tamano_bytes` int(11) NOT NULL COMMENT 'Tamaño del archivo en bytes',
  `fecha_carga` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se subió el archivo; por defecto la fecha actual',
  `fecha_eliminacion` datetime DEFAULT NULL COMMENT 'Fecha y hora de eliminación lógica (borrado suave); NULL si el archivo sigue disponible',
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que subió el archivo (llave foránea a usuarios)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `barrio`
--

CREATE TABLE `barrio` (
  `id_barrio` int(11) NOT NULL COMMENT 'Identificador único del barrio',
  `nombre_barrio` varchar(45) DEFAULT NULL COMMENT 'Nombre del barrio',
  `localidad_id_localidad` int(11) NOT NULL COMMENT 'Localidad a la que pertenece el barrio (llave foránea a localidad)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `barrio`
--

INSERT INTO `barrio` (`id_barrio`, `nombre_barrio`, `localidad_id_localidad`) VALUES
(2293, 'Ginebra', 1),
(2294, 'Los Cedros Oriental', 1),
(2295, 'Cedro Narvaez', 1),
(2296, 'La Estrellita III', 1),
(2297, 'Estrella del Norte', 1),
(2298, 'Escuela de Infanteria', 1),
(2299, 'Escuela de Caballeria I', 1),
(2300, 'La Pradera Norte', 1),
(2301, 'San Jose de Usaquen', 1),
(2302, 'Usaquen', 1),
(2303, 'Bosque de Pinos I', 1),
(2304, 'San Antonio Norte', 1),
(2305, 'Santa Ana', 1),
(2306, 'Segundo Contador', 1),
(2307, 'La Estrellita', 1),
(2308, 'El Rocio Norte', 1),
(2309, 'Escuela de Caballeria II', 1),
(2310, 'La Calleja', 1),
(2311, 'Country Club', 1),
(2312, 'El Contador', 1),
(2313, 'La Granja Norte', 1),
(2314, 'La Carolina', 1),
(2315, 'Caobos Salazar', 1),
(2316, 'Cedritos', 1),
(2317, 'Tibabita Rural', 1),
(2318, 'Canaima', 1),
(2319, 'La Uribe', 1),
(2320, 'Molinos Norte', 1),
(2321, 'La Estrellita I', 1),
(2322, 'Los Cedros', 1),
(2323, 'Cedro Salazar', 1),
(2324, 'Barrancas', 1),
(2325, 'Barrancas Norte', 1),
(2326, 'La Liberia', 1),
(2327, 'Santa Teresa', 1),
(2328, 'Bosque de Pinos', 1),
(2329, 'Torca I', 1),
(2330, 'Torca Rural I', 1),
(2331, 'Torca Rural II', 1),
(2332, 'Bosque de Pinos III Rural', 1),
(2333, 'Bosque de Pinos III', 1),
(2334, 'Paramo', 1),
(2335, 'Tibabita', 1),
(2336, 'San Cristobal Norte', 1),
(2337, 'Paramo Urbano I', 1),
(2338, 'Paramo III Rural', 1),
(2339, 'San Gabriel Norte', 1),
(2340, 'San Gabriel Norte II', 1),
(2341, 'Torca II', 1),
(2342, 'Buenavista', 1),
(2343, 'Tibabita I', 1),
(2344, 'Verbenal San Antonio', 1),
(2345, 'Mirador del Norte', 1),
(2346, 'Tibabita Rural I', 1),
(2347, 'San Antonio Noroccidental', 1),
(2348, 'El Cerezo', 1),
(2349, 'El Toberin', 1),
(2350, 'El Vervenal', 1),
(2351, 'Barrancas Oriental Rural', 1),
(2352, 'La Cita', 1),
(2353, 'Las Delicias del Carmen II Sector', 1),
(2354, 'Las Orquideas', 1),
(2355, 'Santa Barbara Occidental', 1),
(2356, 'El Redil', 1),
(2357, 'Paramo II Rural', 1),
(2358, 'Las Margaritas', 1),
(2359, 'Acacias Usaquen', 1),
(2360, 'Santa Barbara Oriental', 1),
(2361, 'Rincon del Chico', 1),
(2362, 'Bella Suiza', 1),
(2363, 'Lisboa', 1),
(2364, 'Santa Bibiana', 1),
(2365, 'Santa Ana Occidental', 1),
(2366, 'Ginebra II', 1),
(2367, 'Santa Barbara Central', 1),
(2368, 'Horizontes Norte', 1),
(2369, 'Barrancas Oriental', 1),
(2370, 'Santa Cecilia Puente Norte', 1),
(2371, 'San Patricio', 1),
(2372, 'El Chico', 2),
(2373, 'Lago Gaitan', 2),
(2374, 'Siberia Rural', 2),
(2375, 'Sucre', 2),
(2376, 'Chico Norte II Sector', 2),
(2377, 'Cataluña', 2),
(2378, 'Seminario', 2),
(2379, 'Chapinero Central', 2),
(2380, 'Siberia II', 2),
(2381, 'Emaus', 2),
(2382, 'El Refugio II', 2),
(2383, 'El Bagazal', 2),
(2384, 'La Esperanza', 2),
(2385, 'Pardo Rubio I', 2),
(2386, 'Paramo Rural V', 2),
(2387, 'Bellavista', 2),
(2388, 'Ingemar Oriental I', 2),
(2389, 'Siberia', 2),
(2390, 'Ingemar', 2),
(2391, 'Antiguo Country', 2),
(2392, 'Los Rosales', 2),
(2393, 'El Refugio', 2),
(2394, 'Paramo IV', 2),
(2395, 'Paramo I Rural', 2),
(2396, 'Paramo I', 2),
(2397, 'Granada', 2),
(2398, 'San Luis Altos del Cabo Rural II', 2),
(2399, 'Espartillal', 2),
(2400, 'El Nogal', 2),
(2401, 'Marly', 2),
(2402, 'Siberia Urbano', 2),
(2403, 'San Isidro Rural II', 2),
(2404, 'El Paraiso', 2),
(2405, 'Ingemar I', 2),
(2406, 'Bosque Calderon', 2),
(2407, 'Pardo Rubio', 2),
(2408, 'Paramo Urbano', 2),
(2409, 'Maria Cristina', 2),
(2410, 'La Salle', 2),
(2411, 'Las Acacias', 2),
(2412, 'Ingemar Oriental Rural', 2),
(2413, 'Quinta Camacho', 2),
(2414, 'San Isidro Rural', 2),
(2415, 'Chico Norte', 2),
(2416, 'San Luis Altos del Cabo Rural', 2),
(2417, 'Juan XXIII', 2),
(2418, 'El Retiro', 2),
(2419, 'Chico Norte III Sector', 2),
(2420, 'Porciuncula', 2),
(2421, 'Chapinero Norte', 2),
(2422, 'La Cabrera', 2),
(2423, 'El Refugio I', 2),
(2424, 'Siberia Central', 2),
(2425, 'La Perseverancia', 3),
(2426, 'San Martin', 3),
(2427, 'Ramirez', 3),
(2428, 'Girardot', 3),
(2429, 'San Bernardino', 3),
(2430, 'La Peña Rural', 3),
(2431, 'Parque Nacional', 3),
(2432, 'La Capuchina', 3),
(2433, 'La Macarena', 3),
(2434, 'Santa Ines', 3),
(2435, 'Lourdes', 3),
(2436, 'Veracruz', 3),
(2437, 'El Dorado', 3),
(2438, 'La Alameda', 3),
(2439, 'Las Nieves', 3),
(2440, 'Sagrado Corazon', 3),
(2441, 'Samper', 3),
(2442, 'La Perseverancia I', 3),
(2443, 'Bosque Izquierdo', 3),
(2444, 'San Diego', 3),
(2445, 'Hoya Teusaca', 3),
(2446, 'El Guavio', 3),
(2447, 'Parque Nacional Oriental', 3),
(2448, 'El Rocio', 3),
(2449, 'La Pena', 3),
(2450, 'Los Laches', 3),
(2451, 'La Merced', 3),
(2452, 'Las Cruces', 3),
(2453, 'San Francisco Rural', 3),
(2454, 'Altamira', 4),
(2455, 'Juan Rey (La Paz)', 4),
(2456, 'Nueva Delhi', 4),
(2457, 'Tibaque I', 4),
(2458, 'Ramajal', 4),
(2459, 'Molino Rural', 4),
(2460, 'Las Guacamayas I', 4),
(2461, 'Villa De Los Alpes', 4),
(2462, 'Altos Del Poblado', 4),
(2463, 'La Gloria Occidental', 4),
(2464, 'Veinte De Julio', 4),
(2465, 'Bello Horizonte', 4),
(2466, 'San Martin Sur', 4),
(2467, 'San Blas II', 4),
(2468, 'Villa De Los Alpes I', 4),
(2469, 'La Maria', 4),
(2470, 'Velodromo', 4),
(2471, 'San Cristobal Sur', 4),
(2472, 'Sosiego', 4),
(2473, 'Las Gaviotas', 4),
(2474, 'San Rafael Usme', 4),
(2475, 'Quinta Ramos', 4),
(2476, 'Vitelma', 4),
(2477, 'Molinos De Oriente', 4),
(2478, 'Villabel', 4),
(2479, 'Nariño Sur', 4),
(2480, 'Santa Rita Sur Oriental', 4),
(2481, 'Santa Ines Sur', 4),
(2482, 'Arboleda Santa Teresita', 4),
(2483, 'Barcelona Sur', 4),
(2484, 'Canada O Güira', 4),
(2485, 'Cordoba', 4),
(2486, 'Tibaque Urbano', 4),
(2487, 'Aguas Claras I', 4),
(2488, 'San Jose Sur Oriental', 4),
(2489, 'Modelo Sur', 4),
(2490, 'Montebello', 4),
(2491, 'Aguas Claras', 4),
(2492, 'Villa Del Cerro', 4),
(2493, 'Hoya San Cristobal', 4),
(2494, 'Tibaque', 4),
(2495, 'La Victoria', 4),
(2496, 'Primero de Mayo', 4),
(2497, 'El Triangulo', 4),
(2498, 'Tibaque III', 4),
(2499, 'Las Guacamayas IV', 4),
(2500, 'Las Guacamayas II', 4),
(2501, 'Los Libertadores', 4),
(2502, 'Altos Del Zipa', 4),
(2503, 'Ciudad Londres I', 4),
(2504, 'Las Guacamayas III', 4),
(2505, 'Bosque De Los Alpes', 4),
(2506, 'Los Alpes', 4),
(2507, 'Calvo Sur', 4),
(2508, 'Los Laureles Sur Oriental I', 4),
(2509, 'Atenas', 4),
(2510, 'La Belleza', 4),
(2511, 'Quindio', 4),
(2512, 'Bellavista Sur', 4),
(2513, 'Granada Sur', 4),
(2514, 'El Pinar', 4),
(2515, 'Colmena I Los Pinares', 4),
(2516, 'San Isidro', 4),
(2517, 'Yomasa', 4),
(2518, 'Santa Ana Sur', 4),
(2519, 'Las Mercedes', 4),
(2520, 'Altos Del Zuque', 4),
(2521, 'Buenos Aires', 4),
(2522, 'La Gloria Oriental', 4),
(2523, 'Santa Ines Sur II', 4),
(2524, 'Las Lomas', 4),
(2525, 'La Arboleda Rural', 4),
(2526, 'Suramerica', 4),
(2527, 'Monte Carlo', 4),
(2528, 'Chiguaza Urbano', 4),
(2529, 'San Vicente', 4),
(2530, 'San Pedro', 4),
(2531, 'Moralba', 4),
(2532, 'San Javier', 4),
(2533, 'San Blas', 4),
(2534, 'Puente Colorado', 4),
(2535, 'Las Brisas', 4),
(2536, 'Nueva Gloria', 4),
(2537, 'El Paraiso', 4),
(2538, 'Villa Anita', 5),
(2539, 'Bolonia', 5),
(2540, 'Salazar Usme', 5),
(2541, 'El Refugio I', 5),
(2542, 'El Uval Rural', 5),
(2543, 'Los Soches', 5),
(2544, 'El Portal Del Divino', 5),
(2545, 'El Nevado', 5),
(2546, 'Alaska', 5),
(2547, 'San Benito', 5),
(2548, 'Chisaca', 5),
(2549, 'El Pedregal', 5),
(2550, 'Serranias', 5),
(2551, 'Tihuaque Rural', 5),
(2552, 'Antonio Jose De Sucre', 5),
(2553, 'Barranquillita', 5),
(2554, 'El Bosque', 5),
(2555, 'Gran Yomasa', 5),
(2556, 'La Requilina Rural II', 5),
(2557, 'El Nuevo Portal II Rural', 5),
(2558, 'La Aurora', 5),
(2559, 'Nuevo San Andres', 5),
(2560, 'Pepinitos', 5),
(2561, 'Yomasa Norte', 5),
(2562, 'San Felipe de Usme', 5),
(2563, 'Charala', 5),
(2564, 'La Fiscala', 5),
(2565, 'Las Violetas', 5),
(2566, 'Brisas del Llano', 5),
(2567, 'San Juan Bautista', 5),
(2568, 'La Comuna', 5),
(2569, 'San Felipe de Usme Rural', 5),
(2570, 'Ciudad Londres Rural', 5),
(2571, 'El Bosque Sur Oriental Rural Iii', 5),
(2572, 'La Esperanza Sur I', 5),
(2573, 'Tibaque Sur', 5),
(2574, 'Porvenir', 5),
(2575, 'Los Arrayanes', 5),
(2576, 'Curubital', 5),
(2577, 'Juan Rey Sur', 5),
(2578, 'El Hato', 5),
(2579, 'Usminia', 5),
(2580, 'Centro Usme', 5),
(2581, 'El Bosque Sur Oriental Rural I', 5),
(2582, 'El Curubo', 5),
(2583, 'Santa Librada', 5),
(2584, 'Juan Jose Rondon I', 5),
(2585, 'Tibaque II', 5),
(2586, 'Olarte', 5),
(2587, 'Comuneros', 5),
(2588, 'Arrayan', 5),
(2589, 'Los Andes', 5),
(2590, 'Tocaimita Sur', 5),
(2591, 'Desarrollo Brazuelos', 5),
(2592, 'La Marichuela', 5),
(2593, 'Bolonia I', 5),
(2594, 'Portal Rural II', 5),
(2595, 'Tocaimita Oriental I', 5),
(2596, 'La Esperanza Sur', 5),
(2597, 'La Orquidea de Usme', 5),
(2598, 'El Bosque Sur Oriental Rural II', 5),
(2599, 'Liliana', 5),
(2600, 'Villa Diana', 5),
(2601, 'La Andrea', 5),
(2602, 'El Nuevo Portal', 5),
(2603, 'San Pedro Sur', 5),
(2604, 'La Cabaña', 5),
(2605, 'La Regadera', 5),
(2606, 'El Bosque Central', 5),
(2607, 'Las Violetas Rural', 5),
(2608, 'El Porvenir De Los Soches', 5),
(2609, 'Chiguaza Rural', 5),
(2610, 'Serranias I', 5),
(2611, 'Monteblanco', 5),
(2612, 'Las Margaritas', 5),
(2613, 'La Requilina', 5),
(2614, 'El Salteador', 5),
(2615, 'Desarrollo Brazuelos I', 5),
(2616, 'Chuniza', 5),
(2617, 'Arrayanes I', 5),
(2618, 'La Requilina Rural', 5),
(2619, 'Centro Usme Rural I', 5),
(2620, 'Tocaimita Oriental', 5),
(2621, 'Los Olivares', 5),
(2622, 'El Portal Urbano', 5),
(2623, 'Dona Liliana', 5),
(2624, 'La Union', 5),
(2625, 'Arrayanes V', 5),
(2626, 'La Huerta', 5),
(2627, 'Puerta Al Llano De Usme', 5),
(2628, 'El Nevado II', 5),
(2629, 'Chapinerito', 5),
(2630, 'El Uval', 5),
(2631, 'Tunjuelito', 5),
(2632, 'El Nuevo Portal II', 5),
(2633, 'Fiscala Alta', 5),
(2634, 'Centro Usme Urbano', 5),
(2635, 'Villa Israel', 5),
(2636, 'Granada Sur', 5),
(2637, 'Santa Librada Norte', 5),
(2638, 'La Esperanza De Usme', 5),
(2639, 'El Virrey', 5),
(2640, 'Puerta Al Llano Rural', 5),
(2641, 'Centro Usme Rural', 5),
(2642, 'El Progreso Usme', 5),
(2643, 'Danubio II', 5),
(2644, 'Tihuaque', 5),
(2645, 'Duitama', 5),
(2646, 'Danubio', 5),
(2647, 'La Reforma', 5),
(2648, 'Centro Usme Rural II', 5),
(2649, 'El Pedregal II', 5),
(2650, 'El Bosque Central I', 5),
(2651, 'La Fiscala Norte', 5),
(2652, 'El Tuno', 5),
(2653, 'Tunjuelito', 6),
(2654, 'Fatima', 6),
(2655, 'area Artilleria', 6),
(2656, 'Isla del Sol', 6),
(2657, 'Abraham Lincoln', 6),
(2658, 'Nuevo Muzu', 6),
(2659, 'San Vicente Ferrer', 6),
(2660, 'El Carmen', 6),
(2661, 'Samore', 6),
(2662, 'Tunal Oriental', 6),
(2663, 'Muzu', 6),
(2664, 'Parque El Tunal', 6),
(2665, 'Venecia', 6),
(2666, 'Venecia Occidental', 6),
(2667, 'San Carlos', 6),
(2668, 'San Benito', 6),
(2669, 'Escuela General Santander', 6),
(2670, 'Parcela El Porvenir', 7),
(2671, 'San Bernardino XVIII', 7),
(2672, 'San Pablo Bosa', 7),
(2673, 'El Corzo Rural', 7),
(2674, 'San Antonio', 7),
(2675, 'Santa Fe Bosa', 7),
(2676, 'Jimenez de Quesada II Sector', 7),
(2677, 'Gualoche', 7),
(2678, 'Argelia II', 7),
(2679, 'Bosa Nova El Porvenir', 7),
(2680, 'Osorio X', 7),
(2681, 'San Martin', 7),
(2682, 'Olarte', 7),
(2683, 'La Cabaña', 7),
(2684, 'La Libertad', 7),
(2685, 'Gran Colombiano', 7),
(2686, 'Charles De Gaulle', 7),
(2687, 'Brasilia', 7),
(2688, 'Chicala', 7),
(2689, 'Jose Antonio Galan', 7),
(2690, 'La Paz Bosa', 7),
(2691, 'El Remanso I', 7),
(2692, 'Paso Ancho', 7),
(2693, 'Osorio XXIII', 7),
(2694, 'Villa Emma', 7),
(2695, 'Jose Maria Carbonel', 7),
(2696, 'Osorio X Urbano', 7),
(2697, 'Chico Sur', 7),
(2698, 'Villa Anny I', 7),
(2699, 'Villa Anny II', 7),
(2700, 'El Corzo I', 7),
(2701, 'Bosa Nova', 7),
(2702, 'Remanso Urbano', 7),
(2703, 'El Remanso', 7),
(2704, 'San Bernardino XXV Urbano', 7),
(2705, 'San Bernardino XXII Urbano', 7),
(2706, 'Campo Verde', 7),
(2707, 'Las Margaritas', 7),
(2708, 'El Danubio Azul', 7),
(2709, 'San Pedro', 7),
(2710, 'Los Sauces', 7),
(2711, 'El Retazo', 7),
(2712, 'San Bernardino Potreritos', 7),
(2713, 'Jimenez de Quesada', 7),
(2714, 'Ciudadela El Recreo II', 7),
(2715, 'Nueva Granada Bosa', 7),
(2716, 'San Diego-Bosa', 7),
(2717, 'El Portal del Brasil', 7),
(2718, 'Bosa', 7),
(2719, 'El Jardin', 7),
(2720, 'Islandia', 7),
(2721, 'Ciudadela El Recreo', 7),
(2722, 'San Bernardino XXV', 7),
(2723, 'Andalucia II', 7),
(2724, 'Brasil', 7),
(2725, 'Antonia Santos', 7),
(2726, 'Villas del Progreso', 7),
(2727, 'Canaveralejo', 7),
(2728, 'Canaveralejo Rural', 7),
(2729, 'Betania', 7),
(2730, 'La Vega San Bernardino', 7),
(2731, 'Los Laureles', 7),
(2732, 'La Estacion Bosa', 7),
(2733, 'Escocia', 7),
(2734, 'Villa del Rio', 7),
(2735, 'San Bernardino I', 7),
(2736, 'San Bernardino XIX', 7),
(2737, 'San Bernardino II', 7),
(2738, 'La Independencia', 7),
(2739, 'Cementerio Jardines Apogeo', 7),
(2740, 'El Corzo', 7),
(2741, 'El Rubi', 8),
(2742, 'Castilla', 8),
(2743, 'Saucedal', 8),
(2744, 'Las Dos Avenidas', 8),
(2745, 'La Pampa', 8),
(2746, 'Osorio III', 8),
(2747, 'Hipotecho Sur', 8),
(2748, 'Vereda El Tintal Urbano', 8),
(2749, 'Techo', 8),
(2750, 'Santa Catalina', 8),
(2751, 'Casa Blanca Sur', 8),
(2752, 'Lusitania', 8),
(2753, 'Patio Bonito', 8),
(2754, 'Llano Grande', 8),
(2755, 'Ciudad Kennedy Occidental', 8),
(2756, 'Ciudad Techo II', 8),
(2757, 'Hipotecho Occidental', 8),
(2758, 'Tintala', 8),
(2759, 'Villa Alsacia', 8),
(2760, 'Galan Rural', 8),
(2761, 'Las Margaritas', 8),
(2762, 'Los Almendros', 8),
(2763, 'Ciudad De Cali', 8),
(2764, 'Dindalito', 8),
(2765, 'Las Acacias', 8),
(2766, 'Calandaima', 8),
(2767, 'Dindalito I', 8),
(2768, 'Valladolid', 8),
(2769, 'Chucua de la vaca III', 8),
(2770, 'Dintalito', 8),
(2771, 'Tintalito', 8),
(2772, 'Tundama', 8),
(2773, 'Bavaria', 8),
(2774, 'El Paraiso', 8),
(2775, 'Provivienda Occidental', 8),
(2776, 'Marsella', 8),
(2777, 'Campo Hermoso', 8),
(2778, 'El Jazmin', 8),
(2779, 'Alqueria La Fragua', 8),
(2780, 'Jacqueline', 8),
(2781, 'Las Delicias', 8),
(2782, 'El Tintal IV', 8),
(2783, 'Jorge Uribe Botero', 8),
(2784, 'Renania Urapanes', 8),
(2785, 'Class', 8),
(2786, 'Pastrana', 8),
(2787, 'Corabastos', 8),
(2788, 'Provivienda Oriental', 8),
(2789, 'Provivienda', 8),
(2790, 'Timiza C', 8),
(2791, 'Vereda El Tintal Rural', 8),
(2792, 'Vergel Occidental', 8),
(2793, 'La Campiña', 8),
(2794, 'Gran Britalia I', 8),
(2795, 'Ciudad Kennedy', 8),
(2796, 'La Magdalena', 8),
(2797, 'Villa Nelly III Sector', 8),
(2798, 'Chucua de la vaca II', 8),
(2799, 'Timiza B', 8),
(2800, 'Las Acacias Rural', 8),
(2801, 'El Carmelo', 8),
(2802, 'Patio Bonito III', 8),
(2803, 'Gran Britalia', 8),
(2804, 'Pio XII', 8),
(2805, 'La Magdalena I', 8),
(2806, 'Osorio IX', 8),
(2807, 'Ciudad Kennedy Norte', 8),
(2808, 'Chucua De La Vaca I', 8),
(2809, 'Corredor Ferreo Del Sur', 8),
(2810, 'Nuevo Techo', 8),
(2811, 'Roma', 8),
(2812, 'Villa Alsacia II', 8),
(2813, 'Cooperativa De Sub-Oficiales', 8),
(2814, 'Timiza', 8),
(2815, 'Ciudad Kennedy Oriental', 8),
(2816, 'Alqueria La Fragua Norte', 8),
(2817, 'El Vergel Oriental', 8),
(2818, 'Alqueria La Fragua II', 8),
(2819, 'Casablanca', 8),
(2820, 'Tairona', 8),
(2821, 'La Cecilia', 8),
(2822, 'Nueva York', 8),
(2823, 'Maria Paz', 8),
(2824, 'Galan', 8),
(2825, 'Osorio XII', 8),
(2826, 'El Paraiso Bosa', 8),
(2827, 'Osorio II', 8),
(2828, 'Mandalay', 8),
(2829, 'El Tintal III', 8),
(2830, 'Vision de Oriente', 8),
(2831, 'Catalina', 8),
(2832, 'Ciudad Kennedy Sur', 8),
(2833, 'Timiza A', 8),
(2834, 'Patio Bonito II', 8),
(2835, 'Hipotecho', 8),
(2836, 'Tocarema', 8),
(2837, 'Boita', 8),
(2838, 'Catalina II', 8),
(2839, 'Ciudad Kennedy Central', 8),
(2840, 'Zona Franca', 9),
(2841, 'El Tintal', 9),
(2842, 'La Esperanza Sur', 9),
(2843, 'Kasandra', 9),
(2844, 'Vereda El Tintal', 9),
(2845, 'Franco', 9),
(2846, 'El Vergel', 9),
(2847, 'Las Navetas', 9),
(2848, 'El Carmen Fontibon', 9),
(2849, 'El Charco', 9),
(2850, 'La Giralda', 9),
(2851, 'Belen Fontibon', 9),
(2852, 'Centro Fontibon', 9),
(2853, 'Sabana Grande', 9),
(2854, 'Charco Rural', 9),
(2855, 'San Pablo Jerico', 9),
(2856, 'Guadual Fontibon', 9),
(2857, 'Villa Carmenza', 9),
(2858, 'Puerta De Teja', 9),
(2859, 'Ciudad Hayuelos', 9),
(2860, 'El Tintal II', 9),
(2861, 'Santa Cecilia', 9),
(2862, 'Bosque de Modelia', 9),
(2863, 'El Chanco Rural III', 9),
(2864, 'El Chanco I', 9),
(2865, 'El Chanco II', 9),
(2866, 'Terminal De Transportes', 9),
(2867, 'Salitre Occidental', 9),
(2868, 'Moravia', 9),
(2869, 'El Refugio', 9),
(2870, 'Atahualpa', 9),
(2871, 'El Chanco Rural II', 9),
(2872, 'San Jose De Fontibon', 9),
(2873, 'Versalles Fontibon', 9),
(2874, 'Aeropuerto El Dorado', 9),
(2875, 'La Cabaña Fontibon', 9),
(2876, 'Brisas Aldea Fontibon', 9),
(2877, 'Montevideo', 9),
(2878, 'La Esperanza Norte', 9),
(2879, 'Capellania', 9),
(2880, 'Pueblo Viejo', 9),
(2881, 'Modelia', 9),
(2882, 'San Pedro De Los Robles', 9),
(2883, 'Modelia Occidental', 9),
(2884, 'Granjas De Techo', 9),
(2885, 'Ferrocaja Fontibon', 9),
(2886, 'Puente Grande', 9),
(2887, 'La Laguna Fontibon', 9),
(2888, 'San Pedro', 9),
(2889, 'Villemar', 9),
(2890, 'Interindustrial', 9),
(2891, 'El Tintal Central', 9),
(2892, 'Charco Urbano', 9),
(2893, 'La Soledad Norte', 10),
(2894, 'La Cabaña', 10),
(2895, 'Villas De Granada', 10),
(2896, 'Los angeles', 10),
(2897, 'Tabora', 10),
(2898, 'Boyaca', 10),
(2899, 'Villas De Granada I', 10),
(2900, 'Bolivia', 10),
(2901, 'El Dorado', 10),
(2902, 'Florencia', 10),
(2903, 'Villa Del Mar', 10),
(2904, 'Ciudad Bachue II', 10),
(2905, 'Villa Gladys', 10),
(2906, 'Bellavista Occidental', 10),
(2907, 'Bochica II', 10),
(2908, 'Bolivia Oriental', 10),
(2909, 'Centro Engativa II', 10),
(2910, 'San Joaquin', 10),
(2911, 'El Minuto de Dios', 10),
(2912, 'Luis Carlos Galan', 10),
(2913, 'Gran Granada', 10),
(2914, 'El Laurel', 10),
(2915, 'El Encanto', 10),
(2916, 'El Cortijo', 10),
(2917, 'Los Cerezos', 10),
(2918, 'La Riviera', 10),
(2919, 'Villas de Alcala', 10),
(2920, 'Santa Cecilia', 10),
(2921, 'Los alamos', 10),
(2922, 'La Serena', 10),
(2923, 'Villa Luz', 10),
(2924, 'Normandia Occidental', 10),
(2925, 'Sabana Del Dorado', 10),
(2926, 'Engativa El Dorado', 10),
(2927, 'El Cedro', 10),
(2928, 'Primavera', 10),
(2929, 'La Estradita', 10),
(2930, 'Paris Gaitan', 10),
(2931, 'Quirigua Oriental', 10),
(2932, 'alamos', 10),
(2933, 'El Muelle', 10),
(2934, 'Paris', 10),
(2935, 'Santa Helenita', 10),
(2936, 'La Granja', 10),
(2937, 'El Pantano', 10),
(2938, 'Santa Maria', 10),
(2939, 'Las Ferias Occidental', 10),
(2940, 'Autopista Medellin', 10),
(2941, 'Santa Monica', 10),
(2942, 'Villa Amalia', 10),
(2943, 'El Madrigal', 10),
(2944, 'San Ignacio', 10),
(2945, 'La Faena', 10),
(2946, 'Quirigua II', 10),
(2947, 'Santa Cecilia De Suba I', 10),
(2948, 'Ciudadela Colsubsidio', 10),
(2949, 'San Antonio Engativa', 10),
(2950, 'La Estrada', 10),
(2951, 'El Gaco', 10),
(2952, 'Ciudad Bachue', 10),
(2953, 'Garces Navas Oriental', 10),
(2954, 'Jardin Botanico', 10),
(2955, 'Marandu', 10),
(2956, 'Bonanza', 10),
(2957, 'Garces Navas', 10),
(2958, 'Florida Blanca', 10),
(2959, 'Ciudad Bachue I Etapa', 10),
(2960, 'Engativa Zona Urbana', 10),
(2961, 'San Antonio Urbano', 10),
(2962, 'Bosque Popular', 10),
(2963, 'Normandia', 10),
(2964, 'El Dorado Industrial', 10),
(2965, 'Quirigua I', 10),
(2966, 'Las Ferias', 10),
(2967, 'Palo Blanco', 10),
(2968, 'Villa Sagrario', 10),
(2969, 'Garces Navas Sur', 10),
(2970, 'Bochica', 10),
(2971, 'El Real', 10),
(2972, 'Casablanca Suba', 11),
(2973, 'Atenas', 11),
(2974, 'Sabana de Tibabuyes', 11),
(2975, 'Delmonte', 11),
(2976, 'Tibabuyes Occidental', 11),
(2977, 'Bosques de San Jorge', 11),
(2978, 'Altos de Suba', 11),
(2979, 'La Lomita', 11),
(2980, 'Santa Teresa de Suba', 11),
(2981, 'Casa Blanca Suba I', 11),
(2982, 'Potrerillo', 11),
(2983, 'Casablanca Suba Urbano I', 11),
(2984, 'Suba Cerros', 11),
(2985, 'Prado Pinzon', 11),
(2986, 'El Pino', 11),
(2987, 'Tuna Alta', 11),
(2988, 'Canodromo', 11),
(2989, 'Villa Elisa', 11),
(2990, 'La Gaitana', 11),
(2991, 'Guaymaral', 11),
(2992, 'Prado Veraniego Norte', 11),
(2993, 'Villa Maria I', 11),
(2994, 'La Carolina de Suba', 11),
(2995, 'Niza Suba', 11),
(2996, 'Prado Veraniego', 11),
(2997, 'La Gaitana Oriental', 11),
(2998, 'El Rincon', 11),
(2999, 'San Carlos de Suba', 11),
(3000, 'San Jose de Bavaria', 11),
(3001, 'Victoria Norte', 11),
(3002, 'San Jose V Sector', 11),
(3003, 'Campanella', 11),
(3004, 'Iragua', 11),
(3005, 'Berlin', 11),
(3006, 'Batan', 11),
(3007, 'Cantagallo', 11),
(3008, 'Villa Maria', 11),
(3009, 'Nueva Tibabuyes', 11),
(3010, 'Las Mercedes I', 11),
(3011, 'Tibabuyes', 11),
(3012, 'Costa Azul', 11),
(3013, 'Mazuren', 11),
(3014, 'Club de Los Lagartos', 11),
(3015, 'Ttes de Colombia', 11),
(3016, 'Casablanca Suba I', 11),
(3017, 'Bilbao', 11),
(3018, 'El Plan', 11),
(3019, 'Vereda Suba Cerros II', 11),
(3020, 'Santa Rosa', 11),
(3021, 'Toscana', 11),
(3022, 'Portales del Norte', 11),
(3023, 'San Pedro', 11),
(3024, 'Villa Hermosa', 11),
(3025, 'Tibabuyes Universal', 11),
(3026, 'Altos de Chozica', 11),
(3027, 'Niza Norte', 11),
(3028, 'La Chucua', 11),
(3029, 'Aures', 11),
(3030, 'Mirandela', 11),
(3031, 'Santa Cecilia', 11),
(3032, 'Casablanca Suba Urbano', 11),
(3033, 'Casablanca Suba II', 11),
(3034, 'Nueva Zelandia', 11),
(3035, 'Santa Helena', 11),
(3036, 'Rincon de Santa Ines', 11),
(3037, 'Escuela de Carabineros', 11),
(3038, 'Las Flores', 11),
(3039, 'Tuna Baja', 11),
(3040, 'Las Mercedes Suba Rural', 11),
(3041, 'Casablanca Suba Urbano II', 11),
(3042, 'Santa Rita de Suba', 11),
(3043, 'Salitre Suba', 11),
(3044, 'Rincon de Suba', 11),
(3045, 'Santa Cecilia De Suba I', 11),
(3046, 'Pasadena', 11),
(3047, 'Prado Veraniego Sur', 11),
(3048, 'El Rincon Norte', 11),
(3049, 'Ciudad Hunza', 11),
(3050, 'Estoril', 11),
(3051, 'Rincon Altamar', 11),
(3052, 'Britalia', 11),
(3053, 'Villa del Prado', 11),
(3054, 'Granada Norte', 11),
(3055, 'Pinos de Lombardia', 11),
(3056, 'Los Naranjos', 11),
(3057, 'Tibabuyes II', 11),
(3058, 'Monaco', 11),
(3059, 'Sabana de Tibabuyes Norte', 11),
(3060, 'San Jose del Prado', 11),
(3061, 'San Cayetano', 11),
(3062, 'Barajas Norte', 11),
(3063, 'Puerta del Sol', 11),
(3064, 'Villa Alcazar', 11),
(3065, 'Nuestra Señora del Rosario', 11),
(3066, 'Aures II', 11),
(3067, 'Suba Urbano', 11),
(3068, 'Tuna Rural', 11),
(3069, 'Lisboa', 11),
(3070, 'Gilmar', 11),
(3071, 'El Poa', 11),
(3072, 'Vereda Suba Naranjos', 11),
(3073, 'Iberia', 11),
(3074, 'Puente Largo', 11),
(3075, 'Ciudad Jardin Norte', 11),
(3076, 'Potosi', 11),
(3077, 'Niza Sur', 11),
(3078, 'Lombardia', 11),
(3079, 'Las Mercedes Suba', 11),
(3080, 'Andes Norte', 11),
(3081, 'Julio Florez', 11),
(3082, 'La Candelaria', 11),
(3083, 'Conejera', 11),
(3084, 'Almirante Colon', 11),
(3085, 'Lech Walesa', 11),
(3086, 'Tuna', 11),
(3087, 'San Miguel', 12),
(3088, 'La Patria', 12),
(3089, 'San Fernando Occidental', 12),
(3090, 'Siete de agosto', 12),
(3091, 'Colombia', 12),
(3092, 'Polo Club', 12),
(3093, 'Quinta Mutis', 12),
(3094, 'Benjamin Herrera', 12),
(3095, 'Concepcion Norte', 12),
(3096, 'Los Andes', 12),
(3097, 'Jorge Eliecer Gaitan', 12),
(3098, 'Rionegro', 12),
(3099, 'La Castellana', 12),
(3100, 'Simon Bolivar', 12),
(3101, 'La Esperanza', 12),
(3102, 'Parque Popular Salitre', 12),
(3103, 'San Felipe', 12),
(3104, 'Jose Joaquin Vargas', 12),
(3105, 'Alcazares Norte', 12),
(3106, 'Entrerios', 12),
(3107, 'La Merced Norte', 12),
(3108, 'Rafael Uribe', 12),
(3109, 'Metropolis', 12),
(3110, 'Escuela Militar', 12),
(3111, 'Alcazares', 12),
(3112, 'Once de Noviembre', 12),
(3113, 'La Aurora', 12),
(3114, 'Juan XXIII', 12),
(3115, 'Santa Sofia', 12),
(3116, 'Baquero', 12),
(3117, 'Muequeta', 12),
(3118, 'El Rosario', 12),
(3119, 'La Paz', 12),
(3120, 'San Fernando', 12),
(3121, 'Parque Distrital Salitre', 12),
(3122, 'Doce de Octubre', 12),
(3123, 'La Libertad', 12),
(3124, 'Popular Modelo', 12),
(3125, 'Armenia', 13),
(3126, 'Teusaquillo', 13),
(3127, 'Palermo', 13),
(3128, 'San Luis', 13),
(3129, 'Las Americas', 13),
(3130, 'Santa Teresita', 13),
(3131, 'Centro Nariño', 13),
(3132, 'Acevedo Tejada', 13),
(3133, 'Galerias', 13),
(3134, 'Pablo Vi Norte', 13),
(3135, 'La Magdalena', 13),
(3136, 'Gran America', 13),
(3137, 'Belalcazar', 13),
(3138, 'El Recuerdo', 13),
(3139, 'La Soledad', 13),
(3140, 'El Salitre', 13),
(3141, 'Centro Administrativo OCC.', 13),
(3142, 'Chapinero Occidental', 13),
(3143, 'Estrella', 13),
(3144, 'Alfonso Lopez', 13),
(3145, 'Quesada', 13),
(3146, 'Quinta Paredes', 13),
(3147, 'Ciudad Salitre Sur-Oriental', 13),
(3148, 'Campin Occidental', 13),
(3149, 'Nicolas De Federman', 13),
(3150, 'Campo Eucaristico', 13),
(3151, 'La Esmeralda', 13),
(3152, 'Campin', 13),
(3153, 'Rafael Nuñez', 13),
(3154, 'Ciudad Salitre Nor-Oriental', 13),
(3155, 'Ciudad Universitaria', 13),
(3156, 'Paulo VI', 13),
(3157, 'Banco Central', 13),
(3158, 'La Pepita', 14),
(3159, 'Santa Isabel', 14),
(3160, 'Eduardo Santos', 14),
(3161, 'Santa Fe', 14),
(3162, 'La Favorita', 14),
(3163, 'Ricaurte', 14),
(3164, 'El Vergel', 14),
(3165, 'Colseguros', 14),
(3166, 'Florida', 14),
(3167, 'San Victorino', 14),
(3168, 'La Estanzuela', 14),
(3169, 'El Progreso', 14),
(3170, 'Paloquemao', 14),
(3171, 'Usatama', 14),
(3172, 'Samper Mendoza', 14),
(3173, 'El Liston', 14),
(3174, 'Santa Isabel Sur', 14),
(3175, 'La Sabana', 14),
(3176, 'Voto Nacional', 14),
(3177, 'Veraguas', 14),
(3178, 'Sevilla', 15),
(3179, 'San Antonio', 15),
(3180, 'Policarpa', 15),
(3181, 'Ciudad Jardin Sur', 15),
(3182, 'Caracas', 15),
(3183, 'La Hortua', 15),
(3184, 'Eduardo Frey', 15),
(3185, 'Villa Mayor Oriental', 15),
(3186, 'Santander Sur', 15),
(3187, 'Restrepo Occidental', 15),
(3188, 'La Fragua', 15),
(3189, 'Sena', 15),
(3190, 'Restrepo', 15),
(3191, 'La Fraguita', 15),
(3192, 'Santander', 15),
(3193, 'Ciudad Berna', 15),
(3194, 'Batallon Caldas', 16),
(3195, 'Santa Matilde', 16),
(3196, 'Barcelona', 16),
(3197, 'San Gabriel', 16),
(3198, 'Industrial Centenario', 16),
(3199, 'Autopista Muzu', 16),
(3200, 'Comuneros', 16),
(3201, 'Los Ejidos', 16),
(3202, 'La Asuncion', 16),
(3203, 'Tibana', 16),
(3204, 'Cundinamarca', 16),
(3205, 'Provivienda Norte', 16),
(3206, 'Ortezal', 16),
(3207, 'Pensilvania', 16),
(3208, 'Alcala', 16),
(3209, 'Montes', 16),
(3210, 'La Florida Occidental', 16),
(3211, 'Jorge Gaitan Cortes', 16),
(3212, 'Camelia II', 16),
(3213, 'Ospina Perez Sur', 16),
(3214, 'Centro Industrial', 16),
(3215, 'Ospina Perez', 16),
(3216, 'Remanso', 16),
(3217, 'Bochica', 16),
(3218, 'Tejar', 16),
(3219, 'Autopista Sur', 16),
(3220, 'Galan', 16),
(3221, 'El Ejido', 16),
(3222, 'La Trinidad', 16),
(3223, 'San Eusebio', 16),
(3224, 'San Rafael', 16),
(3225, 'Estacion Central', 16),
(3226, 'La Camelia', 16),
(3227, 'Gorgonzola', 16),
(3228, 'Salazar Gomez', 16),
(3229, 'Colon', 16),
(3230, 'Alqueria', 16),
(3231, 'Remanso Sur', 16),
(3232, 'San Rafael Industrial', 16),
(3233, 'San Francisco', 16),
(3234, 'La Pradera', 16),
(3235, 'Puente Aranda', 16),
(3236, 'Autopista Muzu Oriental', 16),
(3237, 'Primavera Occidental', 16),
(3238, 'Parque Nacional Urbano', 17),
(3239, 'Centro Administrativo', 17),
(3240, 'Santa Barbara', 17),
(3241, 'La Concordia', 17),
(3242, 'Belen', 17),
(3243, 'Las Aguas', 17),
(3244, 'Egipto', 17),
(3245, 'La Catedral', 17),
(3246, 'San Jose Sur', 18),
(3247, 'La Picota Oriental', 18),
(3248, 'La Paz', 18),
(3249, 'Granjas San Pablo', 18),
(3250, 'La Resurreccion', 18),
(3251, 'La Resurreccion I', 18),
(3252, 'Quiroga Sur', 18),
(3253, 'Quiroga', 18),
(3254, 'Marruecos', 18),
(3255, 'Marco Fidel Suarez', 18),
(3256, 'Hospital San Carlos', 18),
(3257, 'Arboleda Sur', 18),
(3258, 'Molinos Del Sur', 18),
(3259, 'Gustavo Restrepo', 18),
(3260, 'San Agustin', 18),
(3261, 'La Picota', 18),
(3262, 'Ingles', 18),
(3263, 'Claret', 18),
(3264, 'Villa Mayor', 18),
(3265, 'El Playon', 18),
(3266, 'Sosiego Sur', 18),
(3267, 'Quiroga I', 18),
(3268, 'Los Molinos', 18),
(3269, 'Guiparma', 18),
(3270, 'San Jorge Sur', 18),
(3271, 'Puerto Rico', 18),
(3272, 'Los Arrayanes II', 18),
(3273, 'Diana Turbay', 18),
(3274, 'San Luis', 18),
(3275, 'Diana Turbay Arrayanes', 18),
(3276, 'Santiago Perez', 18),
(3277, 'Granjas De Santa Sofia', 18),
(3278, 'Palermo Sur', 18),
(3279, 'Marco Fidel Suarez I', 18),
(3280, 'Cerros De Oriente', 18),
(3281, 'Callejon Santa Barbara', 18),
(3282, 'Diana Turbay Cultivos', 18),
(3283, 'Arrayanes VI', 18),
(3284, 'Santa Lucia', 18),
(3285, 'Bravo Paez', 18),
(3286, 'Olaya', 18),
(3287, 'Quiroga Central', 18),
(3288, 'Centenario', 18),
(3289, 'Murillo Toro', 18),
(3290, 'Carmen Del Sol', 18),
(3291, 'Libertador', 18),
(3292, 'Sumapaz', 19),
(3293, 'San Rafael', 19),
(3294, 'El Mochuelo II Urbano', 19),
(3295, 'Lucero Del Sur', 19),
(3296, 'Villa Gloria', 19),
(3297, 'Millan', 19),
(3298, 'Quiba I', 19),
(3299, 'Lucero Alto', 19),
(3300, 'Meissen', 19),
(3301, 'Brisas del Volador', 19),
(3302, 'Sierra Morena II', 19),
(3303, 'Quintas del Sur', 19),
(3304, 'La Coruña', 19),
(3305, 'El Mochuelo Oriental', 19),
(3306, 'Compartir', 19),
(3307, 'Bellavista Lucero Alto', 19),
(3308, 'Estrella del Sur', 19),
(3309, 'El Chircal Sur', 19),
(3310, 'Gibraltar Sur', 19),
(3311, 'Los Alpes Sur', 19),
(3312, 'Arborizadora Alta', 19),
(3313, 'El Minuto de Maria', 19),
(3314, 'Bella Flor', 19),
(3315, 'Quiba Rural', 19),
(3316, 'Santo Domingo', 19),
(3317, 'El Mochuelo III Urbano', 19),
(3318, 'Quiba', 19),
(3319, 'Juan Pablo II', 19),
(3320, 'Bellavista', 19),
(3321, 'Arborizadora Alta I', 19),
(3322, 'La Alameda', 19),
(3323, 'El Mirador', 19),
(3324, 'Las Acacias', 19),
(3325, 'Lagunitas Urbano', 19),
(3326, 'Candelaria La Nueva', 19),
(3327, 'Mexico', 19),
(3328, 'Naciones Unidas', 19),
(3329, 'El Mochuelo II', 19),
(3330, 'Cerro Colorado', 19),
(3331, 'San Antonio del Mirador', 19),
(3332, 'Santa Rosa', 19),
(3333, 'Madelena', 19),
(3334, 'Rafael Escamilla', 19),
(3335, 'Perdomo Alto', 19),
(3336, 'El Peñon del Cortijo', 19),
(3337, 'Arborizadora Alta II', 19),
(3338, 'El Mochuelo Alto', 19),
(3339, 'Los Tres Reyes', 19),
(3340, 'Pasquilla', 19),
(3341, 'El Mirador de la Estancia', 19),
(3342, 'Central de mezclas', 19),
(3343, 'Los Tres Reyes I', 19),
(3344, 'Maria Cano', 19),
(3345, 'Las Brisas', 19),
(3346, 'Cedritos del Sur', 19),
(3347, 'Rincon de la Valvanera', 19),
(3348, 'El Mochuelo', 19),
(3349, 'La Valvanera', 19),
(3350, 'Guadalupe', 19),
(3351, 'El Ensueño', 19),
(3352, 'Santa Viviana', 19),
(3353, 'Quiba Alto', 19),
(3354, 'Arabia', 19),
(3355, 'La Estancia', 19),
(3356, 'El Mochuelo III', 19),
(3357, 'Brazuelos Occidental Rural', 19),
(3358, 'Sierra Morena', 19),
(3359, 'Ciudad Bolivar Rural I', 19),
(3360, 'El Mochuelo IV', 19),
(3361, 'Atlanta', 19),
(3362, 'Ciudad Bolivar', 19),
(3363, 'El Mochuelo II Norte', 19),
(3364, 'Lagunitas', 19),
(3365, 'La Torre', 19),
(3366, 'Santa Barbara', 19),
(3367, 'Bella Flor Sur', 19),
(3368, 'Arborizadora Baja', 19),
(3369, 'San Francisco', 19),
(3370, 'Caracoli', 19),
(3371, 'Pasquillita', 19),
(3372, 'Quiba Urbano', 19),
(3373, 'Las Mercedes', 19),
(3374, 'Potosi', 19),
(3375, 'Espino I', 19),
(3376, 'La Primavera I', 19),
(3377, 'Villa Candelaria', 19),
(3378, 'Brazuelos Occidental', 19),
(3379, 'Mochuelo Alto Urbano', 19),
(3380, 'Mochuelo Alto Rural', 19),
(3381, 'Espino', 19),
(3382, 'Jerusalen', 19),
(3383, 'Pasquilla Urbana', 19),
(3384, 'Cordillera del Sur', 19),
(3385, 'La Pradera', 19),
(3386, 'Bella Flor Sur Rural', 19),
(3387, 'Los Laureles II', 19),
(3388, 'Nueva Esperanza', 19),
(3389, 'Ronda', 19),
(3390, 'El Mirador II', 19),
(3391, 'Las Manas', 19),
(3392, 'Paraiso Quiba', 19),
(3393, 'Ciudad Bolivar Rural III', 19),
(3394, 'El Tesoro', 19),
(3395, 'Casa de Teja', 19),
(3396, 'Primavera II', 19),
(3397, 'Villas El Diamante', 19),
(3398, 'Ismael Perdomo', 19),
(3399, 'Sotavento', 19),
(3400, 'Quiba Bajo', 19),
(3401, 'Verona', 19),
(3402, 'El Satelite', 19),
(3403, 'Galicia', 19),
(3404, 'Barlovento', 19),
(3405, 'Rincon de Galicia', 19),
(3406, 'El Mochuelo Urbano', 19),
(3407, 'Juan Jose Rondon', 19),
(3439, 'San Antonio', 20),
(3440, 'Raizal', 20),
(3441, 'Los Rios', 20),
(3442, 'San Jose', 20),
(3443, 'Nueva Granada', 20),
(3444, 'Concepcion', 20),
(3445, 'Tunal Bajo', 20),
(3446, 'Las Sopas', 20),
(3447, 'La Union Urbano', 20),
(3448, 'Betania', 20),
(3449, 'Lagunitas', 20),
(3450, 'Chorreras', 20),
(3451, 'Las Vegas', 20),
(3452, 'El Toldo', 20),
(3453, 'Nazareth Urbano', 20),
(3454, 'La Union', 20),
(3455, 'Nazareth', 20),
(3456, 'Santa Rosa Alta', 20),
(3457, 'Taquecitos', 20),
(3458, 'El Istmo', 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `billeteras`
--

CREATE TABLE `billeteras` (
  `id_billetera` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la billetera',
  `estado` enum('ACTIVA','INACTIVA') NOT NULL DEFAULT 'ACTIVA' COMMENT 'Estado de la billetera: ACTIVA o INACTIVA; por defecto ACTIVA',
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se creó la billetera; por defecto la fecha actual',
  `tecnicos_id_tecnico` int(11) NOT NULL COMMENT 'Técnico dueño de la billetera (llave foránea a tecnicos, relación 1:1)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `billeteras`
--

INSERT INTO `billeteras` (`id_billetera`, `estado`, `fecha_creacion`, `tecnicos_id_tecnico`) VALUES
(1, 'ACTIVA', '2026-10-16 13:57:42', 1),
(2, 'ACTIVA', '2026-10-16 13:57:42', 2),
(3, 'ACTIVA', '2026-10-16 13:57:42', 3),
(4, 'ACTIVA', '2026-10-16 13:57:42', 4),
(5, 'ACTIVA', '2026-10-16 13:57:42', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id_calificacion` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la calificación',
  `estrellas` tinyint(3) UNSIGNED NOT NULL COMMENT 'Puntaje otorgado en estrellas (normalmente de 1 a 5)',
  `comentario` varchar(1000) DEFAULT NULL COMMENT 'Comentario opcional sobre el servicio recibido',
  `fecha_calificacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se calificó el servicio; por defecto la fecha actual',
  `servicios_contratados_id_servicio` int(10) UNSIGNED NOT NULL COMMENT 'Servicio calificado (llave foránea a servicios_contratados, relación 1:1)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cancelaciones_servicio`
--

CREATE TABLE `cancelaciones_servicio` (
  `id_cancelacion` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la cancelación',
  `observacion` varchar(500) DEFAULT NULL COMMENT 'Comentario adicional sobre la cancelación',
  `fecha_cancelacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se canceló el servicio; por defecto la fecha actual',
  `servicios_contratados_id_servicio` int(10) UNSIGNED NOT NULL COMMENT 'Servicio que se canceló (llave foránea a servicios_contratados, relación 1:1)',
  `motivos_cancelacion_id_motivo` tinyint(3) UNSIGNED NOT NULL COMMENT 'Motivo de la cancelación (llave foránea a motivos_cancelacion)',
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que canceló el servicio (llave foránea a usuarios)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_servicios`
--

CREATE TABLE `categorias_servicios` (
  `id_categoria` int(11) NOT NULL COMMENT 'Identificador único de la categoría de servicio',
  `categorias_servicio` varchar(100) DEFAULT NULL COMMENT 'Nombre de la categoría de servicio'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Catálogo de categorías de servicios que ofrece la plataforma: plomería, electricidad, cerrajería, pintura, etc.';

--
-- Volcado de datos para la tabla `categorias_servicios`
--

INSERT INTO `categorias_servicios` (`id_categoria`, `categorias_servicio`) VALUES
(1, 'Plomería'),
(2, 'Electricidad'),
(3, 'Cerrajería'),
(4, 'Pintura y acabados'),
(5, 'Carpintería'),
(6, 'Electrodomésticos'),
(7, 'Aire acondicionado y refrigeración'),
(8, 'Tecnología y redes'),
(9, 'Infraestructura'),
(10, 'Servicio largo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la cita',
  `id_estado_cita` tinyint(3) UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Identificador del estado de la cita; por defecto 1 (estado inicial). No tiene llave foránea porque el modelo no incluye una tabla de estados de cita',
  `id_direccion` int(10) UNSIGNED DEFAULT NULL COMMENT 'Dirección donde se hará la visita; opcional (llave foránea a direcciones_cliente)',
  `id_usuario_programa` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que programó la cita (llave foránea a usuarios)',
  `fecha_visita` date NOT NULL COMMENT 'Fecha en que se realizará la visita',
  `hora_inicio` time NOT NULL COMMENT 'Hora de inicio de la visita',
  `hora_fin` time NOT NULL COMMENT 'Hora de fin de la visita',
  `observaciones` varchar(500) DEFAULT NULL COMMENT 'Notas u observaciones sobre la cita',
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se programó la cita; por defecto la fecha actual',
  `fecha_actualizacion` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Fecha y hora de la última modificación; se actualiza automáticamente',
  `servicios_contratados_id_servicio` int(10) UNSIGNED NOT NULL COMMENT 'Servicio contratado al que pertenece la cita (llave foránea a servicios_contratados)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL COMMENT 'Identificador único del cliente',
  `estado` enum('ACTIVO','INACTIVO') NOT NULL COMMENT 'Estado del cliente: ACTIVO o INACTIVO',
  `fecha_registro` datetime NOT NULL COMMENT 'Fecha y hora en que la persona se registró como cliente',
  `PERSONA_id_persona` int(10) UNSIGNED NOT NULL COMMENT 'Persona a la que corresponde el perfil de cliente (llave foránea a PERSONA, relación 1:1)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `estado`, `fecha_registro`, `PERSONA_id_persona`) VALUES
(1, 'ACTIVO', '2026-10-16 13:13:27', 1),
(2, 'ACTIVO', '2026-10-16 13:13:27', 2),
(3, 'ACTIVO', '2026-10-16 13:13:27', 3),
(4, 'ACTIVO', '2026-10-16 13:13:27', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones_cliente`
--

CREATE TABLE `direcciones_cliente` (
  `id_direccion` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la dirección',
  `etiqueta` varchar(50) NOT NULL DEFAULT 'Casa' COMMENT 'Nombre corto para reconocer la dirección (Casa, Oficina, etc.); por defecto Casa',
  `direccion` varchar(200) NOT NULL COMMENT 'Dirección escrita: calle o carrera y número',
  `complemento` varchar(200) DEFAULT NULL COMMENT 'Datos adicionales para llegar: apartamento, torre, interior o referencias',
  `latitud` decimal(9,6) DEFAULT NULL COMMENT 'Latitud geográfica de la dirección en grados decimales',
  `longitud` decimal(9,6) DEFAULT NULL COMMENT 'Longitud geográfica de la dirección en grados decimales',
  `es_principal` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Indica si es la dirección principal del cliente: 1 = principal, 0 = secundaria',
  `fecha_actualizacion` datetime NOT NULL COMMENT 'Fecha y hora de la última modificación de la dirección',
  `fecha_eliminacion` datetime DEFAULT NULL COMMENT 'Fecha y hora de eliminación lógica (borrado suave); NULL si la dirección sigue activa',
  `clientes_id_cliente` int(11) NOT NULL COMMENT 'Cliente dueño de la dirección (llave foránea a clientes)',
  `barrio_id_barrio` int(11) NOT NULL COMMENT 'Barrio donde queda la dirección (llave foránea a barrio)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `direcciones_cliente`
--

INSERT INTO `direcciones_cliente` (`id_direccion`, `etiqueta`, `direccion`, `complemento`, `latitud`, `longitud`, `es_principal`, `fecha_actualizacion`, `fecha_eliminacion`, `clientes_id_cliente`, `barrio_id_barrio`) VALUES
(1, 'Casa', 'Calle 140 # 12-30', NULL, NULL, NULL, 1, '2026-11-22 10:41:52', NULL, 1, 2316),
(2, 'Casa', 'Carrera 7 # 63-15', NULL, NULL, NULL, 1, '2026-11-22 10:41:52', NULL, 2, 2379),
(3, 'Casa', 'Calle 26 Sur # 72-10', NULL, NULL, NULL, 1, '2026-11-22 10:41:52', NULL, 3, 2795),
(4, 'Casa', 'Carrera 104 # 139-20', NULL, NULL, NULL, 1, '2026-11-22 10:41:52', NULL, 4, 3011);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id_especialidad` int(11) NOT NULL COMMENT 'Identificador único de la especialidad',
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre de la especialidad',
  `descripcion` varchar(255) NOT NULL COMMENT 'Descripción breve de lo que cubre la especialidad',
  `estado` enum('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO' COMMENT 'Estado del registro: ACTIVO o INACTIVO',
  `categorias_servicios_id_categoria` int(11) NOT NULL COMMENT 'Categoría de servicio a la que pertenece la especialidad (llave foránea a categorias_servicios)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Catálogo de especialidades de servicio; cada especialidad pertenece a una categoría (por ejemplo, instalación eléctrica dentro de electricidad)';

--
-- Volcado de datos para la tabla `especialidades`
--

INSERT INTO `especialidades` (`id_especialidad`, `nombre`, `descripcion`, `estado`, `categorias_servicios_id_categoria`) VALUES
(1, 'Reparación de fugas', 'Detección y reparación de fugas en tuberías, grifos y sanitarios', 'ACTIVO', 1),
(2, 'Destape de tuberías', 'Destape de lavamanos, lavaplatos, duchas y desagües', 'ACTIVO', 1),
(3, 'Instalación de grifería y sanitarios', 'Instalación y cambio de grifos, lavamanos, inodoros y duchas', 'ACTIVO', 1),
(4, 'Instalaciones eléctricas', 'Instalación de tomas, interruptores, lámparas y cableado', 'ACTIVO', 2),
(5, 'Reparación de cortos y tableros', 'Diagnóstico de cortos eléctricos y mantenimiento de tableros', 'ACTIVO', 2),
(6, 'Apertura de puertas', 'Apertura de puertas y cerraduras sin dañar la chapa', 'ACTIVO', 3),
(7, 'Cambio e instalación de chapas', 'Cambio de guardas, chapas y cerraduras de seguridad', 'ACTIVO', 3),
(8, 'Pintura de interiores', 'Pintura de paredes y techos en apartamentos y casas', 'ACTIVO', 4),
(9, 'Estuco y resanes', 'Reparación de humedades, grietas, estuco y resane de paredes', 'ACTIVO', 4),
(10, 'Muebles a medida', 'Diseño y fabricación de closets, cocinas y muebles a medida', 'ACTIVO', 5),
(11, 'Reparación de puertas y madera', 'Ajuste y reparación de puertas, ventanas y muebles de madera', 'ACTIVO', 5),
(12, 'Reparación de lavadoras y neveras', 'Diagnóstico y reparación de lavadoras, secadoras y neveras', 'ACTIVO', 6),
(13, 'Reparación de estufas y hornos', 'Mantenimiento y reparación de estufas y hornos a gas o eléctricos', 'ACTIVO', 6),
(14, 'Mantenimiento de aire acondicionado', 'Limpieza, recarga de gas y mantenimiento de equipos de aire', 'ACTIVO', 7),
(15, 'Instalación de redes y WiFi', 'Cableado estructurado, routers y cobertura WiFi', 'ACTIVO', 8),
(16, 'Soporte de computadores', 'Mantenimiento, formateo y reparación de computadores y portátiles', 'ACTIVO', 8),
(17, 'Obras y remodelaciones', 'Arreglos de muros, pisos, techos y remodelaciones pequeñas', 'ACTIVO', 9),
(18, 'Mantenimiento por días', 'Trabajos que toman varios días o visitas programadas', 'ACTIVO', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_postulacion`
--

CREATE TABLE `estados_postulacion` (
  `id_estado_postulacion` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único del estado de postulación',
  `codigo` varchar(30) NOT NULL COMMENT 'Código corto del estado, usado por la aplicación; no se puede repetir',
  `nombre` varchar(60) NOT NULL COMMENT 'Nombre del estado que se muestra en la interfaz',
  `orden` int(10) UNSIGNED NOT NULL COMMENT 'Posición del estado dentro del flujo de la postulación',
  `es_final` int(11) NOT NULL DEFAULT 0 COMMENT 'Indica si es un estado final: 1 = la postulación ya no cambia, 0 = puede seguir cambiando'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estados_postulacion`
--

INSERT INTO `estados_postulacion` (`id_estado_postulacion`, `codigo`, `nombre`, `orden`, `es_final`) VALUES
(1, 'PENDIENTE', 'Pendiente de respuesta del cliente', 1, 0),
(2, 'ACEPTADA', 'Aceptada por el cliente', 2, 1),
(3, 'RECHAZADA', 'Rechazada por el cliente', 3, 1),
(4, 'RETIRADA', 'Retirada por el técnico', 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_servicio`
--

CREATE TABLE `estados_servicio` (
  `id_estado_servicio` int(11) NOT NULL COMMENT 'Identificador único del estado del servicio',
  `estado` varchar(30) NOT NULL COMMENT 'Nombre del estado del servicio',
  `tipo` varchar(60) NOT NULL COMMENT 'Tipo o agrupación a la que pertenece el estado',
  `orden` int(11) NOT NULL COMMENT 'Posición del estado dentro del flujo del servicio',
  `es_final` tinyint(1) NOT NULL COMMENT 'Indica si es un estado final: 1 = el servicio ya no cambia, 0 = puede seguir cambiando'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estados_servicio`
--

INSERT INTO `estados_servicio` (`id_estado_servicio`, `estado`, `tipo`, `orden`, `es_final`) VALUES
(1, 'PROGRAMADO', 'ACTIVO', 1, 0),
(2, 'EN_CURSO', 'ACTIVO', 2, 0),
(3, 'FINALIZADO', 'CERRADO', 3, 1),
(4, 'CANCELADO', 'CERRADO', 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_precios_servicio`
--

CREATE TABLE `historial_precios_servicio` (
  `id_historial_precio` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único del registro del historial',
  `precio_propuesto` decimal(12,2) NOT NULL COMMENT 'Precio propuesto en este paso de la negociación',
  `estado` enum('PROPUESTO','ACEPTADO','RECHAZADO','REEMPLAZADO') NOT NULL DEFAULT 'PROPUESTO' COMMENT 'Estado de la propuesta de precio: PROPUESTO, ACEPTADO, RECHAZADO o REEMPLAZADO; por defecto PROPUESTO',
  `motivo` varchar(255) DEFAULT NULL COMMENT 'Motivo o justificación del cambio de precio',
  `fecha_propuesta` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se hizo la propuesta; por defecto la fecha actual',
  `fecha_respuesta` datetime DEFAULT NULL COMMENT 'Fecha y hora en que la otra parte respondió; NULL si aún no hay respuesta',
  `postulaciones_id_postulacion` int(10) UNSIGNED NOT NULL COMMENT 'Postulación cuyo precio se negocia (llave foránea a postulaciones)',
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que hizo la propuesta de precio (llave foránea a usuarios)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `localidad`
--

CREATE TABLE `localidad` (
  `id_localidad` int(11) NOT NULL COMMENT 'Identificador único de la localidad',
  `nombre_localidad` varchar(60) DEFAULT NULL COMMENT 'Nombre de la localidad'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `localidad`
--

INSERT INTO `localidad` (`id_localidad`, `nombre_localidad`) VALUES
(0, 'nombre_localidad'),
(1, 'Usaquén'),
(2, 'Chapinero'),
(3, 'Santa Fe'),
(4, 'San Cristóbal'),
(5, 'Usme'),
(6, 'Tunjuelito'),
(7, 'Bosa'),
(8, 'Kennedy'),
(9, 'Fontibón'),
(10, 'Engativá'),
(11, 'Suba'),
(12, 'Barrios Unidos'),
(13, 'Teusaquillo'),
(14, 'Los Mártires'),
(15, 'Antonio Nariño'),
(16, 'Puente Aranda'),
(17, 'La Candelaria'),
(18, 'Rafael Uribe Uribe'),
(19, 'Ciudad Bolívar'),
(20, 'Sumapaz');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id_mensaje` int(11) NOT NULL COMMENT 'Identificador único del mensaje',
  `id_conversacion` int(11) NOT NULL COMMENT 'Identificador de la conversación a la que pertenece el mensaje. No tiene llave foránea porque el modelo no incluye una tabla de conversaciones',
  `id_usuario_emisor` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que envió el mensaje (llave foránea a usuarios)',
  `contenido` text DEFAULT NULL COMMENT 'Texto del mensaje; puede ser NULL si el mensaje solo lleva adjuntos',
  `fecha_envio` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se envió el mensaje; por defecto la fecha actual',
  `leido` int(11) NOT NULL DEFAULT 0 COMMENT 'Indica si el mensaje fue leído: 1 = leído, 0 = no leído; por defecto 0',
  `fecha_lectura` datetime DEFAULT NULL COMMENT 'Fecha y hora en que se leyó el mensaje; NULL si aún no se lee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensaje_adjuntos`
--

CREATE TABLE `mensaje_adjuntos` (
  `id_mensajes_adjuntos` int(11) NOT NULL COMMENT 'identificador unico de la tabla N:M',
  `id_mensaje` int(11) NOT NULL COMMENT 'Mensaje al que se adjunta el archivo (parte de la llave primaria compuesta, llave foránea a mensajes; se borra en cascada)',
  `id_archivo` int(11) NOT NULL COMMENT 'Archivo adjunto (llave foránea a archivos; se borra en cascada)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `motivos_cancelacion`
--

CREATE TABLE `motivos_cancelacion` (
  `id_motivo` tinyint(3) UNSIGNED NOT NULL COMMENT 'Identificador único del motivo de cancelación',
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre del motivo de cancelación; no se puede repetir',
  `aplica_a` enum('CLIENTE','TECNICO','AMBOS','SISTEMA') NOT NULL DEFAULT 'AMBOS' COMMENT 'Quién puede usar el motivo: CLIENTE, TECNICO, AMBOS o SISTEMA; por defecto AMBOS',
  `estado` enum('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO' COMMENT 'Estado del registro: ACTIVO o INACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `motivos_cancelacion`
--

INSERT INTO `motivos_cancelacion` (`id_motivo`, `nombre`, `aplica_a`, `estado`) VALUES
(1, 'Cambio de planes del cliente', 'CLIENTE', 'ACTIVO'),
(2, 'El cliente encontró otro técnico', 'CLIENTE', 'ACTIVO'),
(3, 'El servicio ya no es necesario', 'CLIENTE', 'ACTIVO'),
(4, 'No hay nadie en la dirección', 'TECNICO', 'ACTIVO'),
(5, 'Emergencia del técnico', 'TECNICO', 'ACTIVO'),
(6, 'No se llegó a un acuerdo en el precio', 'AMBOS', 'ACTIVO'),
(7, 'Cancelación por decisión de la plataforma', 'SISTEMA', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_billetera`
--

CREATE TABLE `movimientos_billetera` (
  `id_movimiento` int(11) NOT NULL COMMENT 'Identificador único del movimiento',
  `monto` decimal(12,2) NOT NULL COMMENT 'Valor del movimiento, siempre positivo; el efecto sobre el saldo lo define el signo del tipo de movimiento',
  `descripcion` varchar(255) DEFAULT NULL COMMENT 'Descripción del movimiento',
  `fecha_movimiento` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se registró el movimiento; por defecto la fecha actual',
  `ingreso_unico_servicio` int(11) GENERATED ALWAYS AS (case when `tipos_movimiento_id_tipo_movimiento` = 1 then `servicios_contratados_id_servicio` end) VIRTUAL COMMENT 'Columna generada (virtual): guarda el id del servicio solo cuando el movimiento es de tipo 1 (ingreso por servicio); con su índice único evita registrar dos veces el ingreso del mismo servicio',
  `billeteras_id_billetera` int(10) UNSIGNED NOT NULL COMMENT 'Billetera a la que pertenece el movimiento (llave foránea a billeteras)',
  `tipos_movimiento_id_tipo_movimiento` int(11) NOT NULL COMMENT 'Tipo de movimiento (llave foránea a tipos_movimiento)',
  `servicios_contratados_id_servicio` int(10) UNSIGNED DEFAULT NULL COMMENT 'Servicio que originó el movimiento; opcional (llave foránea a servicios_contratados)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL COMMENT 'Identificador único de la notificación',
  `titulo` varchar(150) NOT NULL COMMENT 'Título corto de la notificación',
  `mensaje` varchar(500) NOT NULL COMMENT 'Texto completo de la notificación',
  `leida` int(11) NOT NULL DEFAULT 0 COMMENT 'Indica si el usuario ya la leyó: 1 = leída, 0 = no leída; por defecto 0',
  `fecha_creacion` datetime NOT NULL COMMENT 'Fecha y hora en que se creó la notificación',
  `fecha_lectura` datetime DEFAULT NULL COMMENT 'Fecha y hora en que el usuario la leyó; NULL si aún no la lee',
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Usuario destinatario de la notificación (llave foránea a usuarios)',
  `tipos_notificacion_id_tipo_notificacion` int(11) NOT NULL COMMENT 'Tipo de notificación (llave foránea a tipos_notificacion)',
  `servicios_contratados_id_servicio` int(10) UNSIGNED DEFAULT NULL COMMENT 'Servicio relacionado con la notificación; opcional (llave foránea a servicios_contratados)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `id_persona` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la persona',
  `tipo_documento` enum('CC','CE','TI','PAS','NIT','PPT') NOT NULL COMMENT 'Tipo de documento de identidad: CC, CE, TI, PAS, NIT o PPT (Permiso por Protección Temporal)',
  `numero_documento` varchar(20) NOT NULL COMMENT 'Número del documento de identidad; no se repite dentro del mismo tipo de documento',
  `nombres` varchar(80) NOT NULL COMMENT 'Nombres de la persona',
  `apellidos` varchar(80) NOT NULL COMMENT 'Apellidos de la persona',
  `correo` varchar(150) NOT NULL COMMENT 'Correo electrónico de la persona; no se puede repetir',
  `telefono` varchar(20) NOT NULL COMMENT 'Número de teléfono de contacto',
  `fecha_nacimiento` date DEFAULT NULL COMMENT 'Fecha de nacimiento de la persona',
  `foto_url` varchar(500) DEFAULT NULL COMMENT 'URL de la foto de perfil de la persona',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se registró la persona; por defecto la fecha actual'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`id_persona`, `tipo_documento`, `numero_documento`, `nombres`, `apellidos`, `correo`, `telefono`, `fecha_nacimiento`, `foto_url`, `fecha_registro`) VALUES
(1, 'CC', '1000000001', 'Laura Camila', 'Rodríguez Pardo', 'laura.rodriguez@example.com', '3000000001', '1992-03-14', NULL, '2026-10-16 12:55:11'),
(2, 'CC', '1000000002', 'Andrés Felipe', 'Gómez Castro', 'andres.gomez@example.com', '3000000002', '1988-07-22', NULL, '2026-10-16 12:55:11'),
(3, 'CE', '1000000003', 'Carlos Eduardo', 'Mendoza Rivas', 'carlos.mendoza@example.com', '3000000003', '1985-11-05', NULL, '2026-10-16 12:55:11'),
(4, 'CC', '1000000004', 'Diana Marcela', 'Ortiz Suárez', 'diana.ortiz@example.com', '3000000004', '1995-01-30', NULL, '2026-10-16 12:55:11'),
(5, 'CC', '1000000005', 'Jhon Alexander', 'Ramírez Moreno', 'jhon.ramirez@example.com', '3000000005', '1984-05-19', NULL, '2026-10-16 12:55:11'),
(6, 'CC', '1000000006', 'Wilson Fernando', 'Cárdenas Rojas', 'wilson.cardenas@example.com', '3000000006', '1980-09-02', NULL, '2026-10-16 12:55:11'),
(7, 'CC', '1000000007', 'Óscar Iván', 'Beltrán Quintero', 'oscar.beltran@example.com', '3000000007', '1990-12-11', NULL, '2026-10-16 12:55:11'),
(8, 'CC', '1000000008', 'Luz Marina', 'Salazar Herrera', 'luz.salazar@example.com', '3000000008', '1987-04-27', NULL, '2026-10-16 12:55:11'),
(9, 'CC', '1000000009', 'Miguel Ángel', 'Prieto Vargas', 'miguel.prieto@example.com', '3000000009', '1993-08-16', NULL, '2026-10-16 12:55:11'),
(10, 'CC', '1000000010', 'Sandra Milena', 'Pérez Duarte', 'sandra.perez@example.com', '3000000010', '1989-06-08', NULL, '2026-10-16 12:55:11'),
(11, 'CC', '1000000011', 'Camilo Andrés', 'Vega Londoño', 'camilo.vega@example.com', '3000000011', '1986-02-21', NULL, '2026-10-16 12:55:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postulaciones`
--

CREATE TABLE `postulaciones` (
  `id_postulacion` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único de la postulación',
  `precio_propuesto` decimal(12,2) NOT NULL COMMENT 'Precio que el técnico propone para realizar el servicio',
  `mensaje` text DEFAULT NULL COMMENT 'Mensaje opcional del técnico dirigido al cliente',
  `fecha_postulacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que el técnico se postuló; por defecto la fecha actual',
  `fecha_actualizacion` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Fecha y hora de la última modificación; se actualiza automáticamente',
  `aceptada_unica` int(10) UNSIGNED GENERATED ALWAYS AS (case when `estados_postulacion_id_estado_postulacion` = 2 then `solicitudes_id_solicitud` end) VIRTUAL COMMENT 'Columna generada (virtual): guarda el id de la solicitud solo cuando la postulación está en el estado 2 (aceptada); con su índice único evita aceptar más de una postulación por solicitud',
  `solicitudes_id_solicitud` int(11) NOT NULL COMMENT 'Solicitud a la que se postula el técnico (llave foránea a solicitudes)',
  `tecnicos_id_tecnico` int(11) NOT NULL COMMENT 'Técnico que hace la postulación (llave foránea a tecnicos)',
  `estados_postulacion_id_estado_postulacion` int(10) UNSIGNED NOT NULL COMMENT 'Estado actual de la postulación (llave foránea a estados_postulacion)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes_incidente`
--

CREATE TABLE `reportes_incidente` (
  `id_reporte` int(11) NOT NULL COMMENT 'Identificador único del reporte',
  `descripcion` text NOT NULL COMMENT 'Descripción del incidente reportado',
  `fecha_reporte` datetime NOT NULL COMMENT 'Fecha y hora en que se reportó el incidente',
  `fecha_resolucion` datetime DEFAULT NULL COMMENT 'Fecha y hora en que se resolvió el incidente; NULL si sigue pendiente',
  `descripcion_incidente` text DEFAULT NULL COMMENT 'Detalle adicional del incidente',
  `reportes_incidentecol` varchar(45) DEFAULT NULL COMMENT 'Columna auxiliar con nombre genérico creado por el diseñador del modelo; sin uso definido por ahora',
  `tipos_incidente_id_tipo_incidente` int(11) NOT NULL COMMENT 'Tipo de incidente reportado (llave foránea a tipos_incidente)',
  `servicios_contratados_id_servicio` int(10) UNSIGNED NOT NULL COMMENT 'Servicio contratado donde ocurrió el incidente (llave foránea a servicios_contratados)',
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que reporta el incidente (llave foránea a usuarios)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL COMMENT 'Identificador único del rol',
  `nombre_rol` varchar(45) NOT NULL COMMENT 'Nombre del rol; no se puede repetir',
  `descripcion_rol` text NOT NULL COMMENT 'Descripción de las funciones y permisos del rol',
  `estado_rol` tinyint(1) NOT NULL COMMENT 'Estado del rol: 1 = activo, 0 = inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Catálogo de roles del sistema (cliente, técnico, administrador) que definen los permisos de cada usuario';

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `nombre_rol`, `descripcion_rol`, `estado_rol`) VALUES
(1, 'CLIENTE', 'Persona que publica solicitudes y contrata servicios', 1),
(2, 'TECNICO', 'Profesional que se postula a las solicitudes y presta los servicios', 1),
(3, 'ADMINISTRADOR', 'Personal de la plataforma que gestiona usuarios, soporte e incidentes', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_contratados`
--

CREATE TABLE `servicios_contratados` (
  `id_servicio` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único del servicio contratado',
  `id_cliente` int(11) NOT NULL COMMENT 'Cliente que contrata el servicio (llave foránea a clientes)',
  `id_tecnico` int(11) NOT NULL COMMENT 'Técnico que presta el servicio (llave foránea a tecnicos)',
  `precio_acordado` decimal(12,2) NOT NULL COMMENT 'Precio pactado entre cliente y técnico al contratar',
  `precio_final` decimal(12,2) DEFAULT NULL COMMENT 'Precio final cobrado al terminar, que puede diferir del acordado; NULL mientras el servicio no finalice',
  `fecha_contratacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se contrató el servicio; por defecto la fecha actual',
  `fecha_inicio` datetime DEFAULT NULL COMMENT 'Fecha y hora en que comenzó el trabajo; NULL si aún no inicia',
  `fecha_finalizacion` datetime DEFAULT NULL COMMENT 'Fecha y hora en que terminó el trabajo; NULL si aún no termina',
  `fecha_actualizacion` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Fecha y hora de la última modificación; se actualiza automáticamente',
  `estados_servicio_id_estado_servicio` int(11) NOT NULL COMMENT 'Estado actual del servicio (llave foránea a estados_servicio)',
  `postulaciones_id_postulacion` int(10) UNSIGNED NOT NULL COMMENT 'Postulación aceptada que dio origen al servicio (llave foránea a postulaciones, relación 1:1)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

CREATE TABLE `solicitudes` (
  `id_solicitud` int(11) NOT NULL COMMENT 'Identificador único de la solicitud',
  `id_estado_solicitud` int(11) NOT NULL DEFAULT 1 COMMENT 'Identificador del estado de la solicitud; por defecto 1 (estado inicial). No tiene llave foránea porque el modelo no incluye una tabla de estados de solicitud',
  `titulo` varchar(150) NOT NULL COMMENT 'Título corto de la solicitud',
  `descripcion` text NOT NULL COMMENT 'Descripción del problema o del servicio que necesita el cliente',
  `detalles_adicionales` text NOT NULL COMMENT 'Información adicional que ayuda al técnico a preparar el trabajo',
  `precio_inicial` decimal(12,2) NOT NULL COMMENT 'Presupuesto o precio inicial que ofrece el cliente',
  `fecha_preferida` date NOT NULL COMMENT 'Fecha en que el cliente prefiere que se realice el servicio',
  `hora_preferida_inicio` time NOT NULL COMMENT 'Hora de inicio preferida para el servicio',
  `hora_preferida_fin` time DEFAULT NULL COMMENT 'Hora de fin preferida para el servicio; opcional',
  `fecha_creacion` datetime NOT NULL COMMENT 'Fecha y hora en que se creó la solicitud',
  `fecha_actualizacion` datetime NOT NULL COMMENT 'Fecha y hora de la última modificación de la solicitud',
  `fecha_expiracion` datetime DEFAULT NULL COMMENT 'Fecha y hora límite después de la cual la solicitud deja de recibir postulaciones',
  `fecha_eliminacion` datetime DEFAULT NULL COMMENT 'Fecha y hora de eliminación lógica (borrado suave); NULL si la solicitud sigue vigente',
  `categorias_servicios_id_categoria` int(11) NOT NULL COMMENT 'Categoría del servicio solicitado (llave foránea a categorias_servicios)',
  `especialidades_id_especialidad` int(11) NOT NULL COMMENT 'Especialidad del servicio solicitado (llave foránea a especialidades)',
  `direcciones_cliente_id_direccion` int(10) UNSIGNED NOT NULL COMMENT 'Dirección del cliente donde se prestará el servicio (llave foránea a direcciones_cliente)',
  `clientes_id_cliente` int(11) NOT NULL COMMENT 'Cliente que publica la solicitud (llave foránea a clientes)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Solicitudes de servicio publicadas por los clientes para que los técnicos se postulen';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud_archivos`
--

CREATE TABLE `solicitud_archivos` (
  `id_solicitud_archivo` int(11) NOT NULL COMMENT 'Identificador único del adjunto de la solicitud',
  `solicitudes_id_solicitud` int(11) NOT NULL COMMENT 'Solicitud a la que se adjunta el archivo (llave foránea a solicitudes; se borra en cascada)',
  `archivos_id_archivo` int(11) NOT NULL COMMENT 'Archivo adjunto (llave foránea a archivos; se borra en cascada)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tecnicos`
--

CREATE TABLE `tecnicos` (
  `id_tecnico` int(11) NOT NULL COMMENT 'Identificador único del técnico',
  `descripcion_perfil` text DEFAULT NULL COMMENT 'Texto de presentación del técnico que ven los clientes',
  `anos_experiencia` int(11) DEFAULT NULL COMMENT 'Años totales de experiencia del técnico',
  `radio_cobertura_km` decimal(5,1) NOT NULL COMMENT 'Radio máximo, en kilómetros, dentro del cual el técnico acepta trabajar',
  `disponible` int(11) NOT NULL COMMENT 'Disponibilidad actual: 1 = disponible para nuevas solicitudes, 0 = no disponible',
  `verificado` int(11) NOT NULL COMMENT 'Verificación de identidad y documentos: 1 = verificado por la plataforma, 0 = pendiente',
  `estado` enum('ACTIVO','INACTIVO') NOT NULL COMMENT 'Estado del técnico: ACTIVO o INACTIVO',
  `fecha_registro` datetime NOT NULL COMMENT 'Fecha y hora en que la persona se registró como técnico',
  `PERSONA_id_persona` int(10) UNSIGNED NOT NULL COMMENT 'Persona a la que corresponde el perfil de técnico (llave foránea a PERSONA, relación 1:1)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tecnicos`
--

INSERT INTO `tecnicos` (`id_tecnico`, `descripcion_perfil`, `anos_experiencia`, `radio_cobertura_km`, `disponible`, `verificado`, `estado`, `fecha_registro`, `PERSONA_id_persona`) VALUES
(1, 'Plomero con experiencia en instalaciones residenciales, fugas y destapes. Atención puntual y garantía por escrito.', 12, 15.0, 1, 1, 'ACTIVO', '2026-10-16 13:50:01', 5),
(2, 'Electricista certificado en instalaciones residenciales y comerciales; diagnóstico de cortos y tableros.', 15, 20.0, 1, 1, 'ACTIVO', '2026-10-16 13:50:01', 6),
(3, 'Cerrajero 24 horas: apertura de puertas, cambio de chapas y cerraduras de seguridad.', 8, 12.0, 1, 1, 'ACTIVO', '2026-10-16 13:50:01', 7),
(4, 'Pintora y estucadora de interiores, trabajo limpio y acabados finos.', 10, 10.0, 1, 0, 'ACTIVO', '2026-10-16 13:50:01', 8),
(5, 'Técnico en aire acondicionado y electrodomésticos de línea blanca.', 6, 18.0, 1, 1, 'ACTIVO', '2026-10-16 13:50:01', 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tecnico_especialidades`
--

CREATE TABLE `tecnico_especialidades` (
  `id_tecnico_especialidades` int(11) NOT NULL,
  `anos_experiencia` int(11) DEFAULT NULL COMMENT 'Años de experiencia del técnico en esta especialidad',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que el técnico agregó la especialidad a su perfil',
  `tecnicos_id_tecnico` int(11) NOT NULL COMMENT 'Técnico que ofrece la especialidad (parte de la llave primaria compuesta, llave foránea a tecnicos)',
  `especialidades_id_especialidad` int(11) NOT NULL COMMENT 'Especialidad que ofrece el técnico (parte de la llave primaria compuesta, llave foránea a especialidades)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tecnico_especialidades`
--

INSERT INTO `tecnico_especialidades` (`id_tecnico_especialidades`, `anos_experiencia`, `fecha_registro`, `tecnicos_id_tecnico`, `especialidades_id_especialidad`) VALUES
(1, 12, '2026-10-16 13:50:35', 1, 1),
(2, 10, '2026-10-16 13:50:35', 1, 2),
(3, 8, '2026-10-16 13:50:35', 1, 3),
(4, 15, '2026-10-16 13:50:35', 2, 4),
(5, 13, '2026-10-16 13:50:35', 2, 5),
(6, 8, '2026-10-16 13:50:35', 3, 6),
(7, 7, '2026-10-16 13:50:35', 3, 7),
(8, 10, '2026-10-16 13:50:35', 4, 8),
(9, 9, '2026-10-16 13:50:35', 4, 9),
(10, 6, '2026-10-16 13:50:35', 5, 14),
(11, 5, '2026-10-16 13:50:35', 5, 12),
(12, 4, '2026-10-16 13:50:35', 5, 13);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tickets_soporte`
--

CREATE TABLE `tickets_soporte` (
  `id_ticket` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único del ticket',
  `id_categoria_soporte` tinyint(3) UNSIGNED NOT NULL COMMENT 'Identificador de la categoría del ticket. No tiene llave foránea porque el modelo no incluye una tabla de categorías de soporte',
  `asunto` varchar(150) NOT NULL COMMENT 'Asunto o título corto del ticket',
  `descripcion` text NOT NULL COMMENT 'Descripción detallada del problema o consulta',
  `prioridad` enum('BAJA','MEDIA','ALTA','URGENTE') NOT NULL DEFAULT 'MEDIA' COMMENT 'Prioridad del ticket: BAJA, MEDIA, ALTA o URGENTE; por defecto MEDIA',
  `estado` enum('ABIERTO','EN_REVISION','EN_PROCESO','RESUELTO','CERRADO') NOT NULL DEFAULT 'ABIERTO' COMMENT 'Estado del ticket: ABIERTO, EN_REVISION, EN_PROCESO, RESUELTO o CERRADO; por defecto ABIERTO',
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora en que se abrió el ticket; por defecto la fecha actual',
  `fecha_actualizacion` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Fecha y hora de la última modificación; se actualiza automáticamente',
  `fecha_resolucion` datetime DEFAULT NULL COMMENT 'Fecha y hora en que se resolvió el ticket; NULL si sigue abierto',
  `mensaje` text DEFAULT NULL COMMENT 'Mensaje adicional o respuesta registrada en el ticket',
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Usuario que abrió el ticket (llave foránea a usuarios)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_incidente`
--

CREATE TABLE `tipos_incidente` (
  `id_tipo_incidente` int(11) NOT NULL COMMENT 'Identificador único del tipo de incidente',
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre del tipo de incidente',
  `descripcion` varchar(255) DEFAULT NULL COMMENT 'Descripción de lo que cubre el tipo de incidente',
  `estado` enum('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO' COMMENT 'Estado del registro: ACTIVO o INACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_incidente`
--

INSERT INTO `tipos_incidente` (`id_tipo_incidente`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Retraso del técnico', 'El técnico llegó tarde o no cumplió el horario acordado', 'ACTIVO'),
(2, 'Inasistencia', 'El técnico o el cliente no se presentó a la cita', 'ACTIVO'),
(3, 'Daño a la propiedad', 'Se causaron daños durante la prestación del servicio', 'ACTIVO'),
(4, 'Servicio incompleto', 'El trabajo no se terminó o quedó mal ejecutado', 'ACTIVO'),
(5, 'Cobro adicional no acordado', 'Se pidió un valor distinto al pactado en la plataforma', 'ACTIVO'),
(6, 'Mal trato', 'Trato irrespetuoso entre cliente y técnico', 'ACTIVO'),
(7, 'Otro', 'Cualquier otro incidente no contemplado en la lista', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_movimiento`
--

CREATE TABLE `tipos_movimiento` (
  `id_tipo_movimiento` int(11) NOT NULL COMMENT 'Identificador único del tipo de movimiento',
  `codigo` varchar(30) NOT NULL COMMENT 'Código corto del tipo de movimiento, usado por la aplicación; no se puede repetir',
  `nombre` varchar(60) NOT NULL COMMENT 'Nombre del tipo de movimiento que se muestra en la interfaz',
  `signo` tinyint(4) NOT NULL COMMENT 'Efecto contable sobre el saldo: 1 suma al saldo y -1 lo resta'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_movimiento`
--

INSERT INTO `tipos_movimiento` (`id_tipo_movimiento`, `codigo`, `nombre`, `signo`) VALUES
(1, 'INGRESO_SERVICIO', 'Ingreso por servicio', 1),
(2, 'COMISION_PLATAFORMA', 'Comisión de la plataforma', -1),
(3, 'RETIRO', 'Retiro de fondos', -1),
(4, 'AJUSTE_A_FAVOR', 'Ajuste a favor del técnico', 1),
(5, 'AJUSTE_EN_CONTRA', 'Ajuste en contra del técnico', -1),
(6, 'REEMBOLSO', 'Reembolso al cliente', -1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_notificacion`
--

CREATE TABLE `tipos_notificacion` (
  `id_tipo_notificacion` int(11) NOT NULL COMMENT 'Identificador único del tipo de notificación',
  `codigo` varchar(40) NOT NULL COMMENT 'Código corto del tipo de notificación, usado por la aplicación; no se puede repetir',
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre del tipo de notificación',
  `estado` enum('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO' COMMENT 'Estado del registro: ACTIVO o INACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_notificacion`
--

INSERT INTO `tipos_notificacion` (`id_tipo_notificacion`, `codigo`, `nombre`, `estado`) VALUES
(1, 'NUEVA_POSTULACION', 'Nueva postulación a tu solicitud', 'ACTIVO'),
(2, 'POSTULACION_ACEPTADA', 'Tu postulación fue aceptada', 'ACTIVO'),
(3, 'POSTULACION_RECHAZADA', 'Tu postulación fue rechazada', 'ACTIVO'),
(4, 'SERVICIO_PROGRAMADO', 'Servicio programado', 'ACTIVO'),
(5, 'SERVICIO_INICIADO', 'El servicio ha comenzado', 'ACTIVO'),
(6, 'SERVICIO_FINALIZADO', 'El servicio ha finalizado', 'ACTIVO'),
(7, 'SERVICIO_CANCELADO', 'El servicio fue cancelado', 'ACTIVO'),
(8, 'RECORDATORIO_CITA', 'Recordatorio de cita', 'ACTIVO'),
(9, 'NUEVO_MENSAJE', 'Nuevo mensaje en el chat', 'ACTIVO'),
(10, 'PAGO_RECIBIDO', 'Pago recibido en tu billetera', 'ACTIVO'),
(11, 'TICKET_ACTUALIZADO', 'Tu ticket de soporte fue actualizado', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(10) UNSIGNED NOT NULL COMMENT 'Identificador único del usuario',
  `contrasena_hash` varchar(255) NOT NULL COMMENT 'Contraseña cifrada (hash); nunca se guarda en texto plano',
  `estado` tinyint(1) NOT NULL COMMENT 'Estado de la cuenta: 1 = activa, 0 = inactiva o bloqueada',
  `intentos_fallidos` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Cantidad de intentos fallidos de inicio de sesión; por defecto 0',
  `ultimo_acceso` datetime DEFAULT NULL COMMENT 'Fecha y hora del último inicio de sesión exitoso',
  `fecha_creacion` datetime NOT NULL COMMENT 'Fecha y hora de creación de la cuenta',
  `fecha_actualizacion` datetime NOT NULL COMMENT 'Fecha y hora de la última modificación de la cuenta',
  `fecha_eliminacion` datetime DEFAULT NULL COMMENT 'Fecha y hora de eliminación lógica (borrado suave); NULL si la cuenta sigue vigente',
  `PERSONA_id_persona` int(10) UNSIGNED NOT NULL COMMENT 'Persona dueña de la cuenta (llave foránea a PERSONA, relación 1:1)',
  `ROL_id_rol` int(11) NOT NULL COMMENT 'Rol asignado al usuario (llave foránea a ROL)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `contrasena_hash`, `estado`, `intentos_fallidos`, `ultimo_acceso`, `fecha_creacion`, `fecha_actualizacion`, `fecha_eliminacion`, `PERSONA_id_persona`, `ROL_id_rol`) VALUES
(1, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, '2026-11-22 13:44:20', '2026-10-16 13:12:25', '2026-11-22 13:44:20', NULL, 1, 1),
(2, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 2, 1),
(3, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 3, 1),
(4, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 4, 1),
(5, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, '2026-11-22 13:43:34', '2026-10-16 13:12:25', '2026-11-22 13:43:34', NULL, 5, 2),
(6, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 6, 2),
(7, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 7, 2),
(8, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 8, 2),
(9, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 9, 2),
(10, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, '2026-11-22 13:42:02', '2026-10-16 13:12:25', '2026-11-22 13:42:02', NULL, 10, 3),
(11, '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG', 1, 0, NULL, '2026-10-16 13:12:25', '2026-11-22 13:36:22', NULL, 11, 3);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id_administrador`),
  ADD UNIQUE KEY `PERSONA_id_persona` (`PERSONA_id_persona`);

--
-- Indices de la tabla `archivos`
--
ALTER TABLE `archivos`
  ADD PRIMARY KEY (`id_archivo`),
  ADD KEY `usuarios_id_usuario` (`usuarios_id_usuario`);

--
-- Indices de la tabla `barrio`
--
ALTER TABLE `barrio`
  ADD PRIMARY KEY (`id_barrio`),
  ADD KEY `localidad_id_localidad` (`localidad_id_localidad`);

--
-- Indices de la tabla `billeteras`
--
ALTER TABLE `billeteras`
  ADD PRIMARY KEY (`id_billetera`),
  ADD UNIQUE KEY `tecnicos_id_tecnico` (`tecnicos_id_tecnico`);

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id_calificacion`),
  ADD UNIQUE KEY `servicios_contratados_id_servicio` (`servicios_contratados_id_servicio`);

--
-- Indices de la tabla `cancelaciones_servicio`
--
ALTER TABLE `cancelaciones_servicio`
  ADD PRIMARY KEY (`id_cancelacion`),
  ADD UNIQUE KEY `servicios_contratados_id_servicio` (`servicios_contratados_id_servicio`),
  ADD KEY `motivos_cancelacion_id_motivo` (`motivos_cancelacion_id_motivo`),
  ADD KEY `usuarios_id_usuario` (`usuarios_id_usuario`);

--
-- Indices de la tabla `categorias_servicios`
--
ALTER TABLE `categorias_servicios`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `servicios_contratados_id_servicio` (`servicios_contratados_id_servicio`),
  ADD KEY `id_direccion` (`id_direccion`),
  ADD KEY `id_usuario_programa` (`id_usuario_programa`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `PERSONA_id_persona` (`PERSONA_id_persona`);

--
-- Indices de la tabla `direcciones_cliente`
--
ALTER TABLE `direcciones_cliente`
  ADD PRIMARY KEY (`id_direccion`),
  ADD KEY `barrio_id_barrio` (`barrio_id_barrio`),
  ADD KEY `clientes_id_cliente` (`clientes_id_cliente`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id_especialidad`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD KEY `categorias_servicios_id_categoria` (`categorias_servicios_id_categoria`);

--
-- Indices de la tabla `estados_postulacion`
--
ALTER TABLE `estados_postulacion`
  ADD PRIMARY KEY (`id_estado_postulacion`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `estados_servicio`
--
ALTER TABLE `estados_servicio`
  ADD PRIMARY KEY (`id_estado_servicio`);

--
-- Indices de la tabla `historial_precios_servicio`
--
ALTER TABLE `historial_precios_servicio`
  ADD PRIMARY KEY (`id_historial_precio`),
  ADD KEY `postulaciones_id_postulacion` (`postulaciones_id_postulacion`),
  ADD KEY `usuarios_id_usuario` (`usuarios_id_usuario`);

--
-- Indices de la tabla `localidad`
--
ALTER TABLE `localidad`
  ADD PRIMARY KEY (`id_localidad`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id_mensaje`),
  ADD KEY `id_usuario_emisor` (`id_usuario_emisor`);

--
-- Indices de la tabla `mensaje_adjuntos`
--
ALTER TABLE `mensaje_adjuntos`
  ADD PRIMARY KEY (`id_mensajes_adjuntos`),
  ADD UNIQUE KEY `id_archivo` (`id_archivo`),
  ADD KEY `id_mensaje` (`id_mensaje`);

--
-- Indices de la tabla `motivos_cancelacion`
--
ALTER TABLE `motivos_cancelacion`
  ADD PRIMARY KEY (`id_motivo`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `movimientos_billetera`
--
ALTER TABLE `movimientos_billetera`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD UNIQUE KEY `ingreso_unico_servicio` (`ingreso_unico_servicio`),
  ADD KEY `billeteras_id_billetera` (`billeteras_id_billetera`),
  ADD KEY `tipos_movimiento_id_tipo_movimiento` (`tipos_movimiento_id_tipo_movimiento`),
  ADD KEY `servicios_contratados_id_servicio` (`servicios_contratados_id_servicio`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `usuarios_id_usuario` (`usuarios_id_usuario`),
  ADD KEY `tipos_notificacion_id_tipo_notificacion` (`tipos_notificacion_id_tipo_notificacion`),
  ADD KEY `servicios_contratados_id_servicio` (`servicios_contratados_id_servicio`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id_persona`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `uq_personas_documento` (`tipo_documento`,`numero_documento`) COMMENT 'Índice único compuesto: no permite repetir la combinación de tipo_documento, numero_documento';

--
-- Indices de la tabla `postulaciones`
--
ALTER TABLE `postulaciones`
  ADD PRIMARY KEY (`id_postulacion`),
  ADD UNIQUE KEY `aceptada_unica` (`aceptada_unica`),
  ADD KEY `solicitudes_id_solicitud` (`solicitudes_id_solicitud`),
  ADD KEY `tecnicos_id_tecnico` (`tecnicos_id_tecnico`),
  ADD KEY `estados_postulacion_id_estado_postulacion` (`estados_postulacion_id_estado_postulacion`);

--
-- Indices de la tabla `reportes_incidente`
--
ALTER TABLE `reportes_incidente`
  ADD PRIMARY KEY (`id_reporte`),
  ADD KEY `tipos_incidente_id_tipo_incidente` (`tipos_incidente_id_tipo_incidente`),
  ADD KEY `servicios_contratados_id_servicio` (`servicios_contratados_id_servicio`),
  ADD KEY `usuarios_id_usuario` (`usuarios_id_usuario`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `servicios_contratados`
--
ALTER TABLE `servicios_contratados`
  ADD PRIMARY KEY (`id_servicio`),
  ADD UNIQUE KEY `postulaciones_id_postulacion` (`postulaciones_id_postulacion`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_tecnico` (`id_tecnico`),
  ADD KEY `estados_servicio_id_estado_servicio` (`estados_servicio_id_estado_servicio`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `clientes_id_cliente` (`clientes_id_cliente`),
  ADD KEY `categorias_servicios_id_categoria` (`categorias_servicios_id_categoria`),
  ADD KEY `especialidades_id_especialidad` (`especialidades_id_especialidad`),
  ADD KEY `direcciones_cliente_id_direccion` (`direcciones_cliente_id_direccion`);

--
-- Indices de la tabla `solicitud_archivos`
--
ALTER TABLE `solicitud_archivos`
  ADD PRIMARY KEY (`id_solicitud_archivo`),
  ADD KEY `solicitudes_id_solicitud` (`solicitudes_id_solicitud`),
  ADD KEY `archivos_id_archivo` (`archivos_id_archivo`);

--
-- Indices de la tabla `tecnicos`
--
ALTER TABLE `tecnicos`
  ADD PRIMARY KEY (`id_tecnico`),
  ADD UNIQUE KEY `PERSONA_id_persona` (`PERSONA_id_persona`);

--
-- Indices de la tabla `tecnico_especialidades`
--
ALTER TABLE `tecnico_especialidades`
  ADD PRIMARY KEY (`id_tecnico_especialidades`),
  ADD KEY `tecnicos_id_tecnico` (`tecnicos_id_tecnico`),
  ADD KEY `especialidades_id_especialidad` (`especialidades_id_especialidad`);

--
-- Indices de la tabla `tickets_soporte`
--
ALTER TABLE `tickets_soporte`
  ADD PRIMARY KEY (`id_ticket`),
  ADD KEY `usuarios_id_usuario` (`usuarios_id_usuario`);

--
-- Indices de la tabla `tipos_incidente`
--
ALTER TABLE `tipos_incidente`
  ADD PRIMARY KEY (`id_tipo_incidente`);

--
-- Indices de la tabla `tipos_movimiento`
--
ALTER TABLE `tipos_movimiento`
  ADD PRIMARY KEY (`id_tipo_movimiento`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `tipos_notificacion`
--
ALTER TABLE `tipos_notificacion`
  ADD PRIMARY KEY (`id_tipo_notificacion`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `PERSONA_id_persona` (`PERSONA_id_persona`),
  ADD KEY `ROL_id_rol` (`ROL_id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id_administrador` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del administrador', AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `barrio`
--
ALTER TABLE `barrio`
  MODIFY `id_barrio` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del barrio', AUTO_INCREMENT=3459;

--
-- AUTO_INCREMENT de la tabla `billeteras`
--
ALTER TABLE `billeteras`
  MODIFY `id_billetera` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la billetera', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `id_calificacion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la calificación';

--
-- AUTO_INCREMENT de la tabla `cancelaciones_servicio`
--
ALTER TABLE `cancelaciones_servicio`
  MODIFY `id_cancelacion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la cancelación';

--
-- AUTO_INCREMENT de la tabla `categorias_servicios`
--
ALTER TABLE `categorias_servicios`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la categoría de servicio', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la cita';

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del cliente', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `direcciones_cliente`
--
ALTER TABLE `direcciones_cliente`
  MODIFY `id_direccion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la dirección', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `historial_precios_servicio`
--
ALTER TABLE `historial_precios_servicio`
  MODIFY `id_historial_precio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del registro del historial';

--
-- AUTO_INCREMENT de la tabla `motivos_cancelacion`
--
ALTER TABLE `motivos_cancelacion`
  MODIFY `id_motivo` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del motivo de cancelación', AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `id_persona` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la persona', AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `postulaciones`
--
ALTER TABLE `postulaciones`
  MODIFY `id_postulacion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la postulación';

--
-- AUTO_INCREMENT de la tabla `reportes_incidente`
--
ALTER TABLE `reportes_incidente`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del reporte';

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del rol', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `servicios_contratados`
--
ALTER TABLE `servicios_contratados`
  MODIFY `id_servicio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del servicio contratado';

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id_solicitud` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único de la solicitud';

--
-- AUTO_INCREMENT de la tabla `solicitud_archivos`
--
ALTER TABLE `solicitud_archivos`
  MODIFY `id_solicitud_archivo` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del adjunto de la solicitud';

--
-- AUTO_INCREMENT de la tabla `tecnicos`
--
ALTER TABLE `tecnicos`
  MODIFY `id_tecnico` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del técnico', AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tecnico_especialidades`
--
ALTER TABLE `tecnico_especialidades`
  MODIFY `id_tecnico_especialidades` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tickets_soporte`
--
ALTER TABLE `tickets_soporte`
  MODIFY `id_ticket` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del ticket';

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador único del usuario', AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD CONSTRAINT `administrador_ibfk_1` FOREIGN KEY (`PERSONA_id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `archivos`
--
ALTER TABLE `archivos`
  ADD CONSTRAINT `archivos_ibfk_1` FOREIGN KEY (`usuarios_id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `barrio`
--
ALTER TABLE `barrio`
  ADD CONSTRAINT `barrio_ibfk_1` FOREIGN KEY (`localidad_id_localidad`) REFERENCES `localidad` (`id_localidad`);

--
-- Filtros para la tabla `billeteras`
--
ALTER TABLE `billeteras`
  ADD CONSTRAINT `billeteras_ibfk_1` FOREIGN KEY (`tecnicos_id_tecnico`) REFERENCES `tecnicos` (`id_tecnico`);

--
-- Filtros para la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`servicios_contratados_id_servicio`) REFERENCES `servicios_contratados` (`id_servicio`);

--
-- Filtros para la tabla `cancelaciones_servicio`
--
ALTER TABLE `cancelaciones_servicio`
  ADD CONSTRAINT `cancelaciones_servicio_ibfk_1` FOREIGN KEY (`servicios_contratados_id_servicio`) REFERENCES `servicios_contratados` (`id_servicio`),
  ADD CONSTRAINT `cancelaciones_servicio_ibfk_2` FOREIGN KEY (`motivos_cancelacion_id_motivo`) REFERENCES `motivos_cancelacion` (`id_motivo`),
  ADD CONSTRAINT `cancelaciones_servicio_ibfk_3` FOREIGN KEY (`usuarios_id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`servicios_contratados_id_servicio`) REFERENCES `servicios_contratados` (`id_servicio`),
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_direccion`) REFERENCES `direcciones_cliente` (`id_direccion`),
  ADD CONSTRAINT `citas_ibfk_3` FOREIGN KEY (`id_usuario_programa`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`PERSONA_id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `direcciones_cliente`
--
ALTER TABLE `direcciones_cliente`
  ADD CONSTRAINT `direcciones_cliente_ibfk_1` FOREIGN KEY (`barrio_id_barrio`) REFERENCES `barrio` (`id_barrio`),
  ADD CONSTRAINT `direcciones_cliente_ibfk_2` FOREIGN KEY (`clientes_id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD CONSTRAINT `especialidades_ibfk_1` FOREIGN KEY (`categorias_servicios_id_categoria`) REFERENCES `categorias_servicios` (`id_categoria`);

--
-- Filtros para la tabla `historial_precios_servicio`
--
ALTER TABLE `historial_precios_servicio`
  ADD CONSTRAINT `historial_precios_servicio_ibfk_1` FOREIGN KEY (`postulaciones_id_postulacion`) REFERENCES `postulaciones` (`id_postulacion`),
  ADD CONSTRAINT `historial_precios_servicio_ibfk_2` FOREIGN KEY (`usuarios_id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD CONSTRAINT `mensajes_ibfk_1` FOREIGN KEY (`id_usuario_emisor`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `mensaje_adjuntos`
--
ALTER TABLE `mensaje_adjuntos`
  ADD CONSTRAINT `mensaje_adjuntos_ibfk_1` FOREIGN KEY (`id_mensaje`) REFERENCES `mensajes` (`id_mensaje`) ON DELETE CASCADE,
  ADD CONSTRAINT `mensaje_adjuntos_ibfk_2` FOREIGN KEY (`id_archivo`) REFERENCES `archivos` (`id_archivo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `movimientos_billetera`
--
ALTER TABLE `movimientos_billetera`
  ADD CONSTRAINT `movimientos_billetera_ibfk_1` FOREIGN KEY (`billeteras_id_billetera`) REFERENCES `billeteras` (`id_billetera`),
  ADD CONSTRAINT `movimientos_billetera_ibfk_2` FOREIGN KEY (`tipos_movimiento_id_tipo_movimiento`) REFERENCES `tipos_movimiento` (`id_tipo_movimiento`),
  ADD CONSTRAINT `movimientos_billetera_ibfk_3` FOREIGN KEY (`servicios_contratados_id_servicio`) REFERENCES `servicios_contratados` (`id_servicio`);

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`usuarios_id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `notificaciones_ibfk_2` FOREIGN KEY (`tipos_notificacion_id_tipo_notificacion`) REFERENCES `tipos_notificacion` (`id_tipo_notificacion`),
  ADD CONSTRAINT `notificaciones_ibfk_3` FOREIGN KEY (`servicios_contratados_id_servicio`) REFERENCES `servicios_contratados` (`id_servicio`);

--
-- Filtros para la tabla `postulaciones`
--
ALTER TABLE `postulaciones`
  ADD CONSTRAINT `postulaciones_ibfk_1` FOREIGN KEY (`solicitudes_id_solicitud`) REFERENCES `solicitudes` (`id_solicitud`),
  ADD CONSTRAINT `postulaciones_ibfk_2` FOREIGN KEY (`tecnicos_id_tecnico`) REFERENCES `tecnicos` (`id_tecnico`),
  ADD CONSTRAINT `postulaciones_ibfk_3` FOREIGN KEY (`estados_postulacion_id_estado_postulacion`) REFERENCES `estados_postulacion` (`id_estado_postulacion`);

--
-- Filtros para la tabla `reportes_incidente`
--
ALTER TABLE `reportes_incidente`
  ADD CONSTRAINT `reportes_incidente_ibfk_1` FOREIGN KEY (`tipos_incidente_id_tipo_incidente`) REFERENCES `tipos_incidente` (`id_tipo_incidente`),
  ADD CONSTRAINT `reportes_incidente_ibfk_2` FOREIGN KEY (`servicios_contratados_id_servicio`) REFERENCES `servicios_contratados` (`id_servicio`),
  ADD CONSTRAINT `reportes_incidente_ibfk_3` FOREIGN KEY (`usuarios_id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `servicios_contratados`
--
ALTER TABLE `servicios_contratados`
  ADD CONSTRAINT `servicios_contratados_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `servicios_contratados_ibfk_2` FOREIGN KEY (`id_tecnico`) REFERENCES `tecnicos` (`id_tecnico`),
  ADD CONSTRAINT `servicios_contratados_ibfk_3` FOREIGN KEY (`estados_servicio_id_estado_servicio`) REFERENCES `estados_servicio` (`id_estado_servicio`),
  ADD CONSTRAINT `servicios_contratados_ibfk_4` FOREIGN KEY (`postulaciones_id_postulacion`) REFERENCES `postulaciones` (`id_postulacion`);

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`clientes_id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `solicitudes_ibfk_2` FOREIGN KEY (`categorias_servicios_id_categoria`) REFERENCES `categorias_servicios` (`id_categoria`),
  ADD CONSTRAINT `solicitudes_ibfk_3` FOREIGN KEY (`especialidades_id_especialidad`) REFERENCES `especialidades` (`id_especialidad`),
  ADD CONSTRAINT `solicitudes_ibfk_4` FOREIGN KEY (`direcciones_cliente_id_direccion`) REFERENCES `direcciones_cliente` (`id_direccion`);

--
-- Filtros para la tabla `solicitud_archivos`
--
ALTER TABLE `solicitud_archivos`
  ADD CONSTRAINT `solicitud_archivos_ibfk_1` FOREIGN KEY (`solicitudes_id_solicitud`) REFERENCES `solicitudes` (`id_solicitud`) ON DELETE CASCADE,
  ADD CONSTRAINT `solicitud_archivos_ibfk_2` FOREIGN KEY (`archivos_id_archivo`) REFERENCES `archivos` (`id_archivo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tecnicos`
--
ALTER TABLE `tecnicos`
  ADD CONSTRAINT `tecnicos_ibfk_1` FOREIGN KEY (`PERSONA_id_persona`) REFERENCES `persona` (`id_persona`);

--
-- Filtros para la tabla `tecnico_especialidades`
--
ALTER TABLE `tecnico_especialidades`
  ADD CONSTRAINT `tecnico_especialidades_ibfk_1` FOREIGN KEY (`tecnicos_id_tecnico`) REFERENCES `tecnicos` (`id_tecnico`) ON DELETE CASCADE,
  ADD CONSTRAINT `tecnico_especialidades_ibfk_2` FOREIGN KEY (`especialidades_id_especialidad`) REFERENCES `especialidades` (`id_especialidad`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tickets_soporte`
--
ALTER TABLE `tickets_soporte`
  ADD CONSTRAINT `tickets_soporte_ibfk_1` FOREIGN KEY (`usuarios_id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`PERSONA_id_persona`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `usuarios_ibfk_2` FOREIGN KEY (`ROL_id_rol`) REFERENCES `rol` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

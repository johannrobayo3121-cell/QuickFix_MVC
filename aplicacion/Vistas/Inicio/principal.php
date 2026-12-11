<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quick Fix </title>
<link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= recurso('estilos/inicio.css') ?>">
</head>
<body>
<!-- Inicio de encabezado -->
<header class="encabezado" id="encabezado">
<a href="#portada" class="encabezado-logo">QUICK FIX</a>
<button class="boton-menu" id="botonMenu">MENÚ <span class="icono-menu"><span></span><span></span><span></span></span></button>
</header>
<!-- Fin de encabezado -->
<!-- Inicio de menu lateral -->
<div class="fondo-menu" id="fondoMenu"></div>
<nav class="menu-lateral" id="menuLateral">
<button class="cerrar-menu" id="cerrarMenu">&times;</button>
<ul class="lista-menu">
<li><a href="#portada">Inicio</a></li>
<li><a href="#servicios">Servicios</a></li>
<li><a href="#pasos">Cómo funciona</a></li>
<li><a href="#final">Contacto</a></li>
<li><a href="<?= url('ingreso') ?>">Iniciar sesión</a></li>
</ul>
</nav>
<!-- Fin de menu lateral -->
<!-- Inicio de portada con video -->
<section class="portada" id="portada">
<!-- Cambia la ruta del video aqui -->
<video class="video-fondo" autoplay muted loop playsinline poster="recursos/imagenes/portada.jpg">
<source src="<?= recurso('multimedia/1.mp4') ?>" type="video/mp4">
</video>
<div class="capa-oscura"></div>
<div class="portada-contenido">
<h1 class="portada-titulo">QUICK FIX</h1>
<p class="portada-texto">Encuentra el técnico ideal en minutos.<br>Plomería, electricidad y más en toda Bogotá.</p>
<a href="<?= url('ingreso') ?>" class="boton boton-principal">Comenzar</a>
</div>
<a href="#servicios" class="mas-informacion">MÁS INFORMACIÓN<span class="flecha-abajo">&#8595;</span></a>
</section>
<!-- Fin de portada con video -->
<!-- Inicio de banda de presentacion -->
<section class="banda-presentacion">
<h2 class="titulo-seccion">Técnicos confiables cuando los necesitas</h2>
<p class="texto-seccion">Conectamos a los hogares de Bogotá con técnicos verificados. Pide tu servicio, compara y paga de forma segura desde un solo lugar.</p>
</section>
<!-- Fin de banda de presentacion -->
<!-- Inicio de servicios -->
<section class="servicios" id="servicios">
<div class="fila-servicio">
<div class="servicio-imagen" style="background-image: url('<?= recurso('imagenes/10.jpg') ?>');"></div>
<div class="servicio-texto">
<h3>Plomería</h3>
<p>Fugas, tuberías tapadas, instalación de grifos y sanitarios. Técnicos expertos que llegan rápido a tu casa.</p>
</div>
</div>
<div class="fila-servicio invertida">
<div class="servicio-imagen" style="background-image: url('<?= recurso('imagenes/11.jpg') ?>');"></div>
<div class="servicio-texto">
<h3>Electricidad</h3>
<p>Cortos, tomas, iluminación y revisiones eléctricas con personal capacitado y seguro.</p>
</div>
</div>
<div class="fila-servicio">
<div class="servicio-imagen" style="background-image: url('<?= recurso('imagenes/12.jpg') ?>');"></div>
<div class="servicio-texto">
<h3>Electrodomésticos</h3>
<p>Reparación de neveras, lavadoras, estufas y más, con diagnóstico claro antes de empezar.</p>
</div>
</div>
</section>
<!-- Fin de servicios -->
<!-- Inicio de pasos -->
<section class="pasos" id="pasos">
<h2 class="titulo-seccion">Así de fácil funciona</h2>
<div class="lista-pasos">
<div class="tarjeta-paso">
<span class="numero-paso">1</span>
<h4>Describe el problema</h4>
<p>Elige la categoría y cuéntanos qué necesitas arreglar.</p>
</div>
<div class="tarjeta-paso">
<span class="numero-paso">2</span>
<h4>Elige tu técnico</h4>
<p>Compara perfiles, calificaciones y precios.</p>
</div>
<div class="tarjeta-paso">
<span class="numero-paso">3</span>
<h4>Listo, problema resuelto</h4>
<p>Recibe el servicio y paga de forma segura.</p>
</div>
</div>
</section>
<!-- Fin de pasos -->
<!-- Inicio de llamado final -->
<section class="final" id="final">
<div class="final-contenido">
<div class="final-texto">
<h2>¿Listo para empezar?</h2>
<p>Inicia sesión o crea tu cuenta y pide tu primer servicio hoy mismo.</p>
</div>
<div class="final-botones">
<a href="<?= url('ingreso') ?>" class="boton boton-principal">Iniciar sesión</a>
<a href="<?= url('registro') ?>" class="boton boton-borde">Crear cuenta</a>
</div>
</div>
</section>
<!-- Fin de llamado final -->
<!-- Inicio de pie de pagina -->
<footer class="pie-pagina">
<p>© 2026 Quick Fix &nbsp;|&nbsp; Bogotá, Colombia</p>
</footer>
<!-- Fin de pie de pagina -->
<script src="<?= recurso('scripts/inicio.js') ?>"></script>
</body>
</html>
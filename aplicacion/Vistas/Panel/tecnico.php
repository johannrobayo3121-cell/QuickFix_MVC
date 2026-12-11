<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Panel del técnico</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/panel-tecnico.css') ?>">
</head>
<body>
    <div class="contenedor-general">
        <!-- Inicio menu lateral -->
        <!-- LINK: en cada href="#" pon la pagina que quieras -->
        <aside class="menu-lateral" id="menuLateral">
            <!-- Logo -->
            <div class="logo">
                <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Quick Fix">
                <span class="logo-etiqueta">Técnico</span>
            </div>
            <!-- Opciones del menu -->
            <nav class="menu-opciones">
                <a href="<?= url('panel') ?>" class="menu-enlace activo">
                    <i class="fa-solid fa-house"></i>
                    <span>Inicio</span>
                </a>
                <a href="<?= url('tecnico.mapa') ?>" class="menu-enlace">
                    <i class="fa-solid fa-bell-concierge"></i>
                    <span>Solicitudes</span>
                    <span class="contador">5</span>
                </a>
                <a href="#" class="menu-enlace" data-pronto>
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>Mi agenda</span>
                </a>
                <a href="#" class="menu-enlace" data-pronto>
                    <i class="fa-solid fa-sack-dollar"></i>
                    <span>Mis ganancias</span>
                </a>
                <a href="#" class="menu-enlace" data-pronto>
                    <i class="fa-regular fa-star"></i>
                    <span>Calificaciones</span>
                </a>
                <a href="#" class="menu-enlace" data-pronto>
                    <i class="fa-regular fa-comment-dots"></i>
                    <span>Mensajes</span>
                    <span class="contador">2</span>
                </a>
            </nav>
            <!-- Tarjeta de ayuda abajo -->
            <div class="tarjeta-ayuda">
                <div class="tarjeta-ayuda-encabezado">
                    <div class="tarjeta-ayuda-icono">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <p class="tarjeta-ayuda-titulo">Soporte para técnicos</p>
                        <p class="tarjeta-ayuda-texto">Te ayudamos 24/7 con cualquier servicio</p>
                    </div>
                </div>
                <!-- LINK: pagina de soporte -->
                <a href="#" class="boton-soporte" data-pronto>Contactar soporte</a>
            </div>
        </aside>
        <!-- Fin menu lateral -->
        <!-- Inicio lado derecho -->
        <main class="contenido-principal">
            <!-- Inicio barra superior -->
            <header class="barra-superior">
                <!-- Boton que solo se ve en celular -->
                <button class="boton-hamburguesa" id="botonHamburguesa" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <!-- Saludo -->
                <div class="saludo">
                    <h1>Hola, <span class="texto-agua"><?= escapar(explode(" ", $nombres)[0]) ?></span> </h1>
                    <p id="fechaHoy">--</p>
                </div>
                <div class="zona-usuario">
                    <!-- Campana -->
                    <!-- LINK: pagina de notificaciones -->
                    <a href="#" class="boton-campana" aria-label="Notificaciones" data-pronto>
                        <i class="fa-regular fa-bell"></i>
                        <span class="punto-notificacion"></span>
                    </a>
                    <!-- Perfil con menu desplegable -->
                    <div class="perfil" id="perfil">
                        <button class="perfil-boton" id="perfilBoton">
                            <img src="https://i.pravatar.cc/100?img=59" alt="Foto del técnico" class="perfil-foto">
                            <div class="perfil-datos">
                                <span class="perfil-nombre"><?= escapar($nombre) ?></span>
                                <span class="perfil-rol"><i class="fa-solid fa-bolt"></i> <?= escapar($especialidad) ?></span>
                            </div>
                            <i class="fa-solid fa-chevron-down perfil-flecha"></i>
                        </button>
                        <!-- LINK: cambia cada href="#" por tu pagina -->
                        <div class="menu-desplegable">
                            <a href="#" data-pronto><i class="fa-regular fa-user"></i> Mi perfil</a>
                            <a href="#" data-pronto><i class="fa-regular fa-folder-open"></i> Mis documentos</a>
                            <a href="#" data-pronto><i class="fa-solid fa-sack-dollar"></i> Mis ganancias</a>
                            <hr>
                            <a href="#" data-pronto><i class="fa-solid fa-gear"></i> Configuraciones</a>
                            <a href="#" data-pronto><i class="fa-regular fa-circle-question"></i> Centro de ayuda</a>
                            <hr>
                            <form method="post" action="<?= url('acceso.salir') ?>"><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"><button type="submit" class="cerrar-sesion"><i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión</button></form>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Fin barra superior -->
            <!-- Inicio fila principal -->
            <section class="fila-principal">
                <!-- Inicio tarjeta para conectarse -->
                <!-- El link de a donde te manda al conectarte esta en el JS (paginaConectado) -->
                <div class="tarjeta-conexion" id="tarjetaConexion">
                    <div class="conexion-encabezado">
                        <span class="estado-conexion" id="estadoConexion"><span class="punto-estado"></span> <span id="textoEstado">Desconectado</span></span>
                        <span class="zona-trabajo"><i class="fa-solid fa-location-dot"></i> Bogotá · Chapinero</span>
                    </div>
                    <h2 id="tituloConexion">¿Listo para trabajar hoy?</h2>
                    <p class="conexion-texto" id="textoConexion">Conéctate para empezar a recibir solicitudes de clientes cerca de ti.</p>
                    <!-- Inicio boton deslizable -->
                    <div class="pista-deslizar" id="pistaDeslizar">
                        <div class="relleno-deslizar" id="rellenoDeslizar"></div>
                        <span class="texto-deslizar" id="textoDeslizar">Desliza para conectarte <i class="fa-solid fa-angles-right"></i></span>
                        <button class="bolita-deslizar" id="bolitaDeslizar" aria-label="Desliza para conectarte (o presiona Enter)">
                            <i class="fa-solid fa-power-off" id="iconoBolita"></i>
                        </button>
                    </div>
                    <!-- Fin boton deslizable -->
                    <!-- Datos pequeños de abajo -->
                    <div class="conexion-datos">
                        <div>
                            <i class="fa-regular fa-clock"></i>
                            <span>Tiempo conectado</span>
                            <strong id="tiempoConectado">00:00:00</strong>
                        </div>
                        <div>
                            <i class="fa-solid fa-users"></i>
                            <span>Clientes buscando cerca</span>
                            <strong>12</strong>
                        </div>
                        <div>
                            <i class="fa-solid fa-fire"></i>
                            <span>Demanda ahora</span>
                            <strong class="texto-agua">Alta</strong>
                        </div>
                    </div>
                    <!-- Solo aparece cuando estas conectado -->
                    <button class="boton-desconectar" id="botonDesconectar" hidden>
                        <i class="fa-solid fa-power-off"></i> Desconectarme
                    </button>
                </div>
                <!-- Fin tarjeta para conectarse -->
                <!-- Inicio meta de la semana -->
                <div class="tarjeta tarjeta-meta">
                    <div class="tarjeta-encabezado">
                        <h2>Meta de la semana</h2>
                        <span class="etiqueta-bono"><i class="fa-solid fa-gift"></i> Bono $50.000</span>
                    </div>
                    <p class="meta-texto">Completa <b>10 servicios</b> esta semana y gana un bono extra.</p>
                    <div class="meta-numeros">
                        <strong>7</strong>
                        <span>de 10 servicios</span>
                    </div>
                    <div class="barra-meta">
                        <div class="barra-meta-relleno" style="width: 70%;"></div>
                    </div>
                    <p class="meta-falta"><i class="fa-solid fa-bolt"></i> ¡Te faltan solo 3 servicios!</p>
                    <hr>
                    <div class="ganancia-semana">
                        <div>
                            <span>Ganado esta semana</span>
                            <strong>$485.000</strong>
                        </div>
                        <!-- LINK: pagina de ganancias -->
                        <a href="#" class="boton-pequeno" data-pronto>Ver ganancias <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
                <!-- Fin meta de la semana -->
            </section>
            <!-- Fin fila principal -->
            <!-- Inicio tarjetas de numeros -->
            <section class="tarjetas-numeros">
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-agua"><i class="fa-solid fa-sack-dollar"></i></span>
                    <div>
                        <span>Ganancias de hoy</span>
                        <strong>$95.000</strong>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-azul"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                    <div>
                        <span>Servicios de hoy</span>
                        <strong>2</strong>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-amarillo"><i class="fa-solid fa-star"></i></span>
                    <div>
                        <span>Tu calificación</span>
                        <strong>4.9</strong>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-morado"><i class="fa-solid fa-thumbs-up"></i></span>
                    <div>
                        <span>Servicios aceptados</span>
                        <strong>96%</strong>
                    </div>
                </div>
            </section>
            <!-- Fin tarjetas de numeros -->
            <!-- Inicio publicidad -->
            <section class="fila-publicidad">
                <!-- Inicio carrusel de anuncios -->
                <!-- Cambia solo cada 5 segundos. Cada anuncio tiene su boton con link -->
                <div class="carrusel" id="carrusel">
                    <div class="carrusel-pista" id="carruselPista">
                        <!-- Anuncio 1 -->
                        <article class="anuncio anuncio-agua">
                            <div class="anuncio-textos">
                                <span class="anuncio-etiqueta">Nuevo</span>
                                <h3>Capacítate gratis y gana más</h3>
                                <p>Curso de seguridad eléctrica certificado. Los técnicos certificados reciben 30% más solicitudes.</p>
                                <!-- LINK: pagina del curso -->
                                <a href="#" class="boton-anuncio" data-pronto>Inscribirme <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <i class="fa-solid fa-graduation-cap anuncio-dibujo"></i>
                        </article>
                        <!-- Anuncio 2 -->
                        <article class="anuncio anuncio-azul">
                            <div class="anuncio-textos">
                                <span class="anuncio-etiqueta">Aliados</span>
                                <h3>20% de descuento en herramientas</h3>
                                <p>Por ser técnico Quick Fix tienes descuento en ferreterías aliadas de toda Bogotá.</p>
                                <!-- LINK: pagina de beneficios -->
                                <a href="#" class="boton-anuncio" data-pronto>Ver beneficios <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <i class="fa-solid fa-toolbox anuncio-dibujo"></i>
                        </article>
                        <!-- Anuncio 3 -->
                        <article class="anuncio anuncio-oscuro">
                            <div class="anuncio-textos">
                                <span class="anuncio-etiqueta">Referidos</span>
                                <h3>Invita a un técnico y gana $40.000</h3>
                                <p>Cuando tu amigo complete sus primeros 5 servicios, los dos reciben el bono.</p>
                                <!-- LINK: pagina de referidos -->
                                <a href="#" class="boton-anuncio" data-pronto>Invitar ahora <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <i class="fa-solid fa-user-plus anuncio-dibujo"></i>
                        </article>
                    </div>
                    <!-- Flechas y puntitos -->
                    <button class="flecha-carrusel flecha-izquierda" id="flechaIzquierda" aria-label="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
                    <button class="flecha-carrusel flecha-derecha" id="flechaDerecha" aria-label="Siguiente"><i class="fa-solid fa-chevron-right"></i></button>
                    <div class="puntos-carrusel" id="puntosCarrusel"></div>
                </div>
                <!-- Fin carrusel de anuncios -->
                <!-- Inicio zonas de alta demanda -->
                <div class="tarjeta tarjeta-zonas">
                    <div class="tarjeta-encabezado">
                        <h2><i class="fa-solid fa-fire texto-naranja"></i> Zonas con más demanda</h2>
                    </div>
                    <p class="texto-gris">Muévete a estas zonas para recibir más solicitudes ahora.</p>
                    <ul class="lista-zonas">
                        <li><span>Chapinero</span><span class="nivel nivel-alto">Muy alta</span></li>
                        <li><span>Usaquén</span><span class="nivel nivel-alto">Muy alta</span></li>
                        <li><span>Suba</span><span class="nivel nivel-medio">Alta</span></li>
                        <li><span>Teusaquillo</span><span class="nivel nivel-bajo">Media</span></li>
                    </ul>
                    <!-- LINK: pagina del mapa de demanda -->
                    <a href="<?= url('tecnico.mapa') ?>" class="boton-pequeno boton-ancho"><i class="fa-regular fa-map"></i> Ver mapa de demanda</a>
                </div>
                <!-- Fin zonas de alta demanda -->
            </section>
            <!-- Fin publicidad -->
            <!-- Inicio fila de abajo -->
            <section class="fila-baja">
                <!-- Inicio proximos servicios -->
                <div class="tarjeta">
                    <div class="tarjeta-encabezado">
                        <h2>Próximos servicios</h2>
                        <!-- LINK: pagina de la agenda -->
                        <a href="#" class="enlace-ver" data-pronto>Ver agenda <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="lista-servicios">
                        <!-- Inicio de servicios reales del tecnico (vienen de servicios_contratados) -->
                        <?php if (empty($proximos)): ?>
                        <div class="fila-servicio">
                            <div class="servicio-datos">
                                <strong>No tienes servicios programados</strong>
                                <span>Cuando un cliente te elija aparecerá aquí. Conéctate para ver solicitudes cerca de ti.</span>
                            </div>
                            <a href="<?= url('tecnico.mapa') ?>" class="boton-detalle">Ver mapa</a>
                        </div>
                        <?php endif; ?>
                        <?php foreach ($proximos as $servicio): ?>
                        <?php
                        $hora = DateTime::createFromFormat('H:i:s', (string) $servicio['hora_preferida_inicio']) ?: new DateTime();
                        $fecha = (string) $servicio['fecha_preferida'];
                        $etiqueta = $fecha === date('Y-m-d') ? '' : ($fecha === date('Y-m-d', strtotime('+1 day')) ? 'Mañana' : date('d/m', strtotime($fecha)));
                        $cliente = explode(' ', trim($servicio['nombres']))[0] . ' ' . explode(' ', trim($servicio['apellidos']))[0];
                        $detalle = url('tecnico.servicio') . '&' . http_build_query([
                            'problema' => $servicio['titulo'],
                            'cliente' => $cliente,
                            'direccion' => $servicio['direccion'],
                            'precio' => (int) $servicio['precio_acordado'],
                            'codigo' => '#QF-' . str_pad((string) $servicio['id_solicitud'], 4, '0', STR_PAD_LEFT),
                        ]);
                        ?>
                        <div class="fila-servicio">
                            <span class="hora-servicio"><strong><?= escapar($hora->format('g:i')) ?></strong><small><?= $hora->format('A') === 'AM' ? 'a. m.' : 'p. m.' ?></small></span>
                            <div class="servicio-datos">
                                <strong><?= escapar($servicio['titulo']) ?><?php if ($etiqueta !== ''): ?> <span class="etiqueta-manana"><?= escapar($etiqueta) ?></span><?php endif; ?></strong>
                                <span><i class="fa-regular fa-user"></i> <?= escapar($cliente) ?> · <i class="fa-solid fa-location-dot"></i> <?= escapar($servicio['direccion']) ?></span>
                            </div>
                            <span class="precio-servicio">$<?= number_format((float) $servicio['precio_acordado'], 0, ',', '.') ?></span>
                            <a href="<?= escapar($detalle) ?>" class="boton-detalle">Ver detalle</a>
                        </div>
                        <?php endforeach; ?>
                        <!-- Fin de servicios reales del tecnico -->
                    </div>
                </div>
                <!-- Fin proximos servicios -->
                <!-- Inicio accesos rapidos -->
                <!-- LINK: cada acceso tiene su href="#" -->
                <div class="tarjeta">
                    <div class="tarjeta-encabezado">
                        <h2>Accesos rápidos</h2>
                    </div>
                    <div class="accesos">
                        <a href="#" class="acceso" data-pronto>
                            <i class="fa-regular fa-folder-open"></i>
                            <span>Mis documentos</span>
                        </a>
                        <a href="#" class="acceso" data-pronto>
                            <i class="fa-regular fa-calendar"></i>
                            <span>Disponibilidad</span>
                        </a>
                        <a href="#" class="acceso" data-pronto>
                            <i class="fa-solid fa-building-columns"></i>
                            <span>Cuenta de pago</span>
                        </a>
                        <a href="#" class="acceso" data-pronto>
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Seguridad</span>
                        </a>
                    </div>
                </div>
                <!-- Fin accesos rapidos -->
            </section>
            <!-- Fin fila de abajo -->
            <!-- Inicio banner de abajo -->
            <section class="banner-final">
                <div class="banner-icono"><i class="fa-solid fa-medal"></i></div>
                <div class="banner-textos">
                    <strong>Conviértete en Técnico Destacado</strong>
                    <span>Mantén tu calificación sobre 4.8 este mes y aparece primero en las búsquedas de los clientes.</span>
                </div>
                <!-- LINK: pagina de tecnico destacado -->
                <a href="#" class="boton-banner" data-pronto>Saber más</a>
            </section>
            <!-- Fin banner de abajo -->
        </main>
        <!-- Fin lado derecho -->
        <!-- Fondo oscuro para el menu en celular -->
        <div class="fondo-oscuro" id="fondoOscuro"></div>
    </div>
    <!-- Aviso pequeño que aparece abajo -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script src="<?= recurso('scripts/panel-tecnico.js') ?>"></script>
</body>
</html>
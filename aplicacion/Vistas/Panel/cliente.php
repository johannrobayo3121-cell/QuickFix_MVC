<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quick Fix | Inicio</title>
  <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= recurso('estilos/panel-cliente.css') ?>">
</head>
<body>
    <div class="contenedor-general">
        <!-- Inicio menu-->
        <aside class="menu-lateral" id="menuLateral">
            <!-- Logo -->
            <div class="logo">
                <img src="<?= recurso('imagenes/logo.png') ?>" alt="">
            </div>
            <!-- Logo fin -->
            <!-- Menu lateral-->
            <nav class="menu-opciones">
                <a href="<?= url('panel') ?>" class="menu-enlace activo">
                    <i class="fa-solid fa-house"></i>
                    <span>Inicio</span>
                </a>
                <a href="<?= url('cliente.calendario') ?>" class="menu-enlace">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>Mis solicitudes</span>
                </a>
                <a href="<?= url('cliente.historial') ?>" class="menu-enlace">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Mis técnicos</span>
                </a>
                <a href="<?= url('cliente.pagos') ?>" class="menu-enlace">
                    <i class="fa-regular fa-credit-card"></i>
                    <span>Mis pagos</span>
                </a>
                <a href="#" class="menu-enlace">
                    <i class="fa-regular fa-comment-dots"></i>
                    <span>Mensajes</span>
                    <span class="contador">3</span>
                </a>
            </nav>
            <!-- fin menu  -->
            <!-- tarjeta de ayuda abajo a la izquierda -->
            <div class="tarjeta-ayuda">
                <div class="tarjeta-ayuda-encabezado">
                    <div class="tarjeta-ayuda-icono">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <p class="tarjeta-ayuda-titulo">¿Necesitas ayuda?</p>
                        <p class="tarjeta-ayuda-texto">Nuestro soporte está disponible 24/7</p>
                    </div>
                </div>
                <button class="boton-soporte" id="botonSoporte">Contactar soporte</button>
            </div>
            <!-- fin de tarjeta -->
        </aside>
        <!-- Fin de menu lateral izquiedo-->
        <!-- Inicio lado derecho-->
        <main class="contenido-principal">
            <!-- Barra superior-->
            <header class="barra-superior">
                <!-- Botón que solo se ve en celular -->
                <button class="boton-hamburguesa" id="botonHamburguesa" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <!-- inicio buscador-->
                <div class="buscador">
                    <input type="text" id="campoBuscar" placeholder="Busca servicios, técnicos...">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <!-- fin buscador -->
                <!-- INICIO: ZONA DERECHA (campana + usuario) -->
                <div class="zona-usuario">
                    <!-- Campana de notificaciones -->
                    <a href="<?= url('cliente.configuraciones') ?>#panelNotificaciones" class="boton-campana" aria-label="Notificaciones">
                        <i class="fa-regular fa-bell"></i>
                        <span class="punto-notificacion"></span>
                    </a>
                    <!-- perfil usuario -->
                    <div class="perfil" id="perfil">
                        <button class="perfil-boton" id="perfilBoton">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Foto del cliente" class="perfil-foto">
                            <div class="perfil-datos">
                                <span class="perfil-nombre"><?= escapar($nombre) ?></span>
                                <span class="perfil-rol">Cliente</span>
                            </div>
                            <i class="fa-solid fa-chevron-down perfil-flecha"></i>
                        </button>
                        <!-- Menú deplegable dentro del perfil -->
                        <div class="menu-desplegable" id="menuDesplegable">
                            <a href="<?= url('cliente.configuraciones') ?>#panelCuenta"><i class="fa-regular fa-user"></i> Mi cuenta</a>
                            <a href="<?= url('cliente.calendario') ?>"><i class="fa-regular fa-calendar-check"></i> Mis solicitudes</a>
                            <a href="<?= url('cliente.pagos') ?>"><i class="fa-regular fa-credit-card"></i> Mis pagos</a>
                            <hr>
                            <a href="<?= url('cliente.configuraciones') ?>#panelConfiguraciones"><i class="fa-solid fa-gear"></i> Configuraciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelNotificaciones"><i class="fa-regular fa-bell"></i> Notificaciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelAyuda"><i class="fa-regular fa-circle-question"></i> Centro de ayuda</a>
                            <hr>
                            <form method="post" action="<?= url('acceso.salir') ?>"><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"><button type="submit" class="cerrar-sesion"><i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión</button></form>
                        </div>
                    </div>
                    <!-- Fin perfil usuario -->
                </div>
            </header>
            <!-- fin de barra superior-->
            <!-- Inicio: span  (saludo + ubicación) -->
            <section class="banner-principal">
                <!-- Inicio de texto de span  -->
                <div class="banner-texto">
                    <p class="saludo">¡Hola, <?= escapar(explode(" ", $nombres)[0]) ?>! </p>
                    <h1 class="banner-titulo">
                        Encuentra el técnico <span class="texto-neon">ideal</span> en minutos
                    </h1>
                    <p class="banner-descripcion">
                        Describe tu problema, te conectamos con el experto más cercano y listo.
                    </p>
                    <!-- inicio de caja de ubicacio -->
                    <div class="caja-ubicacion">
                        <i class="fa-solid fa-location-dot ubicacion-pin"></i>
                        <div class="ubicacion-datos">
                            <span class="ubicacion-etiqueta">Tu ubicación actual</span>
                            <span class="ubicacion-direccion" id="textoUbicacion"><?= escapar($direccion) ?></span>
                        </div>
                        <button class="boton-ubicar" id="botonUbicar" aria-label="Usar mi ubicación">
                            <i class="fa-solid fa-crosshairs"></i>
                        </button>
                    </div>
                    <!-- fin de caja de ubicacion  -->
                </div>
                <!-- fin de texto span -->
                <!-- Inicio imagen de tecnico -->
                <div class="banner-imagen">
                    <img src="<?= recurso('imagenes/imagen2.png') ?>" class="imagen-tecnico" alt="Técnico trabajando" onerror="this.style.display='none'">
                    <!-- INICIO: TARJETA DE TÉCNICOS VERIFICADOS -->
                    <div class="tarjeta-verificados">
                        <div class="fotos-tecnicos">
                            <img src="https://i.pravatar.cc/80?img=33" alt="Técnico">
                            <img src="https://i.pravatar.cc/80?img=51" alt="Técnico">
                            <img src="https://i.pravatar.cc/80?img=59" alt="Técnico">
                        </div>
                        <div class="verificados-texto">
                            <span>Técnicos verificados</span>
                            <span class="verificados-numero">+1200</span>
                        </div>
                        <i class="fa-solid fa-shield-halved escudo"></i>
                    </div>
                    <!-- FIN: TARJETA DE TÉCNICOS VERIFICADOS -->
                </div>
                <!-- FIN: IMAGEN DEL BANNER -->
            </section>
            <!-- FIN: BANNER PRINCIPAL-->
            <!-- INICIO: SECCIÓN DE CATEGORÍAS-->
            <section class="seccion-categorias">
                <div class="categorias-encabezado">
                    <div>
                        <h2>¿Qué necesitas solucionar hoy?</h2>
                        <p class="categorias-ayuda"><i class="fa-solid fa-layer-group"></i> Puedes elegir una o varias problemáticas a la vez</p>
                    </div>
                    <button class="boton-ver-todas">
                        Ver todas las categorías <i class="fa-solid fa-grip"></i>
                    </button>
                </div>
                <!-- Inicio tarjetas de selecion de servicio -->
                <div class="cuadricula-categorias" id="cuadriculaCategorias">
                    <!-- Tarjeta 1: Plomería -->
                    <article class="tarjeta-categoria" data-nombre="plomería" data-categoria="Plomería" data-icono="fa-faucet-drip" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-azul">
                            <i class="fa-solid fa-faucet-drip"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Plomería</h3>
                            <p>Fugas, tuberías, destapes y más</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 2: Cerrajería -->
                    <article class="tarjeta-categoria" data-nombre="cerrajería" data-categoria="Cerrajería" data-icono="fa-lock" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-verde">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Cerrajería</h3>
                            <p>Apertura, cerraduras, llaves y más</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 3: Electricidad -->
                    <article class="tarjeta-categoria" data-nombre="electricidad" data-categoria="Electricidad" data-icono="fa-bolt" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-amarillo">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Electricidad</h3>
                            <p>Instalaciones, reparaciones y más</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 4: Infraestructura -->
                    <article class="tarjeta-categoria" data-nombre="infraestructura" data-categoria="Infraestructura" data-icono="fa-trowel-bricks" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-naranja">
                            <i class="fa-solid fa-trowel-bricks"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Infraestructura</h3>
                            <p>Albañilería, reparaciones y remodelaciones</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 5: Electrodomésticos -->
                    <article class="tarjeta-categoria" data-nombre="electrodomésticos" data-categoria="Electrodomésticos" data-icono="fa-jug-detergent" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-rosa">
                            <i class="fa-solid fa-jug-detergent"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Electrodomésticos</h3>
                            <p>Reparación de neveras, lavadoras y más</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 6: Tecnología -->
                    <article class="tarjeta-categoria" data-nombre="tecnología" data-categoria="Tecnología" data-icono="fa-laptop" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-indigo">
                            <i class="fa-solid fa-laptop"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Tecnología</h3>
                            <p>Computadores, redes, impresoras y más</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 7: Carpintería -->
                    <article class="tarjeta-categoria" data-nombre="carpintería" data-categoria="Carpintería" data-icono="fa-hammer" role="button" tabindex="0" aria-pressed="false">
                        <div class="categoria-icono color-cafe">
                            <i class="fa-solid fa-hammer"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Carpintería</h3>
                            <p>Muebles, puertas, instalaciones y más</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                    <!-- Tarjeta 8: Servicio largo -->
                    <article class="tarjeta-categoria" data-nombre="servicio largo" data-categoria="Servicio largo" data-icono="fa-paint-roller" role="button" tabindex="0" aria-pressed="false">
                        <span class="etiqueta-nuevo">Nuevo</span>
                        <div class="categoria-icono color-morado">
                            <i class="fa-solid fa-paint-roller"></i>
                        </div>
                        <div class="categoria-info">
                            <h3>Servicio largo</h3>
                            <p>Proyectos que toman varios días</p>
                        </div>
                        <span class="categoria-flecha"><i class="fa-solid fa-plus icono-agregar"></i><i class="fa-solid fa-check icono-elegida"></i></span>
                    </article>
                </div>
                <!-- fin de tarjetas de inicio -->
                <!-- Mensaje cuando el buscador no encuentra nada -->
                <p class="mensaje-sin-resultados" id="sinResultados">No encontramos servicios con ese nombre </p>
                <!-- Inicio de barra de problematicas elegidas -->
                <!-- Aparece abajo cuando el cliente elige una o mas problematicas -->
                <div class="barra-eleccion" id="barraEleccion" aria-live="polite">
                    <div class="eleccion-conteo">
                        <span class="eleccion-numero" id="eleccionNumero">0</span>
                        <span class="eleccion-texto" id="eleccionTexto">problemáticas elegidas</span>
                    </div>
                    <div class="eleccion-chips" id="eleccionChips"></div>
                    <button type="button" class="eleccion-limpiar" id="botonLimpiar">Limpiar</button>
                    <button type="button" class="eleccion-continuar" id="botonContinuarEleccion" data-enlace="<?= url('cliente.seleccion') ?>">
                        Continuar <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
                <!-- Fin de barra de problematicas elegidas -->
            </section>
            <!-- Fin de categorias-->
            <!-- Inicio explicacion-->
            <section class="banner-pasos">
                <div class="pasos-texto">
                    <h2>Así de fácil es con Quick Fix</h2>
                    <p>Solucionamos tu problema en 3 simples pasos</p>
                    <button class="boton-como-funciona">
                        Ver cómo funciona
                        <span class="icono-play"><i class="fa-solid fa-play"></i></span>
                    </button>
                </div>
                <div class="pasos-lista">
                    <div class="paso">
                        <div class="paso-circulo"><i class="fa-regular fa-file-lines"></i></div>
                        <span class="paso-numero">1</span>
                        <p>Cuéntanos tu problema</p>
                    </div>
                    <div class="paso-linea"></div>
                    <div class="paso">
                        <div class="paso-circulo"><i class="fa-solid fa-user-gear"></i></div>
                        <span class="paso-numero">2</span>
                        <p>Te conectamos con el mejor técnico</p>
                    </div>
                    <div class="paso-linea"></div>
                    <div class="paso">
                        <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                        <span class="paso-numero">3</span>
                        <p>Solucionamos y calificas el servicio</p>
                    </div>
                </div>
                <!-- Fin de explicacion -->
            </section>
        </main>
        <!-- Fin de contenido principal-->
        <div class="fondo-oscuro" id="fondoOscuro"></div>
    </div>
  <!-- Fin de contenido principal -->
    <script src="<?= recurso('scripts/cliente/pedido.js') ?>"></script>
    <script src="<?= recurso('scripts/panel-cliente.js') ?>"></script>
</body>
</html>
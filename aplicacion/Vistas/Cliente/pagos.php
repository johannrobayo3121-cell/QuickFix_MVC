<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Mis gastos</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/pagos.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <div class="contenedor-general">
        <!-- Inicio menu lateral -->
        <!-- Es el mismo menu de la pagina de inicio -->
        <aside class="menu-lateral" id="menuLateral">
            <!-- Logo -->
            <div class="logo">
                <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Quick Fix">
            </div>
            <!-- Opciones del menu -->
            <nav class="menu-opciones">
                <a href="<?= url('panel') ?>" class="menu-enlace">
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
                <a href="<?= url('cliente.pagos') ?>" class="menu-enlace activo">
                    <i class="fa-regular fa-credit-card"></i>
                    <span>Mis pagos</span>
                </a>
                <a href="#" class="menu-enlace">
                    <i class="fa-regular fa-comment-dots"></i>
                    <span>Mensajes</span>
                    <span class="contador">3</span>
                </a>
            </nav>
            <!-- Tarjeta de ayuda abajo -->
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
                <!-- Titulo -->
                <div class="titulo-pagina">
                    <h1>Mis <span class="texto-azul">gastos</span></h1>
                    <p>Controla lo que has invertido en soluciones para tu hogar</p>
                </div>
                <div class="zona-usuario">
                    <!-- Campana -->
                    <button class="boton-campana" aria-label="Notificaciones">
                        <i class="fa-regular fa-bell"></i>
                        <span class="punto-notificacion"></span>
                    </button>
                    <!-- Perfil con menu desplegable -->
                    <div class="perfil" id="perfil">
                        <button class="perfil-boton" id="perfilBoton">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Foto de perfil" class="perfil-foto">
                            <div class="perfil-datos">
                                <span class="perfil-nombre"><?= escapar($nombreCorto) ?></span>
                                <span class="perfil-rol">Cliente</span>
                            </div>
                            <i class="fa-solid fa-chevron-down perfil-flecha"></i>
                        </button>
                        <div class="menu-desplegable">
                            <a href="<?= url('cliente.configuraciones') ?>#panelCuenta"><i class="fa-regular fa-user"></i> Mi cuenta</a>
                            <a href="<?= url('cliente.calendario') ?>"><i class="fa-regular fa-calendar-check"></i> Mis solicitudes</a>
                            <a href="<?= url('cliente.pagos') ?>"><i class="fa-regular fa-credit-card"></i> Mis pagos</a>
                            <hr>
                            <a href="<?= url('cliente.configuraciones') ?>#panelConfiguraciones"><i class="fa-solid fa-gear"></i> Configuraciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelNotificaciones"><i class="fa-regular fa-bell"></i> Notificaciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelAyuda"><i class="fa-regular fa-circle-question"></i> Centro de ayuda</a>
                            <hr>
                            <a href="#" class="cerrar-sesion" data-salir><i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión</a>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Fin barra superior -->
            <!-- Inicio selector de periodo -->
            <!-- data-periodo: semana, mes o año. El JS recalcula todo al cambiar -->
            <div class="fila-periodo">
                <div class="selector-periodo">
                    <button class="periodo" data-periodo="semana">Esta semana</button>
                    <button class="periodo activo" data-periodo="mes">Este mes</button>
                    <button class="periodo" data-periodo="anio">Este año</button>
                </div>
                <button class="boton-descargar" id="botonDescargar">
                    <i class="fa-solid fa-file-arrow-down"></i> Descargar resumen
                </button>
            </div>
            <!-- Fin selector de periodo -->
            <!-- Inicio tarjetas de resumen -->
            <section class="tarjetas-resumen">
                <!-- Total gastado: la tarjeta grande -->
                <div class="tarjeta-total">
                    <div>
                        <span class="total-etiqueta">Total gastado</span>
                        <strong class="total-valor" id="totalGastado">$0</strong>
                        <span class="total-comparacion" id="comparacion">--</span>
                    </div>
                    <span class="icono-billetera"><i class="fa-solid fa-wallet"></i></span>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-azul"><i class="fa-regular fa-clipboard"></i></span>
                    <div>
                        <span>Total de servicios</span>
                        <strong id="totalServicios">0</strong>
                        <small>Completados</small>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-verde"><i class="fa-solid fa-chart-line"></i></span>
                    <div>
                        <span>Promedio por servicio</span>
                        <strong id="promedio">$0</strong>
                        <small id="masCaro">--</small>
                    </div>
                </div>
            </section>
            <!-- Fin tarjetas de resumen -->
            <!-- Inicio graficas -->
            <section class="fila-graficas">
                <!-- Inicio grafica de barras -->
                <!-- El JS crea una barra por dia, semana o mes segun el periodo -->
                <div class="tarjeta">
                    <div class="tarjeta-encabezado">
                        <h2 id="tituloBarras">Gastos por día</h2>
                        <span class="texto-gris" id="rangoFechas">--</span>
                    </div>
                    <div class="grafica-barras">
                        <!-- Lineas de fondo con los valores -->
                        <div class="eje-valores" id="ejeValores"></div>
                        <div class="zona-barras" id="zonaBarras"></div>
                    </div>
                </div>
                <!-- Fin grafica de barras -->
                <!-- Inicio grafica de dona -->
                <!-- La dona se pinta con conic-gradient. La lista es la leyenda -->
                <div class="tarjeta">
                    <div class="tarjeta-encabezado">
                        <h2>Gastos por categoría</h2>
                    </div>
                    <div class="contenido-dona">
                        <div class="dona" id="dona" role="img" aria-label="Gastos por categoría">
                            <div class="centro-dona">
                                <span>Total</span>
                                <strong id="totalDona">$0</strong>
                            </div>
                        </div>
                        <ul class="leyenda-dona" id="leyendaDona"></ul>
                    </div>
                </div>
                <!-- Fin grafica de dona -->
            </section>
            <!-- Fin graficas -->
            <!-- Inicio lista de servicios -->
            <!-- Cada fila se puede abrir para ver el detalle del cobro -->
            <section class="tarjeta">
                <div class="tarjeta-encabezado">
                    <h2 id="tituloLista">Servicios de este mes</h2>
                    <a href="<?= url('cliente.calendario') ?>" class="enlace-historial"><i class="fa-regular fa-clock"></i> Ver historial completo</a>
                </div>
                <div class="lista-servicios" id="listaServicios"></div>
            </section>
            <!-- Fin lista de servicios -->
            <!-- Inicio mensaje de abajo -->
            <!-- Cambia segun si gastaste mas o menos que el periodo anterior -->
            <section class="banner-mensaje" id="bannerMensaje">
                <span class="banner-icono"><i class="fa-solid fa-shield-halved" id="bannerIcono"></i></span>
                <div>
                    <strong id="bannerTitulo">--</strong>
                    <span id="bannerTexto">--</span>
                </div>
            </section>
            <!-- Fin mensaje de abajo -->
        </main>
        <!-- Fin lado derecho -->
        <!-- Fondo oscuro para el menu en celular -->
        <div class="fondo-oscuro" id="fondoOscuro"></div>
    </div>
    <!-- Cuadrito que aparece al pasar el mouse por una barra -->
    <div class="globo-dato" id="globoDato" role="tooltip"></div>
    <!-- Aviso pequeño que aparece abajo -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script>window.QF_MOSTRAR_EJEMPLOS = <?= !empty($mostrarEjemplos) ? 'true' : 'false' ?>;</script>
    <script>window.QF_GASTOS = <?= json_encode($gastosReales, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
    <script src="<?= recurso('scripts/cliente/pagos.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
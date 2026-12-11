<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Mis técnicos</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/historial.css') ?>">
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
                <a href="<?= url('cliente.historial') ?>" class="menu-enlace activo">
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
                <!-- Buscador: filtra por nombre del tecnico o por problema -->
                <div class="buscador">
                    <input type="text" id="campoBuscar" placeholder="Busca un técnico o un problema...">
                    <i class="fa-solid fa-magnifying-glass"></i>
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
            <!-- Inicio titulo -->
            <div class="titulo-pagina">
                <div>
                    <h1>Mis <span class="texto-azul">técnicos</span></h1>
                    <p>Los técnicos que han ido a tu casa y lo que solucionaron</p>
                </div>
                <div class="contador-total">
                    <i class="fa-solid fa-user-check"></i>
                    <span><strong id="totalTecnicos">0</strong> servicios realizados</span>
                </div>
            </div>
            <!-- Fin titulo -->
            <!-- Inicio filtros por categoria -->
            <!-- El JS crea un boton por cada categoria -->
            <nav class="filtros" id="filtros"></nav>
            <!-- Fin filtros por categoria -->
            <!-- Inicio secciones por categoria -->
            <!-- El JS pone aqui una seccion por categoria con sus tarjetas -->
            <div id="secciones"></div>
            <p class="sin-resultados" id="sinResultados" hidden>No encontramos técnicos con esa búsqueda</p>
            <!-- Fin secciones por categoria -->
        </main>
        <!-- Fin lado derecho -->
        <!-- Fondo oscuro para el menu en celular -->
        <div class="fondo-oscuro" id="fondoOscuro"></div>
    </div>
    <!-- Aviso pequeño que aparece abajo -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script>window.QF_MOSTRAR_EJEMPLOS = <?= !empty($mostrarEjemplos) ? 'true' : 'false' ?>;</script>
    <script>window.QF_HISTORIAL = <?= json_encode($historialReal, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
    <script src="<?= recurso('scripts/cliente/historial.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Mis solicitudes</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/calendario.css') ?>">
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
                <a href="<?= url('cliente.calendario') ?>" class="menu-enlace activo">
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
                <!-- Buscador: filtra las solicitudes por texto -->
                <div class="buscador">
                    <input type="text" id="campoBuscar" placeholder="Busca por servicio, técnico o dirección...">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div class="zona-usuario">
                    <!-- Campana -->
                    <button class="boton-campana" aria-label="Notificaciones">
                        <a href="<?= url('cliente.configuraciones') ?>"><i class="fa-regular fa-bell"></i></a>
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
                            <a href="<?= url('cliente.calendario') ?>" class="activo"><i class="fa-regular fa-calendar-check"></i> Mis solicitudes</a>
                            <a href="<?= url('cliente.pagos') ?>"><i class="fa-regular fa-credit-card"></i> Mis pagos</a>
                            <hr>
                            <a href="<?= url('cliente.configuraciones') ?>#panelConfiguraciones"><i class="fa-solid fa-gear"></i> Configuraciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelAyuda"><i class="fa-regular fa-circle-question"></i> Centro de ayuda</a>
                            <hr>
                            <a href="#" class="cerrar-sesion" data-salir><i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión</a>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Fin barra superior -->
            <!-- Inicio tarjetas de resumen -->
            <!-- El JS llena los numeros con las solicitudes del mes -->
            <section class="tarjetas-resumen">
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-azul"><i class="fa-regular fa-calendar-check"></i></span>
                    <div>
                        <strong id="totalServicios">0</strong>
                        <span>Servicios este mes</span>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-verde"><i class="fa-solid fa-sack-dollar"></i></span>
                    <div>
                        <strong id="totalGastado">$0</strong>
                        <span>Gastado este mes</span>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-amarillo"><i class="fa-solid fa-star"></i></span>
                    <div>
                        <strong id="promedioCalificacion">0</strong>
                        <span>Calificación que diste</span>
                    </div>
                </div>
                <div class="tarjeta-numero">
                    <span class="numero-icono icono-morado"><i class="fa-solid fa-user-gear"></i></span>
                    <div>
                        <strong id="totalTecnicos">0</strong>
                        <span>Técnicos que te atendieron</span>
                    </div>
                </div>
            </section>
            <!-- Fin tarjetas de resumen -->
            <!-- Inicio fila principal -->
            <!-- Izquierda el calendario y derecha las solicitudes del dia -->
            <section class="fila-principal">
                <!-- Inicio calendario -->
                <div class="tarjeta calendario">
                    <!-- Encabezado: mes, flechas y vista -->
                    <div class="calendario-encabezado">
                        <h2 id="tituloMes">Mes</h2>
                        <div class="navegacion-mes">
                            <button class="boton-cuadrado" id="mesAnterior" aria-label="Mes anterior"><i class="fa-solid fa-chevron-left"></i></button>
                            <button class="boton-hoy" id="botonHoy">Hoy</button>
                            <button class="boton-cuadrado" id="mesSiguiente" aria-label="Mes siguiente"><i class="fa-solid fa-chevron-right"></i></button>
                        </div>
                        <!-- Cambiar entre ver el mes o la lista -->
                        <div class="selector-vista">
                            <button class="vista activa" data-vista="mes">Mes</button>
                            <button class="vista" data-vista="lista">Lista</button>
                        </div>
                    </div>
                    <!-- Vista mes: el JS dibuja los dias aqui -->
                    <div class="vista-mes" id="vistaMes">
                        <div class="dias-semana">
                            <span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span>
                        </div>
                        <div class="cuadricula-dias" id="cuadriculaDias"></div>
                    </div>
                    <!-- Vista lista: el JS pone las solicitudes del mes aqui -->
                    <div class="vista-lista" id="vistaLista" hidden></div>
                    <!-- Colores de cada estado -->
                    <div class="leyenda">
                        <span><i class="punto completado"></i> Completado</span>
                        <span><i class="punto programado"></i> Programado</span>
                        <span><i class="punto en-curso"></i> En curso</span>
                        <span><i class="punto cancelado"></i> Cancelado</span>
                    </div>
                </div>
                <!-- Fin calendario -->
                <!-- Inicio panel del dia -->
                <!-- Se llena con las solicitudes del dia que toques en el calendario -->
                <aside class="tarjeta panel-dia">
                    <div class="panel-dia-encabezado">
                        <div>
                            <h2 id="tituloDia">Día</h2>
                            <span id="cantidadDia">0 solicitudes</span>
                        </div>
                        <div class="total-dia">
                            <span>Total del día</span>
                            <strong id="totalDia">$0</strong>
                        </div>
                    </div>
                    <div class="lista-dia" id="listaDia"></div>
                </aside>
                <!-- Fin panel del dia -->
            </section>
            <!-- Fin fila principal -->
            <!-- Inicio fila de abajo -->
            <section class="fila-abajo">
                <!-- Resumen del mes -->
                <div class="tarjeta">
                    <div class="titulo-tarjeta">
                        <i class="fa-solid fa-chart-simple"></i>
                        <div>
                            <h3>Resumen del mes</h3>
                            <span id="nombreMesResumen">--</span>
                        </div>
                    </div>
                    <div class="resumen-numeros">
                        <div><strong id="resumenCompletados">0</strong><span>Completados</span></div>
                        <div><strong id="resumenCancelados">0</strong><span>Cancelados</span></div>
                        <div><strong id="resumenMasPedido">--</strong><span>Más pedido</span></div>
                    </div>
                </div>
                <!-- Proximos servicios -->
                <div class="tarjeta">
                    <div class="titulo-tarjeta">
                        <i class="fa-regular fa-calendar"></i>
                        <div>
                            <h3>Próximos servicios</h3>
                            <span>Los que ya tienes programados</span>
                        </div>
                    </div>
                    <ul class="lista-proximos" id="listaProximos"></ul>
                </div>
                <!-- Filtros: prenden o apagan cada estado en el calendario -->
                <div class="tarjeta">
                    <div class="titulo-tarjeta">
                        <i class="fa-solid fa-filter"></i>
                        <div>
                            <h3>Mostrar en el calendario</h3>
                            <span>Elige qué estados quieres ver</span>
                        </div>
                    </div>
                    <div class="filtros">
                        <label class="fila-filtro"><span><i class="punto completado"></i> Completados</span><span class="interruptor"><input type="checkbox" class="filtro" value="completado" checked><span class="deslizador"></span></span></label>
                        <label class="fila-filtro"><span><i class="punto programado"></i> Programados</span><span class="interruptor"><input type="checkbox" class="filtro" value="programado" checked><span class="deslizador"></span></span></label>
                        <label class="fila-filtro"><span><i class="punto cancelado"></i> Cancelados</span><span class="interruptor"><input type="checkbox" class="filtro" value="cancelado" checked><span class="deslizador"></span></span></label>
                    </div>
                </div>
            </section>
            <!-- Fin fila de abajo -->
        </main>
        <!-- Fin lado derecho -->
        <!-- Fondo oscuro para el menu en celular -->
        <div class="fondo-oscuro" id="fondoOscuro"></div>
    </div>
    <!-- Inicio ventana de detalles -->
    <!-- Se abre con "Ver detalles". El JS la llena -->
    <div class="fondo-ventana" id="ventanaDetalles" hidden>
        <div class="ventana">
            <button class="cerrar-ventana" id="cerrarVentana" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
            <div class="ventana-encabezado">
                <span class="ventana-icono" id="detalleIcono"><i class="fa-solid fa-wrench"></i></span>
                <div>
                    <h3 id="detalleProblema">Problema</h3>
                    <span id="detalleCategoria">Categoría</span>
                </div>
                <span class="estado" id="detalleEstado">Estado</span>
            </div>
            <div class="ventana-tecnico">
                <img src="" alt="Foto del técnico" id="detalleFoto">
                <div>
                    <strong id="detalleTecnico">Técnico</strong>
                    <span id="detalleCalificacion">Sin calificar</span>
                </div>
            </div>
            <div class="ventana-datos">
                <div><span>Código</span><strong id="detalleCodigo">--</strong></div>
                <div><span>Fecha</span><strong id="detalleFecha">--</strong></div>
                <div><span>Dirección</span><strong id="detalleDireccion">--</strong></div>
                <div><span>Método de pago</span><strong id="detallePago">--</strong></div>
                <div><span>Total</span><strong id="detallePrecio" class="texto-verde">--</strong></div>
            </div>
            <div class="ventana-botones">
                <button class="boton-borde" id="botonComprobante"><i class="fa-solid fa-file-arrow-down"></i> Comprobante</button>
                <a href="<?= url('panel') ?>" class="boton-principal"><i class="fa-solid fa-rotate-right"></i> Volver a pedir</a>
            </div>
        </div>
    </div>
    <!-- Fin ventana de detalles -->
    <!-- Aviso pequeño que aparece abajo -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script>window.QF_MOSTRAR_EJEMPLOS = <?= !empty($mostrarEjemplos) ? 'true' : 'false' ?>;</script>
    <script>window.QF_SOLICITUDES = <?= json_encode($solicitudesReales, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
    <script src="<?= recurso('scripts/cliente/calendario.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
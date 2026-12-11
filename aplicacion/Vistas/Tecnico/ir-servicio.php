<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | En camino al servicio</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/tecnico-ir-servicio.css') ?>">
</head>
<body>
    <!-- Inicio barra superior -->
    <header class="barra-superior">
        <div class="barra-izquierda">
            <!-- LINK: volver al mapa de servicios -->
            <a href="<?= url('tecnico.mapa') ?>" class="boton-volver" aria-label="Volver"><i class="fa-solid fa-arrow-left"></i></a>
            <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Quick Fix" class="logo">
            <div class="titulo">
                <h1 id="tituloPagina">Vas en camino</h1>
                <p>Servicio <b id="codigoServicio">#QF-0000</b></p>
            </div>
        </div>
        <span class="estado-pastilla" id="estadoPastilla"><span class="punto-vivo"></span> <span id="textoPastilla">En camino</span></span>
    </header>
    <!-- Fin barra superior -->
    <!-- Inicio contenido -->
    <main class="contenido">
        <!-- Inicio mapa dibujado -->
        <!-- No es un mapa real, son calles dibujadas con SVG -->
        <section class="tarjeta-mapa">
            <svg class="mapa" id="mapa" viewBox="0 0 800 500" preserveAspectRatio="xMidYMid slice">
                <!-- Fondo y parque -->
                <rect width="800" height="500" fill="#e8efec"/>
                <rect x="322" y="182" width="216" height="96" rx="12" fill="#c9ecd5"/>
                <circle cx="370" cy="220" r="14" fill="#a7dfba"/>
                <circle cx="420" cy="250" r="18" fill="#a7dfba"/>
                <circle cx="490" cy="215" r="15" fill="#a7dfba"/>
                <!-- Calles secundarias (delgadas) -->
                <g stroke="#ffffff" stroke-width="10" stroke-linecap="round">
                    <line x1="0" y1="230" x2="800" y2="230"/>
                    <line x1="0" y1="360" x2="800" y2="360"/>
                    <line x1="190" y1="0" x2="190" y2="500"/>
                    <line x1="430" y1="0" x2="430" y2="182"/>
                    <line x1="430" y1="278" x2="430" y2="500"/>
                    <line x1="650" y1="0" x2="650" y2="500"/>
                </g>
                <!-- Calles principales (gruesas) -->
                <g stroke="#ffffff" stroke-width="22" stroke-linecap="round">
                    <line x1="0" y1="80" x2="800" y2="80"/>
                    <line x1="0" y1="160" x2="800" y2="160"/>
                    <line x1="0" y1="300" x2="800" y2="300"/>
                    <line x1="0" y1="420" x2="800" y2="420"/>
                    <line x1="80" y1="0" x2="80" y2="500"/>
                    <line x1="300" y1="0" x2="300" y2="500"/>
                    <line x1="560" y1="0" x2="560" y2="500"/>
                    <line x1="720" y1="0" x2="720" y2="500"/>
                </g>
                <!-- Nombres de las calles -->
                <g class="nombre-calle">
                    <text x="200" y="74">Calle 72</text>
                    <text x="200" y="154">Calle 67</text>
                    <text x="570" y="294">Calle 60</text>
                    <text x="200" y="414">Calle 53</text>
                    <text x="306" y="470">Carrera 9</text>
                    <text x="566" y="470">Carrera 7</text>
                    <text x="390" y="236" class="nombre-parque">Parque</text>
                </g>
                <!-- Ruta: la de abajo es el camino completo, la de arriba lo que falta -->
                <path id="rutaFondo" class="ruta-fondo" d="M190 420 L190 300 L300 300 L300 160 L560 160 L560 80 L650 80"/>
                <path id="rutaFalta" class="ruta-falta" d="M190 420 L190 300 L300 300 L300 160 L560 160 L560 80 L650 80"/>
                <!-- Punto de partida -->
                <circle cx="190" cy="420" r="8" fill="#0f766e" stroke="#ffffff" stroke-width="3"/>
                <!-- Casa del cliente -->
                <g transform="translate(650 80)">
                    <circle r="22" class="aro-destino"/>
                    <circle r="20" fill="#071a2b" stroke="#5eead4" stroke-width="3"/>
                    <foreignObject x="-12" y="-12" width="24" height="24">
                        <div class="icono-svg"><i class="fa-solid fa-house"></i></div>
                    </foreignObject>
                </g>
                <!-- Moto del tecnico (el JS la mueve) -->
                <g id="moto" transform="translate(190 420)">
                    <circle r="22" class="aro-moto"/>
                    <circle r="20" fill="#14b8a6" stroke="#ffffff" stroke-width="4"/>
                    <foreignObject x="-12" y="-12" width="24" height="24">
                        <div class="icono-svg"><i class="fa-solid fa-motorcycle"></i></div>
                    </foreignObject>
                </g>
            </svg>
            <!-- Cuadro del tiempo encima del mapa -->
            <div class="cuadro-tiempo">
                <span class="tiempo-icono"><i class="fa-solid fa-route"></i></span>
                <div>
                    <strong><span id="minutosFaltan">--</span> min</strong>
                    <span><span id="kmFaltan">--</span> km · Llegada aprox. <b id="horaLlegada">--</b></span>
                </div>
            </div>
            <!-- Aviso de estado encima del mapa -->
            <div class="aviso-mapa" id="avisoMapa">Sigue la ruta hasta la casa del cliente</div>
        </section>
        <!-- Fin mapa dibujado -->
        <!-- Inicio panel de la derecha -->
        <aside class="panel">
            <!-- Inicio pasos del servicio -->
            <ol class="pasos" id="pasos">
                <li class="paso hecho"><span><i class="fa-solid fa-check"></i></span>Aceptado</li>
                <li class="paso actual"><span><i class="fa-solid fa-motorcycle"></i></span>En camino</li>
                <li class="paso"><span><i class="fa-solid fa-location-dot"></i></span>Llegaste</li>
                <li class="paso"><span><i class="fa-solid fa-screwdriver-wrench"></i></span>Trabajando</li>
            </ol>
            <!-- Fin pasos del servicio -->
            <!-- Inicio tarjeta del cliente -->
            <div class="tarjeta">
                <div class="cliente">
                    <img src="" alt="" id="fotoCliente">
                    <div class="cliente-datos">
                        <strong id="nombreCliente">--</strong>
                        <span><i class="fa-solid fa-star"></i> 4.8 · Cliente verificado</span>
                    </div>
                    <!-- Botones para llamar y escribir -->
                    <button class="boton-redondo" id="botonLlamar" aria-label="Llamar"><i class="fa-solid fa-phone"></i></button>
                    <button class="boton-redondo" id="botonChat" aria-label="Abrir chat"><i class="fa-regular fa-comment-dots"></i><span class="punto-chat" id="puntoChat" hidden></span></button>
                </div>
                <!-- Direccion (ya se ve completa porque el cliente te acepto) -->
                <div class="direccion">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <strong id="direccionCliente">--</strong>
                        <span id="barrioCliente">--</span>
                    </div>
                </div>
                <p class="indicaciones"><i class="fa-regular fa-note-sticky"></i> “Apto 302, timbre 2. El portero ya sabe que vienes.”</p>
            </div>
            <!-- Fin tarjeta del cliente -->
            <!-- Inicio tarjeta del servicio -->
            <div class="tarjeta">
                <div class="servicio">
                    <span class="servicio-icono"><i class="fa-solid fa-bolt"></i></span>
                    <div>
                        <span class="etiqueta">Electricidad</span>
                        <strong id="problemaServicio">--</strong>
                    </div>
                </div>
                <div class="pago">
                    <div><span>Pago acordado</span><strong id="precioServicio">--</strong></div>
                    <div><span>Método</span><strong><i class="fa-solid fa-money-bill-wave"></i> Efectivo</strong></div>
                </div>
                <!-- Solo se ve cuando ya estas trabajando -->
                <div class="tiempo-trabajo" id="tiempoTrabajo" hidden>
                    <i class="fa-regular fa-clock"></i> Tiempo trabajando: <b id="relojTrabajo">00:00</b>
                </div>
            </div>
            <!-- Fin tarjeta del servicio -->
            <!-- Inicio botones de accion -->
            <!-- El boton principal cambia: Ya llegue -> Empezar -> Terminar -->
            <button class="boton-principal" id="botonPrincipal" disabled><i class="fa-solid fa-location-dot"></i> <span id="textoPrincipal">Ya llegué</span></button>
            <!-- El de terminar es un link. Su pagina se pone en el JS (paginaTerminado) -->
            <a href="#" class="boton-principal boton-terminar" id="botonTerminar" hidden><i class="fa-solid fa-flag-checkered"></i> Terminar servicio</a>
            <button class="boton-cancelar" id="botonCancelar"><i class="fa-solid fa-xmark"></i> Cancelar servicio</button>
            <!-- Fin botones de accion -->
        </aside>
        <!-- Fin panel de la derecha -->
    </main>
    <!-- Fin contenido -->
    <!-- Inicio chat -->
    <section class="chat" id="chat" hidden>
        <div class="chat-encabezado">
            <img src="" alt="" id="fotoChat">
            <div>
                <strong id="nombreChat">--</strong>
                <span>Cliente · en línea</span>
            </div>
            <button class="boton-cerrar" id="cerrarChat" aria-label="Cerrar chat"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="chat-mensajes" id="chatMensajes"></div>
        <!-- Respuestas rapidas -->
        <div class="respuestas-rapidas">
            <button class="rapida">Voy en camino 🛵</button>
            <button class="rapida">Llego en 5 minutos</button>
            <button class="rapida">Ya estoy afuera</button>
        </div>
        <form class="chat-escribir" id="formularioChat">
            <input type="text" id="textoChat" placeholder="Escribe un mensaje..." autocomplete="off">
            <button type="submit" aria-label="Enviar"><i class="fa-solid fa-paper-plane"></i></button>
        </form>
    </section>
    <!-- Fin chat -->
    <!-- Inicio ventana de llamada -->
    <div class="fondo-ventana" id="ventanaLlamada" hidden>
        <div class="ventana ventana-llamada">
            <img src="" alt="" id="fotoLlamada">
            <h2 id="nombreLlamada">--</h2>
            <p id="estadoLlamada">Llamando...</p>
            <button class="boton-colgar" id="botonColgar" aria-label="Colgar"><i class="fa-solid fa-phone-slash"></i></button>
        </div>
    </div>
    <!-- Fin ventana de llamada -->
    <!-- Inicio ventana de cancelar -->
    <div class="fondo-ventana" id="ventanaCancelar" hidden>
        <div class="ventana">
            <div class="ventana-icono icono-rojo"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <h2>¿Cancelar el servicio?</h2>
            <p>Cancelar muchos servicios baja tu calificación. Cuéntanos por qué:</p>
            <div class="motivos">
                <label><input type="radio" name="motivo" value="trafico" checked> Mucho tráfico o accidente</label>
                <label><input type="radio" name="motivo" value="moto"> Problema con mi vehículo</label>
                <label><input type="radio" name="motivo" value="cliente"> El cliente no responde</label>
                <label><input type="radio" name="motivo" value="otro"> Otro motivo</label>
            </div>
            <!-- LINK: a donde va despues de cancelar (por defecto al mapa) -->
            <a href="<?= url('tecnico.mapa') ?>" class="boton-rojo">Sí, cancelar</a>
            <button class="boton-seguir" id="botonNoCancelar">No, seguir con el servicio</button>
        </div>
    </div>
    <!-- Fin ventana de cancelar -->
    <!-- Aviso pequeño que aparece arriba -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script src="<?= recurso('scripts/tecnico-ir-servicio.js') ?>"></script>
</body>
</html>
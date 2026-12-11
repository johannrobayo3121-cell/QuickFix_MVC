<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Seguimiento</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/seguimiento.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>

    <!-- Inicio de parte de arriba oscura -->
    <header class="parte-arriba">

        <!-- Inicio de barra superior -->
        <div class="barra-superior">
            <img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix" class="logo" onerror="this.style.display='none'">

            <div class="zona-derecha">
                <button class="boton-campana" aria-label="Notificaciones">
                    <i class="fa-regular fa-bell"></i>
                    <span class="contador-campana">3</span>
                </button>
                <a href="<?= url('cliente.configuraciones') ?>#panelAyuda" class="boton-ayuda">
                    <i class="fa-solid fa-headset"></i> Ayuda
                </a>
            </div>
        </div>
        <!-- Fin de barra superior -->

        <!-- Inicio de titulo y tiempo -->
        <div class="fila-titulo">

            <div class="titulo">
                <!-- El JS cambia este titulo segun el estado -->
                <h1 id="tituloEstado">¡<span id="nombreCorto">Técnico</span> <span class="texto-neon">ya va en camino!</span></h1>
                <p class="subtitulo" id="subtituloEstado">Tu técnico llegará en:</p>
                <p class="tiempo-grande" id="tiempoGrande">-- min</p>
                <p class="distancia" id="distanciaTexto">(-- km de distancia)</p>
            </div>

            <div class="cuadros-info">
                <div class="cuadro-info">
                    <i class="fa-solid fa-bolt icono-verde"></i>
                    <div>
                        <span class="cuadro-etiqueta">Código de solicitud</span>
                        <span class="cuadro-valor" id="codigoTexto">QF-0000</span>
                    </div>
                </div>
                <div class="cuadro-info">
                    <span class="icono-circulo"><i class="fa-solid fa-headset"></i></span>
                    <p>Puedes chatear o llamar al técnico en cualquier momento.</p>
                </div>
            </div>

        </div>
        <!-- Fin de titulo y tiempo -->

        <!-- Inicio de estados -->
        <!-- "hecho" = ya paso, "activo" = el estado de ahora -->
        <div class="estados">
            <div class="estado hecho" data-estado="0">
                <span class="estado-circulo"><i class="fa-solid fa-check"></i></span>
                <span class="estado-nombre">Solicitud confirmada</span>
            </div>
            <div class="estado-linea"></div>
            <div class="estado" data-estado="1">
                <span class="estado-circulo"><i class="fa-solid fa-car"></i></span>
                <span class="estado-nombre">Técnico en camino</span>
            </div>
            <div class="estado-linea"></div>
            <div class="estado" data-estado="2">
                <span class="estado-circulo"><i class="fa-regular fa-flag"></i></span>
                <span class="estado-nombre">Técnico llegando</span>
            </div>
            <div class="estado-linea"></div>
            <div class="estado" data-estado="3">
                <span class="estado-circulo"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                <span class="estado-nombre">Servicio en proceso</span>
            </div>
        </div>
        <!-- Fin de estados -->

    </header>
    <!-- Fin de parte de arriba oscura -->


    <!-- Inicio de mapa -->
    <section class="mapa" id="mapa">

        <!-- Inicio de dibujo del mapa -->
        <!-- Calles, avenidas y parques hechos con CSS (no es un mapa real) -->
        <div class="mapa-dibujo">
            <div class="calles"></div>
            <div class="avenida avenida-1"></div>
            <div class="avenida avenida-2"></div>
            <div class="parque parque-1"></div>
            <div class="parque parque-2"></div>
        </div>

        <span class="barrio" style="left: 15%; top: 14%;">NIZA</span>
        <span class="barrio" style="left: 75%; top: 14%;">LA CASTELLANA</span>
        <span class="barrio" style="left: 10%; top: 72%;">EL LAGO</span>
        <span class="barrio" style="left: 68%; top: 72%;">QUINTA CAMACHO</span>
        <!-- Fin de dibujo del mapa -->

        <!-- Inicio de ruta -->
        <!-- La ruta es un dibujo SVG. viewBox 1000 x 400: el JS convierte esos puntos a % -->
        <svg class="ruta" viewBox="0 0 1000 400" preserveAspectRatio="none" aria-hidden="true">
            <!-- linea gris de toda la ruta -->
            <path class="ruta-fondo" d="M 150 190 L 300 230 L 430 260 L 520 200 L 560 210 L 630 150 L 750 185 L 790 150 L 900 190" />
            <!-- linea azul neon: solo lo que le falta por recorrer -->
            <path class="ruta-falta" id="rutaFalta" d="M 150 190 L 300 230 L 430 260 L 520 200 L 560 210 L 630 150 L 750 185 L 790 150 L 900 190" />
        </svg>
        <!-- Fin de ruta -->

        <!-- Inicio de casa del cliente -->
        <div class="casa" style="left: 90%; top: 47.5%;">
            <span class="onda-casa"></span>
            <span class="onda-casa"></span>
            <span class="icono-casa"><i class="fa-solid fa-house"></i></span>
        </div>
        <!-- Fin de casa del cliente -->

        <!-- Inicio de carro del tecnico -->
        <!-- El JS lo va moviendo por la ruta -->
        <div class="carro" id="carro">
            <div class="globo-carro">
                <strong id="globoNombre">Técnico</strong>
                <span id="globoDatos">-- min · -- km</span>
            </div>
            <span class="circulo-carro"><i class="fa-solid fa-car-side"></i></span>
        </div>
        <!-- Fin de carro del tecnico -->

        <!-- Inicio de botones del mapa -->
        <div class="botones-mapa">
            <button class="boton-mapa" id="botonCentrar" aria-label="Ver al técnico" title="Ver al técnico">
                <i class="fa-solid fa-crosshairs"></i>
            </button>
            <button class="boton-mapa" id="botonMiCasa" aria-label="Ver mi casa" title="Ver mi casa">
                <i class="fa-solid fa-location-arrow"></i>
            </button>
        </div>
        <!-- Fin de botones del mapa -->

    </section>
    <!-- Fin de mapa -->


    <!-- Inicio de tarjeta del tecnico -->
    <!-- Se monta encima de la parte de abajo del mapa -->
    <section class="tarjeta-tecnico">

        <div class="fila-tecnico">

            <!-- Inicio de datos del tecnico -->
            <div class="perfil-tecnico">
                <div class="foto-tecnico">
                    <img src="https://i.pravatar.cc/150?img=11" alt="Foto del técnico" id="fotoTecnico">
                    <span class="sello"><i class="fa-solid fa-shield-halved"></i></span>
                </div>
                <div>
                    <h2 id="nombreTecnico">Técnico</h2>
                    <p class="especialidad" id="especialidadTecnico">Especialista</p>
                    <p class="calificacion">
                        <i class="fa-solid fa-star"></i>
                        <strong id="calificacionTecnico">0</strong>
                        <span>• <span id="serviciosTecnico">0</span> servicios completados</span>
                    </p>
                    <div class="etiquetas">
                        <span class="etiqueta etiqueta-verde"><i class="fa-solid fa-circle-check"></i> Verificado</span>
                        <span class="etiqueta etiqueta-morada" id="experienciaTecnico">+3 años exp.</span>
                    </div>
                </div>
            </div>
            <!-- Fin de datos del tecnico -->

            <!-- Inicio de datos del viaje -->
            <div class="lado-derecho">
                <div class="datos-viaje">
                    <div class="dato-viaje">
                        <span class="dato-icono"><i class="fa-regular fa-clock"></i></span>
                        <div>
                            <span class="dato-etiqueta">Llegada estimada</span>
                            <strong id="llegadaTexto">-- min</strong>
                            <span class="dato-detalle" id="llegadaKm">(-- km)</span>
                        </div>
                    </div>
                    <div class="dato-viaje">
                        <span class="dato-icono"><i class="fa-solid fa-car"></i></span>
                        <div>
                            <span class="dato-etiqueta">Vehículo</span>
                            <strong id="vehiculoTexto">--</strong>
                            <span class="dato-detalle" id="placaTexto">---</span>
                        </div>
                    </div>
                    <div class="dato-viaje">
                        <span class="dato-icono"><i class="fa-solid fa-shield-halved"></i></span>
                        <div>
                            <span class="dato-etiqueta">Garantía del servicio</span>
                            <strong>30 días</strong>
                            <span class="dato-detalle">en todos nuestros servicios</span>
                        </div>
                    </div>
                </div>

                <!-- Inicio de botones de accion -->
                <div class="botones-accion" id="botonesAccion">
                    <button class="boton-accion" id="botonChat">
                        <span class="accion-icono"><i class="fa-solid fa-ellipsis"></i></span> Chat
                    </button>
                    <button class="boton-accion" id="botonLlamar">
                        <i class="fa-solid fa-phone"></i> Llamar
                    </button>
                    <button class="boton-accion" id="botonFoto">
                        <i class="fa-solid fa-camera"></i> Enviar foto
                    </button>
                    <!-- input escondido para la foto -->
                    <input type="file" id="entradaFoto" accept="image/*" hidden>

                    <button class="boton-cancelar" id="botonCancelar">
                        <span class="cancelar-icono"><i class="fa-solid fa-xmark"></i></span> Cancelar servicio
                    </button>
                </div>
                <!-- Fin de botones de accion -->
            </div>
            <!-- Fin de datos del viaje -->

        </div>

        <!-- Inicio de aviso de seguridad -->
        <div class="aviso-seguridad">
            <span class="aviso-icono"><i class="fa-solid fa-shield-halved"></i></span>
            <div>
                <strong>Estamos cuidando de ti</strong>
                <span>Todos nuestros técnicos son verificados y calificados.</span>
            </div>
            <i class="fa-solid fa-arrow-right aviso-flecha"></i>
        </div>
        <!-- Fin de aviso de seguridad -->

    </section>
    <!-- Fin de tarjeta del tecnico -->


    <!-- Inicio de panel de chat -->
    <!-- Sale desde la derecha. El tecnico responde solo (simulado) -->
    <aside class="panel-chat" id="panelChat" aria-label="Chat con el técnico">
        <div class="chat-encabezado">
            <img src="https://i.pravatar.cc/80?img=11" alt="" class="chat-foto" id="chatFoto">
            <div>
                <strong id="chatNombre">Técnico</strong>
                <span class="chat-estado"><span class="punto-verde"></span> En línea</span>
            </div>
            <button class="cerrar-chat" id="cerrarChat" aria-label="Cerrar chat">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Aqui el JS pone los mensajes -->
        <div class="chat-mensajes" id="chatMensajes"></div>

        <form class="chat-escribir" id="formularioChat">
            <button type="button" class="chat-adjuntar" id="chatAdjuntar" aria-label="Enviar foto">
                <i class="fa-solid fa-camera"></i>
            </button>
            <input type="text" id="campoMensaje" placeholder="Escribe un mensaje..." maxlength="200" autocomplete="off">
            <button type="submit" class="chat-enviar" aria-label="Enviar">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>
    </aside>
    <!-- Fin de panel de chat -->


    <!-- Inicio de ventana de llamada -->
    <div class="fondo-ventana" id="ventanaLlamada" hidden>
        <div class="ventana ventana-llamada">
            <div class="llamada-foto">
                <span class="onda-llamada"></span>
                <span class="onda-llamada"></span>
                <img src="https://i.pravatar.cc/150?img=11" alt="" id="llamadaFoto">
            </div>
            <h3 id="llamadaNombre">Técnico</h3>
            <p class="llamada-estado" id="llamadaEstado">Llamando...</p>
            <button class="boton-colgar" id="botonColgar" aria-label="Colgar">
                <i class="fa-solid fa-phone-slash"></i>
            </button>
        </div>
    </div>
    <!-- Fin de ventana de llamada -->


    <!-- Inicio de ventana de cancelar -->
    <div class="fondo-ventana" id="ventanaCancelar" hidden>
        <div class="ventana">
            <span class="icono-alerta"><i class="fa-solid fa-triangle-exclamation"></i></span>
            <h3>¿Cancelar el servicio?</h3>
            <p class="ventana-texto">El técnico ya va en camino. Si cancelas ahora, se le avisará de inmediato.</p>

            <!-- Motivo -->
            <select id="motivoCancelar" class="motivo">
                <option value="">Cuéntanos el motivo (opcional)</option>
                <option>Ya no necesito el servicio</option>
                <option>El técnico se demora mucho</option>
                <option>Encontré otra solución</option>
                <option>Me equivoqué al pedir</option>
                <option>Otro motivo</option>
            </select>

            <div class="ventana-botones">
                <button class="boton-secundario" id="botonNoCancelar">No, seguir esperando</button>
                <button class="boton-rojo" id="botonSiCancelar">Sí, cancelar</button>
            </div>
        </div>
    </div>
    <!-- Fin de ventana de cancelar -->

    <script src="<?= recurso('scripts/cliente/seguimiento.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
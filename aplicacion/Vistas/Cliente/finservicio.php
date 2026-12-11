<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Servicio completado</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/finalizado.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>

    <!-- Inicio de parte de arriba oscura -->
    <header class="parte-arriba">

        <!-- Inicio de barra superior -->
        <div class="barra-superior">
            <img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix" class="logo" onerror="this.style.display='none'">
            <a href="<?= url('cliente.configuraciones') ?>#panelAyuda" class="boton-ayuda"><i class="fa-solid fa-headset"></i> Ayuda</a>
        </div>
        <!-- Fin de barra superior -->

        <!-- Inicio de mensaje de exito -->
        <div class="mensaje-exito">
            <!-- Chulito grande con ondas -->
            <div class="chulito-grande">
                <span class="onda"></span>
                <span class="onda"></span>
                <i class="fa-solid fa-check"></i>
            </div>

            <h1>¡Servicio <span class="texto-neon">completado</span>!</h1>
            <p>
                <strong id="nombreArriba">El técnico</strong> terminó tu servicio de
                <strong id="servicioArriba">--</strong>
            </p>
        </div>
        <!-- Fin de mensaje de exito -->

        <!-- Inicio de estados -->
        <!-- Todos quedan hechos -->
        <div class="estados">
            <div class="estado hecho"><span class="estado-circulo"><i class="fa-solid fa-check"></i></span><span class="estado-nombre">Confirmada</span></div>
            <div class="estado-linea"></div>
            <div class="estado hecho"><span class="estado-circulo"><i class="fa-solid fa-check"></i></span><span class="estado-nombre">En camino</span></div>
            <div class="estado-linea"></div>
            <div class="estado hecho"><span class="estado-circulo"><i class="fa-solid fa-check"></i></span><span class="estado-nombre">Llegó</span></div>
            <div class="estado-linea"></div>
            <div class="estado hecho"><span class="estado-circulo"><i class="fa-solid fa-check"></i></span><span class="estado-nombre">En proceso</span></div>
            <div class="estado-linea"></div>
            <div class="estado final"><span class="estado-circulo"><i class="fa-solid fa-flag-checkered"></i></span><span class="estado-nombre">Finalizado</span></div>
        </div>
        <!-- Fin de estados -->

    </header>
    <!-- Fin de parte de arriba oscura -->


    <!-- Inicio de contenido principal -->
    <!-- 2 columnas: izquierda (resumen y calificacion) y derecha (pago) -->
    <main class="contenido-principal">

        <!-- Inicio de columna izquierda -->
        <section class="columna-izquierda">

            <!-- Inicio de resumen del servicio -->
            <div class="tarjeta">
                <div class="tecnico-fila">
                    <img src="https://i.pravatar.cc/150?img=11" alt="Foto del técnico" class="tecnico-foto" id="fotoTecnico">
                    <div>
                        <h2 id="nombreTecnico">Técnico</h2>
                        <p class="especialidad" id="especialidadTecnico">Especialista</p>
                        <span class="etiqueta-verde"><i class="fa-solid fa-circle-check"></i> Técnico verificado</span>
                    </div>
                    <span class="codigo" id="codigoTexto">QF-0000</span>
                </div>

                <!-- Datos del servicio -->
                <div class="datos-servicio">
                    <div class="dato">
                        <i class="fa-solid fa-screwdriver-wrench" id="iconoCategoria"></i>
                        <div>
                            <span class="dato-etiqueta">Servicio</span>
                            <strong id="servicioTexto">--</strong>
                        </div>
                    </div>
                    <div class="dato">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <span class="dato-etiqueta">Dirección</span>
                            <strong id="direccionTexto">--</strong>
                        </div>
                    </div>
                    <div class="dato">
                        <i class="fa-regular fa-calendar"></i>
                        <div>
                            <span class="dato-etiqueta">Fecha</span>
                            <strong id="fechaTexto">--</strong>
                        </div>
                    </div>
                    <div class="dato">
                        <i class="fa-regular fa-clock"></i>
                        <div>
                            <span class="dato-etiqueta">Duración del trabajo</span>
                            <strong id="duracionTexto">--</strong>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin de resumen del servicio -->


            <!-- Inicio de calificar -->
            <!-- Cuando se envia, este cuadro cambia por el de gracias -->
            <div class="tarjeta" id="tarjetaCalificar">
                <h3>¿Cómo te fue con <span id="nombreCalificar">el técnico</span>?</h3>
                <p class="texto-gris">Tu opinión ayuda a otros clientes y a mejorar el servicio.</p>

                <!-- Estrellas: el JS las prende al pasar el mouse o al dar clic -->
                <div class="estrellas" id="estrellas" role="radiogroup" aria-label="Calificación">
                    <button class="estrella" data-valor="1" aria-label="1 estrella"><i class="fa-solid fa-star"></i></button>
                    <button class="estrella" data-valor="2" aria-label="2 estrellas"><i class="fa-solid fa-star"></i></button>
                    <button class="estrella" data-valor="3" aria-label="3 estrellas"><i class="fa-solid fa-star"></i></button>
                    <button class="estrella" data-valor="4" aria-label="4 estrellas"><i class="fa-solid fa-star"></i></button>
                    <button class="estrella" data-valor="5" aria-label="5 estrellas"><i class="fa-solid fa-star"></i></button>
                </div>
                <p class="texto-estrellas" id="textoEstrellas">Toca una estrella para calificar</p>

                <!-- Etiquetas rapidas: se pueden elegir varias -->
                <div class="chips" id="chips">
                    <button class="chip"><i class="fa-regular fa-clock"></i> Puntual</button>
                    <button class="chip"><i class="fa-regular fa-face-smile"></i> Amable</button>
                    <button class="chip"><i class="fa-solid fa-broom"></i> Dejó limpio</button>
                    <button class="chip"><i class="fa-solid fa-medal"></i> Excelente trabajo</button>
                    <button class="chip"><i class="fa-solid fa-scale-balanced"></i> Precio justo</button>
                    <button class="chip"><i class="fa-regular fa-comments"></i> Explicó todo</button>
                </div>

                <textarea id="comentario" maxlength="300" placeholder="Cuéntanos más sobre el servicio (opcional)"></textarea>

                <!-- Propina -->
                <div class="propina">
                    <span class="propina-titulo"><i class="fa-solid fa-hand-holding-heart"></i> ¿Quieres dejar propina?</span>
                    <div class="opciones-propina" id="opcionesPropina">
                        <button class="opcion-propina elegida" data-valor="0">Sin propina</button>
                        <button class="opcion-propina" data-valor="2000">$2.000</button>
                        <button class="opcion-propina" data-valor="5000">$5.000</button>
                        <button class="opcion-propina" data-valor="10000">$10.000</button>
                    </div>
                </div>

                <button class="boton-enviar" id="botonEnviar" disabled>
                    Enviar calificación <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>

            <!-- Cuadro de gracias (escondido) -->
            <div class="tarjeta tarjeta-gracias" id="tarjetaGracias" hidden>
                <span class="icono-gracias"><i class="fa-solid fa-heart"></i></span>
                <h3>¡Gracias por tu calificación!</h3>
                <p class="texto-gris" id="textoGracias">Le enviamos tus comentarios al técnico.</p>
                <div class="estrellas-fijas" id="estrellasFijas"></div>
            </div>
            <!-- Fin de calificar -->

        </section>
        <!-- Fin de columna izquierda -->


        <!-- Inicio de columna derecha -->
        <aside class="columna-derecha">

            <!-- Inicio de detalle del pago -->
            <div class="tarjeta">
                <h3>Detalle del pago</h3>

                <div class="fila-pago">
                    <span>Mano de obra</span>
                    <strong id="manoObra">$0</strong>
                </div>
                <div class="fila-pago">
                    <span>Materiales</span>
                    <strong id="materiales">$0</strong>
                </div>
                <div class="fila-pago">
                    <span>Tarifa Quick Fix</span>
                    <strong id="tarifa">$0</strong>
                </div>
                <div class="fila-pago" id="filaPropina" hidden>
                    <span>Propina <i class="fa-solid fa-heart texto-rosa"></i></span>
                    <strong id="propinaTexto">$0</strong>
                </div>

                <div class="fila-total">
                    <span>Total a pagar</span>
                    <strong id="totalTexto">$0</strong>
                </div>

                <!-- Metodo de pago que eligio en la confirmacion -->
                <div class="caja-metodo" id="cajaMetodo">
                    <span class="metodo-icono" id="metodoIcono"><i class="fa-solid fa-money-bill-wave"></i></span>
                    <div>
                        <strong id="metodoTitulo">Efectivo</strong>
                        <span id="metodoTexto">Págale directamente al técnico.</span>
                    </div>
                </div>

                <button class="boton-pagar" id="botonPagar">
                    <i class="fa-solid fa-circle-check"></i> Ya pagué
                </button>
            </div>
            <!-- Fin de detalle del pago -->

            <!-- Inicio de garantia -->
            <div class="tarjeta tarjeta-garantia">
                <span class="garantia-icono"><i class="fa-solid fa-shield-halved"></i></span>
                <div>
                    <strong>Garantía de 30 días</strong>
                    <span>Válida hasta el <b id="garantiaFecha">--</b>. Si algo falla, el técnico vuelve sin costo.</span>
                </div>
            </div>
            <!-- Fin de garantia -->

            <!-- Inicio de botones finales -->
            <div class="botones-finales">
                <button class="boton-secundario" id="botonComprobante">
                    <i class="fa-solid fa-file-arrow-down"></i> Descargar comprobante
                </button>
                <a href="<?= url('panel') ?>" class="boton-principal">
                    <i class="fa-solid fa-house"></i> Volver al inicio
                </a>
                <a href="#" class="enlace-reportar" id="enlaceReportar">
                    <i class="fa-regular fa-flag"></i> Reportar un problema con el servicio
                </a>
            </div>
            <!-- Fin de botones finales -->

        </aside>
        <!-- Fin de columna derecha -->

    </main>
    <!-- Fin de contenido principal -->
    <!-- Aviso pequeño que aparece abajo (lo usa el JS) -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script src="<?= recurso('scripts/cliente/finalizado.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
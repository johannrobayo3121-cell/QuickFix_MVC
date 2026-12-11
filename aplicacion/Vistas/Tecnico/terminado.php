<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Servicio completado</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/tecnico-terminado.css') ?>">
</head>
<body>
    <!-- Inicio barra superior -->
    <header class="barra-superior">
        <div class="barra-izquierda">
            <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Quick Fix" class="logo">
            <div class="titulo">
                <h1>Servicio completado</h1>
                <p>Servicio <b id="codigoServicio">#QF-0000</b></p>
            </div>
        </div>
        <span class="estado-pastilla" id="estadoPastilla"><i class="fa-solid fa-hourglass-half"></i> <span id="textoPastilla">Pendiente de pago</span></span>
    </header>
    <!-- Fin barra superior -->
    <!-- Inicio banner de felicitacion -->
    <section class="banner-exito">
        <div class="chulo-animado"><i class="fa-solid fa-check"></i></div>
        <div>
            <h2>¡Buen trabajo, <?= escapar(explode(' ', $nombres)[0]) ?>! </h2>
            <p>Terminaste <b id="problemaBanner">--</b> para <b id="clienteBanner">--</b>. Ahora registra lo que hiciste y confirma el pago.</p>
        </div>
    </section>
    <!-- Fin banner de felicitacion -->
    <!-- Inicio contenido -->
    <main class="contenido">
        <!-- Inicio columna izquierda -->
        <div class="columna">
            <!-- Inicio datos del servicio -->
            <section class="tarjeta">
                <div class="servicio">
                    <span class="servicio-icono"><i class="fa-solid fa-bolt"></i></span>
                    <div class="servicio-textos">
                        <span class="etiqueta">Electricidad</span>
                        <strong id="problemaServicio">--</strong>
                    </div>
                    <div class="cliente-mini">
                        <img src="" alt="" id="fotoCliente">
                        <div>
                            <strong id="nombreCliente">--</strong>
                            <span id="direccionCliente">--</span>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Fin datos del servicio -->
            <!-- Inicio que se hizo -->
            <section class="tarjeta">
                <h3><span class="numero">1</span> ¿Qué hiciste?</h3>
                <p class="ayuda">Selecciona los trabajos que realizaste. El cliente los verá en su comprobante.</p>
                <!-- data-trabajo: el texto que se guarda -->
                <div class="chips" id="chipsTrabajos">
                    <button class="chip" data-trabajo="Revisión del tablero eléctrico">Revisé el tablero</button>
                    <button class="chip" data-trabajo="Cambio de breaker">Cambié el breaker</button>
                    <button class="chip" data-trabajo="Reparación de cableado">Reparé cableado</button>
                    <button class="chip" data-trabajo="Cambio de tomas o enchufes">Cambié tomas</button>
                    <button class="chip" data-trabajo="Instalación de lámpara o bombillos">Instalé luminaria</button>
                    <button class="chip" data-trabajo="Prueba de funcionamiento">Probé que todo funcione</button>
                </div>
                <textarea class="campo-notas" id="notasTrabajo" maxlength="300" placeholder="Notas para el cliente (opcional). Ej: Recomiendo no conectar la lavadora y el microondas al mismo tiempo."></textarea>
                <span class="contador-letras"><span id="contadorNotas">0</span>/300</span>
            </section>
            <!-- Fin que se hizo -->
            <!-- Inicio fotos del trabajo -->
            <section class="tarjeta">
                <h3><span class="numero">2</span> Fotos del trabajo terminado</h3>
                <p class="ayuda">Sirven como evidencia para la garantía. Máximo 4 fotos.</p>
                <div class="fotos" id="contenedorFotos">
                    <label class="caja-foto agregar-foto" id="agregarFoto">
                        <i class="fa-solid fa-camera"></i>
                        <span>Agregar foto</span>
                        <input type="file" id="entradaFotos" accept="image/*" multiple hidden>
                    </label>
                </div>
            </section>
            <!-- Fin fotos del trabajo -->
            <!-- Inicio materiales -->
            <section class="tarjeta">
                <h3><span class="numero">3</span> Materiales usados</h3>
                <p class="ayuda">Si compraste materiales, agrégalos. Se suman al cobro y son 100% tuyos.</p>
                <!-- Sugerencias rapidas: data-nombre y data-precio -->
                <div class="sugerencias">
                    <button class="sugerencia" data-nombre="Breaker 20A" data-precio="28000">+ Breaker 20A</button>
                    <button class="sugerencia" data-nombre="Cable #12 (5 m)" data-precio="15000">+ Cable #12</button>
                    <button class="sugerencia" data-nombre="Toma doble" data-precio="9000">+ Toma doble</button>
                    <button class="sugerencia" data-nombre="Cinta aislante" data-precio="4000">+ Cinta aislante</button>
                </div>
                <div class="lista-materiales" id="listaMateriales">
                    <p class="sin-materiales" id="sinMateriales">No has agregado materiales</p>
                </div>
                <button class="boton-agregar" id="botonAgregarMaterial"><i class="fa-solid fa-plus"></i> Agregar otro material</button>
            </section>
            <!-- Fin materiales -->
            <!-- Inicio calificar al cliente -->
            <section class="tarjeta">
                <h3><span class="numero">4</span> Califica a <span id="clienteCalificar">--</span></h3>
                <div class="estrellas" id="estrellas">
                    <button data-valor="1" aria-label="1 estrella"><i class="fa-solid fa-star"></i></button>
                    <button data-valor="2" aria-label="2 estrellas"><i class="fa-solid fa-star"></i></button>
                    <button data-valor="3" aria-label="3 estrellas"><i class="fa-solid fa-star"></i></button>
                    <button data-valor="4" aria-label="4 estrellas"><i class="fa-solid fa-star"></i></button>
                    <button data-valor="5" aria-label="5 estrellas"><i class="fa-solid fa-star"></i></button>
                    <span class="texto-estrellas" id="textoEstrellas">Toca las estrellas</span>
                </div>
                <div class="chips chips-cliente">
                    <button class="chip">Amable</button>
                    <button class="chip">Buena comunicación</button>
                    <button class="chip">Pagó a tiempo</button>
                    <button class="chip">Indicaciones claras</button>
                </div>
            </section>
            <!-- Fin calificar al cliente -->
        </div>
        <!-- Fin columna izquierda -->
        <!-- Inicio columna derecha (cobro) -->
        <aside class="columna-cobro">
            <section class="tarjeta tarjeta-cobro">
                <h3><i class="fa-solid fa-receipt"></i> Cobro del servicio</h3>
                <!-- Detalle del cobro -->
                <div class="fila-cobro"><span>Mano de obra</span><strong id="valorManoObra">$0</strong></div>
                <div class="fila-cobro"><span>Materiales</span><strong id="valorMateriales">$0</strong></div>
                <div class="fila-cobro total"><span>Total a cobrar</span><strong id="valorTotal">$0</strong></div>
                <!-- Lo que te queda a ti -->
                <div class="ganancia">
                    <div class="fila-cobro pequena"><span>Comisión Quick Fix (10% mano de obra)</span><span id="valorComision">-$0</span></div>
                    <div class="fila-cobro ganancia-total"><span>Tu ganancia</span><strong id="valorGanancia">$0</strong></div>
                </div>
                <!-- Metodo de pago -->
                <p class="subtitulo">¿Cómo te pagó el cliente?</p>
                <div class="metodos">
                    <label class="metodo">
                        <input type="radio" name="metodo" value="efectivo" checked>
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <span>Efectivo</span>
                    </label>
                    <label class="metodo">
                        <input type="radio" name="metodo" value="transferencia">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                        <span>Nequi / Daviplata</span>
                    </label>
                    <label class="metodo">
                        <input type="radio" name="metodo" value="tarjeta">
                        <i class="fa-regular fa-credit-card"></i>
                        <span>Tarjeta (app)</span>
                    </label>
                </div>
                <!-- Confirmar efectivo -->
                <label class="confirmar-efectivo" id="confirmarEfectivo">
                    <input type="checkbox" id="casillaEfectivo">
                    <span>Confirmo que recibí <b id="valorRecibido">$0</b> en efectivo</span>
                </label>
                <!-- Esperando pago digital (se simula) -->
                <div class="esperando-pago" id="esperandoPago" hidden>
                    <span class="cargando"></span>
                    <span id="textoEsperando">Esperando el pago del cliente...</span>
                </div>
                <button class="boton-finalizar" id="botonFinalizar" disabled><i class="fa-solid fa-circle-check"></i> Confirmar pago y finalizar</button>
                <p class="nota-garantia"><i class="fa-solid fa-shield-halved"></i> Este servicio tiene 30 días de garantía.</p>
            </section>
            <!-- Avance del bono (igual que en el inicio) -->
            <section class="tarjeta tarjeta-bono">
                <div>
                    <span>Meta de la semana</span>
                    <strong><span id="serviciosBono">7</span> de 10 servicios</strong>
                </div>
                <div class="barra-bono"><div class="barra-bono-relleno" id="barraBono" style="width: 70%;"></div></div>
            </section>
        </aside>
        <!-- Fin columna derecha (cobro) -->
    </main>
    <!-- Fin contenido -->
    <!-- Inicio ventana servicio finalizado -->
    <div class="fondo-ventana" id="ventanaFinal" hidden>
        <div class="ventana">
            <div class="ventana-icono"><i class="fa-solid fa-sack-dollar"></i></div>
            <h2>¡Servicio finalizado!</h2>
            <p>El pago quedó registrado y el cliente recibió su comprobante.</p>
            <div class="ventana-ganancia">
                <span>Ganaste</span>
                <strong id="finalGanancia">$0</strong>
            </div>
            <div class="ventana-datos">
                <div><span>Total cobrado</span><strong id="finalTotal">$0</strong></div>
                <div><span>Método</span><strong id="finalMetodo">--</strong></div>
                <div><span>Calificación al cliente</span><strong id="finalEstrellas">--</strong></div>
                <div><span>Bono semanal</span><strong id="finalBono">--</strong></div>
            </div>
            <!-- LINK: volver a conectarse (mapa de servicios) -->
            <a href="<?= url('tecnico.mapa') ?>" class="boton-principal"><i class="fa-solid fa-power-off"></i> Seguir conectado</a>
            <!-- LINK: ir al inicio del tecnico -->
            <a href="<?= url('panel') ?>" class="boton-secundario">Ir al inicio</a>
            <button class="boton-texto" id="botonImprimir"><i class="fa-solid fa-print"></i> Descargar comprobante</button>
        </div>
    </div>
    <!-- Fin ventana servicio finalizado -->
    <!-- Aviso pequeño que aparece arriba -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script src="<?= recurso('scripts/tecnico-terminado.js') ?>"></script>
</body>
</html>
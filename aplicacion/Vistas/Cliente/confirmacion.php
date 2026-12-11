<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Confirmación</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/confirmacion.css') ?>">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/pedido.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <!-- Inicio de barra superior -->
    <header class="barra-superior">
        <div class="barra-izquierda">
            <button class="boton-volver" id="botonVolver" aria-label="Volver al mapa">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <h1>Confirmación del técnico</h1>
        </div>
        <div class="zona-usuario">
            <!-- Campana de notificaciones -->
            <button class="boton-campana" aria-label="Notificaciones">
                <i class="fa-regular fa-bell"></i>
                <span class="punto-notificacion"></span>
            </button>
            <!-- Perfil del usuario -->
            <div class="perfil">
                <img src="https://i.pravatar.cc/100?img=12" alt="Foto del usuario" class="perfil-foto">
                <div class="perfil-datos">
                    <span class="perfil-nombre"><?= escapar($nombreCorto) ?></span>
                    <span class="perfil-rol">Cliente</span>
                </div>
            </div>
        </div>
    </header>
    <!-- Fin de barra superior -->
    <!-- Inicio de contenido principal -->
    <main class="contenido-principal">
        <!-- Inicio de franja de pasos -->
        <!-- "hecho" = ya paso, "activo" = donde va el usuario -->
        <div class="franja-pasos">
            <div class="pasos">
                <div class="paso hecho">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>Categoría</span>
                </div>
                <div class="paso-linea hecha"></div>
                <div class="paso hecho">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>Problema</span>
                </div>
                <div class="paso-linea hecha"></div>
                <div class="paso hecho">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>Detalles</span>
                </div>
                <div class="paso-linea hecha"></div>
                <div class="paso hecho">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>Técnico</span>
                </div>
                <div class="paso-linea hecha"></div>
                <div class="paso activo" id="pasoConfirmacion">
                    <div class="paso-circulo"><i class="fa-solid fa-flag-checkered"></i></div>
                    <span>Confirmación</span>
                </div>
            </div>
        </div>
        <!-- Fin de franja de pasos -->
        <!-- Inicio de tarjeta principal -->
        <div class="tarjeta-principal">
            <!-- Inicio de informacion del tecnico -->
            <!-- El JS pone aqui la foto y los datos del tecnico que eligio en el mapa -->
            <section class="info-tecnico">
                <div class="foto-tecnico">
                    <img src="https://i.pravatar.cc/150?img=11" alt="Foto del técnico" id="fotoTecnico">
                    <span class="sello-verificado"><i class="fa-solid fa-shield-halved"></i></span>
                </div>
                <div class="datos-tecnico">
                    <h2 id="nombreTecnico">Técnico</h2>
                    <p class="especialidad" id="especialidadTecnico">Especialista</p>
                    <p class="calificacion">
                        <i class="fa-solid fa-star"></i>
                        <strong id="calificacionTecnico">0</strong>
                        <span class="punto-gris">•</span>
                        <span id="serviciosTecnico">0 servicios completados</span>
                    </p>
                    <div class="datos-rapidos">
                        <div class="dato-rapido">
                            <i class="fa-regular fa-clock"></i>
                            <div>
                                <span class="dato-etiqueta">Llegada estimada</span>
                                <strong id="llegadaTecnico">-- min</strong>
                            </div>
                        </div>
                        <div class="dato-rapido">
                            <i class="fa-solid fa-shield-halved"></i>
                            <div>
                                <span class="dato-etiqueta">Garantía del servicio</span>
                                <strong>30 días</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Icono grande de la categoria con brillo -->
                <div class="icono-categoria-grande">
                    <i class="fa-solid fa-toolbox"></i>
                    <span class="icono-mini"><i class="fa-solid fa-wrench" id="iconoCategoriaGrande"></i></span>
                </div>
                <span class="etiqueta-verificado">
                    <i class="fa-solid fa-circle-check"></i> Técnico verificado
                </span>
            </section>
            <!-- Fin de informacion del tecnico -->
            <!-- Inicio de resumen del servicio -->
            <section class="resumen-servicio">
                <!-- Servicio -->
                <div class="fila-resumen">
                    <div class="fila-icono"><i class="fa-solid fa-screwdriver-wrench" id="iconoCategoria"></i></div>
                    <div class="fila-textos">
                        <span class="fila-etiqueta">Servicio</span>
                        <span class="fila-titulo">
                            <span id="textoCategoria">Categoría</span>
                            <span class="punto-gris">•</span>
                            <span id="textoProblema">Problema</span>
                        </span>
                        <!-- Problemas agrupados por problematica (cuando eligio varios) -->
                        <div class="lista-pedido" id="listaPedido" hidden></div>
                        <span class="fila-detalle" id="textoDescripcion">Sin descripción</span>
                    </div>
                    <!-- data-atras: cuantas paginas vuelve atras para editar -->
                    <button class="boton-editar" data-atras="3">Editar <i class="fa-solid fa-pen"></i></button>
                </div>
                <!-- Ubicacion -->
                <div class="fila-resumen">
                    <div class="fila-icono"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="fila-textos">
                        <span class="fila-etiqueta">Ubicación del servicio</span>
                        <span class="fila-titulo" id="textoDireccion">Cra. 13 #72-45, Bogotá</span>
                        <!-- Campo para que agregue apartamento o indicaciones -->
                        <input type="text" class="campo-indicaciones" id="campoIndicaciones" maxlength="80"
                            placeholder="Agrega apartamento, torre o indicaciones (opcional)">
                    </div>
                    <button class="boton-editar" data-atras="2">Editar <i class="fa-solid fa-pen"></i></button>
                </div>
                <!-- Cuando -->
                <div class="fila-resumen">
                    <div class="fila-icono icono-verde"><i class="fa-regular fa-clock"></i></div>
                    <div class="fila-textos">
                        <span class="fila-etiqueta">¿Cuándo necesitas el servicio?</span>
                        <span class="fila-titulo" id="textoFecha">Lo antes posible</span>
                        <span class="fila-detalle" id="textoUrgencia">El técnico llegará lo más pronto posible</span>
                    </div>
                    <button class="boton-editar" data-atras="2">Editar <i class="fa-solid fa-pen"></i></button>
                </div>
            </section>
            <!-- Fin de resumen del servicio -->
            <!-- Inicio de metodo de pago -->
            <section class="metodo-pago">
                <div class="encabezado-pago">
                    <div class="fila-icono"><i class="fa-regular fa-credit-card"></i></div>
                    <div>
                        <h3>Método de pago</h3>
                        <p>Selecciona cómo pagarás al finalizar el servicio.</p>
                    </div>
                </div>
                <!-- Son radios: solo se puede elegir uno -->
                <div class="opciones-pago">
                    <label class="opcion-pago">
                        <input type="radio" name="pago" value="Efectivo" checked>
                        <span class="pago-icono pago-verde"><i class="fa-solid fa-money-bill-wave"></i></span>
                        <span class="pago-textos">
                            <span class="pago-titulo">Efectivo</span>
                            <span class="pago-detalle">Paga directamente al técnico al finalizar.</span>
                        </span>
                        <span class="pago-circulo"></span>
                    </label>
                    <label class="opcion-pago">
                        <input type="radio" name="pago" value="Aplicaciones">
                        <span class="pago-icono pago-morado"><i class="fa-solid fa-mobile-screen-button"></i></span>
                        <span class="pago-textos">
                            <span class="pago-titulo">Aplicaciones</span>
                            <span class="pago-detalle">Nequi, Daviplata o transferencia bancaria.</span>
                        </span>
                        <span class="pago-circulo"></span>
                    </label>
                    <label class="opcion-pago">
                        <input type="radio" name="pago" value="Tarjeta">
                        <span class="pago-icono pago-azul"><i class="fa-solid fa-credit-card"></i></span>
                        <span class="pago-textos">
                            <span class="pago-titulo">Tarjeta</span>
                            <span class="pago-detalle">Pago presencial si el técnico tiene datáfono.</span>
                        </span>
                        <span class="pago-circulo"></span>
                    </label>
                </div>
            </section>
            <!-- Fin de metodo de pago -->
            <!-- Inicio de precio y confirmar -->
            <section class="zona-confirmar">
                <div class="precio-estimado">
                    <span class="precio-etiqueta">Precio estimado</span>
                    <span class="precio-valor" id="precioEstimado">$0</span>
                    <span class="precio-nota">El precio final puede variar según el trabajo.</span>
                </div>
                <button class="boton-confirmar" id="botonConfirmar">
                    <span class="confirmar-icono"><i class="fa-solid fa-shield-halved"></i></span>
                    <span class="confirmar-textos">
                        <span class="confirmar-titulo">Confirmar solicitud</span>
                        <span class="confirmar-detalle" id="confirmarDetalle">Te conectaremos con el técnico</span>
                    </span>
                    <i class="fa-solid fa-arrow-right confirmar-flecha"></i>
                </button>
            </section>
            <!-- Fin de precio y confirmar -->
            <p class="nota-segura">
                <i class="fa-solid fa-lock"></i> Tu información está protegida y segura.
            </p>
        </div>
        <!-- Fin de tarjeta principal -->
    </main>
    <!-- Fin de contenido principal -->
    <!-- Inicio de ventana de solicitud confirmada -->
    <!-- Escondida. Aparece encima de todo al confirmar -->
    <div class="fondo-ventana" id="ventanaConfirmada" hidden>
        <div class="ventana">
            <!-- Chulito grande con ondas -->
            <div class="chulito-grande">
                <span class="onda-chulito"></span>
                <span class="onda-chulito"></span>
                <i class="fa-solid fa-check"></i>
            </div>
            <h2>¡Solicitud <span class="texto-verde">confirmada</span>!</h2>
            <p class="ventana-texto">
                <strong id="ventanaTecnico">El técnico</strong> ya va en camino a tu dirección.
            </p>
            <!-- Datos de la solicitud -->
            <div class="ventana-datos">
                <div class="ventana-fila">
                    <span>Código de solicitud</span>
                    <strong id="codigoSolicitud">QF-0000</strong>
                </div>
                <div class="ventana-fila">
                    <span>Servicio</span>
                    <strong id="ventanaServicio">--</strong>
                </div>
                <div class="ventana-fila" id="filaPendientes" hidden>
                    <span>Sin técnico aún</span>
                    <strong id="ventanaPendientes">--</strong>
                </div>
                <div class="ventana-fila">
                    <span>Llega en</span>
                    <strong id="ventanaLlegada">--</strong>
                </div>
                <div class="ventana-fila">
                    <span>Método de pago</span>
                    <strong id="ventanaPago">--</strong>
                </div>
            </div>
            <div class="ventana-botones">
                <a href="<?= url('panel') ?>" class="boton-secundario">
                    <i class="fa-solid fa-house"></i> Ir al inicio
                </a>
                <a href="<?= url('cliente.seguimiento') ?>" class="boton-principal" id="botonSeguir">
                    Seguir mi servicio <i class="fa-solid fa-location-arrow"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- Fin de ventana de solicitud confirmada -->
    <script src="<?= recurso('scripts/cliente/pedido.js') ?>"></script>
    <script src="<?= recurso('scripts/cliente/confirmacion.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
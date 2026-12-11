<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Detalles de la solicitud</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/descripcion.css') ?>">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/pedido.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <!-- Inicio de encabezado azul -->
    <!-- Franja azul de arriba: usuario, categoria y problema que eligio antes -->
    <header class="encabezado">
        <!-- Inicio de barra superior -->
        <div class="barra-superior">
            <button class="boton-volver" id="botonVolver">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </button>
            <div class="zona-usuario">
                <!-- Campana de notificaciones -->
                <button class="boton-campana" aria-label="Notificaciones">
                    <i class="fa-regular fa-bell"></i>
                    <span class="contador-campana">3</span>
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
        </div>
        <!-- Fin de barra superior -->
        <!-- Inicio de problema elegido -->
        <!-- El JS llena la categoria, el problema y los iconos con lo que eligio en la pagina anterior -->
        <div class="encabezado-contenido">
            <div class="problema-elegido">
                <!-- Circulo grande con el icono del problema -->
                <div class="circulo-problema">
                    <i class="fa-solid fa-wrench" id="iconoProblema"></i>
                </div>
                <div class="problema-textos">
                    <span class="nombre-categoria">
                        <i class="fa-solid fa-screwdriver-wrench" id="iconoCategoria"></i>
                        <span id="textoCategoria">Categoría</span>
                    </span>
                    <h1 id="textoProblema">Problema</h1>
                </div>
            </div>
            <!-- Boton para volver a elegir categoria -->
            <a href="<?= url('panel') ?>" class="boton-cambiar">
                Cambiar problemáticas <i class="fa-solid fa-pen"></i>
            </a>
        </div>
        <!-- Fin de problema elegido -->
    </header>
    <!-- Fin de encabezado azul -->
    <!-- Inicio de contenido principal -->
    <!-- 2 columnas: izquierda (formulario) y derecha (resumen) -->
    <main class="contenido-principal">
        <!-- Inicio de columna izquierda -->
        <section class="columna-izquierda">
            <!-- Inicio de pasos -->
            <!-- "hecho" = ya paso, "activo" = donde va el usuario -->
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
                <div class="paso activo">
                    <div class="paso-circulo"><i class="fa-regular fa-clipboard"></i></div>
                    <span>Detalles</span>
                </div>
                <div class="paso-linea"></div>
                <div class="paso">
                    <div class="paso-circulo"><i class="fa-regular fa-user"></i></div>
                    <span>Técnico</span>
                </div>
                <div class="paso-linea"></div>
                <div class="paso">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>Confirmación</span>
                </div>
            </div>
            <!-- Fin de pasos -->
            <!-- Inicio de problemas elegidos -->
            <!-- Todos los problemas que eligio, agrupados por problematica -->
            <div class="bloque-pedido">
                <div class="bloque-pedido-encabezado">
                    <h2>Problemas que vas a solicitar</h2>
                    <span id="cantidadPedido">0 problemas</span>
                </div>
                <div class="lista-pedido" id="listaPedido"></div>
            </div>
            <!-- Fin de problemas elegidos -->
            <!-- Inicio de fila de descripcion y fotos -->
            <div class="fila-doble">
                <!-- Inicio de describir problema -->
                <div class="tarjeta">
                    <div class="tarjeta-encabezado">
                        <div class="tarjeta-icono"><i class="fa-regular fa-file-lines"></i></div>
                        <div>
                            <h2>1. Describe el problema</h2>
                            <p>Entre más detalles, mejor te ayudamos.</p>
                        </div>
                    </div>
                    <div class="caja-descripcion">
                        <textarea id="campoDescripcion" maxlength="500"
                            placeholder="Ejemplo: La fuga está debajo del lavamanos de la cocina. Comenzó hoy en la mañana y gotea constantemente."></textarea>
                        <span class="contador-letras" id="contadorLetras">0/500</span>
                    </div>
                </div>
                <!-- Fin de describir problema -->
                <!-- Inicio de agregar fotos -->
                <div class="tarjeta">
                    <div class="tarjeta-encabezado">
                        <div class="tarjeta-icono"><i class="fa-solid fa-camera"></i></div>
                        <div>
                            <h2>2. Agrega fotos del problema</h2>
                            <p>Esto ayuda al técnico a prepararse mejor (máximo 6).</p>
                        </div>
                    </div>
                    <!-- Botones para tomar o subir fotos -->
                    <div class="botones-fotos">
                        <button class="boton-foto" id="botonCamara">
                            <i class="fa-solid fa-camera"></i> Tomar foto
                        </button>
                        <button class="boton-foto" id="botonSubir">
                            <i class="fa-solid fa-image"></i> Subir imagen
                        </button>
                    </div>
                    <!-- Inputs escondidos: son los que abren la camara o la galeria -->
                    <input type="file" id="entradaCamara" accept="image/*" capture="environment" hidden>
                    <input type="file" id="entradaGaleria" accept="image/*" multiple hidden>
                    <!-- Aqui el JS pone las fotos que el usuario agrega -->
                    <div class="galeria-fotos" id="galeriaFotos">
                        <button class="cuadro-agregar" id="botonAgregar" aria-label="Agregar foto">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
                <!-- Fin de agregar fotos -->
            </div>
            <!-- Fin de fila de descripcion y fotos -->
            <!-- Inicio de nivel de urgencia -->
            <div class="tarjeta tarjeta-fila">
                <div class="tarjeta-encabezado">
                    <div class="tarjeta-icono"><i class="fa-solid fa-bolt"></i></div>
                    <div>
                        <h2>3. Nivel de urgencia</h2>
                        <p>Cuéntanos qué tan urgente es tu caso.</p>
                    </div>
                </div>
                <!-- data-urgencia es lo que se muestra en el resumen -->
                <div class="grupo-opciones">
                    <button class="opcion opcion-urgencia" data-urgencia="Normal" data-color="verde">
                        <span class="punto verde"></span> Normal
                    </button>
                    <button class="opcion opcion-urgencia" data-urgencia="Hoy mismo" data-color="naranja">
                        <span class="punto naranja"></span> Hoy mismo
                    </button>
                    <button class="opcion opcion-urgencia" data-urgencia="Emergencia" data-color="rojo">
                        <span class="punto rojo"></span> Emergencia
                    </button>
                </div>
            </div>
            <!-- Fin de nivel de urgencia -->
            <!-- Inicio de cuando necesita el servicio -->
            <div class="tarjeta tarjeta-fila">
                <div class="tarjeta-encabezado">
                    <div class="tarjeta-icono"><i class="fa-regular fa-calendar"></i></div>
                    <div>
                        <h2>4. ¿Cuándo necesitas el servicio?</h2>
                        <p>Elige el mejor momento para ti.</p>
                    </div>
                </div>
                <div class="zona-cuando">
                    <div class="grupo-opciones">
                        <button class="opcion opcion-cuando" data-cuando="ahora">
                            <i class="fa-regular fa-clock"></i> Ahora
                        </button>
                        <button class="opcion opcion-cuando" data-cuando="hoy">
                            <i class="fa-regular fa-calendar"></i> Hoy
                        </button>
                        <button class="opcion opcion-cuando" data-cuando="programar">
                            <i class="fa-regular fa-calendar-days"></i> Programar fecha
                        </button>
                    </div>
                    <!-- Fecha y hora: solo aparecen cuando elige "Programar fecha" -->
                    <div class="campos-fecha" id="camposFecha">
                        <label class="campo-fecha">
                            <i class="fa-regular fa-calendar"></i>
                            <input type="date" id="campoFecha">
                        </label>
                        <label class="campo-fecha">
                            <i class="fa-regular fa-clock"></i>
                            <input type="time" id="campoHora" value="10:00">
                        </label>
                    </div>
                </div>
            </div>
            <!-- Fin de cuando necesita el servicio -->
            <!-- Inicio de ubicacion -->
            <div class="tarjeta tarjeta-fila">
                <div class="tarjeta-encabezado">
                    <div class="tarjeta-icono"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <h2>5. Ubicación del servicio</h2>
                        <p>Confirma la dirección donde necesitas el servicio.</p>
                    </div>
                </div>
                <div class="zona-ubicacion">
                    <div class="caja-direccion">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <span class="direccion-calle" id="textoDireccion">Cra. 13 #72-45</span>
                            <span class="direccion-ciudad">Bogotá, Colombia</span>
                        </div>
                    </div>
                    <button class="boton-ubicar" id="botonUbicar">
                        <i class="fa-solid fa-crosshairs"></i> Ajustar ubicación
                    </button>
                </div>
            </div>
            <!-- Fin de ubicacion -->
            <!-- Inicio de boton buscar tecnicos -->
            <button class="boton-buscar" id="botonBuscar">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>
                    <span class="buscar-titulo">Buscar técnicos disponibles</span>
                    <span class="buscar-texto">Te conectaremos con el mejor técnico</span>
                </span>
            </button>
            <!-- Mensaje cuando falta llenar algo -->
            <p class="mensaje-error" id="mensajeError"></p>
            <!-- Fin de boton buscar tecnicos -->
        </section>
        <!-- Fin de columna izquierda -->
        <!-- Inicio de columna derecha -->
        <aside class="columna-derecha">
            <!-- Inicio de resumen -->
            <!-- Se llena solo con lo que el usuario va eligiendo -->
            <div class="resumen">
                <h3>Resumen de tu solicitud</h3>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-solid fa-screwdriver-wrench"></i> Categoría</span>
                    <span class="resumen-valor" id="resumenCategoria">--</span>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-solid fa-wrench"></i> Problema</span>
                    <span class="resumen-valor" id="resumenProblema">--</span>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-solid fa-location-dot"></i> Dirección</span>
                    <span class="resumen-valor" id="resumenDireccion">Cra. 13 #72-45, Bogotá</span>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-regular fa-calendar"></i> Fecha</span>
                    <span class="resumen-valor" id="resumenFecha">Sin elegir</span>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-solid fa-bolt"></i> Urgencia</span>
                    <span class="resumen-valor" id="resumenUrgencia">Sin elegir</span>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-regular fa-image"></i> Fotos</span>
                    <span class="resumen-valor" id="resumenFotos">0 fotos</span>
                </div>
                <button class="boton-continuar" id="botonContinuar">
                    Continuar <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
            <!-- Fin de resumen -->
            <!-- Inicio de garantias -->
            <div class="garantias">
                <div class="garantia">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span class="garantia-titulo">Garantía</span>
                    <span class="garantia-texto">en todos los servicios</span>
                </div>
                <div class="garantia">
                    <i class="fa-solid fa-lock"></i>
                    <span class="garantia-titulo">Pagos</span>
                    <span class="garantia-texto">seguros y protegidos</span>
                </div>
                <div class="garantia">
                    <i class="fa-solid fa-headset"></i>
                    <span class="garantia-titulo">Soporte 24/7</span>
                    <span class="garantia-texto">siempre disponible</span>
                </div>
            </div>
            <!-- Fin de garantias -->
        </aside>
        <!-- Fin de columna derecha -->
    </main>
    <!-- Fin de contenido principal -->
    <script src="<?= recurso('scripts/cliente/pedido.js') ?>"></script>
    <script src="<?= recurso('scripts/cliente/descripcion.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
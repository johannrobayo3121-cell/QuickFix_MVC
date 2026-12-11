<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Configuraciones</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/configuraciones.css') ?>">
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
                <!-- Buscador -->
                <div class="buscador">
                    <input type="text" placeholder="Busca servicios, técnicos...">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div class="zona-usuario">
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
                            <a href="<?= url('cliente.configuraciones') ?>#panelConfiguraciones" class="activo"><i class="fa-solid fa-gear"></i> Configuraciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelNotificaciones"><i class="fa-regular fa-bell"></i> Notificaciones</a>
                            <a href="<?= url('cliente.configuraciones') ?>#panelAyuda"><i class="fa-regular fa-circle-question"></i> Centro de ayuda</a>
                            <hr>
                            <!--boton de cerrar -->     
                            <a href="#" class="cerrar-sesion" data-salir><i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión</a>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Fin barra superior -->
            <!-- Inicio titulo -->
            <div class="titulo-pagina">
                <h1>Configuraciones</h1>
                <p>Personaliza tu experiencia en Quick Fix</p>
            </div>
            <!-- Fin titulo -->
            <!-- Inicio pestañas -->
            <!-- data-panel dice que panel se muestra al tocarla -->
            <nav class="pestanas" role="tablist">
                <button class="pestana" data-panel="panelCuenta" role="tab">
                    <i class="fa-regular fa-user"></i> Cuenta
                </button>
                <button class="pestana activa" data-panel="panelConfiguraciones" role="tab">
                    <i class="fa-solid fa-gear"></i> Configuraciones
                </button>
                <button class="pestana" data-panel="panelNotificaciones" role="tab">
                    <i class="fa-regular fa-bell"></i> Notificaciones
                </button>
                <button class="pestana" data-panel="panelPrivacidad" role="tab">
                    <i class="fa-solid fa-shield-halved"></i> Privacidad
                </button>
                <button class="pestana" data-panel="panelAyuda" role="tab">
                    <i class="fa-regular fa-circle-question"></i> Ayuda
                </button>
            </nav>
            <!-- Fin pestañas -->
            <!--  Inicio panel CONFIGURACIONES  -->
            <section class="panel activo" id="panelConfiguraciones">
                <div class="cuadricula-paneles">
                    <!-- Inicio columna izquierda -->
                    <div class="columna">
                        <!-- Apariencia -->
                        <div class="tarjeta">
                            <div class="tarjeta-titulo">
                                <span class="tarjeta-icono"><i class="fa-solid fa-palette"></i></span>
                                <h2>Apariencia</h2>
                            </div>
                            <div class="fila fila-tema">
                                <div class="fila-textos">
                                    <strong>Tema de la aplicación</strong>
                                    <span>Elige cómo quieres ver Quick Fix</span>
                                </div>
                                <!-- Solo se puede elegir uno -->
                                <div class="opciones-tema">
                                    <button class="opcion-tema elegida" data-tema="claro">
                                        <i class="fa-regular fa-sun"></i>
                                        <span>Claro</span>
                                        <span class="circulo-tema"><i class="fa-solid fa-check"></i></span>
                                    </button>
                                    <button class="opcion-tema tema-oscuro" data-tema="oscuro">
                                        <i class="fa-regular fa-moon"></i>
                                        <span>Oscuro</span>
                                        <span class="circulo-tema"><i class="fa-solid fa-check"></i></span>
                                    </button>
                                </div>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Tipo de letra</strong>
                                    <span>Selecciona el estilo de letra de la aplicación</span>
                                </div>
                                <label class="selector">
                                    <span>Aa</span>
                                    <select class="guardar">
                                        <option>Poppins</option>
                                        <option>Inter</option>
                                        <option>Montserrat</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        <!-- Idioma -->
                        <div class="tarjeta">
                            <div class="tarjeta-titulo">
                                <span class="tarjeta-icono"><i class="fa-solid fa-globe"></i></span>
                                <h2>Idioma</h2>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Idioma de la aplicación</strong>
                                    <span>Selecciona tu idioma preferido</span>
                                </div>
                                <label class="selector">
                                    <select class="guardar">
                                        <option>Español</option>
                                        <option>English</option>
                                        <option>Português</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        <!-- Sonido y vibracion -->
                        <div class="tarjeta">
                            <div class="tarjeta-titulo">
                                <span class="tarjeta-icono"><i class="fa-solid fa-volume-high"></i></span>
                                <h2>Sonido y vibración</h2>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Sonidos de la app</strong>
                                    <span>Reproduce sonidos en acciones importantes</span>
                                </div>
                                <!-- Interruptor: es un checkbox con estilo -->
                                <label class="interruptor">
                                    <input type="checkbox" class="guardar" checked data-defecto="true">
                                    <span class="deslizador"></span>
                                </label>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Vibración</strong>
                                    <span>Vibra en notificaciones y acciones</span>
                                </div>
                                <label class="interruptor">
                                    <input type="checkbox" class="guardar" checked data-defecto="true">
                                    <span class="deslizador"></span>
                                </label>
                            </div>
                        </div>
                        <!-- Restablecer -->
                        <div class="tarjeta tarjeta-fila">
                            <span class="tarjeta-icono"><i class="fa-solid fa-rotate"></i></span>
                            <div class="fila-textos">
                                <strong>Restablecer configuraciones</strong>
                                <span>Vuelve a la configuración predeterminada de la aplicación</span>
                            </div>
                            <button class="boton-borde" id="botonRestablecer">Restablecer</button>
                        </div>
                    </div>
                    <!-- Fin columna izquierda -->
                    <!-- Inicio columna derecha -->
                    <div class="columna">
                        <!-- Otras preferencias -->
                        <div class="tarjeta">
                            <div class="tarjeta-titulo">
                                <span class="tarjeta-icono"><i class="fa-solid fa-sliders"></i></span>
                                <h2>Otras preferencias</h2>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Modo de ahorro de datos</strong>
                                    <span>Reduce el consumo de datos móviles</span>
                                </div>
                                <label class="interruptor">
                                    <input type="checkbox" class="guardar" data-defecto="false">
                                    <span class="deslizador"></span>
                                </label>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Ubicación precisa</strong>
                                    <span>Permite mejorar la precisión de tu ubicación</span>
                                </div>
                                <label class="interruptor">
                                    <input type="checkbox" class="guardar" checked data-defecto="true">
                                    <span class="deslizador"></span>
                                </label>
                            </div>
                            <!-- Barra para el tamaño del texto -->
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Tamaño del texto</strong>
                                    <span id="textoTamano">Mediano</span>
                                </div>
                                <div class="caja-rango">
                                    <span class="letra-chica">A</span>
                                    <input type="range" id="rangoTamano" class="guardar" min="1" max="5" value="3" data-defecto="3">
                                    <span class="letra-grande">A</span>
                                </div>
                            </div>
                        </div>
                        <!-- Privacidad rapida -->
                        <div class="tarjeta">
                            <div class="tarjeta-titulo">
                                <span class="tarjeta-icono"><i class="fa-solid fa-shield-halved"></i></span>
                                <h2>Privacidad</h2>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Perfil público</strong>
                                    <span>Permite que otros usuarios vean tu perfil</span>
                                </div>
                                <label class="interruptor">
                                    <input type="checkbox" class="guardar" checked data-defecto="true">
                                    <span class="deslizador"></span>
                                </label>
                            </div>
                            <div class="fila">
                                <div class="fila-textos">
                                    <strong>Mostrar actividad</strong>
                                    <span>Permite que otros vean tu actividad reciente</span>
                                </div>
                                <label class="interruptor">
                                    <input type="checkbox" class="guardar" checked data-defecto="true">
                                    <span class="deslizador"></span>
                                </label>
                            </div>
                            <button class="fila fila-boton" data-ir="panelPrivacidad">
                                <div class="fila-textos">
                                    <strong>Datos de ubicación</strong>
                                    <span>Controla cómo usamos tu información de ubicación</span>
                                </div>
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                        <!-- Cerrar sesion -->
                        <div class="tarjeta tarjeta-fila tarjeta-roja">
                            <span class="tarjeta-icono icono-rojo"><i class="fa-solid fa-right-from-bracket"></i></span>
                            <div class="fila-textos">
                                <strong>Cerrar sesión</strong>
                                <span>Salir de tu cuenta actual</span>
                            </div>
                            <button class="boton-rojo" id="botonCerrarSesion">Cerrar sesión</button>
                        </div>
                    </div>
                    <!-- Fin columna derecha -->
                </div>
            </section>
            <!--  Fin panel CONFIGURACIONES  -->
            <!--  Inicio panel CUENTA  -->
            <section class="panel" id="panelCuenta">
                <div class="tarjeta">
                    <div class="cuenta-encabezado">
                        <img src="https://i.pravatar.cc/150?img=12" alt="Foto de perfil" class="cuenta-foto">
                        <div>
                            <h2><?= escapar($nombre) ?></h2>
                            <span class="etiqueta-azul"><i class="fa-solid fa-circle-check"></i> Cliente frecuente</span>
                        </div>
                        <button class="boton-borde"><i class="fa-solid fa-camera"></i> Cambiar foto</button>
                    </div>
                    <div class="cuadricula-campos">
                        <label class="campo">Nombre
                            <input type="text" value="<?= escapar($nombre) ?>">
                        </label>
                        <label class="campo">Correo electrónico
                            <input type="email" value="<?= escapar($correo) ?>">
                        </label>
                        <label class="campo">Celular
                            <input type="tel" value="<?= escapar($telefono) ?>">
                        </label>
                        <label class="campo">Dirección principal
                            <input type="text" value="<?= escapar($direccion) ?>">
                        </label>
                    </div>
                    <button class="boton-principal" id="botonGuardarCuenta">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar cambios
                    </button>
                </div>
            </section>
            <!--  Fin panel CUENTA  -->
            <!--  Inicio panel NOTIFICACIONES  -->
            <section class="panel" id="panelNotificaciones">
                <div class="tarjeta">
                    <div class="tarjeta-titulo">
                        <span class="tarjeta-icono"><i class="fa-regular fa-bell"></i></span>
                        <h2>¿Qué quieres que te avisemos?</h2>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Estado de mis servicios</strong><span>Cuando el técnico acepta, va en camino o llega</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar" checked><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Mensajes del técnico</strong><span>Avisos cuando te escriben por el chat</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar" checked><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Promociones y descuentos</strong><span>Ofertas especiales de Quick Fix</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar"><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Correo electrónico</strong><span>Recibe un resumen de tus servicios</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar" checked><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Mensajes de texto (SMS)</strong><span>Solo para avisos importantes</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar"><span class="deslizador"></span></label>
                    </div>
                </div>
            </section>
            <!--  Fin panel NOTIFICACIONES  -->
            <!--  Inicio panel PRIVACIDAD  -->
            <section class="panel" id="panelPrivacidad">
                <div class="tarjeta">
                    <div class="tarjeta-titulo">
                        <span class="tarjeta-icono"><i class="fa-solid fa-location-dot"></i></span>
                        <h2>Datos de ubicación</h2>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Usar mi ubicación</strong><span>Para encontrar técnicos cerca de ti</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar" checked><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Compartir ubicación con el técnico</strong><span>Solo mientras tienes un servicio activo</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar" checked><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Guardar historial de direcciones</strong><span>Para pedir más rápido la próxima vez</span></div>
                        <label class="interruptor"><input type="checkbox" class="guardar"><span class="deslizador"></span></label>
                    </div>
                    <div class="fila">
                        <div class="fila-textos"><strong>Descargar mis datos</strong><span>Recibe una copia de tu información</span></div>
                        <button class="boton-borde" id="botonDescargarDatos">Solicitar</button>
                    </div>
                </div>
            </section>
            <!--  Fin panel PRIVACIDAD  -->
            <!--  Inicio panel AYUDA  -->
            <!-- Preguntas frecuentes: se abren y se cierran solas (etiqueta details) -->
            <section class="panel" id="panelAyuda">
                <div class="tarjeta">
                    <div class="tarjeta-titulo">
                        <span class="tarjeta-icono"><i class="fa-regular fa-circle-question"></i></span>
                        <h2>Preguntas frecuentes</h2>
                    </div>
                    <details class="pregunta">
                        <summary>¿Cómo solicito un técnico?</summary>
                        <p>En el inicio elige la categoría, el problema, llena los detalles y escoge el técnico en el mapa.</p>
                    </details>
                    <details class="pregunta">
                        <summary>¿Cómo funciona la garantía?</summary>
                        <p>Todos los servicios tienen 30 días de garantía. Si algo falla, el técnico vuelve sin costo.</p>
                    </details>
                    <details class="pregunta">
                        <summary>¿Puedo cancelar un servicio?</summary>
                        <p>Sí, desde la pantalla de seguimiento con el botón "Cancelar servicio".</p>
                    </details>
                    <details class="pregunta">
                        <summary>¿Qué métodos de pago aceptan?</summary>
                        <p>Efectivo, Nequi, Daviplata, transferencia y tarjeta si el técnico tiene datáfono.</p>
                    </details>
                    <button class="boton-principal" id="botonContactar">
                        <i class="fa-solid fa-headset"></i> Hablar con soporte
                    </button>
                </div>
            </section>
            <!--  Fin panel AYUDA  -->
            <!-- Pie de pagina -->
            <footer class="pie">
                <span>© 2026 Quick Fix. Todos los derechos reservados.</span>
                <span><a href="#">Términos y condiciones</a> · <a href="#">Política de privacidad</a></span>
            </footer>
        </main>
        <!-- Fin lado derecho -->

        <!-- Fondo oscuro para el menu en celular -->
        <div class="fondo-oscuro" id="fondoOscuro"></div>
    </div>
    <!-- Inicio ventana cerrar sesion -->
    <div class="fondo-ventana" id="ventanaCerrar" hidden>
        <div class="ventana">
            <span class="icono-ventana"><i class="fa-solid fa-right-from-bracket"></i></span>
            <h3>¿Cerrar sesión?</h3>
            <p>Tendrás que volver a ingresar tu correo y contraseña.</p>
            <div class="ventana-botones">
                <button class="boton-borde" id="botonQuedarme">Quedarme</button>
                <a href="#" class="boton-rojo" data-salir>Sí, cerrar sesión</a>
            </div>
        </div>
    </div>
    <!-- Fin ventana cerrar sesion -->
    <!-- Aviso pequeño de "Cambios guardados" -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <script src="<?= recurso('scripts/cliente/configuraciones.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Técnicos disponibles</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/encontrar-tecnico.css') ?>">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/pedido.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <!-- Inicio de barra superior -->
    <!-- Barra oscura: volver, logo, pasos y usuario -->
    <header class="barra-superior">
        <div class="barra-izquierda">
            <button class="boton-volver" id="botonVolver" aria-label="Volver">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix" class="logo" onerror="this.style.display='none'">
        </div>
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
            <div class="paso hecho">
                <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                <span>Detalles</span>
            </div>
            <div class="paso-linea hecha"></div>
            <div class="paso activo">
                <div class="paso-circulo"><i class="fa-solid fa-user"></i></div>
                <span>Técnico</span>
            </div>
            <div class="paso-linea"></div>
            <div class="paso">
                <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                <span>Confirmación</span>
            </div>
        </div>
        <!-- Fin de pasos -->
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
        <!-- Inicio de titulo -->
        <div class="titulo-pagina">
            <div>
                <h1>Técnicos disponibles <span class="texto-neon">cerca de ti</span></h1>
                <!-- El JS pone aqui la categoria y el problema que eligio antes -->
                <p class="servicio-elegido">
                    <i class="fa-solid fa-screwdriver-wrench" id="iconoCategoria"></i>
                    <span id="textoCategoria">Categoría</span>
                    <span class="separador">•</span>
                    <span id="textoProblema">Problema</span>
                </p>
            </div>
            <!-- Cuadro de tiempo de respuesta -->
            <div class="cuadro-respuesta">
                <i class="fa-solid fa-bolt"></i>
                <div>
                    <span class="respuesta-texto">Responde en</span>
                    <span class="respuesta-tiempo" id="tiempoRespuesta">-- min</span>
                </div>
            </div>
        </div>
        <!-- Fin de titulo -->
        <!-- Inicio de mapa -->
        <!-- Ocupa casi toda la pantalla. Todo lo de adentro va encima del mapa -->
        <section class="mapa" id="mapa">
            <!-- Inicio de dibujo del mapa -->
            <!-- Calles, avenidas y parques hechos con CSS (no es un mapa real) -->
            <div class="mapa-dibujo">
                <div class="calles"></div>
                <div class="avenida avenida-1"></div>
                <div class="avenida avenida-2"></div>
                <div class="avenida avenida-3"></div>
                <div class="parque parque-1"></div>
                <div class="parque parque-2"></div>
                <div class="parque parque-3"></div>
            </div>
            <!-- Nombres de los barrios -->
            <span class="barrio" style="left: 30%; top: 16%;">LA CASTELLANA</span>
            <span class="barrio" style="left: 84%; top: 10%;">CHAPINERO</span>
            <span class="barrio" style="left: 14%; top: 46%;">TEUSAQUILLO</span>
            <span class="barrio" style="left: 68%; top: 54%;">QUINTA CAMACHO</span>
            <span class="barrio" style="left: 10%; top: 78%;">NIZA</span>
            <span class="barrio" style="left: 38%; top: 88%;">CHICÓ NORTE</span>
            <span class="barrio" style="left: 86%; top: 86%;">EL LAGO</span>
            <!-- Fin de dibujo del mapa -->
            <!-- Inicio de punto del usuario -->
            <!-- Las 3 ondas hacen la animacion de sonar -->
            <div class="punto-usuario" id="puntoUsuario">
                <span class="etiqueta-usuario">Tu ubicación</span>
                <span class="onda"></span>
                <span class="onda"></span>
                <span class="onda"></span>
                <span class="centro-usuario"></span>
            </div>
            <!-- Fin de punto del usuario -->
            <!-- Aqui el JS pone los pines de los tecnicos uno por uno -->
            <div class="capa-pines" id="capaPines"></div>
            <!-- Inicio de aviso de busqueda -->
            <div class="aviso-busqueda" id="avisoBusqueda">
                <span class="circulo-carga"></span>
                <span id="textoBusqueda">Buscando técnicos cerca de ti...</span>
            </div>
            <!-- Fin de aviso de busqueda -->
            <!-- Inicio de botones del mapa -->
            <div class="botones-mapa">
                <button class="boton-mapa" id="botonBuscarOtraVez" aria-label="Buscar otra vez" title="Buscar otra vez">
                    <i class="fa-solid fa-crosshairs"></i>
                </button>
                <button class="boton-mapa" id="botonCerrarTarjetaMapa" aria-label="Ver mi ubicación" title="Mi ubicación">
                    <i class="fa-solid fa-location-arrow"></i>
                </button>
            </div>
            <!-- Fin de botones del mapa -->
            <!-- Inicio de tarjeta de informacion del tecnico -->
            <!-- Aparece al darle clic a un tecnico. El JS la llena -->
            <div class="tarjeta-info" id="tarjetaInfo">
                <button class="cerrar-tarjeta" id="cerrarTarjeta" aria-label="Cerrar">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="info-encabezado">
                    <img src="" alt="Foto del técnico" class="info-foto" id="infoFoto">
                    <div>
                        <h3>
                            <span id="infoNombre">Nombre</span>
                            <i class="fa-solid fa-circle-check verificado"></i>
                        </h3>
                        <p class="info-especialidad" id="infoEspecialidad">Especialidad</p>
                        <p class="info-cubre" id="infoCubre" hidden></p>
                        <p class="info-calificacion">
                            <i class="fa-solid fa-star"></i>
                            <strong id="infoCalificacion">0</strong>
                            <span id="infoResenas">(0 reseñas)</span>
                        </p>
                    </div>
                </div>
                <!-- Datos rapidos del tecnico -->
                <div class="info-datos">
                    <div class="dato">
                        <i class="fa-solid fa-briefcase"></i>
                        <strong id="infoExperiencia">0 años</strong>
                        <span>Experiencia</span>
                    </div>
                    <div class="dato">
                        <i class="fa-solid fa-location-dot"></i>
                        <strong id="infoDistancia">0 km</strong>
                        <span>De ti</span>
                    </div>
                    <div class="dato">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <strong id="infoServicios">0</strong>
                        <span>Servicios</span>
                    </div>
                </div>
                <div class="info-llegada">
                    <span><i class="fa-regular fa-clock"></i> Llega en <strong id="infoMinutos">0 min</strong></span>
                    <span class="info-precio" id="infoPrecio">$0</span>
                </div>
                <button class="boton-elegir" id="botonElegir">
                    Elegir este técnico <i class="fa-solid fa-check"></i>
                </button>
            </div>
            <!-- Fin de tarjeta de informacion del tecnico -->
            <!-- Inicio de boton ver tecnicos -->
            <!-- Abre el panel de abajo con las tarjetas -->
            <button class="boton-ver-tecnicos" id="botonVerTecnicos" disabled>
                <i class="fa-solid fa-users"></i>
                <span id="textoVerTecnicos">Buscando...</span>
                <i class="fa-solid fa-chevron-up"></i>
            </button>
            <!-- Fin de boton ver tecnicos -->
            <!-- Inicio de panel de tecnicos -->
            <!-- Sube desde abajo del mapa cuando se toca "Ver técnicos" -->
            <div class="panel-tecnicos" id="panelTecnicos">
                <div class="panel-encabezado">
                    <div>
                        <h2>Elige al técnico que <span class="texto-azul">mejor se adapte</span></h2>
                        <p>Precios aproximados</p>
                    </div>
                    <div class="panel-acciones">
                        <!-- Ordenar la lista -->
                        <label class="ordenar">
                            <i class="fa-solid fa-sliders"></i>
                            <select id="selectorOrdenar">
                                <option value="minutos">Más rápido</option>
                                <option value="calificacion">Mejor calificado</option>
                                <option value="precio">Menor precio</option>
                            </select>
                        </label>
                        <button class="boton-cerrar-panel" id="botonCerrarPanel" aria-label="Cerrar lista">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                </div>
                <!-- Aqui el JS pone las tarjetas de los tecnicos -->
                <div class="lista-tecnicos" id="listaTecnicos"></div>
                <!-- Inicio de barra solicitar -->
                <!-- Aparece cuando se elige un tecnico -->
                <button class="barra-solicitar" id="barraSolicitar" disabled>
                    <span class="solicitar-icono"><i class="fa-solid fa-bolt"></i></span>
                    <span class="solicitar-textos">
                        <span class="solicitar-titulo" id="solicitarTitulo">Elige un técnico</span>
                        <span class="solicitar-detalle" id="solicitarDetalle">Toca un técnico en el mapa o en la lista</span>
                    </span>
                    <i class="fa-solid fa-arrow-right solicitar-flecha"></i>
                </button>
                <!-- Fin de barra solicitar -->
            </div>
            <!-- Fin de panel de tecnicos -->
        </section>
        <!-- Fin de mapa -->
    </main>
    <!-- Fin de contenido principal -->
    <script src="<?= recurso('scripts/cliente/pedido.js') ?>"></script>
    <script src="<?= recurso('scripts/cliente/encontrar-tecnico.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Servicios cerca de ti</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="<?= recurso('estilos/tecnico-mapa.css') ?>">
</head>
<body>
    <!-- Inicio barra superior -->
    <header class="barra-superior">
        <div class="barra-izquierda">
            <!-- LINK: volver al inicio del tecnico -->
            <a href="<?= url('panel') ?>" class="boton-volver" aria-label="Volver"><i class="fa-solid fa-arrow-left"></i></a>
            <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Quick Fix" class="logo">
            <div class="titulo">
                <h1>Servicios cerca de ti</h1>
                <p><i class="fa-solid fa-bolt"></i> Electricidad · Chapinero, Bogotá</p>
            </div>
        </div>
        <div class="barra-derecha">
            <!-- Estado conectado con el tiempo -->
            <span class="estado-conectado"><span class="punto-vivo"></span> Conectado <b id="tiempoConectado">00:00</b></span>
            <!-- LINK: al desconectarte vuelve al inicio del tecnico -->
            <a href="<?= url('panel') ?>" class="boton-desconectar"><i class="fa-solid fa-power-off"></i> <span>Desconectarme</span></a>
            <img src="https://i.pravatar.cc/100?img=59" alt="Foto de <?= escapar($nombre) ?>" title="<?= escapar($nombre) ?> · <?= escapar($especialidad) ?>" class="foto-tecnico">
        </div>
    </header>
    <!-- Fin barra superior -->
    <!-- Inicio contenedor del mapa -->
    <main class="contenedor-mapa">
        <!-- Aqui Leaflet dibuja el mapa de Bogota -->
        <div id="mapa" class="mapa"></div>
        <!-- Inicio aviso de busqueda -->
        <div class="aviso-busqueda" id="avisoBusqueda">
            <span class="radar"><i class="fa-solid fa-satellite-dish"></i></span>
            <span id="textoBusqueda">Buscando servicios de electricidad cerca de ti...</span>
        </div>
        <!-- Fin aviso de busqueda -->
        <!-- Inicio tarjeta del servicio -->
        <!-- Aparece al tocar un servicio del mapa o de la lista. El JS llena los datos -->
        <article class="tarjeta-servicio" id="tarjetaServicio" hidden>
            <button class="boton-cerrar" id="cerrarTarjeta" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
            <!-- Encabezado: problema y urgencia -->
            <div class="tarjeta-encabezado">
                <span class="tarjeta-icono"><i class="fa-solid fa-bolt" id="tarjetaIcono"></i></span>
                <div>
                    <span class="etiqueta-categoria">Electricidad</span>
                    <h2 id="tarjetaProblema">--</h2>
                </div>
            </div>
            <span class="etiqueta-urgencia" id="tarjetaUrgencia">--</span>
            <!-- Cliente -->
            <div class="tarjeta-cliente">
                <img src="" alt="" id="tarjetaFoto">
                <div>
                    <strong id="tarjetaCliente">--</strong>
                    <span><i class="fa-solid fa-star"></i> <b id="tarjetaCalificacion">--</b> · Cliente verificado</span>
                </div>
            </div>
            <!-- Lo que escribio el cliente -->
            <p class="tarjeta-descripcion" id="tarjetaDescripcion">--</p>
            <!-- Datos del servicio -->
            <div class="tarjeta-datos">
                <div><i class="fa-solid fa-route"></i><span>Distancia</span><strong id="tarjetaDistancia">--</strong></div>
                <div><i class="fa-regular fa-clock"></i><span>Llegas en</span><strong id="tarjetaMinutos">--</strong></div>
                <div><i class="fa-regular fa-calendar"></i><span>Cuándo</span><strong id="tarjetaCuando">--</strong></div>
                <div><i class="fa-regular fa-image"></i><span>Fotos</span><strong id="tarjetaFotos">--</strong></div>
            </div>
            <p class="tarjeta-direccion"><i class="fa-solid fa-location-dot"></i> <span id="tarjetaBarrio">--</span> · <small>La dirección exacta aparece cuando el cliente te acepte</small></p>
            <!-- Precio y postularse -->
            <div class="zona-postular" id="zonaPostular">
                <div class="precio-ofrecido">
                    <span>El cliente ofrece</span>
                    <strong id="tarjetaPago">--</strong>
                </div>
                <label class="campo-precio">
                    <span>Tu precio</span>
                    <input type="number" id="precioPropuesto" min="20000" step="1000">
                </label>
            </div>
            <button class="boton-postular" id="botonPostular"><i class="fa-solid fa-hand"></i> Postularme</button>
            <p class="texto-postulado" id="textoPostulado" hidden><i class="fa-solid fa-circle-check"></i> Te postulaste. Esperando la respuesta del cliente...</p>
        </article>
        <!-- Fin tarjeta del servicio -->
        <!-- Inicio boton para ver la lista -->
        <button class="boton-ver-servicios" id="botonVerServicios">
            <i class="fa-solid fa-list"></i> Ver servicios <span class="contador" id="contadorServicios">0</span>
        </button>
        <!-- Fin boton para ver la lista -->
        <!-- Inicio panel de servicios -->
        <!-- Lista de todos los servicios en tarjetitas. Se abre desde abajo -->
        <section class="panel-servicios" id="panelServicios">
            <div class="panel-encabezado">
                <h2>Servicios disponibles <span class="texto-agua" id="totalPanel">0</span></h2>
                <!-- data-filtro: el JS ordena o filtra con esto -->
                <div class="filtros">
                    <button class="filtro activo" data-filtro="todos">Todos</button>
                    <button class="filtro" data-filtro="urgentes"><i class="fa-solid fa-fire"></i> Urgentes</button>
                    <button class="filtro" data-filtro="cerca"><i class="fa-solid fa-location-arrow"></i> Más cerca</button>
                    <button class="filtro" data-filtro="pago"><i class="fa-solid fa-sack-dollar"></i> Mejor pago</button>
                </div>
                <button class="boton-cerrar-panel" id="cerrarPanel" aria-label="Cerrar lista"><i class="fa-solid fa-chevron-down"></i></button>
            </div>
            <div class="lista-servicios" id="listaServicios"></div>
        </section>
        <!-- Fin panel de servicios -->
    </main>
    <!-- Fin contenedor del mapa -->
    <!-- Inicio ventana cliente acepto -->
    <div class="fondo-ventana" id="ventanaAceptado" hidden>
        <div class="ventana">
            <div class="ventana-icono"><i class="fa-solid fa-circle-check"></i></div>
            <h2>¡<span id="aceptadoCliente">--</span> te eligió!</h2>
            <p>Aceptó tu postulación. Ponte en camino lo antes posible.</p>
            <div class="ventana-datos">
                <div><span>Servicio</span><strong id="aceptadoProblema">--</strong></div>
                <div><span>Barrio</span><strong id="aceptadoBarrio">--</strong></div>
                <div><span>Pago acordado</span><strong id="aceptadoPrecio">--</strong></div>
                <div><span>Llegas en</span><strong id="aceptadoMinutos">--</strong></div>
            </div>
            <!-- El link de este boton se pone en el JS (paginaServicio) -->
            <a href="#" class="boton-ir" id="botonIrServicio"><i class="fa-solid fa-location-arrow"></i> Ir al servicio</a>
            <button class="boton-seguir" id="botonSeguirViendo">Seguir viendo servicios</button>
        </div>
    </div>
    <!-- Fin ventana cliente acepto -->
    <!-- Aviso pequeño que aparece abajo -->
    <div class="aviso-flotante" id="avisoFlotante" role="status"></div>
    <!-- Libreria del mapa (va antes de nuestro JS) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="<?= recurso('scripts/tecnico-mapa.js') ?>"></script>
</body>
</html>
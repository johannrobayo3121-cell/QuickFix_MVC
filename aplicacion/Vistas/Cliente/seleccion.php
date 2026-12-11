<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Nueva solicitud</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/seleccion.css') ?>">
    <link rel="stylesheet" href="<?= recurso('estilos/cliente/seleccion-multiple.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <!-- Inicio de encabezado azul -->
    <!-- Es la franja azul de arriba: tiene el titulo, el cuadro de lo seleccionado y el usuario -->
    <header class="encabezado">
        <!-- Inicio de barra superior -->
        <div class="barra-superior">
            <a href="<?= url('panel') ?>" class="boton-volver">
                <i class="fa-solid fa-arrow-left"></i> Volver al inicio
            </a>
            <div class="zona-usuario">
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
        <!-- Inicio de titulo y seleccion -->
        <div class="encabezado-contenido">
            <!-- Titulo de la pagina -->
            <div class="encabezado-texto">
                <h1>Nueva solicitud de servicio</h1>
                <p>Baja por cada problemática y marca todos los problemas que tienes.</p>
            </div>
            <!-- Cuadro de lo seleccionado: cuenta los problemas elegidos -->
            <div class="cuadro-seleccion" id="cuadroSeleccion">
                <div class="seleccion-icono" id="seleccionIcono">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div class="seleccion-datos">
                    <span class="seleccion-etiqueta"><?= count($categoriasElegidas) ?> <?= count($categoriasElegidas) === 1 ? 'problemática' : 'problemáticas' ?> · Problemas seleccionados</span>
                    <span class="seleccion-nombre" id="seleccionNombre">Aún no has elegido</span>
                    <a href="<?= url('panel') ?>" class="cambiar-categoria">
                        Cambiar problemáticas <i class="fa-solid fa-pen"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- Fin de titulo y seleccion -->
    </header>
    <!-- Fin de encabezado azul -->
    <!-- Inicio de contenido principal -->
    <!-- 2 columnas: izquierda (una seccion por problematica) y derecha (resumen) -->
    <main class="contenido-principal">
        <!-- Inicio de columna izquierda -->
        <section class="columna-izquierda">
            <!-- Inicio de pasos -->
            <!-- Los 5 pasos de la solicitud. "hecho" = ya pasó, "activo" = donde va -->
            <div class="pasos">
                <div class="paso hecho">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>1. Categoría</span>
                </div>
                <div class="paso-linea hecha"></div>
                <div class="paso activo">
                    <div class="paso-circulo"><i class="fa-solid fa-wrench"></i></div>
                    <span>2. Problema</span>
                </div>
                <div class="paso-linea"></div>
                <div class="paso">
                    <div class="paso-circulo"><i class="fa-regular fa-clipboard"></i></div>
                    <span>3. Detalles</span>
                </div>
                <div class="paso-linea"></div>
                <div class="paso">
                    <div class="paso-circulo"><i class="fa-regular fa-user"></i></div>
                    <span>4. Técnico</span>
                </div>
                <div class="paso-linea"></div>
                <div class="paso">
                    <div class="paso-circulo"><i class="fa-solid fa-check"></i></div>
                    <span>5. Confirmación</span>
                </div>
            </div>
            <!-- Fin de pasos -->
            <!-- Inicio de atajos a cada problematica -->
            <!-- Cada atajo baja hasta su seccion y muestra cuantos problemas lleva -->
            <nav class="atajos-problematicas" aria-label="Problemáticas elegidas">
                <?php foreach ($categoriasElegidas as $posicion => $categoria): ?>
                    <a href="#problematica-<?= $posicion ?>" class="atajo color-<?= escapar($categoria['color']) ?>" data-seccion="<?= $posicion ?>">
                        <i class="fa-solid <?= escapar($categoria['icono']) ?>"></i>
                        <span><?= escapar($categoria['nombre']) ?></span>
                        <strong class="atajo-cuenta">0</strong>
                    </a>
                <?php endforeach; ?>
            </nav>
            <!-- Fin de atajos a cada problematica -->
            <?php foreach ($categoriasElegidas as $posicion => $categoria): ?>
            <!-- Inicio de seccion de <?= escapar($categoria['nombre']) ?> -->
            <div class="seccion-problemas seccion-multiple color-<?= escapar($categoria['color']) ?>" id="problematica-<?= $posicion ?>" data-categoria="<?= escapar($categoria['nombre']) ?>" data-icono="<?= escapar($categoria['icono']) ?>">
                <!-- Titulo de la problematica -->
                <div class="problemas-encabezado">
                    <div class="problemas-icono"><i class="fa-solid <?= escapar($categoria['icono']) ?>"></i></div>
                    <div class="problemas-titulo">
                        <span class="problemas-numero">Problemática <?= $posicion + 1 ?> de <?= count($categoriasElegidas) ?></span>
                        <h2><?= escapar($categoria['nombre']) ?></h2>
                        <p><?= escapar($categoria['texto']) ?> Puedes marcar varios.</p>
                    </div>
                    <div class="problemas-acciones">
                        <span class="contador-seccion"><strong>0</strong> elegidos</span>
                        <button type="button" class="boton-quitar-todo" hidden>Quitar todos</button>
                    </div>
                </div>
                <!-- Inicio de cuadricula de problemas -->
                <div class="cuadricula-problemas">
                    <?php foreach ($categoria['problemas'] as $problema): ?>
                    <button type="button" class="tarjeta-problema" data-nombre="<?= escapar($problema['nombre']) ?>" data-icono="<?= escapar($problema['icono']) ?>" aria-pressed="false">
                        <div class="problema-imagen">
                            <img src="<?= recurso($problema['imagen']) ?>" alt="" loading="lazy" onerror="this.style.display='none'">
                        </div>
                        <div class="problema-icono"><i class="fa-solid <?= escapar($problema['icono']) ?>"></i></div>
                        <span class="problema-nombre"><?= escapar($problema['nombre']) ?></span>
                        <span class="marca-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <?php endforeach; ?>
                </div>
                <!-- Fin de cuadricula de problemas -->
                <!-- Inicio de otro problema -->
                <div class="fila-inferior">
                    <button type="button" class="tarjeta-otro tarjeta-problema" data-nombre="Otro problema de <?= escapar(mb_strtolower($categoria['nombre'])) ?>" data-icono="fa-ellipsis" aria-pressed="false">
                        <div class="otro-icono"><i class="fa-solid fa-ellipsis"></i></div>
                        <div>
                            <span class="otro-titulo">Otro problema</span>
                            <span class="otro-texto">Cuéntanos tu caso en la siguiente página</span>
                        </div>
                        <span class="marca-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <div class="aviso-verificados">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <span class="aviso-titulo">Técnicos verificados en <?= escapar(mb_strtolower($categoria['nombre'])) ?></span>
                            <span class="aviso-texto">Tu seguridad es nuestra prioridad</span>
                        </div>
                    </div>
                </div>
                <!-- Fin de otro problema -->
            </div>
            <!-- Fin de seccion de <?= escapar($categoria['nombre']) ?> -->
            <?php endforeach; ?>
        </section>
        <!-- Fin de columna izquierda -->
        <!-- Inicio de columna derecha -->
        <aside class="columna-derecha">
            <!-- Inicio de resumen -->
            <!-- Se llena solo con los problemas elegidos, agrupados por problematica -->
            <div class="resumen resumen-fijo">
                <h3>Resumen de tu solicitud</h3>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-solid fa-layer-group"></i> Problemáticas</span>
                    <span class="resumen-valor"><?= count($categoriasElegidas) ?></span>
                </div>
                <div class="resumen-grupos" id="resumenGrupos">
                    <p class="resumen-vacio">Marca al menos un problema en cada problemática.</p>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-solid fa-location-dot"></i> Dirección</span>
                    <span class="resumen-valor" id="resumenDireccion">Cra. 13 #72-45, Bogotá</span>
                </div>
                <div class="resumen-fila">
                    <span class="resumen-etiqueta"><i class="fa-regular fa-calendar"></i> Fecha</span>
                    <span class="resumen-valor" id="resumenFecha">--</span>
                </div>
                <p class="aviso-faltan" id="avisoFaltan"></p>
                <!-- Boton continuar: se activa cuando cada problematica tiene al menos 1 problema -->
                <button class="boton-continuar" id="botonContinuar" disabled>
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
                    <i class="fa-regular fa-clock"></i>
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
    <script src="<?= recurso('scripts/cliente/seleccion-multiple.js') ?>"></script>
    <!-- Inicio de cerrar sesion (POST seguro con CSRF) -->
    <form method="post" action="<?= url('acceso.salir') ?>" id="formularioSalir" hidden><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>"></form>
    <script>document.querySelectorAll("[data-salir]").forEach(function (enlace) { enlace.addEventListener("click", function (evento) { evento.preventDefault(); document.getElementById("formularioSalir").submit(); }); });</script>
    <!-- Fin de cerrar sesion -->
</body>
</html>
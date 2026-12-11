<?php
// Inicio de videos del modo administrador
// Pon tus videos en publico/recursos/multimedia/ con estos nombres (o cambia los nombres aqui).
// Mientras no existan, se usan los videos que ya tiene el ingreso.
$videoAdminIzquierda = 'multimedia/admin-izquierda.mp4';
$videoAdminDerecha = 'multimedia/admin-derecha.mp4';
$carpetaPublica = dirname(__DIR__, 3) . '/publico/recursos/';
if (!is_file($carpetaPublica . $videoAdminIzquierda)) $videoAdminIzquierda = 'multimedia/1.mp4';
if (!is_file($carpetaPublica . $videoAdminDerecha)) $videoAdminDerecha = 'multimedia/video2.mp4';
// Fin de videos del modo administrador
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Login</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link rel="stylesheet" href="<?= recurso('estilos/ingreso.css') ?>">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
<style>.quickfix-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:10px 12px;margin:8px 0;font-size:13px;line-height:1.4}.selector-rol{gap:6px}.rol-boton{font-size:12px;padding:0 8px}.quickfix-exito{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;border-radius:8px;padding:10px 12px;margin:8px 0;font-size:13px;line-height:1.4}.enlace-registro[hidden]{display:none!important}.enlace-registro{text-align:center;font-size:13px;margin-top:12px}.enlace-registro a{font-weight:600;color:inherit;text-decoration:underline}</style>
</head>
<body data-rol-inicial="<?= (int) $rolElegido ?>">
    <!-- Inicio de boton volver al inicio -->
    <a href="<?= url('inicio') ?>" class="volver-inicio"><i class='bx bx-arrow-left'></i> Volver al inicio</a>
    <!-- Fin de boton volver al inicio -->
    <div class="encabezado">
        <!-- Fondo animado con la linea y los dos videos -->
        <span class="animacion-defondo">
            <video class="video-cliente" autoplay muted loop playsinline>
                <source src="<?= recurso('multimedia/video2.mp4') ?>" type="video/mp4">
            </video>
            <video class="video-tecnico" autoplay muted loop playsinline>
                <source src="<?= recurso('multimedia/1.mp4') ?>" type="video/mp4">
            </video>
        </span>
        <!--  Formulario CLIENTE (izquierda)  -->
        <div class="cuadro-formulario parte-cliente">
            <div class="encabezado-form animasion" style="--i:0; --j:20;">
                <div class="avatar-form">
                    <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
                    fill="#ffffff" viewBox="2 2 20 20" >
                    <!--Boxicons v3.0.8 https://boxicons.com | License  https://docs.boxicons.com/free-->
                    <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5m0-8c1.65 0 3 1.35 3 3s-1.35 3-3 3-3-1.35-3-3 1.35-3 3-3M4 22h16c.55 0 1-.45 1-1v-1c0-3.86-3.14-7-7-7h-4c-3.86 0-7 3.14-7 7v1c0 .55.45 1 1 1m6-7h4c2.76 0 5 2.24 5 5H5c0-2.76 2.24-5 5-5"></path>
                    </svg>
                </div>
                <h2>Iniciar Sesión</h2>
                <p class="subtitulo">Acceso exclusivo para clientes</p>
            </div>

            <div class="enlace-tecnico animasion" style="--i:1; --j:21;">
                <div class="selector-rol">
                    <button type="button" class="rol-boton" data-rol="1">Cliente</button>
                    <button type="button" class="rol-boton" data-rol="3">Admin</button>
                    <button type="button" class="rol-boton" data-rol="2">Técnico</button>
                </div>
            </div>

            <form method="post" action="<?= url('acceso.ingresar') ?>" id="formulario-ingreso-cliente">
                <input type="hidden" name="rol" id="rol-cliente" value="1"><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
                <div class="campo-form animasion" style="--i:2; --j:22;">
                    <label for="correo-cliente">Correo electrónico</label>
                    <div class="caja-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" name="correo" id="correo-cliente" autocomplete="username" placeholder="tucorreo@ejemplo.com" value="<?= escapar($correoRegistrado ?? '') ?>" required>
                    </div>
                </div>

                <div class="campo-form animasion" style="--i:3; --j:23;">
                    <label for="clave-cliente">Contraseña</label>
                    <div class="caja-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="clave" id="clave-cliente" autocomplete="current-password" placeholder="••••••••" required>
                        <button type="button" class="ver-clave" aria-label="Mostrar contraseña">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="opciones-form animasion" style="--i:4; --j:24;">
                    <label class="recordar"><input type="checkbox"> Recordarme</label>
                    <span class="olvido" aria-disabled="true">Recuperación no disponible</span>
                </div>

                <?php if (!empty($exito) && $rolElegido === 1): ?><p class="quickfix-exito" role="status"><?= escapar($exito) ?></p><?php endif; ?>
                <?php if (!empty($error) && $rolElegido === 1): ?><p class="quickfix-error" role="alert"><?= escapar($error) ?></p><?php endif; ?>
                <button type="submit" class="boton-ingreso animasion" style="--i:5; --j:25;">INGRESAR</button>
                <!-- Inicio de enlace al registro -->
                <p class="enlace-registro animasion" id="enlaceRegistroCliente" style="--i:6; --j:26;">¿No tienes cuenta? <a href="<?= url('registro') ?>">Regístrate</a></p>
                <!-- Fin de enlace al registro -->
            </form>
        </div>
        <!--  Formulario CLIENTE fin  -->

        <!-- Texto sobre el video de la derecha (se ve en Cliente) -->
        <div class="texto-informasion parte-cliente">
            <div class="logo-centro animasion" style="--i:0; --j:20;">
                <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Tecni-Service">
            </div>
            <h2 class="animasion" style="--i:1; --j:21;">Acceso a Quick Fix </h2>
            <ol class="lista-info animasion" style="--i:2; --j:22;">
                <li>Solicitud de servicios</li>
                <li>Tecnico verificado</li>
                <li>Seguimiento a tiempo real</li>
            </ol>
        </div>

        <!--  Formulario TECNICO (derecha)  -->
        <div class="cuadro-formulario parte-tecnico">
            <div class="encabezado-form animasion" style="--i:17; --j:0;">
                <div class="avatar-form">
                    <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
                    fill="#ffffff" viewBox="2 2 20 20" >
                    <!--Boxicons v3.0.8 https://boxicons.com | License  https://docs.boxicons.com/free-->
                    <path d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4m0 6c-1.08 0-2-.92-2-2s.92-2 2-2 2 .92 2 2-.92 2-2 2"></path><path d="m20.42 13.4-.51-.29c.05-.37.08-.74.08-1.11s-.03-.74-.08-1.11l.51-.29c.96-.55 1.28-1.78.73-2.73l-1-1.73a2.006 2.006 0 0 0-2.73-.73l-.53.31c-.58-.46-1.22-.83-1.9-1.11v-.6c0-1.1-.9-2-2-2h-2c-1.1 0-2 .9-2 2v.6c-.67.28-1.31.66-1.9 1.11l-.53-.31c-.96-.55-2.18-.22-2.73.73l-1 1.73c-.55.96-.22 2.18.73 2.73l.51.29c-.05.37-.08.74-.08 1.11s.03.74.08 1.11l-.51.29c-.96.55-1.28 1.78-.73 2.73l1 1.73c.55.95 1.77 1.28 2.73.73l.53-.31c.58.46 1.22.83 1.9 1.11v.6c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2v-.6a8.7 8.7 0 0 0 1.9-1.11l.53.31c.95.55 2.18.22 2.73-.73l1-1.73c.55-.96.22-2.18-.73-2.73m-2.59-2.78c.11.45.17.92.17 1.38s-.06.92-.17 1.38a1 1 0 0 0 .47 1.11l1.12.65-1 1.73-1.14-.66c-.38-.22-.87-.16-1.19.14-.68.65-1.51 1.13-2.38 1.4-.42.13-.71.52-.71.96v1.3h-2v-1.3c0-.44-.29-.83-.71-.96-.88-.27-1.7-.75-2.38-1.4a1.01 1.01 0 0 0-1.19-.15l-1.14.66-1-1.73 1.12-.65c.39-.22.58-.68.47-1.11-.11-.45-.17-.92-.17-1.38s.06-.93.17-1.38A1 1 0 0 0 5.7 9.5l-1.12-.65 1-1.73 1.14.66c.38.22.87.16 1.19-.14.68-.65 1.51-1.13 2.38-1.4.42-.13.71-.52.71-.96v-1.3h2v1.3c0 .44.29.83.71.96.88.27 1.7.75 2.38 1.4.32.31.81.36 1.19.14l1.14-.66 1 1.73-1.12.65c-.39.22-.58.68-.47 1.11Z"></path>
                    </svg>
                </div>
                <h2>Iniciar Sesión</h2>
                <p class="subtitulo">Acceso exclusivo para técnicos</p>
            </div>

            <div class="enlace-tecnico animasion" style="--i:18; --j:1;">
                <div class="selector-rol">
                    <button type="button" class="rol-boton" data-rol="1">Cliente</button>
                    <button type="button" class="rol-boton" data-rol="3">Admin</button>
                    <button type="button" class="rol-boton" data-rol="2">Técnico</button>
                </div>
            </div>

            <form method="post" action="<?= url('acceso.ingresar') ?>" id="formulario-ingreso-tecnico">
                <input type="hidden" name="rol" id="rol-tecnico" value="2"><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
                <div class="campo-form animasion" style="--i:19; --j:2;">
                    <label for="correo-tecnico">Correo electrónico</label>
                    <div class="caja-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" name="correo" id="correo-tecnico" autocomplete="username" placeholder="tucorreo@ejemplo.com" value="<?= escapar($correoRegistrado ?? '') ?>" required>
                    </div>
                </div>

                <div class="campo-form animasion" style="--i:20; --j:3;">
                    <label for="clave-tecnico">Contraseña</label>
                    <div class="caja-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="clave" id="clave-tecnico" autocomplete="current-password" placeholder="••••••••" required>
                        <button type="button" class="ver-clave" aria-label="Mostrar contraseña">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="opciones-form animasion" style="--i:21; --j:4;">
                    <label class="recordar"><input type="checkbox"> Recordarme</label>
                    <span class="olvido" aria-disabled="true">Recuperación no disponible</span>
                </div>

                <?php if (!empty($exito) && $rolElegido === 2): ?><p class="quickfix-exito" role="status"><?= escapar($exito) ?></p><?php endif; ?>
                <?php if (!empty($error) && $rolElegido === 2): ?><p class="quickfix-error" role="alert"><?= escapar($error) ?></p><?php endif; ?>
                <button type="submit" class="boton-ingreso animasion" style="--i:22; --j:5;">INGRESAR</button>
                <!-- Inicio de enlace al registro de tecnico -->
                <p class="enlace-registro">¿Quieres trabajar con nosotros? <a href="<?= url('registro.tecnico') ?>">Regístrate como técnico</a></p>
                <!-- Fin de enlace al registro de tecnico -->
            </form>
        </div>
        <!--  Formulario TECNICO fin  -->

        <!-- Texto sobre el video de la izquierda (se ve en Técnico) -->
        <div class="texto-informasion parte-tecnico-info">
            <div class="logo-centro animasion" style="--i:16; --j:1;">
                <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Tecni-Service">
            </div>
            <h2 class="animasion" style="--i:17; --j:2;">Portal técnico </h2>
            <ol class="lista-info animasion" style="--i:18; --j:3;">
                <li>Gestion de servicios</li>
                <li>Reportes en tiempo real</li>
                <li>Comunicacion efectiva</li>
            </ol>
        </div>
        <!-- Inicio de modo administrador (formulario en el centro y un video a cada lado) -->
        <div class="panel-administrador">
            <!-- Inicio de video izquierdo -->
            <div class="lado-video lado-izquierdo">
                <video autoplay muted loop playsinline>
                    <source src="<?= recurso($videoAdminIzquierda) ?>" type="video/mp4">
                </video>
                <div class="texto-lado">
                    <div class="animasion" style="--i:0; --j:4;">
                        <img src="<?= recurso('imagenes/logo.png') ?>" alt="Logo Quick Fix">
                        <h2>Panel de<br>administración</h2>
                    </div>
                </div>
            </div>
            <!-- Fin de video izquierdo -->
            <!-- Inicio de video derecho -->
            <div class="lado-video lado-derecho">
                <video autoplay muted loop playsinline>
                    <source src="<?= recurso($videoAdminDerecha) ?>" type="video/mp4">
                </video>
                <div class="texto-lado">
                    <div class="animasion" style="--i:0; --j:5;">
                        <ol class="lista-info">
                            <li>Gestión de usuarios</li>
                            <li>Control de servicios</li>
                            <li>Reportes e incidentes</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- Fin de video derecho -->
            <!-- Inicio de formulario ADMINISTRADOR (centro) -->
            <div class="cuadro-formulario admin">
                <div class="encabezado-form animasion" style="--i:0; --j:6;">
                    <div class="avatar-form">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <h2>Iniciar Sesión</h2>
                    <p class="subtitulo">Acceso exclusivo para administradores</p>
                </div>
                <div class="enlace-tecnico animasion" style="--i:1; --j:7;">
                    <div class="selector-rol">
                        <button type="button" class="rol-boton" data-rol="1">Cliente</button>
                        <button type="button" class="rol-boton" data-rol="3">Admin</button>
                        <button type="button" class="rol-boton" data-rol="2">Técnico</button>
                    </div>
                </div>
                <form method="post" action="<?= url('acceso.ingresar') ?>" id="formulario-ingreso-administrador">
                    <input type="hidden" name="rol" value="3"><input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
                    <div class="campo-form animasion" style="--i:2; --j:8;">
                        <label for="correo-administrador">Correo electrónico</label>
                        <div class="caja-input">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <input type="email" name="correo" id="correo-administrador" autocomplete="username" placeholder="admin@quickfix.com" required>
                        </div>
                    </div>
                    <div class="campo-form animasion" style="--i:3; --j:9;">
                        <label for="clave-administrador">Contraseña</label>
                        <div class="caja-input">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" name="clave" id="clave-administrador" autocomplete="current-password" placeholder="••••••••" required>
                            <button type="button" class="ver-clave" aria-label="Mostrar contraseña">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="opciones-form animasion" style="--i:4; --j:10;">
                        <label class="recordar"><input type="checkbox"> Recordarme</label>
                        <span class="olvido" aria-disabled="true">Recuperación no disponible</span>
                    </div>
                    <?php if (!empty($error) && $rolElegido === 3): ?><p class="quickfix-error" role="alert"><?= escapar($error) ?></p><?php endif; ?>
                    <button type="submit" class="boton-ingreso animasion" style="--i:5; --j:11;">INGRESAR</button>
                    <p class="nota-administrador animasion" style="--i:6; --j:12;">Las cuentas de administrador solo las crea otro administrador.</p>
                </form>
            </div>
            <!-- Fin de formulario ADMINISTRADOR -->
        </div>
        <!-- Fin de modo administrador -->

    </div>

    <script src="<?= recurso('scripts/ingreso.js') ?>"></script>
</body>
</html>
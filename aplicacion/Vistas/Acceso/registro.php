<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Crea tu cuenta</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= recurso('estilos/registro.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <!-- ESPACIO PARA EL LOGO -->
    <header class="zona-logo">
        <img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix" class="logo">
    </header>
    <!--  TARJETA DE REGISTRO  -->
    <main class="tarjeta">
        <div class="tarjeta-encabezado">
            <h1>Crea tu <span>cuenta</span></h1>
            <p>Únete a Quick Fix y encuentra al técnico ideal en minutos.</p>
        </div>
        <form id="formulario-registro" novalidate>
            <!-- ---------- INFORMACIÓN PERSONAL ---------- -->
            <section class="seccion">
                <div class="seccion-titulo">
                    <span class="seccion-icono icono-morado">
                        <i class="bx bx-user"></i>
                    </span>
                    <h2>Información personal</h2>
                </div>
                <div class="grilla grilla-3">
                    <div class="campo">
                        <i class="bx bx-user"></i>
                        <div class="campo-texto">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" placeholder="Ej: Juan Camilo Pérez" autocomplete="name">
                        </div>
                    </div>
                    <div class="campo">
                        <i class="bx bx-calendar"></i>
                        <div class="campo-texto">
                            <label for="edad">Edad</label>
                            <input type="number" id="edad" placeholder="Ej: 25" min="18" max="100">
                        </div>
                    </div>
                    <div class="campo">
                        <i class="bx bx-credit-card-front"></i>
                        <div class="campo-texto">
                            <label for="documento">Número de documento</label>
                            <input type="text" id="documento" placeholder="Ej: 1234567890" inputmode="numeric" maxlength="12">
                        </div>
                    </div>
                    <div class="campo">
                        <i class="bx bx-envelope"></i>
                        <div class="campo-texto">
                            <label for="correo">Correo electrónico</label>
                            <input type="email" id="correo" placeholder="Ej: juancamiloperez@mail.com" autocomplete="email">
                        </div>
                    </div>
                    <div class="campo">
                        <i class="bx bx-phone"></i>
                        <div class="campo-texto">
                            <label for="telefono">Número de teléfono</label>
                            <input type="tel" id="telefono" placeholder="Ej: 300 123 4567" inputmode="numeric" maxlength="12">
                        </div>
                    </div>
                    <div class="campo campo-select">
                        <i class="bx bx-group"></i>
                        <div class="campo-texto">
                            <label for="genero">Género</label>
                            <select id="genero" required>
                                <option value="" selected disabled>Selecciona</option>
                                <option>Masculino</option>
                                <option>Femenino</option>
                                <option>Otro</option>
                                <option>Prefiero no decirlo</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ---------- UBICACIÓN ---------- -->
            <section class="seccion">
                <div class="seccion-titulo">
                    <span class="seccion-icono icono-azul">
                        <i class="bx bx-location"></i>
                    </span>
                    <h2>Ubicación</h2>
                </div>
                <div class="grilla grilla-3">
                    <div class="campo">
                        <i class="bx bx-location"></i>
                        <div class="campo-texto">
                            <label for="direccion">Dirección exacta</label>
                            <input type="text" id="direccion" placeholder="Ej: Calle 72 # 13-45, Apto 201" autocomplete="street-address">
                        </div>
                        <button type="button" class="boton-icono" id="boton-ubicacion" title="Usar mi ubicación actual" aria-label="Usar mi ubicación actual">
                            <i class="bx bx-crosshair"></i>
                        </button>
                    </div>
                    <div class="campo campo-select">
                        <i class="bx bx-map"></i>
                        <div class="campo-texto">
                            <label for="localidad">Localidad <em>(Bogotá)</em></label>
                            <select id="localidad" required>
                                <option value="" selected disabled>Selecciona tu localidad</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo campo-select">
                        <i class="bx bx-home"></i>
                        <div class="campo-texto">
                            <label for="barrio">Barrio</label>
                            <select id="barrio" required>
                                <option value="" selected disabled>Primero elige la localidad</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ---------- SEGURIDAD ---------- -->
            <section class="seccion">
                <div class="seccion-titulo">
                    <span class="seccion-icono icono-violeta">
                        <i class="bx bx-shield"></i>
                    </span>
                    <h2>Seguridad</h2>
                </div>
                <div class="grilla grilla-2">
                    <div class="campo">
                        <i class="bx bx-lock"></i>
                        <div class="campo-texto">
                            <label for="clave">Contraseña</label>
                            <input type="password" id="clave" placeholder="Mínimo 8 caracteres" autocomplete="new-password">
                        </div>
                        <button type="button" class="boton-icono ver-clave" aria-label="Mostrar contraseña"></button>
                    </div>
                    <div class="campo">
                        <i class="bx bx-lock"></i>
                        <div class="campo-texto">
                            <label for="clave2">Confirmar contraseña</label>
                            <input type="password" id="clave2" placeholder="Vuelve a escribir tu contraseña" autocomplete="new-password">
                        </div>
                        <button type="button" class="boton-icono ver-clave" aria-label="Mostrar contraseña"></button>
                    </div>
                </div>
            </section>
            <!-- ---------- TÉRMINOS Y BOTÓN ---------- -->
            <label class="terminos">
                <input type="checkbox" id="terminos">
                <span>Acepto los <a href="#">Términos y Condiciones</a> y la <a href="#">Política de Privacidad</a></span>
            </label>
            <p class="error-general" id="error-terminos"></p>
            <button type="submit" class="boton-crear">
                <i class="bx bx-user-plus"></i>
                Crear mi cuenta
            </button>
            <p class="ya-tengo">¿Ya tienes cuenta? <a href="<?= url('ingreso') ?>">Inicia sesión</a></p>
        </form>
    </main>
    <!-- Mensaje de éxito -->
    <div class="aviso" id="aviso" role="status" aria-live="polite"></div>
    <script src="<?= recurso('scripts/registro.js') ?>"></script>
</body>
</html>
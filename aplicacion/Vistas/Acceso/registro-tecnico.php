<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix | Registro de técnico</title>
    <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= recurso('estilos/registro-tecnico.css') ?>">
    <meta name="csrf" content="<?= escapar($csrf) ?>">
</head>
<body>
    <!-- Inicio de encabezado azul -->
    <header class="encabezado">
        <!-- Inicio de barra superior -->
        <div class="barra-superior">
            <div class="barra-izquierda">
                <a href="<?= url('ingreso') ?>&rol=2" class="boton-volver" aria-label="Volver al ingreso">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix" class="logo" onerror="this.style.display='none'">
            </div>
            <a href="#" class="boton-ayuda">
                <i class="fa-solid fa-headset"></i> ¿Necesitas ayuda?
            </a>
        </div>
        <!-- Fin de barra superior -->
        <!-- Inicio de titulo -->
        <div class="encabezado-texto">
            <h1>Únete como <span class="texto-neon">técnico</span></h1>
            <p>Completa tu verificación para empezar a recibir servicios en Bogotá.</p>
        </div>
        <!-- Fin de titulo -->
        <!-- Inicio de pasos -->
        <!-- El JS les pone "hecho" cuando la seccion esta completa -->
        <div class="pasos" id="pasos">
            <div class="paso" data-paso="1">
                <div class="paso-circulo"><span>1</span><i class="fa-solid fa-check"></i></div>
                <span class="paso-nombre">Datos</span>
            </div>
            <div class="paso-linea"></div>
            <div class="paso" data-paso="2">
                <div class="paso-circulo"><span>2</span><i class="fa-solid fa-check"></i></div>
                <span class="paso-nombre">Identidad</span>
            </div>
            <div class="paso-linea"></div>
            <div class="paso" data-paso="3">
                <div class="paso-circulo"><span>3</span><i class="fa-solid fa-check"></i></div>
                <span class="paso-nombre">Certificación</span>
            </div>
            <div class="paso-linea"></div>
            <div class="paso" data-paso="4">
                <div class="paso-circulo"><span>4</span><i class="fa-solid fa-check"></i></div>
                <span class="paso-nombre">Antecedentes</span>
            </div>
            <div class="paso-linea"></div>
            <div class="paso" data-paso="5">
                <div class="paso-circulo"><span>5</span><i class="fa-solid fa-check"></i></div>
                <span class="paso-nombre">Laboral</span>
            </div>
            <div class="paso-linea"></div>
            <div class="paso" data-paso="6">
                <div class="paso-circulo"><span>6</span><i class="fa-solid fa-check"></i></div>
                <span class="paso-nombre">Pago</span>
            </div>
        </div>
        <!-- Fin de pasos -->
    </header>
    <!-- Fin de encabezado azul -->
    <!-- Inicio de contenido principal -->
    <!-- 2 columnas: izquierda el formulario y derecha el progreso -->
    <main class="contenido-principal" id="pantallaFormulario">
        <!-- Inicio de formulario -->
        <!-- novalidate: nosotros revisamos los campos con el JS -->
        <form class="formulario" id="formulario" novalidate>
            <!-- Inicio de seccion 1: datos personales -->
            <section class="seccion" data-seccion="1">
                <div class="seccion-encabezado">
                    <span class="seccion-numero">1</span>
                    <div>
                        <h2>Datos personales</h2>
                        <p>Con estos datos crearemos tu cuenta.</p>
                    </div>
                    <i class="fa-solid fa-circle-check seccion-check"></i>
                </div>
                <div class="cuadricula-campos">
                    <div class="campo">
                        <label for="nombres">Nombres</label>
                        <div class="caja-input">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" id="nombres" placeholder="Ej: Carlos Andrés" required>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="apellidos">Apellidos</label>
                        <div class="caja-input">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" id="apellidos" placeholder="Ej: Martínez López" required>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="tipoDocumento">Tipo de documento</label>
                        <div class="caja-input">
                            <i class="fa-regular fa-id-card"></i>
                            <select id="tipoDocumento" required>
                                <option value="">Selecciona</option>
                                <option value="CC">Cédula de ciudadanía</option>
                                <option value="CE">Cédula de extranjería</option>
                                <option value="PPT">PPT</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="numeroDocumento">Número de documento</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-hashtag"></i>
                            <input type="text" id="numeroDocumento" inputmode="numeric" placeholder="Solo números" pattern="[0-9]{6,12}" required>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="telefono">Celular</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-mobile-screen"></i>
                            <input type="tel" id="telefono" inputmode="numeric" placeholder="3001234567" pattern="3[0-9]{9}" required>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="correo">Correo electrónico</label>
                        <div class="caja-input">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" id="correo" placeholder="tucorreo@ejemplo.com" required>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="clave">Contraseña</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="clave" placeholder="Mínimo 8 caracteres" minlength="8" required>
                            <button type="button" class="ver-clave" aria-label="Mostrar contraseña">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="confirmarClave">Confirmar contraseña</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="confirmarClave" placeholder="Repite tu contraseña" required>
                            <button type="button" class="ver-clave" aria-label="Mostrar contraseña">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Solo Bogota, por eso se elige la localidad -->
                    <div class="campo campo-ancho">
                        <label for="localidad">Localidad donde vives (Bogotá)</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-location-dot"></i>
                            <select id="localidad" required>
                                <option value="">Selecciona tu localidad</option>
                                <option>Usaquén</option>
                                <option>Chapinero</option>
                                <option>Santa Fe</option>
                                <option>San Cristóbal</option>
                                <option>Usme</option>
                                <option>Tunjuelito</option>
                                <option>Bosa</option>
                                <option>Kennedy</option>
                                <option>Fontibón</option>
                                <option>Engativá</option>
                                <option>Suba</option>
                                <option>Barrios Unidos</option>
                                <option>Teusaquillo</option>
                                <option>Los Mártires</option>
                                <option>Antonio Nariño</option>
                                <option>Puente Aranda</option>
                                <option>La Candelaria</option>
                                <option>Rafael Uribe Uribe</option>
                                <option>Ciudad Bolívar</option>
                                <option>Sumapaz</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Fin de seccion 1 -->
            <!-- Inicio de seccion 2: identidad -->
            <!-- Cada caja-archivo es un adjunto. data-tipos dice que acepta y data-max el peso maximo en MB -->
            <section class="seccion" data-seccion="2">
                <div class="seccion-encabezado">
                    <span class="seccion-numero">2</span>
                    <div>
                        <h2>Verificación de identidad</h2>
                        <p>Sube los documentos para validar que eres tú.</p>
                    </div>
                    <i class="fa-solid fa-circle-check seccion-check"></i>
                </div>
                <div class="cuadricula-archivos">
                    <label class="caja-archivo" data-tipos="imagen,pdf" data-max="5" data-obligatorio>
                        <input type="file" accept="image/jpeg,image/png,application/pdf" hidden>
                        <span class="archivo-titulo">Cédula (frontal)</span>
                        <span class="archivo-vista"><i class="fa-regular fa-id-card"></i></span>
                        <span class="archivo-boton"><i class="fa-solid fa-arrow-up-from-bracket"></i> Subir</span>
                        <span class="archivo-info">JPG, PNG o PDF · Máx. 5 MB</span>
                    </label>
                    <label class="caja-archivo" data-tipos="imagen,pdf" data-max="5" data-obligatorio>
                        <input type="file" accept="image/jpeg,image/png,application/pdf" hidden>
                        <span class="archivo-titulo">Cédula (trasera)</span>
                        <span class="archivo-vista"><i class="fa-solid fa-id-card"></i></span>
                        <span class="archivo-boton"><i class="fa-solid fa-arrow-up-from-bracket"></i> Subir</span>
                        <span class="archivo-info">JPG, PNG o PDF · Máx. 5 MB</span>
                    </label>
                    <!-- capture="user": en celular abre la camara de adelante -->
                    <label class="caja-archivo" data-tipos="imagen" data-max="5" data-obligatorio>
                        <input type="file" accept="image/jpeg,image/png" capture="user" hidden>
                        <span class="archivo-titulo">Selfie en tiempo real</span>
                        <span class="archivo-vista"><i class="fa-solid fa-camera"></i></span>
                        <span class="archivo-boton"><i class="fa-solid fa-camera"></i> Tomar foto</span>
                        <span class="archivo-info">JPG o PNG · Máx. 5 MB</span>
                    </label>
                </div>
            </section>
            <!-- Fin de seccion 2 -->
            <!-- Inicio de seccion 3: certificacion -->
            <section class="seccion" data-seccion="3">
                <div class="seccion-encabezado">
                    <span class="seccion-numero">3</span>
                    <div>
                        <h2>Certificación técnica</h2>
                        <p>Adjunta tu título, certificado o constancia de tu especialidad.</p>
                    </div>
                    <i class="fa-solid fa-circle-check seccion-check"></i>
                </div>
                <div class="fila-certificado">
                    <label class="caja-archivo caja-archivo-larga" data-tipos="imagen,pdf" data-max="10" data-obligatorio>
                        <input type="file" accept="image/jpeg,image/png,application/pdf" hidden>
                        <span class="archivo-vista"><i class="fa-solid fa-file-arrow-up"></i></span>
                        <span class="archivo-textos">
                            <span class="archivo-titulo">Certificado técnico</span>
                            <span class="archivo-info">JPG, PNG o PDF · Máx. 10 MB</span>
                        </span>
                        <span class="archivo-boton"><i class="fa-solid fa-arrow-up-from-bracket"></i> Subir</span>
                    </label>
                    <div class="campo">
                        <label for="especialidad">Especialidad principal</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <select id="especialidad" required>
                                <option value="">Selecciona</option>
                                <option>Plomería</option>
                                <option>Cerrajería</option>
                                <option>Electricidad</option>
                                <option>Infraestructura</option>
                                <option>Electrodomésticos</option>
                                <option>Tecnología</option>
                                <option>Carpintería</option>
                                <option>Servicio largo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Este no es obligatorio -->
                <label class="caja-archivo caja-archivo-larga caja-opcional" data-tipos="imagen,pdf" data-max="10">
                    <input type="file" accept="image/jpeg,image/png,application/pdf" hidden>
                    <span class="archivo-vista"><i class="fa-solid fa-file-circle-plus"></i></span>
                    <span class="archivo-textos">
                        <span class="archivo-titulo">Otro certificado <em>(opcional)</em></span>
                        <span class="archivo-info">Curso, diploma o carta laboral · Máx. 10 MB</span>
                    </span>
                    <span class="archivo-boton"><i class="fa-solid fa-plus"></i> Agregar</span>
                </label>
            </section>
            <!-- Fin de seccion 3 -->
            <!-- Inicio de seccion 4: antecedentes -->
            <section class="seccion" data-seccion="4">
                <div class="seccion-encabezado">
                    <span class="seccion-numero">4</span>
                    <div>
                        <h2>Antecedentes y seguridad</h2>
                        <p>Descárgalos gratis en las páginas oficiales y súbelos en PDF.</p>
                    </div>
                    <i class="fa-solid fa-circle-check seccion-check"></i>
                </div>
                <div class="cuadricula-archivos">
                    <label class="caja-archivo" data-tipos="pdf" data-max="5" data-obligatorio>
                        <input type="file" accept="application/pdf" hidden>
                        <span class="archivo-titulo">Antecedentes judiciales</span>
                        <span class="archivo-subtitulo">Policía Nacional</span>
                        <span class="archivo-vista"><i class="fa-solid fa-shield-halved"></i></span>
                        <span class="archivo-boton"><i class="fa-solid fa-arrow-up-from-bracket"></i> Subir</span>
                        <span class="archivo-info">PDF · Máx. 5 MB</span>
                    </label>
                    <label class="caja-archivo" data-tipos="pdf" data-max="5" data-obligatorio>
                        <input type="file" accept="application/pdf" hidden>
                        <span class="archivo-titulo">Antecedentes disciplinarios</span>
                        <span class="archivo-subtitulo">Procuraduría</span>
                        <span class="archivo-vista"><i class="fa-solid fa-scale-balanced"></i></span>
                        <span class="archivo-boton"><i class="fa-solid fa-arrow-up-from-bracket"></i> Subir</span>
                        <span class="archivo-info">PDF · Máx. 5 MB</span>
                    </label>
                    <label class="caja-archivo" data-tipos="pdf" data-max="5" data-obligatorio>
                        <input type="file" accept="application/pdf" hidden>
                        <span class="archivo-titulo">Antecedentes fiscales</span>
                        <span class="archivo-subtitulo">Contraloría</span>
                        <span class="archivo-vista"><i class="fa-solid fa-building-columns"></i></span>
                        <span class="archivo-boton"><i class="fa-solid fa-arrow-up-from-bracket"></i> Subir</span>
                        <span class="archivo-info">PDF · Máx. 5 MB</span>
                    </label>
                </div>
            </section>
            <!-- Fin de seccion 4 -->
            <!-- Inicio de seccion 5: informacion laboral -->
            <section class="seccion" data-seccion="5">
                <div class="seccion-encabezado">
                    <span class="seccion-numero">5</span>
                    <div>
                        <h2>Información laboral</h2>
                        <p>Cuéntanos más sobre tu experiencia.</p>
                    </div>
                    <i class="fa-solid fa-circle-check seccion-check"></i>
                </div>
                <div class="cuadricula-campos tres-columnas">
                    <div class="campo">
                        <label for="experiencia">Años de experiencia</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-briefcase"></i>
                            <select id="experiencia" required>
                                <option value="">Selecciona</option>
                                <option>Menos de 1 año</option>
                                <option>1 a 3 años</option>
                                <option>3 a 5 años</option>
                                <option>5 a 10 años</option>
                                <option>Más de 10 años</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="radio">Radio de servicio</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-location-crosshairs"></i>
                            <select id="radio" required>
                                <option value="">Selecciona</option>
                                <option>Hasta 3 km</option>
                                <option>Hasta 5 km</option>
                                <option>Hasta 10 km</option>
                                <option>Toda Bogotá</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="transporte">Medio de transporte</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-motorcycle"></i>
                            <select id="transporte" required>
                                <option value="">Selecciona</option>
                                <option>Moto</option>
                                <option>Carro</option>
                                <option>Bicicleta</option>
                                <option>Transporte público</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo campo-ancho">
                        <label for="descripcion">Cuéntanos de ti <em>(opcional)</em></label>
                        <textarea id="descripcion" maxlength="300" placeholder="Ej: Plomero con 8 años de experiencia en fugas, tuberías y destapes."></textarea>
                    </div>
                </div>
            </section>
            <!-- Fin de seccion 5 -->
            <!-- Inicio de seccion 6: metodo de pago -->
            <section class="seccion" data-seccion="6">
                <div class="seccion-encabezado">
                    <span class="seccion-numero">6</span>
                    <div>
                        <h2>Método de pago</h2>
                        <p>Aquí te pagaremos lo que ganes por tus servicios.</p>
                    </div>
                    <i class="fa-solid fa-circle-check seccion-check"></i>
                </div>
                <div class="cuadricula-campos tres-columnas">
                    <div class="campo">
                        <label for="banco">Banco o billetera</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-building-columns"></i>
                            <select id="banco" required>
                                <option value="">Selecciona</option>
                                <option>Nequi</option>
                                <option>Daviplata</option>
                                <option>Bancolombia</option>
                                <option>Davivienda</option>
                                <option>Banco de Bogotá</option>
                                <option>BBVA</option>
                                <option>Otro</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="tipoCuenta">Tipo de cuenta</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-wallet"></i>
                            <select id="tipoCuenta" required>
                                <option value="">Selecciona</option>
                                <option>Ahorros</option>
                                <option>Corriente</option>
                                <option>Billetera digital</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="numeroCuenta">Número de cuenta o celular</label>
                        <div class="caja-input">
                            <i class="fa-solid fa-hashtag"></i>
                            <input type="text" id="numeroCuenta" inputmode="numeric" placeholder="Solo números" pattern="[0-9]{6,20}" required>
                        </div>
                    </div>
                </div>
                <!-- Aceptar terminos -->
                <label class="aceptar-terminos">
                    <input type="checkbox" id="terminos" required>
                    <span>Acepto los <a href="#">términos y condiciones</a> y autorizo a Quick Fix a verificar mis documentos.</span>
                </label>
            </section>
            <!-- Fin de seccion 6 -->
            <!-- Inicio de boton enviar -->
            <button type="submit" class="boton-enviar">
                Enviar a revisión <i class="fa-solid fa-arrow-right"></i>
            </button>
            <p class="mensaje-error" id="mensajeError"></p>
            <!-- Fin de boton enviar -->
        </form>
        <!-- Fin de formulario -->
        <!-- Inicio de columna derecha -->
        <aside class="columna-derecha">
            <!-- Inicio de progreso -->
            <!-- El JS llena la barra y marca cada seccion -->
            <div class="tarjeta-progreso">
                <h3>Tu progreso</h3>
                <div class="barra-progreso">
                    <div class="barra-relleno" id="barraRelleno"></div>
                </div>
                <span class="porcentaje" id="porcentaje">0% completado</span>

                <ul class="lista-progreso" id="listaProgreso">
                    <li data-paso="1"><i class="fa-regular fa-circle"></i> Datos personales</li>
                    <li data-paso="2"><i class="fa-regular fa-circle"></i> Identidad</li>
                    <li data-paso="3"><i class="fa-regular fa-circle"></i> Certificación técnica</li>
                    <li data-paso="4"><i class="fa-regular fa-circle"></i> Antecedentes</li>
                    <li data-paso="5"><i class="fa-regular fa-circle"></i> Información laboral</li>
                    <li data-paso="6"><i class="fa-regular fa-circle"></i> Método de pago</li>
                </ul>
            </div>
            <!-- Fin de progreso -->
            <!-- Inicio de beneficios -->
            <div class="tarjeta-beneficios">
                <h3>Beneficios de ser técnico</h3>
                <div class="beneficio">
                    <i class="fa-solid fa-rocket"></i>
                    <span>Recibe solicitudes cerca de ti</span>
                </div>
                <div class="beneficio">
                    <i class="fa-regular fa-calendar"></i>
                    <span>Organiza tu propio tiempo</span>
                </div>
                <div class="beneficio">
                    <i class="fa-solid fa-chart-simple"></i>
                    <span>Aumenta tus ingresos</span>
                </div>
                <div class="beneficio">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Pagos seguros cada semana</span>
                </div>
            </div>
            <!-- Fin de beneficios -->

        </aside>
        <!-- Fin de columna derecha -->

    </main>
    <!-- Fin de contenido principal -->


    <!-- Inicio de pantalla de revision -->
    <!-- Escondida. Aparece cuando el formulario se envia bien -->
    <section class="pantalla-revision" id="pantallaRevision" hidden>
        <div class="tarjeta-revision">

            <div class="icono-revision">
                <i class="fa-regular fa-clock"></i>
            </div>

            <h2>Tu información está en <span class="texto-azul">revisión</span></h2>
            <p class="revision-texto">
                Hola <strong id="nombreRevision">técnico</strong>, recibimos tus documentos.
                Nuestro equipo los está verificando para cuidar la seguridad de la comunidad.
            </p>

            <!-- Tiempo estimado -->
            <div class="cuadro-tiempo">
                <i class="fa-solid fa-hourglass-half"></i>
                <div>
                    <span class="tiempo-titulo">Tiempo estimado de revisión</span>
                    <span class="tiempo-valor">24 a 48 horas</span>
                    <span class="tiempo-nota">Te avisaremos por correo y SMS cuando tu cuenta sea aprobada.</span>
                </div>
            </div>

            <!-- Estado de cada parte -->
            <div class="estado-verificacion">
                <h3>Estado de tu verificación</h3>
                <ul>
                    <li><span><i class="fa-solid fa-circle-check completo"></i> Datos personales</span><span class="estado completo">Completado</span></li>
                    <li><span><i class="fa-solid fa-circle-check completo"></i> Documento de identidad</span><span class="estado completo">Completado</span></li>
                    <li><span><i class="fa-solid fa-clock pendiente"></i> Certificación técnica</span><span class="estado pendiente">En revisión</span></li>
                    <li><span><i class="fa-solid fa-clock pendiente"></i> Antecedentes</span><span class="estado pendiente">En revisión</span></li>
                    <li><span><i class="fa-solid fa-clock pendiente"></i> Información laboral</span><span class="estado pendiente">En revisión</span></li>
                    <li><span><i class="fa-solid fa-clock pendiente"></i> Método de pago</span><span class="estado pendiente">En revisión</span></li>
                </ul>
            </div>

            <p class="aviso-revision">
                <i class="fa-solid fa-circle-info"></i>
                Mientras revisamos tu información no podrás recibir servicios.
            </p>

            <div class="botones-revision">
                <button class="boton-secundario" id="botonActualizar">
                    <i class="fa-solid fa-pen"></i> Actualizar documentos
                </button>
                <a href="<?= url('ingreso') ?>&rol=2" class="boton-principal">
                    Ir al inicio de sesión <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>
    <!-- Fin de pantalla de revision -->
    <script src="<?= recurso('scripts/registro-tecnico.js') ?>"></script>
</body>
</html>
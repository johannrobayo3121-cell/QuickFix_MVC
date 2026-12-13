<?php
// Inicio de datos para la vista
$iniciales = mb_strtoupper(mb_substr($nombres, 0, 1) . mb_substr($apellidos, 0, 1));
$rolesTexto = [1 => 'Cliente', 2 => 'Técnico', 3 => 'Administrador'];
$rolesClase = [1 => 'rol-cliente', 2 => 'rol-tecnico', 3 => 'rol-administrador'];
$v = static fn (string $campo, string $porDefecto = ''): string => (string) ($viejo[$campo] ?? $porDefecto);
$rolViejo = (int) ($viejo['rol'] ?? 1);
// campos ocultos para no perder los filtros despues de una accion
$camposFiltro = '<input type="hidden" name="buscar" value="' . escapar($filtros['buscar']) . '"><input type="hidden" name="estado" value="' . escapar($filtros['estado']) . '">';
// Fin de datos para la vista
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quick Fix | Usuarios</title>
  <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= recurso('estilos/panel-administrador.css') ?>">
  <link rel="stylesheet" href="<?= recurso('estilos/administrador-usuarios.css') ?>">
</head>
<body>
  <div class="contenedor-administrador">
    <!-- Inicio de menu lateral -->
    <aside class="menu-lateral">
      <div class="marca">
        <span class="marca-logo"><img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix"></span>
        <span class="marca-texto">Quick Fix<small>Administración</small></span>
      </div>
      <p class="menu-titulo">Menú principal</p>
      <nav class="menu-opciones">
        <a class="menu-enlace" href="<?= url('panel') ?>"><i class="fa-solid fa-gauge-high"></i><span>Resumen general</span></a>
        <a class="menu-enlace activo" href="<?= url('administrador.usuarios') ?>"><i class="fa-solid fa-users"></i><span>Usuarios</span><?php if ($resumen['pendientes'] > 0): ?><span class="menu-contador" title="Técnicos por verificar"><?= $resumen['pendientes'] ?></span><?php endif; ?></a>
        <a class="menu-enlace" href="<?= url('panel') ?>#solicitudes"><i class="fa-solid fa-clipboard-list"></i><span>Solicitudes</span></a>
        <a class="menu-enlace" href="<?= url('panel') ?>#servicios"><i class="fa-solid fa-screwdriver-wrench"></i><span>Servicios</span></a>
        <a class="menu-enlace" href="<?= url('panel') ?>#reportes"><i class="fa-solid fa-triangle-exclamation"></i><span>Incidentes</span></a>
        <a class="menu-enlace" href="<?= url('administrador.reportes') ?>"><i class="fa-solid fa-file-excel"></i><span>Reportes</span></a>
      </nav>
      <div class="menu-tarjeta">
        <span class="menu-tarjeta-icono"><i class="fa-solid fa-shield-halved"></i></span>
        <div>
          <strong>Panel de control</strong>
          <small>Acceso administrativo seguro</small>
        </div>
      </div>
    </aside>
    <!-- Fin de menu lateral -->
    <!-- Inicio de contenido principal -->
    <main class="contenido-administrador">
      <!-- Inicio de barra superior -->
      <header class="barra-superior">
        <div class="saludo">
          <p class="saludo-etiqueta"><i class="fa-solid fa-circle"></i> GESTIÓN DE CUENTAS</p>
          <h1>Usuarios <span class="texto-agua">registrados</span></h1>
          <p class="saludo-fecha"><i class="fa-solid fa-database"></i> Los cambios se guardan directo en la base de datos</p>
        </div>
        <div class="caja-usuario">
          <span class="avatar"><?= escapar($iniciales) ?></span>
          <div class="caja-usuario-datos">
            <strong><?= escapar($nombre) ?></strong>
            <small><i class="fa-solid fa-user-shield"></i> Administrador</small>
          </div>
          <form method="post" action="<?= url('acceso.salir') ?>">
            <input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
            <button class="boton-salir" type="submit" title="Cerrar sesión" aria-label="Cerrar sesión"><i class="fa-solid fa-right-from-bracket"></i></button>
          </form>
        </div>
      </header>
      <!-- Fin de barra superior -->
      <!-- Inicio de mensaje de resultado -->
      <?php if ($mensaje): ?>
      <div class="mensaje-resultado mensaje-<?= $mensaje['tipo'] === 'exito' ? 'exito' : 'error' ?>" role="status">
        <i class="fa-solid <?= $mensaje['tipo'] === 'exito' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
        <span><?= escapar($mensaje['texto']) ?></span>
      </div>
      <?php endif; ?>
      <!-- Fin de mensaje de resultado -->
      <!-- Inicio de tarjetas de resumen -->
      <section class="tarjetas-numeros resumen-usuarios">
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-users"></i></span>
          <span class="numero-texto">Cuentas registradas</span>
          <strong class="numero-valor"><?= $resumen['total'] ?></strong>
          <span class="numero-pie">Todos los roles</span>
        </article>
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-user-check"></i></span>
          <span class="numero-texto">Activas</span>
          <strong class="numero-valor"><?= $resumen['activos'] ?></strong>
          <span class="numero-pie">Pueden iniciar sesión</span>
        </article>
        <article class="tarjeta-numero <?= $resumen['inactivos'] > 0 ? 'tarjeta-alerta' : '' ?>">
          <span class="numero-icono"><i class="fa-solid fa-user-slash"></i></span>
          <span class="numero-texto">Desactivadas</span>
          <strong class="numero-valor"><?= $resumen['inactivos'] ?></strong>
          <span class="numero-pie">Sin acceso</span>
        </article>
        <article class="tarjeta-numero <?= $resumen['pendientes'] > 0 ? 'tarjeta-alerta' : '' ?>">
          <span class="numero-icono"><i class="fa-solid fa-user-clock"></i></span>
          <span class="numero-texto">Técnicos por verificar</span>
          <strong class="numero-valor"><?= $resumen['pendientes'] ?></strong>
          <span class="numero-pie">Aún no los ven los clientes</span>
        </article>
      </section>
      <!-- Fin de tarjetas de resumen -->
      <!-- Inicio de lista de usuarios -->
      <section class="tarjeta bloque-usuarios">
        <div class="tarjeta-encabezado">
          <h3><i class="fa-solid fa-address-book"></i> Lista de usuarios</h3>
          <a href="#crear" class="boton-agua"><i class="fa-solid fa-user-plus"></i> Crear cuenta</a>
        </div>
        <!-- Inicio de filtros -->
        <form class="barra-filtros" method="get" action="index.php">
          <input type="hidden" name="r" value="administrador.usuarios">
          <div class="filtro-buscar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="buscar" value="<?= escapar($filtros['buscar']) ?>" placeholder="Buscar por nombre, correo o documento">
          </div>
          <select name="rol" aria-label="Filtrar por rol">
            <option value="0">Todos los roles</option>
            <?php foreach ($rolesTexto as $id => $texto): ?><option value="<?= $id ?>" <?= $filtros['rol'] === $id ? 'selected' : '' ?>><?= $texto ?></option><?php endforeach; ?>
          </select>
          <select name="estado" aria-label="Filtrar por estado">
            <option value="">Todos los estados</option>
            <option value="1" <?= $filtros['estado'] === '1' ? 'selected' : '' ?>>Activas</option>
            <option value="0" <?= $filtros['estado'] === '0' ? 'selected' : '' ?>>Desactivadas</option>
          </select>
          <button type="submit" class="boton-agua"><i class="fa-solid fa-filter"></i> Filtrar</button>
          <?php if ($filtros['buscar'] !== '' || $filtros['rol'] > 0 || $filtros['estado'] !== ''): ?><a class="boton-limpiar" href="<?= url('administrador.usuarios') ?>">Limpiar</a><?php endif; ?>
        </form>
        <!-- Fin de filtros -->
        <!-- Inicio de tabla -->
        <div class="tabla-contenedor">
          <table class="tabla-usuarios">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Registro</th>
                <th class="columna-acciones">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($usuarios)): ?>
              <tr><td colspan="7" class="tabla-vacia"><i class="fa-regular fa-folder-open"></i> No hay usuarios con esos filtros.</td></tr>
              <?php endif; ?>
              <?php foreach ($usuarios as $u): ?>
              <?php
              $rol = (int) $u['ROL_id_rol'];
              $activo = (int) $u['estado'] === 1;
              $soyYo = (int) $u['id_usuario'] === $miUsuario;
              $inicialesFila = mb_strtoupper(mb_substr($u['nombres'], 0, 1) . mb_substr($u['apellidos'], 0, 1));
              ?>
              <tr class="<?= $activo ? '' : 'fila-inactiva' ?>">
                <td>
                  <div class="celda-usuario">
                    <span class="avatar-fila <?= $rolesClase[$rol] ?? '' ?>"><?= escapar($inicialesFila) ?></span>
                    <div>
                      <strong><?= escapar($u['nombres'] . ' ' . $u['apellidos']) ?><?php if ($soyYo): ?> <span class="etiqueta-yo">Tú</span><?php endif; ?></strong>
                      <small><?= escapar($u['correo']) ?></small>
                    </div>
                  </div>
                </td>
                <td><span class="texto-gris"><?= escapar($u['tipo_documento']) ?></span> <?= escapar($u['numero_documento']) ?></td>
                <td><?= escapar($u['telefono']) ?></td>
                <td>
                  <span class="insignia <?= $rolesClase[$rol] ?? '' ?>"><?= $rolesTexto[$rol] ?? escapar($u['nombre_rol']) ?></span>
                  <?php if ($rol === 2): ?><span class="insignia <?= (int) $u['verificado'] === 1 ? 'insignia-verificado' : 'insignia-pendiente' ?>"><?= (int) $u['verificado'] === 1 ? 'Verificado' : 'Sin verificar' ?></span><?php endif; ?>
                </td>
                <td>
                  <span class="estado <?= $activo ? 'estado-activo' : 'estado-inactivo' ?>"><i class="fa-solid fa-circle"></i> <?= $activo ? 'Activa' : 'Desactivada' ?></span>
                  <?php if ((int) $u['intentos_fallidos'] >= 5): ?><small class="texto-gris bloque-visible">Bloqueada por intentos</small><?php endif; ?>
                </td>
                <td><?= escapar(date('d/m/Y', strtotime((string) $u['fecha_registro']))) ?></td>
                <td class="columna-acciones">
                  <div class="acciones">
                    <?php if ($rol === 2 && (int) $u['verificado'] !== 1 && $activo): ?>
                    <form method="post" action="<?= url('administrador.usuario.verificar') ?>">
                      <input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
                      <input type="hidden" name="id_usuario" value="<?= (int) $u['id_usuario'] ?>">
                      <input type="hidden" name="rol" value="<?= $filtros['rol'] ?>"><?= $camposFiltro ?>
                      <button type="submit" class="boton-accion accion-verificar" title="Verificar técnico"><i class="fa-solid fa-circle-check"></i> Verificar</button>
                    </form>
                    <?php endif; ?>
                    <?php if ($soyYo): ?>
                    <span class="texto-gris">Tu cuenta</span>
                    <?php else: ?>
                    <form method="post" action="<?= url('administrador.usuario.estado') ?>" onsubmit="return confirm('<?= $activo ? '¿Desactivar' : '¿Activar' ?> la cuenta de <?= escapar(addslashes($u['nombres'] . ' ' . $u['apellidos'])) ?>?');">
                      <input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
                      <input type="hidden" name="id_usuario" value="<?= (int) $u['id_usuario'] ?>">
                      <input type="hidden" name="accion" value="<?= $activo ? 'desactivar' : 'activar' ?>">
                      <input type="hidden" name="rol" value="<?= $filtros['rol'] ?>"><?= $camposFiltro ?>
                      <?php if ($activo): ?>
                      <button type="submit" class="boton-accion accion-desactivar"><i class="fa-solid fa-user-slash"></i> Desactivar</button>
                      <?php else: ?>
                      <button type="submit" class="boton-accion accion-activar"><i class="fa-solid fa-user-check"></i> Activar</button>
                      <?php endif; ?>
                    </form>
                    <!-- Inicio de boton eliminar -->
                    <form method="post" action="<?= url('administrador.usuario.eliminar') ?>" onsubmit="return confirm('¿Eliminar definitivamente la cuenta de <?= escapar(addslashes($u['nombres'] . ' ' . $u['apellidos'])) ?>? La cuenta quedará inactiva y no se podrá volver a activar desde la página.');">
                      <input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
                      <input type="hidden" name="id_usuario" value="<?= (int) $u['id_usuario'] ?>">
                      <input type="hidden" name="rol" value="<?= $filtros['rol'] ?>"><?= $camposFiltro ?>
                      <button type="submit" class="boton-accion accion-eliminar" title="Eliminar usuario"><i class="fa-solid fa-trash"></i> Eliminar</button>
                    </form>
                    <!-- Fin de boton eliminar -->
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <!-- Fin de tabla -->
        <p class="texto-gris pie-tabla"><?= count($usuarios) ?> usuario(s) en la lista. Una cuenta desactivada no puede iniciar sesión y, si estaba conectada, sale en su siguiente clic.</p>
      </section>
      <!-- Fin de lista de usuarios -->
      <!-- Inicio de crear cuenta -->
      <section class="tarjeta bloque-crear" id="crear">
        <div class="tarjeta-encabezado">
          <h3><i class="fa-solid fa-user-plus"></i> Crear cuenta</h3>
          <span class="etiqueta-suave">Se guarda en la base de datos</span>
        </div>
        <form method="post" action="<?= url('administrador.usuario.crear') ?>" class="formulario-crear" id="formularioCrear">
          <input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
          <input type="hidden" name="buscar" value=""><input type="hidden" name="estado" value="">
          <!-- Inicio de tipo de cuenta -->
          <div class="selector-tipo">
            <?php foreach ($rolesTexto as $id => $texto): ?>
            <label class="opcion-tipo">
              <input type="radio" name="rol" value="<?= $id ?>" <?= $rolViejo === $id ? 'checked' : '' ?>>
              <span><i class="fa-solid <?= [1 => 'fa-user', 2 => 'fa-screwdriver-wrench', 3 => 'fa-user-shield'][$id] ?>"></i> <?= $texto ?></span>
            </label>
            <?php endforeach; ?>
          </div>
          <!-- Fin de tipo de cuenta -->
          <!-- Inicio de datos comunes -->
          <div class="rejilla-campos">
            <label class="campo">Nombres<input type="text" name="nombres" value="<?= escapar($v('nombres')) ?>" maxlength="80" required></label>
            <label class="campo">Apellidos<input type="text" name="apellidos" value="<?= escapar($v('apellidos')) ?>" maxlength="80" required></label>
            <label class="campo">Tipo de documento
              <select name="tipo_documento">
                <?php foreach (['CC' => 'Cédula de ciudadanía', 'CE' => 'Cédula de extranjería', 'PPT' => 'PPT', 'PAS' => 'Pasaporte', 'TI' => 'Tarjeta de identidad', 'NIT' => 'NIT'] as $codigo => $texto): ?><option value="<?= $codigo ?>" <?= $v('tipo_documento', 'CC') === $codigo ? 'selected' : '' ?>><?= $texto ?></option><?php endforeach; ?>
              </select>
            </label>
            <label class="campo">Número de documento<input type="text" name="documento" value="<?= escapar($v('documento')) ?>" inputmode="numeric" maxlength="12" required></label>
            <label class="campo">Correo<input type="email" name="correo" value="<?= escapar($v('correo')) ?>" maxlength="150" required></label>
            <label class="campo">Teléfono<input type="tel" name="telefono" value="<?= escapar($v('telefono')) ?>" inputmode="numeric" maxlength="12" placeholder="3001234567" required></label>
            <label class="campo">Contraseña inicial<input type="password" name="clave" minlength="8" placeholder="Mínimo 8 caracteres" autocomplete="new-password" required></label>
          </div>
          <!-- Fin de datos comunes -->
          <!-- Inicio de datos del cliente -->
          <div class="datos-rol" data-rol="1">
            <p class="titulo-grupo"><i class="fa-solid fa-location-dot"></i> Dirección del cliente</p>
            <div class="rejilla-campos">
              <label class="campo campo-ancho">Dirección<input type="text" name="direccion" value="<?= escapar($v('direccion')) ?>" maxlength="200" placeholder="Ej: Calle 72 # 13-45, Apto 201"></label>
              <label class="campo">Localidad
                <select name="localidad" id="selectorLocalidad">
                  <option value="">Selecciona</option>
                  <?php foreach ($localidades as $l): ?><option value="<?= (int) $l['id'] ?>" <?= $v('localidad') === (string) $l['id'] ? 'selected' : '' ?>><?= escapar($l['nombre']) ?></option><?php endforeach; ?>
                </select>
              </label>
              <label class="campo">Barrio
                <select name="barrio" id="selectorBarrio" data-viejo="<?= escapar($v('barrio')) ?>"><option value="">Primero elige la localidad</option></select>
              </label>
            </div>
          </div>
          <!-- Fin de datos del cliente -->
          <!-- Inicio de datos del tecnico -->
          <div class="datos-rol" data-rol="2">
            <p class="titulo-grupo"><i class="fa-solid fa-toolbox"></i> Datos del técnico</p>
            <div class="rejilla-campos">
              <label class="campo">Especialidad
                <select name="categoria">
                  <option value="">Selecciona</option>
                  <?php foreach ($categorias as $c): ?><option value="<?= (int) $c['id'] ?>" <?= $v('categoria') === (string) $c['id'] ? 'selected' : '' ?>><?= escapar($c['nombre']) ?></option><?php endforeach; ?>
                </select>
              </label>
              <label class="campo">Años de experiencia<input type="number" name="experiencia" min="0" max="60" value="<?= escapar($v('experiencia', '1')) ?>"></label>
              <label class="campo">Radio de cobertura (km)<input type="number" name="radio" min="1" max="999" step="0.5" value="<?= escapar($v('radio', '10')) ?>"></label>
              <label class="campo campo-check"><input type="checkbox" name="verificado" value="1" <?= empty($viejo) || !empty($viejo['verificado']) ? 'checked' : '' ?>> Crear ya verificado (los clientes lo ven de una vez)</label>
            </div>
          </div>
          <!-- Fin de datos del tecnico -->
          <!-- Inicio de datos del administrador -->
          <div class="datos-rol" data-rol="3">
            <p class="titulo-grupo"><i class="fa-solid fa-id-badge"></i> Datos del administrador</p>
            <div class="rejilla-campos">
              <label class="campo campo-ancho">Cargo<input type="text" name="cargo" value="<?= escapar($v('cargo')) ?>" maxlength="80" placeholder="Ej: Coordinador de soporte"></label>
            </div>
          </div>
          <!-- Fin de datos del administrador -->
          <div class="pie-formulario">
            <p class="texto-gris"><i class="fa-solid fa-lock"></i> La contraseña se guarda cifrada. Compártela con la persona para que entre por primera vez.</p>
            <button type="submit" class="boton-agua boton-grande"><i class="fa-solid fa-floppy-disk"></i> Crear cuenta</button>
          </div>
        </form>
      </section>
      <!-- Fin de crear cuenta -->
      <footer class="pie-pagina">Quick Fix · Panel administrativo · <?= date('Y') ?></footer>
    </main>
    <!-- Fin de contenido principal -->
  </div>
  <script src="<?= recurso('scripts/administrador-usuarios.js') ?>"></script>
</body>
</html>

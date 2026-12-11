<?php
use Aplicacion\Controladores\ReporteControlador;
// Inicio de datos para la vista
$iniciales = mb_strtoupper(mb_substr($nombres, 0, 1) . mb_substr($apellidos, 0, 1));
$pesos = static fn ($valor): string => '$' . number_format((float) $valor, 0, ',', '.');
$estadoClase = ['PROGRAMADO' => 'reporte-programado', 'EN_CURSO' => 'reporte-en-curso', 'FINALIZADO' => 'reporte-finalizado', 'CANCELADO' => 'reporte-cancelado'];
// Los botones de descarga llevan los mismos filtros que se estan viendo
$filtrosUrl = array_filter($filtros, static fn ($v) => $v !== '' && $v !== 0);
$extraUrl = $filtrosUrl ? '&' . http_build_query($filtrosUrl) : '';
$hayFiltros = $filtrosUrl !== [];
// Fin de datos para la vista
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quick Fix | Reportes</title>
  <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= recurso('estilos/panel-administrador.css') ?>">
  <link rel="stylesheet" href="<?= recurso('estilos/administrador-usuarios.css') ?>">
  <link rel="stylesheet" href="<?= recurso('estilos/administrador-reportes.css') ?>">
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
        <a class="menu-enlace" href="<?= url('administrador.usuarios') ?>"><i class="fa-solid fa-users"></i><span>Usuarios</span></a>
        <a class="menu-enlace" href="<?= url('panel') ?>#solicitudes"><i class="fa-solid fa-clipboard-list"></i><span>Solicitudes</span></a>
        <a class="menu-enlace" href="<?= url('panel') ?>#servicios"><i class="fa-solid fa-screwdriver-wrench"></i><span>Servicios</span></a>
        <a class="menu-enlace" href="<?= url('panel') ?>#reportes"><i class="fa-solid fa-triangle-exclamation"></i><span>Incidentes</span></a>
        <a class="menu-enlace activo" href="<?= url('administrador.reportes') ?>"><i class="fa-solid fa-file-excel"></i><span>Reportes</span></a>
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
          <p class="saludo-etiqueta"><i class="fa-solid fa-circle"></i> REPORTES DEL SISTEMA</p>
          <h1>Reportes <span class="texto-agua">generales</span></h1>
          <p class="saludo-fecha"><i class="fa-solid fa-database"></i> Datos tomados de la base de datos · Periodo: <?= escapar($periodo) ?></p>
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
      <!-- Inicio de tarjeta de descarga -->
      <section class="tarjeta reporte-descarga">
        <div class="reporte-descarga-texto">
          <span class="reporte-descarga-icono"><i class="fa-solid fa-file-arrow-down"></i></span>
          <div>
            <h3>Reporte completo</h3>
            <p class="texto-gris">Un solo archivo con el resumen, los servicios, los técnicos y los usuarios<?= $hayFiltros ? ', con los filtros que tienes puestos' : '' ?>.</p>
          </div>
        </div>
        <div class="reporte-descarga-botones">
          <a class="boton-agua boton-grande" href="<?= url('administrador.reportes.excel') . $extraUrl ?>"><i class="fa-solid fa-file-excel"></i> Descargar Excel</a>
          <a class="boton-pdf boton-grande" href="<?= url('administrador.reportes.pdf') . $extraUrl ?>" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf"></i> Descargar PDF</a>
        </div>
      </section>
      <!-- Fin de tarjeta de descarga -->
      <!-- Inicio de filtros -->
      <section class="tarjeta">
        <form class="barra-filtros reporte-filtros" method="get" action="index.php">
          <input type="hidden" name="r" value="administrador.reportes">
          <label class="campo-fecha">Desde <input type="date" name="desde" value="<?= escapar($filtros['desde']) ?>"></label>
          <label class="campo-fecha">Hasta <input type="date" name="hasta" value="<?= escapar($filtros['hasta']) ?>"></label>
          <select name="estado" aria-label="Filtrar por estado del servicio">
            <option value="0">Todos los estados</option>
            <?php foreach ($estados as $e): ?><option value="<?= (int) $e['id_estado_servicio'] ?>" <?= $filtros['estado'] === (int) $e['id_estado_servicio'] ? 'selected' : '' ?>><?= escapar(ReporteControlador::estadoTexto((string) $e['estado'])) ?></option><?php endforeach; ?>
          </select>
          <button type="submit" class="boton-agua"><i class="fa-solid fa-filter"></i> Filtrar</button>
          <?php if ($hayFiltros): ?><a class="boton-limpiar" href="<?= url('administrador.reportes') ?>">Limpiar</a><?php endif; ?>
        </form>
      </section>
      <!-- Fin de filtros -->
      <!-- Inicio de tarjetas de resumen -->
      <section class="tarjetas-numeros resumen-usuarios">
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-screwdriver-wrench"></i></span>
          <span class="numero-texto">Servicios</span>
          <strong class="numero-valor"><?= $resumen['servicios'] ?></strong>
          <span class="numero-pie"><?= $resumen['activos'] ?> activos · <?= $resumen['cancelados'] ?> cancelados</span>
        </article>
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-circle-check"></i></span>
          <span class="numero-texto">Finalizados</span>
          <strong class="numero-valor"><?= $resumen['finalizados'] ?></strong>
          <span class="numero-pie">Calificación promedio: <?= $resumen['calificacion'] !== null ? $resumen['calificacion'] . ' ★' : 'sin datos' ?></span>
        </article>
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-sack-dollar"></i></span>
          <span class="numero-texto">Ingresos</span>
          <strong class="numero-valor numero-dinero"><?= $pesos($resumen['ingresos']) ?></strong>
          <span class="numero-pie">De servicios finalizados</span>
        </article>
        <article class="tarjeta-numero <?= $resumen['bloqueadas'] > 0 ? 'tarjeta-alerta' : '' ?>">
          <span class="numero-icono"><i class="fa-solid fa-user-lock"></i></span>
          <span class="numero-texto">Cuentas bloqueadas</span>
          <strong class="numero-valor"><?= $resumen['bloqueadas'] ?></strong>
          <span class="numero-pie">Por intentos fallidos (de <?= $resumen['usuarios'] ?>)</span>
        </article>
      </section>
      <!-- Fin de tarjetas de resumen -->
      <!-- Inicio de pestañas de reportes -->
      <section class="tarjeta bloque-usuarios">
        <div class="reporte-pestanas" role="tablist">
          <button type="button" class="reporte-pestana activa" data-panel="panel-servicios" role="tab"><i class="fa-solid fa-screwdriver-wrench"></i> Servicios <span><?= count($servicios) ?></span></button>
          <button type="button" class="reporte-pestana" data-panel="panel-tecnicos" role="tab"><i class="fa-solid fa-user-gear"></i> Técnicos <span><?= count($tecnicos) ?></span></button>
          <button type="button" class="reporte-pestana" data-panel="panel-usuarios" role="tab"><i class="fa-solid fa-users"></i> Usuarios <span><?= count($usuarios) ?></span></button>
        </div>
        <!-- Inicio de tabla de servicios -->
        <div class="reporte-panel activo" id="panel-servicios">
          <div class="tabla-contenedor">
            <table class="tabla-usuarios tabla-reporte">
              <thead><tr><th>Código</th><th>Fecha</th><th>Cliente</th><th>Técnico</th><th>Categoría</th><th>Problema</th><th>Estado</th><th class="columna-numero">Precio acordado</th><th class="columna-numero">Precio final</th><th>Calificación</th></tr></thead>
              <tbody>
                <?php if (empty($servicios)): ?>
                <tr><td colspan="10" class="tabla-vacia"><i class="fa-regular fa-folder-open"></i> No hay servicios en este periodo.</td></tr>
                <?php endif; ?>
                <?php foreach ($servicios as $s): ?>
                <tr>
                  <td><strong>QF-<?= str_pad((string) $s['id_solicitud'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                  <td><?= escapar(date('d/m/Y', strtotime((string) $s['fecha_contratacion']))) ?></td>
                  <td><?= escapar($s['cliente']) ?></td>
                  <td><?= escapar($s['tecnico']) ?></td>
                  <td><?= escapar($s['categoria']) ?></td>
                  <td><?= escapar($s['titulo']) ?></td>
                  <td><span class="insignia <?= $estadoClase[$s['estado']] ?? '' ?>"><?= escapar(ReporteControlador::estadoTexto((string) $s['estado'])) ?></span></td>
                  <td class="columna-numero"><?= $pesos($s['precio_acordado']) ?></td>
                  <td class="columna-numero"><?= $s['precio_final'] !== null ? $pesos($s['precio_final']) : '<span class="texto-gris">—</span>' ?></td>
                  <td><?= $s['estrellas'] !== null ? str_repeat('★', (int) $s['estrellas']) : '<span class="texto-gris">—</span>' ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
              <?php if ($servicios): ?>
              <tfoot><tr><td colspan="7">Total (<?= count($servicios) ?> servicios)</td><td class="columna-numero"><?= $pesos($resumen['totalAcordado']) ?></td><td class="columna-numero"><?= $pesos($resumen['totalFinal']) ?></td><td></td></tr></tfoot>
              <?php endif; ?>
            </table>
          </div>
        </div>
        <!-- Fin de tabla de servicios -->
        <!-- Inicio de tabla de tecnicos -->
        <div class="reporte-panel" id="panel-tecnicos">
          <div class="tabla-contenedor">
            <table class="tabla-usuarios tabla-reporte">
              <thead><tr><th>Técnico</th><th>Teléfono</th><th>Verificado</th><th class="columna-numero">Servicios</th><th class="columna-numero">Finalizados</th><th class="columna-numero">Cancelados</th><th>Calificación</th><th class="columna-numero">Ganancias</th></tr></thead>
              <tbody>
                <?php if (empty($tecnicos)): ?>
                <tr><td colspan="8" class="tabla-vacia"><i class="fa-regular fa-folder-open"></i> No hay técnicos registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($tecnicos as $t): ?>
                <tr>
                  <td><div class="celda-usuario"><div><strong><?= escapar($t['tecnico']) ?></strong><small><?= escapar($t['correo']) ?></small></div></div></td>
                  <td><?= escapar($t['telefono']) ?></td>
                  <td><span class="insignia <?= (int) $t['verificado'] === 1 ? 'insignia-verificado' : 'insignia-pendiente' ?>"><?= (int) $t['verificado'] === 1 ? 'Verificado' : 'Sin verificar' ?></span></td>
                  <td class="columna-numero"><?= (int) $t['servicios'] ?></td>
                  <td class="columna-numero"><?= (int) $t['finalizados'] ?></td>
                  <td class="columna-numero"><?= (int) $t['cancelados'] ?></td>
                  <td><?= $t['calificacion'] !== null ? escapar($t['calificacion']) . ' ★' : '<span class="texto-gris">Sin calificar</span>' ?></td>
                  <td class="columna-numero"><strong><?= $pesos($t['ganancias']) ?></strong></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- Fin de tabla de tecnicos -->
        <!-- Inicio de tabla de usuarios -->
        <div class="reporte-panel" id="panel-usuarios">
          <div class="tabla-contenedor">
            <table class="tabla-usuarios tabla-reporte">
              <thead><tr><th>Usuario</th><th>Documento</th><th>Rol</th><th>Estado</th><th class="columna-numero">Intentos fallidos</th><th>Último acceso</th><th>Registro</th></tr></thead>
              <tbody>
                <?php foreach ($usuarios as $u): ?>
                <?php $bloqueada = (int) $u['intentos_fallidos'] >= 5; ?>
                <tr class="<?= (int) $u['estado'] === 1 ? '' : 'fila-inactiva' ?>">
                  <td><div class="celda-usuario"><div><strong><?= escapar($u['usuario']) ?></strong><small><?= escapar($u['correo']) ?></small></div></div></td>
                  <td><span class="texto-gris"><?= escapar($u['tipo_documento']) ?></span> <?= escapar($u['numero_documento']) ?></td>
                  <td><?= escapar(ucfirst(strtolower((string) $u['rol']))) ?></td>
                  <td><span class="estado <?= (int) $u['estado'] === 1 ? 'estado-activo' : 'estado-inactivo' ?>"><i class="fa-solid fa-circle"></i> <?= (int) $u['estado'] === 1 ? 'Activa' : 'Desactivada' ?></span><?php if ($bloqueada): ?><small class="texto-gris bloque-visible">Bloqueada por intentos</small><?php endif; ?></td>
                  <td class="columna-numero"><?= (int) $u['intentos_fallidos'] ?></td>
                  <td><?= $u['ultimo_acceso'] ? escapar(date('d/m/Y h:i a', strtotime((string) $u['ultimo_acceso']))) : '<span class="texto-gris">Nunca</span>' ?></td>
                  <td><?= escapar(date('d/m/Y', strtotime((string) $u['fecha_creacion']))) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- Fin de tabla de usuarios -->
      </section>
      <!-- Fin de pestañas de reportes -->
    </main>
    <!-- Fin de contenido principal -->
  </div>
  <script src="<?= recurso('scripts/administrador-reportes.js') ?>"></script>
</body>
</html>

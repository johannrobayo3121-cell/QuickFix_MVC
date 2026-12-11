<?php
// Inicio de datos para la vista (solo presentacion, no consulta nada nuevo)
$primerNombre = explode(' ', $nombres)[0];
$iniciales = function_exists('mb_substr') ? mb_strtoupper(mb_substr($nombres, 0, 1) . mb_substr($apellidos, 0, 1)) : strtoupper(substr($nombres, 0, 1) . substr($apellidos, 0, 1));
$dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
$meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$hoy = new DateTime('now', new DateTimeZone('America/Bogota'));
$fechaHoy = $dias[(int) $hoy->format('w')] . ', ' . $hoy->format('j') . ' de ' . $meses[(int) $hoy->format('n')] . ' de ' . $hoy->format('Y');
$totalPerfiles = (int) $resumenPanel['clientes'] + (int) $resumenPanel['tecnicos'];
$porcentajeClientes = $totalPerfiles > 0 ? round(((int) $resumenPanel['clientes'] / $totalPerfiles) * 100) : 0;
$porcentajeTecnicos = $totalPerfiles > 0 ? 100 - $porcentajeClientes : 0;
$porcentajeServicios = (int) $resumenPanel['solicitudes'] > 0 ? min(100, round(((int) $resumenPanel['servicios'] / (int) $resumenPanel['solicitudes']) * 100)) : 0;
$hayIncidentes = (int) $resumenPanel['reportes'] > 0;
// Fin de datos para la vista
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quick Fix | Panel administrativo</title>
  <link rel="icon" type="image/png" href="<?= recurso('imagenes/logo.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= recurso('estilos/panel-administrador.css') ?>">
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
        <a class="menu-enlace activo" href="<?= url('panel') ?>"><i class="fa-solid fa-gauge-high"></i><span>Resumen general</span></a>
        <a class="menu-enlace" href="<?= url('administrador.usuarios') ?>"><i class="fa-solid fa-users"></i><span>Usuarios</span></a>
        <a class="menu-enlace" href="#solicitudes"><i class="fa-solid fa-clipboard-list"></i><span>Solicitudes</span></a>
        <a class="menu-enlace" href="#servicios"><i class="fa-solid fa-screwdriver-wrench"></i><span>Servicios</span></a>
        <a class="menu-enlace" href="#reportes"><i class="fa-solid fa-triangle-exclamation"></i><span>Incidentes</span><?php if ($hayIncidentes): ?><span class="menu-contador"><?= (int) $resumenPanel['reportes'] ?></span><?php endif; ?></a>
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
          <p class="saludo-etiqueta"><i class="fa-solid fa-circle"></i> CENTRO DE CONTROL</p>
          <h1>Hola, <span class="texto-agua"><?= escapar($primerNombre) ?></span></h1>
          <p class="saludo-fecha"><i class="fa-regular fa-calendar"></i> <?= escapar($fechaHoy) ?></p>
        </div>
        <div class="caja-usuario">
          <span class="avatar"><?= escapar($iniciales) ?></span>
          <div class="caja-usuario-datos">
            <strong><?= escapar($nombre) ?></strong>
            <small><i class="fa-solid fa-user-shield"></i> <?= escapar($cargo) ?></small>
          </div>
          <form method="post" action="<?= url('acceso.salir') ?>">
            <input type="hidden" name="_csrf" value="<?= escapar($csrf) ?>">
            <button class="boton-salir" type="submit" title="Cerrar sesión" aria-label="Cerrar sesión"><i class="fa-solid fa-right-from-bracket"></i></button>
          </form>
        </div>
      </header>
      <!-- Fin de barra superior -->
      <!-- Inicio de banner de bienvenida -->
      <section class="banner-bienvenida">
        <div class="banner-textos">
          <span class="etiqueta-rol"><i class="fa-solid fa-crown"></i> ADMINISTRADOR</span>
          <h2>Gestión de la plataforma</h2>
          <p>Desde aquí puedes supervisar las cuentas, las solicitudes y los servicios registrados en Quick Fix.</p>
          <div class="banner-chips">
            <span class="chip"><i class="fa-solid fa-user-check"></i> <?= (int) $resumenPanel['usuarios'] ?> usuarios activos</span>
            <span class="chip"><i class="fa-solid fa-clipboard-list"></i> <?= (int) $resumenPanel['solicitudes'] ?> solicitudes</span>
          </div>
          <a class="boton-banner" href="<?= url('administrador.usuarios') ?>"><i class="fa-solid fa-users-gear"></i> Gestionar usuarios</a>
        </div>
        <div class="banner-dibujo">
          <span class="banner-circulo"><i class="fa-solid fa-chart-line"></i></span>
        </div>
      </section>
      <!-- Fin de banner de bienvenida -->
      <!-- Inicio de titulo de seccion -->
      <div class="titulo-seccion">
        <h2>Resumen operativo</h2>
        <span>Datos en tiempo real de la base de datos</span>
      </div>
      <!-- Fin de titulo de seccion -->
      <!-- Inicio de tarjetas de numeros -->
      <section class="tarjetas-numeros" id="usuarios">
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-user-check"></i></span>
          <span class="numero-texto">Usuarios activos</span>
          <strong class="numero-valor"><?= (int) $resumenPanel['usuarios'] ?></strong>
          <span class="numero-pie">Cuentas habilitadas</span>
        </article>
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-users"></i></span>
          <span class="numero-texto">Clientes activos</span>
          <strong class="numero-valor"><?= (int) $resumenPanel['clientes'] ?></strong>
          <span class="numero-pie">Perfiles de cliente</span>
        </article>
        <article class="tarjeta-numero">
          <span class="numero-icono"><i class="fa-solid fa-screwdriver-wrench"></i></span>
          <span class="numero-texto">Técnicos activos</span>
          <strong class="numero-valor"><?= (int) $resumenPanel['tecnicos'] ?></strong>
          <span class="numero-pie">Perfiles de técnico</span>
        </article>
        <article class="tarjeta-numero" id="solicitudes">
          <span class="numero-icono"><i class="fa-solid fa-clipboard-list"></i></span>
          <span class="numero-texto">Solicitudes registradas</span>
          <strong class="numero-valor"><?= (int) $resumenPanel['solicitudes'] ?></strong>
          <span class="numero-pie">Pedidas por clientes</span>
        </article>
        <article class="tarjeta-numero" id="servicios">
          <span class="numero-icono"><i class="fa-solid fa-calendar-check"></i></span>
          <span class="numero-texto">Servicios contratados</span>
          <strong class="numero-valor"><?= (int) $resumenPanel['servicios'] ?></strong>
          <span class="numero-pie">Acordados con técnicos</span>
        </article>
        <article class="tarjeta-numero <?= $hayIncidentes ? 'tarjeta-alerta' : '' ?>" id="reportes">
          <span class="numero-icono"><i class="fa-solid fa-triangle-exclamation"></i></span>
          <span class="numero-texto">Incidentes pendientes</span>
          <strong class="numero-valor"><?= (int) $resumenPanel['reportes'] ?></strong>
          <span class="numero-pie"><?= $hayIncidentes ? 'Requieren revisión' : 'Todo en orden' ?></span>
        </article>
      </section>
      <!-- Fin de tarjetas de numeros -->
      <!-- Inicio de fila de detalle -->
      <section class="fila-detalle">
        <!-- Inicio de distribucion de perfiles -->
        <article class="tarjeta">
          <div class="tarjeta-encabezado">
            <h3><i class="fa-solid fa-chart-pie"></i> Distribución de perfiles</h3>
            <span class="etiqueta-suave"><?= $totalPerfiles ?> en total</span>
          </div>
          <div class="barra-doble">
            <span class="barra-clientes" style="width: <?= $porcentajeClientes ?>%"></span>
            <span class="barra-tecnicos" style="width: <?= $porcentajeTecnicos ?>%"></span>
          </div>
          <ul class="leyenda">
            <li><span class="punto punto-clientes"></span> Clientes <strong><?= (int) $resumenPanel['clientes'] ?> · <?= $porcentajeClientes ?>%</strong></li>
            <li><span class="punto punto-tecnicos"></span> Técnicos <strong><?= (int) $resumenPanel['tecnicos'] ?> · <?= $porcentajeTecnicos ?>%</strong></li>
          </ul>
        </article>
        <!-- Fin de distribucion de perfiles -->
        <!-- Inicio de solicitudes convertidas -->
        <article class="tarjeta">
          <div class="tarjeta-encabezado">
            <h3><i class="fa-solid fa-arrows-rotate"></i> Solicitudes con servicio</h3>
            <span class="etiqueta-suave"><?= $porcentajeServicios ?>%</span>
          </div>
          <p class="texto-gris">Servicios contratados frente a solicitudes registradas.</p>
          <div class="barra-progreso"><span style="width: <?= $porcentajeServicios ?>%"></span></div>
          <div class="progreso-numeros">
            <span><strong><?= (int) $resumenPanel['servicios'] ?></strong> servicios</span>
            <span><strong><?= (int) $resumenPanel['solicitudes'] ?></strong> solicitudes</span>
          </div>
        </article>
        <!-- Fin de solicitudes convertidas -->
        <!-- Inicio de estado de incidentes -->
        <article class="tarjeta tarjeta-estado <?= $hayIncidentes ? 'estado-alerta' : 'estado-ok' ?>">
          <span class="estado-icono"><i class="fa-solid <?= $hayIncidentes ? 'fa-bell' : 'fa-circle-check' ?>"></i></span>
          <h3><?= $hayIncidentes ? 'Hay incidentes por revisar' : 'Sin incidentes pendientes' ?></h3>
          <p><?= $hayIncidentes ? (int) $resumenPanel['reportes'] . ' reporte(s) aún no tienen fecha de resolución.' : 'Todos los reportes registrados ya fueron resueltos.' ?></p>
        </article>
        <!-- Fin de estado de incidentes -->
      </section>
      <!-- Fin de fila de detalle -->
      <!-- Inicio de aviso -->
      <section class="aviso">
        <span class="aviso-icono"><i class="fa-solid fa-circle-info"></i></span>
        <div>
          <strong>Primera etapa implementada</strong>
          <p>Esta entrega habilita el inicio de sesión y el acceso controlado a los tres dashboards. Ya puedes crear, activar y desactivar cuentas desde <a href="<?= url('administrador.usuarios') ?>">Usuarios</a>.</p>
        </div>
      </section>
      <!-- Fin de aviso -->
      <footer class="pie-pagina">Quick Fix · Panel administrativo · <?= date('Y') ?></footer>
    </main>
    <!-- Fin de contenido principal -->
  </div>
</body>
</html>

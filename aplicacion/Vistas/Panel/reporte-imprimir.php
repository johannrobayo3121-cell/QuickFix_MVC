<?php
use Aplicacion\Controladores\ReporteControlador;
// Inicio de datos para la vista
$pesos = static fn ($valor): string => '$' . number_format((float) $valor, 0, ',', '.');
// Fin de datos para la vista
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte_QuickFix_<?= date('Y-m-d') ?></title>
  <style>
    /* Inicio de estilos del reporte para imprimir */
    @page { size: A4 landscape; margin: 14mm; }
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #0f2b2a; margin: 0; padding: 20px; }
    .encabezado { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid #0f766e; padding-bottom: 10px; margin-bottom: 14px; }
    .encabezado-marca { display: flex; align-items: center; gap: 12px; }
    .encabezado img { width: 46px; height: 46px; object-fit: contain; }
    h1 { font-size: 20px; margin: 0; color: #0f766e; }
    h2 { font-size: 14px; color: #0f766e; margin: 22px 0 8px; }
    .gris { color: #5f7a78; }
    .resumen { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
    .resumen div { border: 1px solid #dcefec; border-radius: 8px; padding: 8px 10px; background: #f4fbfa; }
    .resumen strong { display: block; font-size: 16px; color: #0f766e; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #0f766e; color: #fff; text-align: left; padding: 6px; font-size: 10px; }
    td { padding: 5px 6px; border-bottom: 1px solid #dcefec; }
    tr:nth-child(even) td { background: #f8fdfc; }
    tfoot td { font-weight: bold; background: #e6faf7 !important; border-top: 2px solid #0f766e; }
    .numero { text-align: right; white-space: nowrap; }
    .sin-corte td:nth-child(1), .sin-corte td:nth-child(2) { white-space: nowrap; }
    .vacio { text-align: center; color: #5f7a78; padding: 14px; }
    .pie { margin-top: 20px; font-size: 9px; color: #5f7a78; text-align: center; }
    .aviso { background: #fff7e6; border: 1px solid #f59e0b; border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; }
    .aviso button { margin-left: 8px; padding: 6px 12px; border: 0; border-radius: 6px; background: #0f766e; color: #fff; cursor: pointer; }
    h2, table { page-break-inside: auto; }
    tr { page-break-inside: avoid; }
    @media print { .aviso { display: none; } body { padding: 0; } }
    /* Fin de estilos del reporte para imprimir */
  </style>
</head>
<body>
  <!-- Inicio de aviso (no sale en el PDF) -->
  <div class="aviso">En la ventana que se abre, elige <strong>"Guardar como PDF"</strong> como destino. <button type="button" onclick="window.print()">Abrir otra vez</button></div>
  <!-- Fin de aviso -->
  <!-- Inicio de encabezado -->
  <div class="encabezado">
    <div class="encabezado-marca">
      <img src="<?= recurso('imagenes/logo.png') ?>" alt="Quick Fix">
      <div>
        <h1>Quick Fix · Reporte general</h1>
        <span class="gris">Periodo: <?= escapar($periodo) ?></span>
      </div>
    </div>
    <div class="gris" style="text-align:right">Generado: <?= date('d/m/Y h:i a') ?><br>Por: <?= escapar($nombre) ?></div>
  </div>
  <!-- Fin de encabezado -->
  <!-- Inicio de resumen -->
  <div class="resumen">
    <div><span class="gris">Servicios</span><strong><?= $resumen['servicios'] ?></strong></div>
    <div><span class="gris">Finalizados</span><strong><?= $resumen['finalizados'] ?></strong></div>
    <div><span class="gris">Cancelados</span><strong><?= $resumen['cancelados'] ?></strong></div>
    <div><span class="gris">Ingresos</span><strong><?= $pesos($resumen['ingresos']) ?></strong></div>
    <div><span class="gris">Cuentas bloqueadas</span><strong><?= $resumen['bloqueadas'] ?> de <?= $resumen['usuarios'] ?></strong></div>
  </div>
  <!-- Fin de resumen -->
  <!-- Inicio de servicios -->
  <h2>1. Servicios</h2>
  <table class="sin-corte">
    <thead><tr><th>Código</th><th>Fecha</th><th>Cliente</th><th>Técnico</th><th>Categoría</th><th>Problema</th><th>Estado</th><th class="numero">Precio acordado</th><th class="numero">Precio final</th><th>Calif.</th></tr></thead>
    <tbody>
      <?php if (empty($servicios)): ?><tr><td colspan="10" class="vacio">No hay servicios en este periodo.</td></tr><?php endif; ?>
      <?php foreach ($servicios as $s): ?>
      <tr>
        <td>QF-<?= str_pad((string) $s['id_solicitud'], 4, '0', STR_PAD_LEFT) ?></td>
        <td><?= date('d/m/Y', strtotime((string) $s['fecha_contratacion'])) ?></td>
        <td><?= escapar($s['cliente']) ?></td>
        <td><?= escapar($s['tecnico']) ?></td>
        <td><?= escapar($s['categoria']) ?></td>
        <td><?= escapar($s['titulo']) ?></td>
        <td><?= escapar(ReporteControlador::estadoTexto((string) $s['estado'])) ?></td>
        <td class="numero"><?= $pesos($s['precio_acordado']) ?></td>
        <td class="numero"><?= $s['precio_final'] !== null ? $pesos($s['precio_final']) : '—' ?></td>
        <td><?= $s['estrellas'] !== null ? (int) $s['estrellas'] . ' ★' : '—' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <?php if ($servicios): ?><tfoot><tr><td colspan="7">Total (<?= count($servicios) ?> servicios)</td><td class="numero"><?= $pesos($resumen['totalAcordado']) ?></td><td class="numero"><?= $pesos($resumen['totalFinal']) ?></td><td></td></tr></tfoot><?php endif; ?>
  </table>
  <!-- Fin de servicios -->
  <!-- Inicio de tecnicos -->
  <h2>2. Técnicos</h2>
  <table>
    <thead><tr><th>Técnico</th><th>Correo</th><th>Teléfono</th><th>Verificado</th><th class="numero">Servicios</th><th class="numero">Finalizados</th><th class="numero">Cancelados</th><th>Calificación</th><th class="numero">Ganancias</th></tr></thead>
    <tbody>
      <?php foreach ($tecnicos as $t): ?>
      <tr>
        <td><?= escapar($t['tecnico']) ?></td>
        <td><?= escapar($t['correo']) ?></td>
        <td><?= escapar($t['telefono']) ?></td>
        <td><?= (int) $t['verificado'] === 1 ? 'Sí' : 'No' ?></td>
        <td class="numero"><?= (int) $t['servicios'] ?></td>
        <td class="numero"><?= (int) $t['finalizados'] ?></td>
        <td class="numero"><?= (int) $t['cancelados'] ?></td>
        <td><?= $t['calificacion'] !== null ? escapar($t['calificacion']) . ' ★' : 'Sin calificar' ?></td>
        <td class="numero"><?= $pesos($t['ganancias']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot><tr><td colspan="8">Total ganancias</td><td class="numero"><?= $pesos($resumen['ingresos']) ?></td></tr></tfoot>
  </table>
  <!-- Fin de tecnicos -->
  <!-- Inicio de usuarios -->
  <h2>3. Usuarios</h2>
  <table>
    <thead><tr><th>Usuario</th><th>Correo</th><th>Documento</th><th>Rol</th><th>Estado</th><th class="numero">Intentos fallidos</th><th>Bloqueada</th><th>Último acceso</th><th>Registro</th></tr></thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= escapar($u['usuario']) ?></td>
        <td><?= escapar($u['correo']) ?></td>
        <td><?= escapar($u['tipo_documento'] . ' ' . $u['numero_documento']) ?></td>
        <td><?= escapar(ucfirst(strtolower((string) $u['rol']))) ?></td>
        <td><?= (int) $u['estado'] === 1 ? 'Activa' : 'Desactivada' ?></td>
        <td class="numero"><?= (int) $u['intentos_fallidos'] ?></td>
        <td><?= (int) $u['intentos_fallidos'] >= 5 ? 'Sí' : 'No' ?></td>
        <td><?= $u['ultimo_acceso'] ? date('d/m/Y h:i a', strtotime((string) $u['ultimo_acceso'])) : 'Nunca' ?></td>
        <td><?= date('d/m/Y', strtotime((string) $u['fecha_creacion'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <!-- Fin de usuarios -->
  <p class="pie">Quick Fix · Reporte generado automáticamente desde la base de datos quickfix_db2</p>
  <script>
    // Inicio de abrir la ventana de imprimir al cargar
    window.addEventListener('load', () => setTimeout(() => window.print(), 400));
    // Fin de abrir la ventana de imprimir al cargar
  </script>
</body>
</html>

<?php
declare(strict_types=1);
namespace Aplicacion\Controladores;
use Aplicacion\Nucleo\ControlAcceso;
use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\ExcelSimple;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\ReporteModelo;
// Inicio de controlador de reportes
//   index.php?r=administrador.reportes        -> pantalla con los 3 reportes y sus filtros
//   index.php?r=administrador.reportes.excel  -> descarga un Excel con 3 hojas (servicios, tecnicos, usuarios)
//   index.php?r=administrador.reportes.pdf    -> version para imprimir o guardar como PDF
// Solo entran usuarios con rol 3 (ADMINISTRADOR)
final class ReporteControlador extends Controlador
{
    public function __construct(private AccesoModelo $acceso, private ReporteModelo $reportes) {}
    // Inicio de pantalla de reportes
    public function principal(): void
    {
        ControlAcceso::exigirUsuario($this->acceso, [3]);
        $this->mostrarVista('Panel/administrador-reportes', $this->datosReporte() + [
            'nombre' => trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']),
            'nombres' => $_SESSION['nombres'],
            'apellidos' => $_SESSION['apellidos'],
            'estados' => $this->reportes->estadosServicio(),
            'csrf' => Seguridad::generarToken(),
        ]);
    }
    // Fin de pantalla de reportes
    // Inicio de version PDF
    public function pdf(): void
    {
        ControlAcceso::exigirUsuario($this->acceso, [3]);
        $this->mostrarVista('Panel/reporte-imprimir', $this->datosReporte() + [
            'nombre' => trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']),
        ]);
    }
    // Fin de version PDF
    // Inicio de descarga en Excel
    public function excel(): void
    {
        ControlAcceso::exigirUsuario($this->acceso, [3]);
        $d = $this->datosReporte();
        $subtitulo = 'Periodo: ' . $d['periodo'] . '   |   Generado: ' . date('d/m/Y h:i a') . ' por ' . trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']);
        $resumen = $d['resumen'];
        $hojas = [
            [
                'nombre' => 'Resumen',
                'titulo' => 'Quick Fix - Reporte general',
                'subtitulo' => $subtitulo,
                'encabezados' => ['Indicador', 'Valor'],
                'filas' => [
                    ['Servicios en el periodo', $resumen['servicios']],
                    ['Servicios finalizados', $resumen['finalizados']],
                    ['Servicios en curso o programados', $resumen['activos']],
                    ['Servicios cancelados', $resumen['cancelados']],
                    ['Ingresos de servicios finalizados', $resumen['ingresos']],
                    ['Calificación promedio', $resumen['calificacion'] ?? 'Sin calificaciones'],
                    ['Técnicos registrados', count($d['tecnicos'])],
                    ['Cuentas de usuario', $resumen['usuarios']],
                    ['Cuentas bloqueadas por intentos fallidos', $resumen['bloqueadas']],
                ],
                'anchos' => [42, 22],
                'dinero' => [],
            ],
            [
                'nombre' => 'Servicios',
                'titulo' => 'Reporte de servicios',
                'subtitulo' => $subtitulo,
                'encabezados' => ['Código', 'Fecha', 'Cliente', 'Técnico', 'Categoría', 'Problema', 'Estado', 'Precio acordado', 'Precio final', 'Calificación'],
                'filas' => array_map(static fn (array $s): array => [
                    'QF-' . str_pad((string) $s['id_solicitud'], 4, '0', STR_PAD_LEFT),
                    date('d/m/Y', strtotime((string) $s['fecha_contratacion'])),
                    $s['cliente'],
                    $s['tecnico'],
                    $s['categoria'],
                    $s['titulo'],
                    self::estadoTexto((string) $s['estado']),
                    (float) $s['precio_acordado'],
                    $s['precio_final'] !== null ? (float) $s['precio_final'] : '',
                    $s['estrellas'] !== null ? (int) $s['estrellas'] : '',
                ], $d['servicios']),
                'total' => ['TOTAL', count($d['servicios']) . ' servicio(s)', '', '', '', '', '', $resumen['totalAcordado'], $resumen['totalFinal'], ''],
                'anchos' => [11, 12, 24, 24, 20, 34, 14, 16, 14, 12],
                'dinero' => [7, 8],
            ],
            [
                'nombre' => 'Técnicos',
                'titulo' => 'Reporte de técnicos',
                'subtitulo' => $subtitulo,
                'encabezados' => ['Técnico', 'Correo', 'Teléfono', 'Verificado', 'Estado', 'Servicios', 'Finalizados', 'Cancelados', 'Calificación promedio', 'Ganancias'],
                'filas' => array_map(static fn (array $t): array => [
                    $t['tecnico'],
                    $t['correo'],
                    $t['telefono'],
                    (int) $t['verificado'] === 1 ? 'Sí' : 'No',
                    ucfirst(strtolower((string) $t['estado'])),
                    (int) $t['servicios'],
                    (int) $t['finalizados'],
                    (int) $t['cancelados'],
                    $t['calificacion'] !== null ? (float) $t['calificacion'] : 'Sin calificar',
                    (float) $t['ganancias'],
                ], $d['tecnicos']),
                'total' => ['TOTAL', '', '', '', '', array_sum(array_column($d['tecnicos'], 'servicios')), array_sum(array_column($d['tecnicos'], 'finalizados')), array_sum(array_column($d['tecnicos'], 'cancelados')), '', $resumen['ingresos']],
                'anchos' => [26, 30, 14, 11, 11, 11, 12, 12, 20, 16],
                'dinero' => [9],
            ],
            [
                'nombre' => 'Usuarios',
                'titulo' => 'Reporte de usuarios',
                'subtitulo' => $subtitulo,
                'encabezados' => ['Usuario', 'Correo', 'Documento', 'Rol', 'Estado', 'Intentos fallidos', 'Bloqueada', 'Último acceso', 'Fecha de registro'],
                'filas' => array_map(static fn (array $u): array => [
                    $u['usuario'],
                    $u['correo'],
                    $u['tipo_documento'] . ' ' . $u['numero_documento'],
                    ucfirst(strtolower((string) $u['rol'])),
                    (int) $u['estado'] === 1 ? 'Activa' : 'Desactivada',
                    (int) $u['intentos_fallidos'],
                    (int) $u['intentos_fallidos'] >= 5 ? 'Sí' : 'No',
                    $u['ultimo_acceso'] ? date('d/m/Y h:i a', strtotime((string) $u['ultimo_acceso'])) : 'Nunca',
                    date('d/m/Y', strtotime((string) $u['fecha_creacion'])),
                ], $d['usuarios']),
                'anchos' => [26, 30, 16, 15, 13, 16, 11, 20, 17],
                'dinero' => [],
            ],
        ];
        ExcelSimple::descargar('Reporte_QuickFix_' . date('Y-m-d') . '.xlsx', $hojas);
    }
    // Fin de descarga en Excel
    // Inicio de datos compartidos
    // La pantalla, el Excel y el PDF usan los mismos datos y filtros
    private function datosReporte(): array
    {
        $filtros = $this->filtros($_GET);
        $servicios = $this->reportes->servicios($filtros);
        $tecnicos = $this->reportes->tecnicos($filtros);
        $usuarios = $this->reportes->usuarios();
        $finalizados = array_filter($servicios, static fn ($s) => $s['estado'] === 'FINALIZADO');
        $estrellas = array_filter(array_column($servicios, 'estrellas'), static fn ($e) => $e !== null);
        return [
            'filtros' => $filtros,
            'periodo' => $this->textoPeriodo($filtros),
            'servicios' => $servicios,
            'tecnicos' => $tecnicos,
            'usuarios' => $usuarios,
            'resumen' => [
                'servicios' => count($servicios),
                'finalizados' => count($finalizados),
                'activos' => count(array_filter($servicios, static fn ($s) => in_array($s['estado'], ['PROGRAMADO', 'EN_CURSO'], true))),
                'cancelados' => count(array_filter($servicios, static fn ($s) => $s['estado'] === 'CANCELADO')),
                'ingresos' => array_sum(array_map(static fn ($s) => (float) ($s['precio_final'] ?? $s['precio_acordado']), $finalizados)),
                'totalAcordado' => array_sum(array_map(static fn ($s) => (float) $s['precio_acordado'], $servicios)),
                'totalFinal' => array_sum(array_map(static fn ($s) => (float) ($s['precio_final'] ?? 0), $servicios)),
                'calificacion' => $estrellas ? round(array_sum($estrellas) / count($estrellas), 1) : null,
                'usuarios' => count($usuarios),
                'bloqueadas' => count(array_filter($usuarios, static fn ($u) => (int) $u['intentos_fallidos'] >= 5)),
            ],
        ];
    }
    // Fin de datos compartidos
    // Inicio de ayudas
    private function filtros(array $entrada): array
    {
        $fecha = static fn (string $campo): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($entrada[$campo] ?? '')) ? (string) $entrada[$campo] : '';
        $filtros = [
            'desde' => $fecha('desde'),
            'hasta' => $fecha('hasta'),
            'estado' => max(0, min(4, (int) ($entrada['estado'] ?? 0))),
        ];
        // Si ponen las fechas al reves, se acomodan
        if ($filtros['desde'] !== '' && $filtros['hasta'] !== '' && $filtros['desde'] > $filtros['hasta']) {
            [$filtros['desde'], $filtros['hasta']] = [$filtros['hasta'], $filtros['desde']];
        }
        return $filtros;
    }
    private function textoPeriodo(array $filtros): string
    {
        $formato = static fn (string $f): string => date('d/m/Y', strtotime($f));
        return match (true) {
            $filtros['desde'] !== '' && $filtros['hasta'] !== '' => 'del ' . $formato($filtros['desde']) . ' al ' . $formato($filtros['hasta']),
            $filtros['desde'] !== '' => 'desde el ' . $formato($filtros['desde']),
            $filtros['hasta'] !== '' => 'hasta el ' . $formato($filtros['hasta']),
            default => 'todo el historial',
        };
    }
    public static function estadoTexto(string $estado): string
    {
        return ['PROGRAMADO' => 'Programado', 'EN_CURSO' => 'En curso', 'FINALIZADO' => 'Finalizado', 'CANCELADO' => 'Cancelado'][$estado] ?? $estado;
    }
    // Fin de ayudas
}
// Fin de controlador de reportes

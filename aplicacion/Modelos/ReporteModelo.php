<?php
declare(strict_types=1);
namespace Aplicacion\Modelos;
use PDO;
// Inicio de modelo de reportes
// Consultas que arman los tres reportes del administrador: servicios, tecnicos y usuarios
final class ReporteModelo
{
    public function __construct(private PDO $bd) {}
    // Inicio de reporte de servicios
    // Filtros: desde y hasta (fecha de contratacion) y estado del servicio
    public function servicios(array $filtros): array
    {
        [$condicion, $parametros] = $this->condicionFechas($filtros, 'sc.fecha_contratacion');
        if ((int) $filtros['estado'] > 0) {
            $condicion .= ' AND sc.estados_servicio_id_estado_servicio = :estado';
            $parametros['estado'] = (int) $filtros['estado'];
        }
        $consulta = $this->bd->prepare(
            "SELECT sc.id_servicio, sc.fecha_contratacion, s.id_solicitud, s.titulo, cs.categorias_servicio AS categoria,
                    CONCAT(pc.nombres, ' ', pc.apellidos) AS cliente, CONCAT(pt.nombres, ' ', pt.apellidos) AS tecnico,
                    es.estado, sc.precio_acordado, sc.precio_final, ca.estrellas
             FROM servicios_contratados sc
             INNER JOIN postulaciones po ON po.id_postulacion = sc.postulaciones_id_postulacion
             INNER JOIN solicitudes s ON s.id_solicitud = po.solicitudes_id_solicitud
             INNER JOIN categorias_servicios cs ON cs.id_categoria = s.categorias_servicios_id_categoria
             INNER JOIN clientes c ON c.id_cliente = sc.id_cliente
             INNER JOIN persona pc ON pc.id_persona = c.PERSONA_id_persona
             INNER JOIN tecnicos t ON t.id_tecnico = sc.id_tecnico
             INNER JOIN persona pt ON pt.id_persona = t.PERSONA_id_persona
             INNER JOIN estados_servicio es ON es.id_estado_servicio = sc.estados_servicio_id_estado_servicio
             LEFT JOIN calificaciones ca ON ca.servicios_contratados_id_servicio = sc.id_servicio
             WHERE 1 = 1 {$condicion}
             ORDER BY sc.fecha_contratacion DESC, sc.id_servicio DESC"
        );
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }
    // Fin de reporte de servicios
    // Inicio de reporte de tecnicos
    // Por cada tecnico: servicios del periodo, finalizados, cancelados, calificacion promedio y ganancias
    public function tecnicos(array $filtros): array
    {
        [$condicion, $parametros] = $this->condicionFechas($filtros, 'sc.fecha_contratacion');
        $consulta = $this->bd->prepare(
            "SELECT t.id_tecnico, CONCAT(p.nombres, ' ', p.apellidos) AS tecnico, p.correo, p.telefono, t.verificado, t.estado,
                    COUNT(sc.id_servicio) AS servicios,
                    COALESCE(SUM(sc.estados_servicio_id_estado_servicio = 3), 0) AS finalizados,
                    COALESCE(SUM(sc.estados_servicio_id_estado_servicio = 4), 0) AS cancelados,
                    ROUND(AVG(ca.estrellas), 1) AS calificacion,
                    COALESCE(SUM(CASE WHEN sc.estados_servicio_id_estado_servicio = 3 THEN COALESCE(sc.precio_final, sc.precio_acordado) ELSE 0 END), 0) AS ganancias
             FROM tecnicos t
             INNER JOIN persona p ON p.id_persona = t.PERSONA_id_persona
             LEFT JOIN servicios_contratados sc ON sc.id_tecnico = t.id_tecnico {$condicion}
             LEFT JOIN calificaciones ca ON ca.servicios_contratados_id_servicio = sc.id_servicio
             GROUP BY t.id_tecnico, p.nombres, p.apellidos, p.correo, p.telefono, t.verificado, t.estado
             ORDER BY ganancias DESC, servicios DESC, tecnico"
        );
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }
    // Fin de reporte de tecnicos
    // Inicio de reporte de usuarios
    // Todas las cuentas: rol, estado, intentos fallidos y ultimo acceso
    public function usuarios(): array
    {
        $consulta = $this->bd->query(
            "SELECT u.id_usuario, CONCAT(p.nombres, ' ', p.apellidos) AS usuario, p.correo, p.tipo_documento, p.numero_documento,
                    r.nombre_rol AS rol, u.estado, u.intentos_fallidos, u.ultimo_acceso, u.fecha_creacion
             FROM usuarios u
             INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
             INNER JOIN rol r ON r.id_rol = u.ROL_id_rol
             WHERE u.fecha_eliminacion IS NULL
             ORDER BY u.ROL_id_rol, p.nombres"
        );
        return $consulta->fetchAll();
    }
    // Fin de reporte de usuarios
    // Inicio de estados para el filtro
    public function estadosServicio(): array
    {
        return $this->bd->query('SELECT id_estado_servicio, estado FROM estados_servicio ORDER BY orden')->fetchAll();
    }
    // Fin de estados para el filtro
    // Inicio de armar condicion de fechas
    private function condicionFechas(array $filtros, string $columna): array
    {
        $condicion = '';
        $parametros = [];
        if ($filtros['desde'] !== '') {
            $condicion .= " AND {$columna} >= :desde";
            $parametros['desde'] = $filtros['desde'] . ' 00:00:00';
        }
        if ($filtros['hasta'] !== '') {
            $condicion .= " AND {$columna} <= :hasta";
            $parametros['hasta'] = $filtros['hasta'] . ' 23:59:59';
        }
        return [$condicion, $parametros];
    }
    // Fin de armar condicion de fechas
}
// Fin de modelo de reportes

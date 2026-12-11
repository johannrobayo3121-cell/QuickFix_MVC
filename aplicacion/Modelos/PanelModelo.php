<?php
declare(strict_types=1);

namespace Aplicacion\Modelos;

use PDO;

final class PanelModelo
{
    public function __construct(private PDO $bd) {}

    public function resumenAdministrador(): array
    {
        return [
            'usuarios' => (int) $this->bd->query("SELECT COUNT(*) FROM usuarios WHERE estado = 1 AND fecha_eliminacion IS NULL")->fetchColumn(),
            'clientes' => (int) $this->bd->query("SELECT COUNT(*) FROM clientes WHERE estado = 'ACTIVO'")->fetchColumn(),
            'tecnicos' => (int) $this->bd->query("SELECT COUNT(*) FROM tecnicos WHERE estado = 'ACTIVO'")->fetchColumn(),
            'solicitudes' => (int) $this->bd->query("SELECT COUNT(*) FROM solicitudes WHERE fecha_eliminacion IS NULL")->fetchColumn(),
            'servicios' => (int) $this->bd->query('SELECT COUNT(*) FROM servicios_contratados')->fetchColumn(),
            'reportes' => (int) $this->bd->query('SELECT COUNT(*) FROM reportes_incidente WHERE fecha_resolucion IS NULL')->fetchColumn(),
        ];
    }

    public function direccionCliente(int $idClienteBuscado): string
    {
        $consulta = $this->bd->prepare(
            'SELECT direccion FROM direcciones_cliente
             WHERE clientes_id_cliente = :id AND fecha_eliminacion IS NULL
             ORDER BY es_principal DESC, id_direccion ASC LIMIT 1'
        );
        $consulta->execute(['id' => $idClienteBuscado]);
        return (string) ($consulta->fetchColumn() ?: 'Bogotá, Colombia');
    }

    public function especialidadTecnico(int $idTecnicoBuscado): string
    {
        $consulta = $this->bd->prepare(
            'SELECT e.nombre FROM tecnico_especialidades te
             INNER JOIN especialidades e ON e.id_especialidad = te.especialidades_id_especialidad
             WHERE te.tecnicos_id_tecnico = :id
             ORDER BY e.nombre LIMIT 1'
        );
        $consulta->execute(['id' => $idTecnicoBuscado]);
        return (string) ($consulta->fetchColumn() ?: 'Técnico');
    }

    // Inicio de proximos servicios del tecnico
    // Servicios contratados (programados o en curso) del tecnico que inicio sesion
    public function proximosServicios(int $idTecnicoBuscado): array
    {
        $consulta = $this->bd->prepare(
            'SELECT sc.id_servicio, s.id_solicitud, s.titulo, s.fecha_preferida, s.hora_preferida_inicio, sc.precio_acordado,
                    p.nombres, p.apellidos, d.direccion
             FROM servicios_contratados sc
             INNER JOIN postulaciones po ON po.id_postulacion = sc.postulaciones_id_postulacion
             INNER JOIN solicitudes s ON s.id_solicitud = po.solicitudes_id_solicitud
             INNER JOIN clientes c ON c.id_cliente = sc.id_cliente
             INNER JOIN persona p ON p.id_persona = c.PERSONA_id_persona
             INNER JOIN direcciones_cliente d ON d.id_direccion = s.direcciones_cliente_id_direccion
             WHERE sc.id_tecnico = :id AND sc.estados_servicio_id_estado_servicio IN (1, 2)
             ORDER BY s.fecha_preferida ASC, s.hora_preferida_inicio ASC
             LIMIT 3'
        );
        $consulta->execute(['id' => $idTecnicoBuscado]);
        return $consulta->fetchAll();
    }
    // Fin de proximos servicios del tecnico

    public function cargoAdministrador(int $idPersonaBuscada): string
    {
        $consulta = $this->bd->prepare('SELECT cargo FROM administrador WHERE PERSONA_id_persona = :id AND estado = 1 LIMIT 1');
        $consulta->execute(['id' => $idPersonaBuscada]);
        return (string) ($consulta->fetchColumn() ?: 'Administrador');
    }
}

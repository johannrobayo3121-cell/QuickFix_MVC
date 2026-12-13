<?php
declare(strict_types=1);

namespace Aplicacion\Modelos;

use PDO;
use Throwable;

// Inicio de modelo del administrador
// Lista los usuarios y cambia su estado en la base de datos
final class AdministradorModelo
{
    public function __construct(private PDO $bd) {}

    // $filtros: rol (0 = todos), estado ('' | '1' | '0'), buscar (texto)
    public function usuarios(array $filtros): array
    {
        $sql = 'SELECT u.id_usuario, u.estado, u.intentos_fallidos, u.ultimo_acceso, u.ROL_id_rol, r.nombre_rol,
                       p.id_persona, p.nombres, p.apellidos, p.correo, p.telefono, p.tipo_documento, p.numero_documento,
                       p.fecha_registro, t.verificado
                FROM usuarios u
                INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
                INNER JOIN rol r ON r.id_rol = u.ROL_id_rol
                LEFT JOIN tecnicos t ON t.PERSONA_id_persona = p.id_persona
                WHERE u.fecha_eliminacion IS NULL';
        $parametros = [];
        if ((int) $filtros['rol'] > 0) {
            $sql .= ' AND u.ROL_id_rol = :rol';
            $parametros['rol'] = (int) $filtros['rol'];
        }
        if ($filtros['estado'] === '1' || $filtros['estado'] === '0') {
            $sql .= ' AND u.estado = :estado';
            $parametros['estado'] = (int) $filtros['estado'];
        }
        if ($filtros['buscar'] !== '') {
            $sql .= ' AND (p.nombres LIKE :b1 OR p.apellidos LIKE :b2 OR p.correo LIKE :b3 OR p.numero_documento LIKE :b4)';
            $patronBusqueda = '%' . $filtros['buscar'] . '%';
            $parametros += ['b1' => $patronBusqueda, 'b2' => $patronBusqueda, 'b3' => $patronBusqueda, 'b4' => $patronBusqueda];
        }
        $sql .= ' ORDER BY p.fecha_registro DESC, u.id_usuario DESC';
        $consulta = $this->bd->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    public function resumen(): array
    {
        $fila = $this->bd->query(
            'SELECT COUNT(*) AS total,
                    SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) AS activos,
                    SUM(CASE WHEN estado = 0 THEN 1 ELSE 0 END) AS inactivos
             FROM usuarios WHERE fecha_eliminacion IS NULL'
        )->fetch();
        $pendientes = (int) $this->bd->query('SELECT COUNT(*) FROM tecnicos WHERE verificado = 0 AND estado = \'ACTIVO\'')->fetchColumn();
        return ['total' => (int) $fila['total'], 'activos' => (int) $fila['activos'], 'inactivos' => (int) $fila['inactivos'], 'pendientes' => $pendientes];
    }

    public function usuario(int $idUsuario): ?array
    {
        $consulta = $this->bd->prepare(
            'SELECT u.id_usuario, u.estado, u.ROL_id_rol, u.PERSONA_id_persona, p.nombres, p.apellidos
             FROM usuarios u INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
             WHERE u.id_usuario = :id AND u.fecha_eliminacion IS NULL LIMIT 1'
        );
        $consulta->execute(['id' => $idUsuario]);
        return $consulta->fetch() ?: null;
    }

    public function administradoresActivos(): int
    {
        return (int) $this->bd->query('SELECT COUNT(*) FROM usuarios WHERE ROL_id_rol = 3 AND estado = 1 AND fecha_eliminacion IS NULL')->fetchColumn();
    }

    // Activa o desactiva la cuenta y tambien su perfil (clientes / tecnicos / administrador)
    // Al activar se reinician los intentos fallidos (sirve para desbloquear cuentas)
    public function cambiarEstado(array $usuario, bool $activo): bool
    {
        $estado = $activo ? 1 : 0;
        $persona = (int) $usuario['PERSONA_id_persona'];
        try {
            $this->bd->beginTransaction();
            $this->bd->prepare(
                'UPDATE usuarios SET estado = :estado, ' . ($activo ? 'intentos_fallidos = 0, ' : '') . 'fecha_actualizacion = NOW() WHERE id_usuario = :id'
            )->execute(['estado' => $estado, 'id' => (int) $usuario['id_usuario']]);
            $this->cambiarPerfil((int) $usuario['ROL_id_rol'], $persona, $activo);
            $this->bd->commit();
            return true;
        } catch (Throwable $error) {
            if ($this->bd->inTransaction()) {
                $this->bd->rollBack();
            }
            error_log('[QuickFix] cambiarEstado: ' . $error->getMessage());
            return false;
        }
    }

    // Inicio de cambiar perfil
    // Activa o desactiva el perfil de la persona segun su rol (clientes / tecnicos / administrador)
    private function cambiarPerfil(int $rol, int $persona, bool $activo): void
    {
        switch ($rol) {
            case 1:
                $this->bd->prepare('UPDATE clientes SET estado = :estado WHERE PERSONA_id_persona = :persona')
                    ->execute(['estado' => $activo ? 'ACTIVO' : 'INACTIVO', 'persona' => $persona]);
                break;
            case 2:
                // desactivado: deja de aparecerle a los clientes; activado: vuelve a estar disponible si esta verificado
                $this->bd->prepare(
                    'UPDATE tecnicos SET estado = :estado, disponible = ' . ($activo ? 'verificado' : '0') . ' WHERE PERSONA_id_persona = :persona'
                )->execute(['estado' => $activo ? 'ACTIVO' : 'INACTIVO', 'persona' => $persona]);
                break;
            case 3:
                $this->bd->prepare('UPDATE administrador SET estado = :estado WHERE PERSONA_id_persona = :persona')
                    ->execute(['estado' => $activo ? 1 : 0, 'persona' => $persona]);
                break;
        }
    }
    // Fin de cambiar perfil
    // Inicio de eliminar usuario
    // No borra la fila: marca la cuenta como eliminada (fecha_eliminacion = NOW()) y la desactiva.
    // Desde la pagina ya no aparece ni se puede activar; solo se recupera desde la base de datos.
    public function eliminarUsuario(array $usuario): bool
    {
        try {
            $this->bd->beginTransaction();
            $this->bd->prepare(
                'UPDATE usuarios SET estado = 0, fecha_eliminacion = NOW(), fecha_actualizacion = NOW() WHERE id_usuario = :id'
            )->execute(['id' => (int) $usuario['id_usuario']]);
            $this->cambiarPerfil((int) $usuario['ROL_id_rol'], (int) $usuario['PERSONA_id_persona'], false);
            $this->bd->commit();
            return true;
        } catch (Throwable $error) {
            if ($this->bd->inTransaction()) {
                $this->bd->rollBack();
            }
            error_log('[QuickFix] eliminarUsuario: ' . $error->getMessage());
            return false;
        }
    }
    // Fin de eliminar usuario

    // El tecnico verificado queda disponible para que los clientes lo elijan
    public function verificarTecnico(array $usuario): bool
    {
        $consulta = $this->bd->prepare("UPDATE tecnicos SET verificado = 1, disponible = 1 WHERE PERSONA_id_persona = :persona AND estado = 'ACTIVO'");
        $consulta->execute(['persona' => (int) $usuario['PERSONA_id_persona']]);
        return $consulta->rowCount() > 0;
    }
}
// Fin de modelo del administrador

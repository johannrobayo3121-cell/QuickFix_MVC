<?php
declare(strict_types=1);

namespace Aplicacion\Modelos;

use PDO;
use Throwable;

// Inicio de modelo de registro
// Crea cuentas nuevas en la base de datos. Lo usan el registro publico (cliente y tecnico)
// y el panel del administrador (los 3 roles).
//   persona -> usuarios -> clientes + direcciones_cliente   (rol 1)
//   persona -> usuarios -> tecnicos + tecnico_especialidades + billeteras (rol 2)
//   persona -> usuarios -> administrador                    (rol 3)
final class RegistroModelo
{
    public const TIPOS_DOCUMENTO = ['CC', 'CE', 'TI', 'PAS', 'NIT', 'PPT'];

    public function __construct(private PDO $bd) {}

    public function localidades(): array
    {
        // id_localidad > 0 deja por fuera la fila de encabezado que trae la tabla
        $consulta = $this->bd->query(
            "SELECT id_localidad AS id, nombre_localidad AS nombre FROM localidad
             WHERE id_localidad > 0 AND nombre_localidad IS NOT NULL AND nombre_localidad <> 'nombre_localidad'
             ORDER BY nombre_localidad"
        );
        return $consulta->fetchAll();
    }

    public function barrios(int $idLocalidad): array
    {
        $consulta = $this->bd->prepare(
            'SELECT id_barrio AS id, nombre_barrio AS nombre FROM barrio
             WHERE localidad_id_localidad = :id AND nombre_barrio IS NOT NULL ORDER BY nombre_barrio'
        );
        $consulta->execute(['id' => $idLocalidad]);
        return $consulta->fetchAll();
    }

    public function categorias(): array
    {
        return $this->bd->query('SELECT id_categoria AS id, categorias_servicio AS nombre FROM categorias_servicios ORDER BY categorias_servicio')->fetchAll();
    }

    // $d: nombres, apellidos, tipo_documento, documento, correo, telefono, clave, direccion, latitud, longitud, barrio
    public function registrarCliente(array $d): array
    {
        if (!$this->existe('SELECT 1 FROM barrio WHERE id_barrio = :v LIMIT 1', (string) $d['barrio'])) {
            return ['ok' => false, 'campo' => 'barrio', 'mensaje' => 'El barrio elegido no existe. Vuelve a seleccionarlo.'];
        }
        return $this->crear($d, 1, function (int $idPersona) use ($d): void {
            $this->bd->prepare("INSERT INTO clientes (estado, fecha_registro, PERSONA_id_persona) VALUES ('ACTIVO', NOW(), :persona)")
                ->execute(['persona' => $idPersona]);
            $idCliente = (int) $this->bd->lastInsertId();
            $this->bd->prepare(
                "INSERT INTO direcciones_cliente (etiqueta, direccion, latitud, longitud, es_principal, fecha_actualizacion, clientes_id_cliente, barrio_id_barrio)
                 VALUES ('Casa', :direccion, :latitud, :longitud, 1, NOW(), :cliente, :barrio)"
            )->execute([
                'direccion' => $d['direccion'],
                'latitud' => $d['latitud'] ?? null,
                'longitud' => $d['longitud'] ?? null,
                'cliente' => $idCliente,
                'barrio' => $d['barrio'],
            ]);
        }, '¡Cuenta creada! Ya puedes iniciar sesión como Cliente.');
    }

    // $d: datos comunes + categoria (nombre o id), experiencia (anios), radio (km), descripcion, verificado (bool)
    public function registrarTecnico(array $d): array
    {
        $idCategoria = $this->buscarCategoria($d['categoria']);
        if ($idCategoria === null) {
            return ['ok' => false, 'campo' => 'especialidad', 'mensaje' => 'La especialidad elegida no existe en la base de datos.'];
        }
        $verificado = !empty($d['verificado']) ? 1 : 0;
        return $this->crear($d, 2, function (int $idPersona) use ($d, $idCategoria, $verificado): void {
            // Un tecnico sin verificar puede entrar, pero no le aparece a los clientes (disponible = 0)
            $this->bd->prepare(
                "INSERT INTO tecnicos (descripcion_perfil, anos_experiencia, radio_cobertura_km, disponible, verificado, estado, fecha_registro, PERSONA_id_persona)
                 VALUES (:descripcion, :experiencia, :radio, :disponible, :verificado, 'ACTIVO', NOW(), :persona)"
            )->execute([
                'descripcion' => $d['descripcion'] !== '' ? $d['descripcion'] : null,
                'experiencia' => $d['experiencia'],
                'radio' => $d['radio'],
                'disponible' => $verificado,
                'verificado' => $verificado,
                'persona' => $idPersona,
            ]);
            $idTecnico = (int) $this->bd->lastInsertId();
            // Todas las especialidades de la categoria elegida
            $this->bd->prepare(
                'INSERT INTO tecnico_especialidades (anos_experiencia, fecha_registro, tecnicos_id_tecnico, especialidades_id_especialidad)
                 SELECT :experiencia, NOW(), :tecnico, id_especialidad FROM especialidades WHERE categorias_servicios_id_categoria = :categoria'
            )->execute(['experiencia' => $d['experiencia'], 'tecnico' => $idTecnico, 'categoria' => $idCategoria]);
            $this->bd->prepare("INSERT INTO billeteras (estado, tecnicos_id_tecnico) VALUES ('ACTIVA', :tecnico)")
                ->execute(['tecnico' => $idTecnico]);
        }, $verificado ? 'Cuenta de técnico creada y verificada.' : 'Cuenta de técnico creada. Puedes iniciar sesión; los clientes te verán cuando un administrador verifique tu cuenta.');
    }

    // $d: datos comunes + cargo
    public function registrarAdministrador(array $d): array
    {
        return $this->crear($d, 3, function (int $idPersona) use ($d): void {
            $this->bd->prepare('INSERT INTO administrador (cargo, estado, fecha_registro, PERSONA_id_persona) VALUES (:cargo, 1, NOW(), :persona)')
                ->execute(['cargo' => $d['cargo'] !== '' ? $d['cargo'] : 'Administrador', 'persona' => $idPersona]);
        }, 'Cuenta de administrador creada.');
    }

    // Inicio de parte comun: revisa repetidos y crea persona + usuario dentro de una transaccion
    private function crear(array $d, int $rol, callable $perfil, string $mensajeOk): array
    {
        if ($this->existe('SELECT 1 FROM persona WHERE correo = :v LIMIT 1', $d['correo'])) {
            return ['ok' => false, 'campo' => 'correo', 'mensaje' => 'Ese correo ya está registrado. Inicia sesión o usa otro correo.'];
        }
        $consulta = $this->bd->prepare('SELECT 1 FROM persona WHERE tipo_documento = :tipo AND numero_documento = :numero LIMIT 1');
        $consulta->execute(['tipo' => $d['tipo_documento'], 'numero' => $d['documento']]);
        if ($consulta->fetchColumn()) {
            return ['ok' => false, 'campo' => 'documento', 'mensaje' => 'Ese número de documento ya está registrado.'];
        }
        try {
            $this->bd->beginTransaction();
            $this->bd->prepare(
                'INSERT INTO persona (tipo_documento, numero_documento, nombres, apellidos, correo, telefono, fecha_registro)
                 VALUES (:tipo, :documento, :nombres, :apellidos, :correo, :telefono, NOW())'
            )->execute([
                'tipo' => $d['tipo_documento'],
                'documento' => $d['documento'],
                'nombres' => $d['nombres'],
                'apellidos' => $d['apellidos'],
                'correo' => $d['correo'],
                'telefono' => $d['telefono'],
            ]);
            $idPersona = (int) $this->bd->lastInsertId();
            // contrasena cifrada; estado 1 = activo
            $this->bd->prepare(
                'INSERT INTO usuarios (contrasena_hash, estado, intentos_fallidos, fecha_creacion, fecha_actualizacion, PERSONA_id_persona, ROL_id_rol)
                 VALUES (:hash, 1, 0, NOW(), NOW(), :persona, :rol)'
            )->execute(['hash' => password_hash($d['clave'], PASSWORD_DEFAULT), 'persona' => $idPersona, 'rol' => $rol]);
            $idUsuario = (int) $this->bd->lastInsertId();
            $perfil($idPersona);
            $this->bd->commit();
            return ['ok' => true, 'mensaje' => $mensajeOk, 'id_usuario' => $idUsuario];
        } catch (Throwable $error) {
            if ($this->bd->inTransaction()) {
                $this->bd->rollBack();
            }
            error_log('[QuickFix] crear cuenta rol ' . $rol . ': ' . $error->getMessage());
            return ['ok' => false, 'mensaje' => 'No se pudo guardar la cuenta en la base de datos. Intenta de nuevo.'];
        }
    }
    // Fin de parte comun

    private function buscarCategoria(string $valor): ?int
    {
        if (ctype_digit($valor)) {
            return $this->existe('SELECT 1 FROM categorias_servicios WHERE id_categoria = :v', $valor) ? (int) $valor : null;
        }
        $consulta = $this->bd->prepare(
            'SELECT id_categoria FROM categorias_servicios WHERE categorias_servicio = :nombre OR categorias_servicio LIKE :inicio
             ORDER BY (categorias_servicio = :nombre2) DESC LIMIT 1'
        );
        $consulta->execute(['nombre' => $valor, 'inicio' => $valor . '%', 'nombre2' => $valor]);
        $id = $consulta->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    private function existe(string $sql, string $valor): bool
    {
        $consulta = $this->bd->prepare($sql);
        $consulta->execute(['v' => $valor]);
        return (bool) $consulta->fetchColumn();
    }
}
// Fin de modelo de registro

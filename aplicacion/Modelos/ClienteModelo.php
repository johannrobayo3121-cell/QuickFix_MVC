<?php
declare(strict_types=1);
namespace Aplicacion\Modelos;
use PDO;
use Throwable;
// Inicio de modelo del cliente
// Consultas que usan las paginas del cliente y los puntos de conexion (api.*)
final class ClienteModelo
{
    public function __construct(private PDO $bd) {}
    // Datos de la persona que inicio sesion (telefono y foto no se guardan en la sesion)
    public function persona(int $idPersona): array
    {
        $consulta = $this->bd->prepare('SELECT nombres, apellidos, correo, telefono, foto_url FROM persona WHERE id_persona = :id LIMIT 1');
        $consulta->execute(['id' => $idPersona]);
        return $consulta->fetch() ?: ['nombres' => '', 'apellidos' => '', 'correo' => '', 'telefono' => '', 'foto_url' => null];
    }
    // Direccion principal del cliente: [id_direccion, direccion] o null si no tiene
    public function direccionPrincipal(int $idCliente): ?array
    {
        $consulta = $this->bd->prepare(
            'SELECT id_direccion, direccion FROM direcciones_cliente
             WHERE clientes_id_cliente = :id AND fecha_eliminacion IS NULL
             ORDER BY es_principal DESC, id_direccion ASC LIMIT 1'
        );
        $consulta->execute(['id' => $idCliente]);
        $fila = $consulta->fetch();
        return $fila ?: null;
    }
    // Busca la categoria por el nombre que manda la pagina ("Tecnología" encuentra "Tecnología y redes")
    public function categoriaPorNombre(string $nombre): ?int
    {
        $consulta = $this->bd->prepare(
            'SELECT id_categoria FROM categorias_servicios
             WHERE categorias_servicio = :nombre OR categorias_servicio LIKE :inicio
             ORDER BY (categorias_servicio = :nombre2) DESC, id_categoria ASC LIMIT 1'
        );
        $consulta->execute(['nombre' => $nombre, 'inicio' => $nombre . '%', 'nombre2' => $nombre]);
        $id = $consulta->fetchColumn();
        return $id === false ? null : (int) $id;
    }
    // Tecnicos activos y disponibles que tienen alguna especialidad de la categoria
    public function tecnicosPorCategoria(string $categoria): array
    {
        $idCategoria = $this->categoriaPorNombre($categoria);
        if ($idCategoria === null) {
            return [];
        }
        $consulta = $this->bd->prepare(
            'SELECT t.id_tecnico, p.nombres, p.apellidos, MAX(COALESCE(te.anos_experiencia, t.anos_experiencia, 0)) AS experiencia
             FROM tecnicos t
             INNER JOIN persona p ON p.id_persona = t.PERSONA_id_persona
             INNER JOIN tecnico_especialidades te ON te.tecnicos_id_tecnico = t.id_tecnico
             INNER JOIN especialidades e ON e.id_especialidad = te.especialidades_id_especialidad
             WHERE e.categorias_servicios_id_categoria = :cat AND t.estado = \'ACTIVO\' AND t.disponible = 1 AND t.verificado = 1
             GROUP BY t.id_tecnico, p.nombres, p.apellidos
             ORDER BY experiencia DESC'
        );
        $consulta->execute(['cat' => $idCategoria]);
        $lista = [];
        foreach ($consulta->fetchAll() as $fila) {
            $lista[] = [
                'id' => (int) $fila['id_tecnico'],
                'nombre' => explode(' ', trim($fila['nombres']))[0] . ' ' . mb_substr(trim($fila['apellidos']), 0, 1) . '.',
                'experiencia' => (int) $fila['experiencia'],
            ];
        }
        return $lista;
    }
    // Inicio de tecnicos para varias problematicas
    // Junta los tecnicos de cada categoria y cuenta cuantas cubre cada uno.
    // Primero salen los que cubren todas; luego los que cubren algunas (con mas experiencia arriba)
    public function tecnicosPorCategorias(array $categorias): array
    {
        $categorias = array_values(array_unique(array_filter(array_map(static fn ($c) => trim((string) $c), $categorias))));
        $tecnicos = [];
        foreach ($categorias as $categoria) {
            foreach ($this->tecnicosPorCategoria($categoria) as $tecnico) {
                $id = $tecnico['id'];
                if (!isset($tecnicos[$id])) {
                    $tecnicos[$id] = $tecnico + ['categorias' => []];
                }
                $tecnicos[$id]['categorias'][] = $categoria;
                $tecnicos[$id]['experiencia'] = max($tecnicos[$id]['experiencia'], $tecnico['experiencia']);
            }
        }
        $total = count($categorias);
        $lista = array_map(static fn ($t) => $t + ['cubre' => count($t['categorias']), 'total' => $total], array_values($tecnicos));
        usort($lista, static fn ($a, $b) => [$b['cubre'], $b['experiencia']] <=> [$a['cubre'], $a['experiencia']]);
        return $lista;
    }
    // Fin de tecnicos para varias problematicas
    // Inicio de guardar pedido
    // Guarda una solicitud por cada problematica del pedido, todas con la misma fecha, el mismo tecnico
    // y el mismo codigo de pedido (el de la primera solicitud). No cambia ninguna tabla.
    // El tecnico solo queda asignado (postulacion aceptada + servicio contratado) en las problematicas que atiende;
    // las demas quedan pendientes para que otro tecnico las tome.
    // $grupos = [['categoria' => 'Plomería', 'titulo' => 'Fuga de agua, Tubería rota'], ...]
    public function guardarPedido(int $idCliente, array $grupos, array $d): array
    {
        if ($grupos === []) {
            return ['ok' => false, 'mensaje' => 'No elegiste ningún problema.'];
        }
        $direccion = $this->direccionPrincipal($idCliente);
        if ($direccion === null) {
            return ['ok' => false, 'mensaje' => 'No tienes una dirección registrada. Agrega una dirección antes de pedir un servicio.'];
        }
        $idTecnico = (int) $d['idTecnico'];
        $tecnicoValido = $idTecnico > 0 && $this->tecnicoActivo($idTecnico);
        // primero se revisan todas las problematicas: si una no existe no se guarda nada
        foreach ($grupos as $posicion => $grupo) {
            $idCategoria = $this->categoriaPorNombre($grupo['categoria']);
            if ($idCategoria === null) {
                return ['ok' => false, 'mensaje' => 'La categoría "' . $grupo['categoria'] . '" no existe en la base de datos.'];
            }
            $idEspecialidad = $this->especialidadParaSolicitud($idCategoria, $idTecnico);
            if ($idEspecialidad === null) {
                return ['ok' => false, 'mensaje' => 'La categoría "' . $grupo['categoria'] . '" no tiene especialidades registradas.'];
            }
            $grupos[$posicion]['idCategoria'] = $idCategoria;
            $grupos[$posicion]['idEspecialidad'] = $idEspecialidad;
            $grupos[$posicion]['tecnicoCubre'] = $tecnicoValido && $this->tecnicoCubre($idCategoria, $idTecnico);
        }
        $total = count($grupos);
        // el precio aproximado se reparte entre las solicitudes del pedido
        $precio = round(((float) $d['precio']) / $total, 2);
        try {
            $this->bd->beginTransaction();
            $insertar = $this->bd->prepare(
                'INSERT INTO solicitudes (titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio,
                 fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad,
                 direcciones_cliente_id_direccion, clientes_id_cliente)
                 VALUES (:titulo, :descripcion, :detalles, :precio, :fecha, :hora, NOW(), NOW(), :cat, :esp, :dir, :cliente)'
            );
            $codigo = '';
            $codigos = [];
            $asignadas = [];
            $pendientes = [];
            foreach ($grupos as $posicion => $grupo) {
                $detalles = $d['detalles'];
                if ($total > 1) {
                    $detalles = 'Pedido ' . ($codigo !== '' ? $codigo : 'QF-PENDIENTE') . ' (' . ($posicion + 1) . ' de ' . $total . '). ' . $detalles;
                }
                $insertar->execute([
                    'titulo' => mb_substr($grupo['titulo'], 0, 150),
                    'descripcion' => $d['descripcion'],
                    'detalles' => $detalles,
                    'precio' => $precio,
                    'fecha' => $d['fecha'],
                    'hora' => $d['hora'],
                    'cat' => $grupo['idCategoria'],
                    'esp' => $grupo['idEspecialidad'],
                    'dir' => (int) $direccion['id_direccion'],
                    'cliente' => $idCliente,
                ]);
                $idSolicitud = (int) $this->bd->lastInsertId();
                $codigoSolicitud = 'QF-' . str_pad((string) $idSolicitud, 4, '0', STR_PAD_LEFT);
                $codigos[] = $codigoSolicitud;
                // la primera solicitud le da el codigo a todo el pedido
                if ($codigo === '') {
                    $codigo = $codigoSolicitud;
                    if ($total > 1) {
                        $this->bd->prepare('UPDATE solicitudes SET detalles_adicionales = :detalles WHERE id_solicitud = :id')
                            ->execute(['detalles' => str_replace('QF-PENDIENTE', $codigo, $detalles), 'id' => $idSolicitud]);
                    }
                }
                if ($grupo['tecnicoCubre']) {
                    $this->asignarTecnico($idSolicitud, $idCliente, $idTecnico, $precio);
                    $asignadas[] = $grupo['categoria'];
                } else {
                    $pendientes[] = $grupo['categoria'];
                }
            }
            $this->bd->commit();
            return ['ok' => true, 'codigo' => $codigo, 'codigos' => $codigos, 'asignadas' => $asignadas, 'pendientes' => $pendientes];
        } catch (Throwable $error) {
            if ($this->bd->inTransaction()) {
                $this->bd->rollBack();
            }
            error_log('[QuickFix] guardarPedido: ' . $error->getMessage());
            return ['ok' => false, 'mensaje' => 'No se pudo guardar la solicitud en la base de datos.'];
        }
    }
    // Postulacion aceptada + servicio contratado: asi le aparece al tecnico en "Proximos servicios"
    private function asignarTecnico(int $idSolicitud, int $idCliente, int $idTecnico, float $precio): void
    {
        $this->bd->prepare(
            'INSERT INTO postulaciones (precio_propuesto, mensaje, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion)
             VALUES (:precio, :mensaje, :solicitud, :tecnico, 2)'
        )->execute(['precio' => $precio, 'mensaje' => 'Técnico elegido por el cliente desde la aplicación', 'solicitud' => $idSolicitud, 'tecnico' => $idTecnico]);
        $idPostulacion = (int) $this->bd->lastInsertId();
        $this->bd->prepare(
            'INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, estados_servicio_id_estado_servicio, postulaciones_id_postulacion)
             VALUES (:cliente, :tecnico, :precio, 1, :postulacion)'
        )->execute(['cliente' => $idCliente, 'tecnico' => $idTecnico, 'precio' => $precio, 'postulacion' => $idPostulacion]);
    }
    // Fin de guardar pedido
    // Solicitudes reales del cliente para "Mis solicitudes"
    public function solicitudesCliente(int $idCliente): array
    {
        $consulta = $this->bd->prepare(
            'SELECT s.id_solicitud, s.titulo, s.fecha_preferida, s.hora_preferida_inicio, s.precio_inicial,
                    c.categorias_servicio, d.direccion, sc.estados_servicio_id_estado_servicio AS estado_servicio,
                    sc.precio_acordado, tp.nombres AS tec_nombres, tp.apellidos AS tec_apellidos, po.tecnicos_id_tecnico
             FROM solicitudes s
             INNER JOIN categorias_servicios c ON c.id_categoria = s.categorias_servicios_id_categoria
             INNER JOIN direcciones_cliente d ON d.id_direccion = s.direcciones_cliente_id_direccion
             LEFT JOIN postulaciones po ON po.solicitudes_id_solicitud = s.id_solicitud AND po.estados_postulacion_id_estado_postulacion = 2
             LEFT JOIN servicios_contratados sc ON sc.postulaciones_id_postulacion = po.id_postulacion
             LEFT JOIN tecnicos t ON t.id_tecnico = po.tecnicos_id_tecnico
             LEFT JOIN persona tp ON tp.id_persona = t.PERSONA_id_persona
             WHERE s.clientes_id_cliente = :id AND s.fecha_eliminacion IS NULL
             ORDER BY s.fecha_preferida DESC, s.hora_preferida_inicio DESC'
        );
        $consulta->execute(['id' => $idCliente]);
        $estados = [1 => 'programado', 2 => 'en-curso', 3 => 'completado', 4 => 'cancelado'];
        $lista = [];
        foreach ($consulta->fetchAll() as $f) {
            $tecnico = $f['tec_nombres'] ? explode(' ', trim($f['tec_nombres']))[0] . ' ' . mb_substr(trim((string) $f['tec_apellidos']), 0, 1) . '.' : 'Por asignar';
            $lista[] = [
                'fecha' => (string) $f['fecha_preferida'],
                'hora' => substr((string) $f['hora_preferida_inicio'], 0, 5),
                'categoria' => (string) $f['categorias_servicio'],
                'problema' => (string) $f['titulo'],
                'tecnico' => $tecnico,
                'foto' => 10 + ((int) $f['tecnicos_id_tecnico'] % 50),
                'precio' => (int) round((float) ($f['precio_acordado'] ?? $f['precio_inicial'])),
                'estado' => $estados[(int) $f['estado_servicio']] ?? 'programado',
                'codigo' => 'QF-' . str_pad((string) $f['id_solicitud'], 4, '0', STR_PAD_LEFT),
                'direccion' => (string) $f['direccion'],
            ];
        }
        return $lista;
    }
    // Inicio de servicios contratados del cliente
    // Para "Mis tecnicos" (todos menos los cancelados) y "Mis pagos" (solo los finalizados)
    public function serviciosContratados(int $idCliente): array
    {
        $consulta = $this->bd->prepare(
            'SELECT sc.id_servicio, sc.estados_servicio_id_estado_servicio AS estado, sc.precio_acordado, sc.precio_final,
                    sc.fecha_finalizacion, s.id_solicitud, s.titulo, s.fecha_preferida, s.hora_preferida_inicio, s.detalles_adicionales,
                    c.categorias_servicio, p.nombres, p.apellidos, sc.id_tecnico,
                    (SELECT AVG(ca.estrellas) FROM calificaciones ca
                     INNER JOIN servicios_contratados s2 ON s2.id_servicio = ca.servicios_contratados_id_servicio
                     WHERE s2.id_tecnico = sc.id_tecnico) AS calificacion
             FROM servicios_contratados sc
             INNER JOIN postulaciones po ON po.id_postulacion = sc.postulaciones_id_postulacion
             INNER JOIN solicitudes s ON s.id_solicitud = po.solicitudes_id_solicitud
             INNER JOIN categorias_servicios c ON c.id_categoria = s.categorias_servicios_id_categoria
             INNER JOIN tecnicos t ON t.id_tecnico = sc.id_tecnico
             INNER JOIN persona p ON p.id_persona = t.PERSONA_id_persona
             WHERE sc.id_cliente = :id AND sc.estados_servicio_id_estado_servicio <> 4
             ORDER BY s.fecha_preferida DESC, s.hora_preferida_inicio DESC'
        );
        $consulta->execute(['id' => $idCliente]);
        $historial = [];
        $gastos = [];
        foreach ($consulta->fetchAll() as $f) {
            // "Tecnología y redes" se muestra como "Tecnología" (asi se llama en las paginas)
            $categoria = str_starts_with((string) $f['categorias_servicio'], 'Tecnología') ? 'Tecnología' : (string) $f['categorias_servicio'];
            $tecnico = explode(' ', trim($f['nombres']))[0] . ' ' . mb_substr(trim($f['apellidos']), 0, 1) . '.';
            $precio = (int) round((float) ($f['precio_final'] ?? $f['precio_acordado']));
            $historial[] = [
                'categoria' => $categoria,
                'tecnico' => $tecnico,
                'foto' => 10 + ((int) $f['id_tecnico'] % 50),
                'calificacion' => $f['calificacion'] !== null ? round((float) $f['calificacion'], 1) : 0,
                'problema' => (string) $f['titulo'],
                'fecha' => (string) $f['fecha_preferida'],
                'precio' => $precio,
            ];
            if ((int) $f['estado'] === 3) {
                $pago = preg_match('/Pago:\s*([^.]+)/u', (string) $f['detalles_adicionales'], $m) ? trim($m[1]) : 'Efectivo';
                $fechaPago = $f['fecha_finalizacion'] ? substr((string) $f['fecha_finalizacion'], 0, 10) : (string) $f['fecha_preferida'];
                $gastos[] = [
                    'fecha' => $fechaPago,
                    'hora' => substr((string) $f['hora_preferida_inicio'], 0, 5),
                    'categoria' => $categoria,
                    'problema' => (string) $f['titulo'],
                    'tecnico' => $tecnico,
                    'precio' => $precio,
                    'pago' => mb_convert_case($pago, MB_CASE_TITLE, 'UTF-8'),
                    'codigo' => 'QF-' . str_pad((string) $f['id_solicitud'], 4, '0', STR_PAD_LEFT),
                ];
            }
        }
        return ['historial' => $historial, 'gastos' => $gastos];
    }
    // Fin de servicios contratados del cliente
    private function especialidadParaSolicitud(int $idCategoria, int $idTecnico): ?int
    {
        if ($idTecnico > 0) {
            $consulta = $this->bd->prepare(
                'SELECT e.id_especialidad FROM especialidades e
                 INNER JOIN tecnico_especialidades te ON te.especialidades_id_especialidad = e.id_especialidad
                 WHERE e.categorias_servicios_id_categoria = :cat AND te.tecnicos_id_tecnico = :tec
                 ORDER BY e.id_especialidad LIMIT 1'
            );
            $consulta->execute(['cat' => $idCategoria, 'tec' => $idTecnico]);
            $id = $consulta->fetchColumn();
            if ($id !== false) {
                return (int) $id;
            }
        }
        $consulta = $this->bd->prepare('SELECT id_especialidad FROM especialidades WHERE categorias_servicios_id_categoria = :cat ORDER BY id_especialidad LIMIT 1');
        $consulta->execute(['cat' => $idCategoria]);
        $id = $consulta->fetchColumn();
        return $id === false ? null : (int) $id;
    }
    // El tecnico tiene alguna especialidad de esa categoria
    private function tecnicoCubre(int $idCategoria, int $idTecnico): bool
    {
        $consulta = $this->bd->prepare(
            'SELECT 1 FROM tecnico_especialidades te
             INNER JOIN especialidades e ON e.id_especialidad = te.especialidades_id_especialidad
             WHERE e.categorias_servicios_id_categoria = :cat AND te.tecnicos_id_tecnico = :tec LIMIT 1'
        );
        $consulta->execute(['cat' => $idCategoria, 'tec' => $idTecnico]);
        return (bool) $consulta->fetchColumn();
    }
    private function tecnicoActivo(int $idTecnico): bool
    {
        $consulta = $this->bd->prepare("SELECT 1 FROM tecnicos WHERE id_tecnico = :id AND estado = 'ACTIVO' LIMIT 1");
        $consulta->execute(['id' => $idTecnico]);
        return (bool) $consulta->fetchColumn();
    }
}
// Fin de modelo del cliente

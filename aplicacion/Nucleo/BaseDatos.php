<?php
declare(strict_types=1);

namespace Aplicacion\Nucleo;

use PDO;
use PDOException;

final class BaseDatos
{
    private static ?PDO $conexion = null;

    private function __construct() {}

    public static function conexion(): PDO
    {
        if (self::$conexion instanceof PDO) {
            return self::$conexion;
        }

        $configuracion = require dirname(__DIR__, 2) . '/configuracion/base_de_datos.php';
        $cadenaConexion = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $configuracion['servidor'],
            (int) ($configuracion['puerto'] ?? 3306),
            $configuracion['base_de_datos'],
            $configuracion['codificacion']
        );

        try {
            self::$conexion = new PDO($cadenaConexion, $configuracion['usuario'], $configuracion['contrasena'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $excepcion) {
            error_log('QuickFix: no se pudo conectar a la base de datos: ' . $excepcion->getMessage());
            throw new PDOException('No fue posible conectar con quickfix_db2. Revisa configuracion/base_de_datos.php y que MySQL esté encendido.');
        }

        return self::$conexion;
    }
}

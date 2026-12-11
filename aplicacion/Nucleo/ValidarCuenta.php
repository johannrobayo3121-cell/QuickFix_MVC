<?php
declare(strict_types=1);

namespace Aplicacion\Nucleo;

use Aplicacion\Modelos\RegistroModelo;

// Inicio de validacion de cuentas
// Revisa en el servidor los datos comunes de una cuenta nueva (el JS se puede saltar, el servidor no).
// $campos dice como se llama cada dato en el formulario, para marcar el campo correcto en rojo.
final class ValidarCuenta
{
    public static function comunes(array $entrada, array $campos): array
    {
        $texto = static fn (string $clave): string => preg_replace('/\s+/u', ' ', trim((string) ($entrada[$campos[$clave]] ?? '')));
        $datos = [
            'nombres' => mb_substr($texto('nombres'), 0, 80),
            'apellidos' => mb_substr($texto('apellidos'), 0, 80),
            'tipo_documento' => strtoupper($texto('tipo_documento') ?: 'CC'),
            'documento' => preg_replace('/\D/', '', $texto('documento')),
            'correo' => mb_strtolower($texto('correo')),
            'telefono' => preg_replace('/\D/', '', $texto('telefono')),
            'clave' => (string) ($entrada[$campos['clave']] ?? ''),
        ];
        $errores = [];
        if (mb_strlen($datos['nombres']) < 2) $errores[$campos['nombres']] = 'Escribe el nombre';
        if (mb_strlen($datos['apellidos']) < 2) $errores[$campos['apellidos']] = 'Escribe el apellido';
        if (!in_array($datos['tipo_documento'], RegistroModelo::TIPOS_DOCUMENTO, true)) $errores[$campos['tipo_documento']] = 'Tipo de documento no válido';
        if (strlen($datos['documento']) < 6 || strlen($datos['documento']) > 12) $errores[$campos['documento']] = 'Documento no válido (6 a 12 números)';
        if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['correo']) > 150) $errores[$campos['correo']] = 'Correo no válido';
        if (strlen($datos['telefono']) !== 10) $errores[$campos['telefono']] = 'El teléfono debe tener 10 dígitos';
        if (strlen($datos['clave']) < 8) $errores[$campos['clave']] = 'La contraseña debe tener mínimo 8 caracteres';
        return [$datos, $errores];
    }

    // "Menos de 1 año" -> 0, "3 a 5 años" -> 3, "Más de 10 años" -> 10, "7" -> 7
    public static function anios(string $texto): int
    {
        if (stripos($texto, 'menos') !== false) return 0;
        return preg_match('/\d+/', $texto, $m) ? min(60, (int) $m[0]) : 0;
    }

    // "Hasta 5 km" -> 5, "Toda Bogotá" -> 30
    public static function radio(string $texto): float
    {
        if (stripos($texto, 'toda') !== false) return 30.0;
        return preg_match('/\d+(?:\.\d+)?/', $texto, $m) ? min(999.0, (float) $m[0]) : 5.0;
    }
}
// Fin de validacion de cuentas

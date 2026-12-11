<?php
declare(strict_types=1);

namespace Aplicacion\Nucleo;

final class Sesion
{
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('QUICKFIXSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function destruir(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            self::iniciar();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parametrosConsulta = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $parametrosConsulta['path'],
                'domain' => $parametrosConsulta['domain'],
                'secure' => $parametrosConsulta['secure'],
                'httponly' => $parametrosConsulta['httponly'],
                'samesite' => $parametrosConsulta['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }
}

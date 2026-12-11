<?php
declare(strict_types=1);

namespace Aplicacion\Nucleo;

class Controlador
{
    protected function mostrarVista(string $vista, array $datosVista = []): void
    {
        extract($datosVista, EXTR_SKIP);
        $archivoClase = dirname(__DIR__) . '/Vistas/' . $vista . '.php';
        if (!is_file($archivoClase)) {
            http_response_code(500);
            exit('No se encontró la vista solicitada.');
        }
        require $archivoClase;
    }

    protected function redirigir(string $rutaPedida): never
    {
        header('Location: ' . url($rutaPedida));
        exit;
    }
}

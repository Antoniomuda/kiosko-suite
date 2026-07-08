<?php

namespace App\Core;

use eftec\bladeone\BladeOne;

/**
 * Punto único de configuración de BladeOne.
 * Los módulos NO instancian BladeOne directamente, siempre pasan por aquí,
 * así el día de mañana podemos cambiar caché, añadir directivas propias,
 * o compartir datos globales con todas las vistas desde un solo sitio.
 */
class View
{
    private static ?BladeOne $blade = null;

    public static function render(string $vista, array $datos = []): string
    {
        return self::instancia()->run($vista, $datos);
    }

    private static function instancia(): BladeOne
    {
        if (self::$blade !== null) {
            return self::$blade;
        }

        $rutaVistas = dirname(__DIR__, 2) . '/resources/views';
        $rutaCache  = dirname(__DIR__, 2) . '/storage/cache';

        $modo = (require dirname(__DIR__, 2) . '/config/app.php')['debug']
            ? BladeOne::MODE_DEBUG
            : BladeOne::MODE_AUTO;

        return self::$blade = new BladeOne($rutaVistas, $rutaCache, $modo);
    }
}

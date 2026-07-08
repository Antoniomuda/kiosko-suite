<?php

if (!function_exists('url')) {
    /**
     * Genera una URL absoluta a partir de una ruta interna, respetando
     * dónde esté montada la app (raíz del dominio o subcarpeta tipo
     * /kiosko-suite/public en un XAMPP sin virtual host).
     *
     * Nunca hardcodees "/login" o "/tienda" en un href o un header Location:
     * usa siempre url('login'), url('tienda'), etc.
     */
    function url(string $ruta = ''): string
    {
        static $base = null;

        if ($base === null) {
            $config = require dirname(__DIR__, 2) . '/config/app.php';
            $base = rtrim($config['url'], '/');
        }

        return $ruta === '' ? $base . '/' : $base . '/' . ltrim($ruta, '/');
    }
}

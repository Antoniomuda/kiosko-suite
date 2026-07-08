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
if (!function_exists('volverAtras')) {
    /**
     * Redirige a la página desde la que se envió el formulario (botones +/-
     * del carrito, usados tanto desde el catálogo como desde el propio
     * carrito), o a $ruta si no hay Referer disponible.
     *
     * Comprobamos que el Referer empiece por nuestra propia URL base antes
     * de usarlo: si no lo hiciéramos, alguien podría manipular la cabecera
     * Referer para redirigir a un sitio externo (open redirect).
     */
    function volverAtras(string $ruta = ''): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $base    = url();

        if ($referer !== '' && str_starts_with($referer, $base)) {
            return $referer;
        }

        return url($ruta);
    }
}

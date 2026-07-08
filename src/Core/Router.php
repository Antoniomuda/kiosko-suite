<?php

namespace App\Core;

/**
 * Router mínimo. Nada de "magia": solo un array de rutas y un dispatch.
 * Suficiente para un portfolio y fácil de explicar en una entrevista.
 * Si el proyecto crece mucho, este sería el primer candidato a sustituir
 * por un router de verdad (ej. nikic/fast-route) — decisión consciente,
 * no limitación por desconocimiento.
 */
class Router
{
    private array $rutas = [];

    public function get(string $ruta, callable $callback): void
    {
        $this->rutas['GET'][$ruta] = $callback;
    }

    public function post(string $ruta, callable $callback): void
    {
        $this->rutas['POST'][$ruta] = $callback;
    }

    public function despachar(string $metodo, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);

        // Si el proyecto vive en una subcarpeta (ej. http://localhost/kiosko-suite/public/
        // en XAMPP sin virtual host configurado), quitamos ese prefijo automáticamente,
        // así las rutas declaradas arriba ('/', '/login'...) funcionan igual estemos
        // en la raíz del dominio o en una subcarpeta.
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        $callback = $this->rutas[$metodo][$uri] ?? null;

        if ($callback === null) {
            http_response_code(404);
            echo '404 — Página no encontrada';
            return;
        }

        $callback();
    }
}

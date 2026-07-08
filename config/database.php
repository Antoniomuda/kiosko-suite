<?php

// Cada clave es el "nombre" de conexión que usarán los módulos, ej:
// Database::get('core'), Database::get('tienda'), Database::get('restaurante')...
//
// Cuando crees un módulo nuevo, añade aquí su bloque y sus 4 variables en .env

return [
    'core' => [
        'host' => $_ENV['DB_CORE_HOST'] ?? '127.0.0.1',
        'name' => $_ENV['DB_CORE_NAME'] ?? 'kiosko_core',
        'user' => $_ENV['DB_CORE_USER'] ?? 'root',
        'pass' => $_ENV['DB_CORE_PASS'] ?? '',
    ],

    'tienda' => [
        'host' => $_ENV['DB_TIENDA_HOST'] ?? '127.0.0.1',
        'name' => $_ENV['DB_TIENDA_NAME'] ?? 'kiosko_tienda',
        'user' => $_ENV['DB_TIENDA_USER'] ?? 'root',
        'pass' => $_ENV['DB_TIENDA_PASS'] ?? '',
    ],
];

<?php

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Gestor central de conexiones a base de datos.
 *
 * En el proyecto original (ISIK) cada app tenía su propia clase
 * "ConexionX.php" casi idéntica, repitiendo el mismo código de conexión.
 * Aquí hay una única clase que sirve cualquier conexión definida en
 * config/database.php, identificada por nombre: Database::get('core'),
 * Database::get('tienda'), etc. Cada conexión se abre una sola vez
 * (patrón singleton por nombre) y se reutiliza durante la petición.
 */
class Database
{
    /** @var array<string, PDO> */
    private static array $conexiones = [];

    private static ?array $config = null;

    public static function get(string $nombre): PDO
    {
        if (isset(self::$conexiones[$nombre])) {
            return self::$conexiones[$nombre];
        }

        $config = self::config();

        if (!isset($config[$nombre])) {
            throw new RuntimeException(
                "No existe configuración de base de datos para la conexión '{$nombre}'. " .
                "Revisa config/database.php."
            );
        }

        $datos = $config[$nombre];
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $datos['host'],
            $datos['name']
        );

        try {
            $pdo = new PDO($dsn, $datos['user'], $datos['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // No exponemos el mensaje real de PDO en producción (credenciales, host...)
            throw new RuntimeException("Error al conectar con la base de datos '{$nombre}'.", 0, $e);
        }

        return self::$conexiones[$nombre] = $pdo;
    }

    private static function config(): array
    {
        return self::$config ??= require dirname(__DIR__, 2) . '/config/database.php';
    }
}

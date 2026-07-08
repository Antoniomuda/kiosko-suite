<?php

namespace App\Core;

/**
 * Autenticación y roles.
 *
 * En ISIK esto eran funciones sueltas en admin/includes/session.php
 * (esSuperadmin(), esAdminEmpresa()...). Aquí es una clase con métodos,
 * lo que permite además testear la lógica sin necesidad de una sesión real.
 *
 * Roles soportados (mismo modelo que ISIK, mismos 3 niveles):
 *   - superadmin: gestiona empresas, kioskos, usuarios y licencias globales
 *   - empresa:    ve y gestiona sus propios kioskos y trabajadores
 *   - local:      trabajador de un kiosko concreto, acceso limitado
 */
class Auth
{
    public const ROL_SUPERADMIN = 'superadmin';
    public const ROL_EMPRESA    = 'empresa';
    public const ROL_LOCAL      = 'local';

    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function intentarLogin(string $usuario, string $password): bool
    {
        $pdo = Database::get('core');

        $stmt = $pdo->prepare(
            'SELECT id, usuario, password_hash, rol, empresa_id, kiosko_id
             FROM usuarios WHERE usuario = :usuario LIMIT 1'
        );
        $stmt->execute(['usuario' => $usuario]);
        $fila = $stmt->fetch();

        if (!$fila || !password_verify($password, $fila['password_hash'])) {
            return false;
        }

        // Regeneramos el id de sesión al loguear: evita fijación de sesión
        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id'         => $fila['id'],
            'usuario'    => $fila['usuario'],
            'rol'        => $fila['rol'],
            'empresa_id' => $fila['empresa_id'],
            'kiosko_id'  => $fila['kiosko_id'],
        ];

        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function usuarioActual(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function comprobado(): bool
    {
        return self::usuarioActual() !== null;
    }

    public static function rol(): ?string
    {
        return self::usuarioActual()['rol'] ?? null;
    }

    public static function esSuperadmin(): bool
    {
        return self::rol() === self::ROL_SUPERADMIN;
    }

    public static function esEmpresa(): bool
    {
        return self::rol() === self::ROL_EMPRESA;
    }

    public static function esLocal(): bool
    {
        return self::rol() === self::ROL_LOCAL;
    }

    public static function empresaId(): ?int
    {
        return self::usuarioActual()['empresa_id'] ?? null;
    }

    public static function kioskoId(): ?int
    {
        return self::usuarioActual()['kiosko_id'] ?? null;
    }
}

<?php
/**
 * Clase Csrf
 * Genera y valida el token CSRF usado en los formularios que modifican datos.
 */
class Csrf {

    public static function generarToken(): string {
        Auth::iniciar();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validarToken(?string $token): bool {
        Auth::iniciar();
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // Corta la ejecucion si el token no es valido.
    public static function verificarONO(?string $token): void {
        if (!self::validarToken($token)) {
            http_response_code(403);
            die('Token CSRF invalido. Recarga la pagina e intenta de nuevo.');
        }
    }
}

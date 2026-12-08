<?php
/**
 * Clase Auth
 * Maneja el inicio de sesion, cierre de sesion y proteccion de rutas.
 */
class Auth {

    public static function iniciar(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $usuario): void {
        self::iniciar();
        session_regenerate_id(true);
        $_SESSION['idUsuario'] = $usuario['idUsuario'];
        $_SESSION['nombre']    = $usuario['nombre'];
        $_SESSION['email']     = $usuario['email'];
    }

    public static function estaAutenticado(): bool {
        self::iniciar();
        return isset($_SESSION['idUsuario']);
    }

    public static function usuarioActual(): ?array {
        self::iniciar();
        if (!self::estaAutenticado()) {
            return null;
        }
        return [
            'idUsuario' => $_SESSION['idUsuario'],
            'nombre'    => $_SESSION['nombre'],
            'email'     => $_SESSION['email'],
        ];
    }

    public static function logout(): void {
        self::iniciar();
        $_SESSION = [];
        session_destroy();
    }

    // Redirige al login si no hay sesion activa. Se llama al inicio de cada accion protegida.
    public static function requerirLogin(): void {
        self::iniciar();
        if (!self::estaAutenticado()) {
            header('Location: index.php?accion=login');
            exit;
        }
    }
}

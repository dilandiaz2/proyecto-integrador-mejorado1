<?php
require_once __DIR__ . '/../models/UsuarioRepository.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

class AuthController {
    private UsuarioRepository $modelUsuario;

    public function __construct(PDO $conn) {
        $this->modelUsuario = new UsuarioRepository($conn);
    }

    public function mostrarLogin(): void {
        if (Auth::estaAutenticado()) {
            header('Location: index.php?accion=libros');
            exit;
        }
        $token = Csrf::generarToken();
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        Csrf::verificarONO($_POST['csrf_token'] ?? '');

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $usuario = $this->modelUsuario->buscarPorEmail($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            Auth::login($usuario);
            header('Location: index.php?accion=libros');
            exit;
        }

        $error = 'Correo o contrasena incorrectos.';
        $token = Csrf::generarToken();
        require __DIR__ . '/../views/auth/login.php';
    }

    public function mostrarRegistro(): void {
        $token = Csrf::generarToken();
        require __DIR__ . '/../views/auth/registro.php';
    }

    public function registrar(): void {
        Csrf::verificarONO($_POST['csrf_token'] ?? '');

        $nombre   = trim($_POST['nombre'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nombre === '' || $email === '' || strlen($password) < 6) {
            $error = 'Todos los campos son obligatorios y la contrasena debe tener al menos 6 caracteres.';
            $token = Csrf::generarToken();
            require __DIR__ . '/../views/auth/registro.php';
            return;
        }

        if ($this->modelUsuario->buscarPorEmail($email)) {
            $error = 'Ya existe una cuenta registrada con ese correo.';
            $token = Csrf::generarToken();
            require __DIR__ . '/../views/auth/registro.php';
            return;
        }

        $this->modelUsuario->crear($nombre, $email, $password);
        header('Location: index.php?accion=login');
        exit;
    }

    public function logout(): void {
        Auth::logout();
        header('Location: index.php?accion=login');
        exit;
    }
}

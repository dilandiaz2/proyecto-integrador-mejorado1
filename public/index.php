<?php
/**
 * Front Controller
 * Punto de entrada unico del sistema. Enruta cada peticion segun el
 * parametro "accion" hacia el controlador correspondiente.
 */

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Csrf.php';

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/LibroController.php';
require_once __DIR__ . '/../app/controllers/PrestamoController.php';
require_once __DIR__ . '/../app/controllers/ComercioController.php';

Auth::iniciar();

$conn = Database::getConexion();

$authController     = new AuthController($conn);
$libroController    = new LibroController($conn);
$prestamoController = new PrestamoController($conn);
$comercioController = new ComercioController();

$accion = $_GET['accion'] ?? ($_POST['accion'] ?? 'libros');

switch ($accion) {

    // ---- Autenticacion ----
    case 'login':
        $authController->mostrarLogin();
        break;
    case 'procesarLogin':
        $authController->login();
        break;
    case 'registro':
        $authController->mostrarRegistro();
        break;
    case 'registrar':
        $authController->registrar();
        break;
    case 'logout':
        $authController->logout();
        break;

    // ---- Libros ----
    case 'libros':
        $libroController->listar();
        break;
    case 'editarLibro':
        $libroController->editar();
        break;
    case 'guardarLibro':
        $libroController->guardar();
        break;
    case 'eliminarLibro':
        $libroController->eliminar();
        break;

    // ---- Prestamos (CRUD via API REST + Fetch) ----
    case 'prestamos':
        $prestamoController->listar();
        break;

    // ---- Avance Unidad 2: comercio electronico (pagina informativa, publica) ----
    case 'comercio':
        $comercioController->mostrarAvance();
        break;

    default:
        http_response_code(404);
        echo "Pagina no encontrada.";
}

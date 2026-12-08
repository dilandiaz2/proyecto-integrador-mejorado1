<?php
/**
 * API REST - Prestamos
 * Endpoints en PHP puro que responden en JSON.
 *
 *   GET    api/prestamos.php            -> listar todos los prestamos
 *   GET    api/prestamos.php?id=1       -> obtener un prestamo
 *   POST   api/prestamos.php            -> crear un prestamo
 *   PUT    api/prestamos.php?id=1       -> actualizar un prestamo
 *   DELETE api/prestamos.php?id=1       -> eliminar un prestamo
 *
 * Todas las peticiones que modifican datos (POST, PUT, DELETE) requieren
 * el token CSRF en la cabecera "X-CSRF-Token" y que exista una sesion activa.
 */

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Csrf.php';
require_once __DIR__ . '/../app/models/PrestamoRepository.php';

header('Content-Type: application/json; charset=utf-8');

Auth::iniciar();

function responder(int $codigoHttp, array $datos): void {
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

// La API requiere sesion activa para cualquier operacion
if (!Auth::estaAutenticado()) {
    responder(401, ['error' => 'No autenticado. Inicia sesion para usar la API.']);
}

$metodo = $_SERVER['REQUEST_METHOD'];
$conn   = Database::getConexion();
$modelPrestamo = new PrestamoRepository($conn);

// Los metodos que modifican datos validan el token CSRF enviado por cabecera
$metodosProtegidos = ['POST', 'PUT', 'DELETE'];
if (in_array($metodo, $metodosProtegidos, true)) {
    $tokenRecibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!Csrf::validarToken($tokenRecibido)) {
        responder(403, ['error' => 'Token CSRF invalido o ausente.']);
    }
}

switch ($metodo) {

    case 'GET':
        if (isset($_GET['id'])) {
            $prestamo = $modelPrestamo->buscarPorId((int)$_GET['id']);
            if (!$prestamo) {
                responder(404, ['error' => 'Prestamo no encontrado.']);
            }
            responder(200, $prestamo);
        }
        responder(200, $modelPrestamo->listarTodos());
        break;

    case 'POST':
        $datos = json_decode(file_get_contents('php://input'), true) ?? [];

        $idLibro            = (int)($datos['idLibro'] ?? 0);
        $nombrePrestatario  = trim($datos['nombrePrestatario'] ?? '');
        $fechaPrestamo      = trim($datos['fechaPrestamo'] ?? '');
        $idUsuario          = (int)(Auth::usuarioActual()['idUsuario'] ?? 0);

        if ($idLibro <= 0 || $nombrePrestatario === '' || $fechaPrestamo === '') {
            responder(400, ['error' => 'Datos incompletos: idLibro, nombrePrestatario y fechaPrestamo son obligatorios.']);
        }

        $creado = $modelPrestamo->crear($idLibro, $idUsuario, $nombrePrestatario, $fechaPrestamo);

        if (!$creado) {
            responder(500, ['error' => 'No se pudo registrar el prestamo.']);
        }
        responder(201, ['mensaje' => 'Prestamo registrado correctamente.']);
        break;

    case 'PUT':
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            responder(400, ['error' => 'Debes indicar el id del prestamo a actualizar.']);
        }

        $datos = json_decode(file_get_contents('php://input'), true) ?? [];
        $nombrePrestatario = trim($datos['nombrePrestatario'] ?? '');
        $fechaDevolucion   = trim($datos['fechaDevolucion'] ?? '');
        $estado            = trim($datos['estado'] ?? 'prestado');

        if ($nombrePrestatario === '') {
            responder(400, ['error' => 'El nombre del prestatario es obligatorio.']);
        }

        $actualizado = $modelPrestamo->actualizar($id, $nombrePrestatario, $fechaDevolucion, $estado);

        if (!$actualizado) {
            responder(500, ['error' => 'No se pudo actualizar el prestamo.']);
        }
        responder(200, ['mensaje' => 'Prestamo actualizado correctamente.']);
        break;

    case 'DELETE':
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            responder(400, ['error' => 'Debes indicar el id del prestamo a eliminar.']);
        }

        $eliminado = $modelPrestamo->eliminar($id);

        if (!$eliminado) {
            responder(500, ['error' => 'No se pudo eliminar el prestamo.']);
        }
        responder(200, ['mensaje' => 'Prestamo eliminado correctamente.']);
        break;

    default:
        responder(405, ['error' => 'Metodo no permitido.']);
}

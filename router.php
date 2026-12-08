<?php
/**
 * router.php
 * Usado unicamente en produccion cuando el hosting (Render/Railway) arranca
 * el proyecto con el servidor embebido de PHP:
 *
 *   php -S 0.0.0.0:$PORT router.php
 *
 * Sirve los archivos estaticos de public/, enruta /api/* hacia la carpeta
 * api/ (que vive fuera de public/) y todo lo demas al front controller.
 * En XAMPP/Apache local este archivo NO se usa: Apache sirve public/ directo.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// 1) Archivos estaticos dentro de public/ (css, js, imagenes)
$archivoPublico = __DIR__ . '/public' . $uri;
if ($uri !== '/' && file_exists($archivoPublico) && !is_dir($archivoPublico) && pathinfo($archivoPublico, PATHINFO_EXTENSION) !== 'php') {
    $tiposMime = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
    ];
    $extension = pathinfo($archivoPublico, PATHINFO_EXTENSION);
    header('Content-Type: ' . ($tiposMime[$extension] ?? 'application/octet-stream'));
    readfile($archivoPublico);
    return true;
}

// 2) Endpoints de la API REST (viven en api/, fuera de public/)
if (strpos($uri, '/api/') === 0) {
    $script = __DIR__ . $uri;
    if (file_exists($script)) {
        require $script;
        return true;
    }
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint no encontrado.']);
    return true;
}

// 3) Todo lo demas pasa por el front controller
require __DIR__ . '/public/index.php';

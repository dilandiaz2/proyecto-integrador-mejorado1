<?php
require_once __DIR__ . '/../models/LibroRepository.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

/**
 * PrestamoController
 * A diferencia de LibroController, esta vista no recibe los datos ya
 * renderizados desde PHP: solo entrega el HTML base y el token CSRF.
 * El listado y el CRUD de prestamos se realizan en el navegador mediante
 * JavaScript (Fetch API) contra los endpoints de api/prestamos.php.
 */
class PrestamoController {
    private LibroRepository $modelLibro;

    public function __construct(PDO $conn) {
        $this->modelLibro = new LibroRepository($conn);
    }

    public function listar(): void {
        Auth::requerirLogin();
        $libros = $this->modelLibro->listarTodos(); // para el <select> del formulario
        $token  = Csrf::generarToken();
        require __DIR__ . '/../views/prestamos/listado.php';
    }
}

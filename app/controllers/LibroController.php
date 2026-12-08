<?php
require_once __DIR__ . '/../models/LibroRepository.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

class LibroController {
    private LibroRepository $modelLibro;

    public function __construct(PDO $conn) {
        $this->modelLibro = new LibroRepository($conn);
    }

    // Muestra formulario + listado
    public function listar(): void {
        Auth::requerirLogin();
        $libros = $this->modelLibro->listarTodos();
        $token  = Csrf::generarToken();
        require __DIR__ . '/../views/libros/formulario.php';
        require __DIR__ . '/../views/libros/listado.php';
    }

    // Carga el formulario con los datos de un libro para editar
    public function editar(): void {
        Auth::requerirLogin();
        $id     = (int)($_GET['id'] ?? 0);
        $libro  = $this->modelLibro->buscarPorId($id);
        $libros = $this->modelLibro->listarTodos();
        $token  = Csrf::generarToken();
        require __DIR__ . '/../views/libros/formulario.php';
        require __DIR__ . '/../views/libros/listado.php';
    }

    // Procesa el guardado (crea o actualiza segun si viene idLibro)
    public function guardar(): void {
        Auth::requerirLogin();
        Csrf::verificarONO($_POST['csrf_token'] ?? '');

        $titulo = trim($_POST['titulo'] ?? '');
        $autor  = trim($_POST['autor'] ?? '');
        $anio   = (int)($_POST['anioPublicacion'] ?? 0);
        $stock  = (int)($_POST['stock'] ?? 0);
        $id     = $_POST['idLibro'] ?? '';

        if ($titulo === '' || $autor === '' || $anio <= 0 || $stock < 0) {
            header('Location: index.php?accion=libros');
            exit;
        }

        if ($id !== '') {
            $this->modelLibro->actualizar((int)$id, $titulo, $autor, $anio, $stock);
        } else {
            $this->modelLibro->crear($titulo, $autor, $anio, $stock);
        }

        header('Location: index.php?accion=libros');
        exit;
    }

    public function eliminar(): void {
        Auth::requerirLogin();
        Csrf::verificarONO($_GET['csrf_token'] ?? '');
        $id = (int)($_GET['id'] ?? 0);
        $this->modelLibro->eliminar($id);
        header('Location: index.php?accion=libros');
        exit;
    }
}
